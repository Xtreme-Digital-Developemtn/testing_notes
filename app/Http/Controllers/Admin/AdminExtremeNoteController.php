<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ExtremeNote;
use App\Models\ExtremeNoteMediaFile;
use App\Models\ExtremeNoteReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminExtremeNoteController extends Controller
{
    public function index(Request $request)
    {
        $query = ExtremeNote::with(['user', 'solver']);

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

        $extremeNotes = $query->latest()->paginate(15);
        $users = \App\Models\User::all();
        $admins = Admin::all();

        return view('admin.extreme-notes.index', compact('extremeNotes', 'users', 'admins'));
    }

    public function create(Request $request)
    {
        $users = \App\Models\User::all();
        $selectedUserId = $request->get('user_id');

        return view('admin.extreme-notes.create', compact('users', 'selectedUserId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:low,medium,high',
            'platform'    => 'required|in:web,mobile',
            'phase'       => 'required|integer|between:1,5',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'video'       => 'nullable|mimes:mp4,mov|max:65536',
            'document'    => 'nullable|mimes:pdf|max:20480',
        ]);

        $extremeNote = ExtremeNote::create([
            'user_id'     => $data['user_id'],
            'title'       => $data['title'],
            'description' => $data['description'],
            'priority'    => $data['priority'],
            'platform'    => $data['platform'],
            'phase'       => $data['phase'],
            'status'      => 'not_started',
        ]);

        $userId = $data['user_id'];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store("extreme-notes/{$userId}/{$extremeNote->id}", 'local');
            $extremeNote->update(['image_path' => $path]);

            ExtremeNoteMediaFile::create([
                'user_id'       => $userId,
                'extreme_note_id' => $extremeNote->id,
                'type'          => 'image',
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'size'          => $file->getSize(),
            ]);
        }

        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $path = $file->store("extreme-notes/{$userId}/{$extremeNote->id}", 'local');
            $extremeNote->update(['video_path' => $path]);

            ExtremeNoteMediaFile::create([
                'user_id'       => $userId,
                'extreme_note_id' => $extremeNote->id,
                'type'          => 'video',
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'size'          => $file->getSize(),
            ]);
        }

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $path = $file->store("extreme-notes/{$userId}/{$extremeNote->id}", 'local');

            ExtremeNoteMediaFile::create([
                'user_id'       => $userId,
                'extreme_note_id' => $extremeNote->id,
                'type'          => 'document',
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'size'          => $file->getSize(),
            ]);
        }

        return redirect()->route('admin.extremeNotes.index')
            ->with('success', 'تم إضافة الملاحظة بنجاح وأصبحت متاحة للعميل');
    }

    public function show($id)
    {
        $extremeNote = ExtremeNote::with(['user', 'mediaFiles', 'solver', 'replies.user', 'replies.admin'])->findOrFail($id);

        return view('admin.extreme-notes.show', compact('extremeNote'));
    }

    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:not_started,in_progress,solved,rejected',
            'reason' => 'nullable|string|max:500',
        ]);

        $extremeNote = ExtremeNote::findOrFail($id);
        $oldStatus = $extremeNote->status;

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

        $extremeNote->update($updateData);

        return redirect()->route('admin.extremeNotes.show', $id)
            ->with('success', 'تم تحديث حالة الملاحظة بنجاح');
    }

    public function reply(Request $request, $id)
    {
        $data = $request->validate([
            'body'  => 'required|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $extremeNote = ExtremeNote::findOrFail($id);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagePath = $file->storeAs(
                "extreme-notes/{$extremeNote->user_id}/{$extremeNote->id}/replies",
                'reply_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension(),
                'local'
            );
        }

        ExtremeNoteReply::create([
            'extreme_note_id' => $extremeNote->id,
            'admin_id'        => Auth::guard('admin')->id(),
            'body'            => $data['body'],
            'image_path'      => $imagePath,
        ]);

        return redirect()->route('admin.extremeNotes.show', $id)
            ->with('success', 'تم إضافة الرد بنجاح');
    }
}
