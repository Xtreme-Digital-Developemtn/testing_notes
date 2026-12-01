<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ClientRequest;
use App\Models\MediaFile;
use App\Models\Reply;
use App\Models\TestNote;
use App\Models\TestNoteReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminTestNoteController extends Controller
{
    public function index(Request $request)
    {
        $query = TestNote::with(['user', 'solver']);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($dateFrom = $request->get('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->get('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        if ($year = $request->get('year')) {
            $query->whereYear('created_at', $year);
        }

        if ($month = $request->get('month')) {
            $query->whereMonth('created_at', $month);
        }

        if ($priority = $request->get('priority')) {
            $query->where('priority', $priority);
        }

        if ($platform = $request->get('platform')) {
            $query->where('platform', $platform);
        }

        if ($phase = $request->get('phase')) {
            $query->where('phase', $phase);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($userId = $request->get('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($adminId = $request->get('admin_id')) {
            $query->where('admin_id', $adminId);
        }

        $testNotes = $query->latest()->paginate(15);
        $users = \App\Models\User::all();
        $admins = Admin::all();

        return view('admin.test-notes.index', compact('testNotes', 'users', 'admins'));
    }

    public function show($id)
    {
        $testNote = TestNote::with(['user', 'mediaFiles', 'solver', 'replies.user', 'replies.admin'])->findOrFail($id);

        return view('admin.test-notes.show', compact('testNote'));
    }

    /**
     * نقل الملاحظة إلى الطلبات: تبقى نسخة كاملة (بالمرفقات والردود)
     * ثم تختفي الملاحظة من ملاحظات الاختبار.
     */
    public function transfer($id)
    {
        $testNote = TestNote::with(['mediaFiles', 'replies'])->findOrFail($id);

        $disk = Storage::disk('local');
        $oldDir = "test-notes/{$testNote->user_id}/{$testNote->id}";

        $request = DB::transaction(function () use ($testNote, $disk, $oldDir) {
            $newRequest = ClientRequest::create([
                'user_id'       => $testNote->user_id,
                'admin_id'      => $testNote->admin_id,
                'title'         => $testNote->title,
                'description'   => $testNote->description,
                'priority'      => $testNote->priority,
                'platform'      => $testNote->platform,
                'phase'         => $testNote->phase,
                'status'        => $testNote->status,
                'reject_reason' => $testNote->reject_reason,
                'client_rating' => $testNote->client_rating,
            ]);

            $newDir = "requests/{$testNote->user_id}/{$newRequest->id}";
            $mapPath = fn (string $path) => str_replace($oldDir, $newDir, $path);

            // نقل الملفات المرفقة فعلياً وإنشاء سجلاتها في جدول الطلبات
            foreach ($testNote->mediaFiles as $file) {
                $newPath = $mapPath($file->path);

                if ($disk->exists($file->path)) {
                    if (!$disk->exists($newDir)) {
                        $disk->makeDirectory($newDir);
                    }
                    $disk->move($file->path, $newPath);
                }

                MediaFile::create([
                    'user_id'       => $file->user_id,
                    'request_id'    => $newRequest->id,
                    'type'          => $file->type,
                    'path'          => $newPath,
                    'original_name' => $file->original_name,
                    'size'          => $file->size,
                ]);
            }

            // تحديث مسارات الصورة والفيديو على الطلب الجديد
            $updates = [];
            if ($testNote->image_path) {
                $updates['image_path'] = $mapPath($testNote->image_path);
            }
            if ($testNote->video_path) {
                $updates['video_path'] = $mapPath($testNote->video_path);
            }
            if ($updates) {
                $newRequest->update($updates);
            }

            // نقل الردود/التعليقات مع صورها
            foreach ($testNote->replies as $reply) {
                $newReplyPath = null;

                if ($reply->image_path) {
                    $newReplyPath = $mapPath($reply->image_path);

                    if ($disk->exists($reply->image_path)) {
                        if (!$disk->exists($newDir . '/replies')) {
                            $disk->makeDirectory($newDir . '/replies');
                        }
                        $disk->move($reply->image_path, $newReplyPath);
                    }
                }

                Reply::create([
                    'request_id' => $newRequest->id,
                    'user_id'    => $reply->user_id,
                    'admin_id'   => $reply->admin_id,
                    'body'       => $reply->body,
                    'image_path' => $newReplyPath,
                ]);
            }

            // حذف الملاحظة (وسيحذف جديلا سجولي الردود والمرفقات تبعها)
            $testNote->delete();

            return $newRequest;
        });

        // تنظيف مجلد الملاحظة القديم إن كان فارغاً
        if ($disk->exists($oldDir) && $disk->files($oldDir) === []) {
            $disk->deleteDirectory($oldDir);
        }

        return redirect()->route('admin.requests.show', $request->id)
            ->with('success', 'تم نقل الملاحظة إلى الطلبات بنجاح');
    }

    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:not_started,in_progress,solved,rejected',
            'reason' => 'nullable|string|max:500',
        ]);

        $testNote = TestNote::findOrFail($id);
        $oldStatus = $testNote->status;

        $updateData = ['status' => $data['status']];

        if ($data['status'] === 'rejected') {
            $updateData['reject_reason'] = $data['reason'] ?? null;
        } else {
            $updateData['reject_reason'] = null;
        }

        if ($data['status'] === 'solved' && $oldStatus !== 'solved') {
            $updateData['admin_id'] = Auth::guard('admin')->id();
        }

        if ($data['status'] !== 'solved') {
            $updateData['admin_id'] = null;
            $updateData['client_rating'] = null;
        }

        $testNote->update($updateData);

        return redirect()->route('admin.testNotes.show', $id)
            ->with('success', 'تم تحديث حالة الملاحظة بنجاح');
    }

    public function reply(Request $request, $id)
    {
        $data = $request->validate([
            'body'  => 'required|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $testNote = TestNote::findOrFail($id);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagePath = $file->storeAs(
                "test-notes/{$testNote->user_id}/{$testNote->id}/replies",
                'reply_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension(),
                'local'
            );
        }

        TestNoteReply::create([
            'test_note_id' => $testNote->id,
            'admin_id'     => Auth::guard('admin')->id(),
            'body'         => $data['body'],
            'image_path'   => $imagePath,
        ]);

        return redirect()->route('admin.testNotes.show', $id)
            ->with('success', 'تم إضافة الرد بنجاح');
    }
}
