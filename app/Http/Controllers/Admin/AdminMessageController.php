<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientRequest;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminMessageController extends Controller
{
    public function create(Request $request)
    {
        $users = User::all();
        $requests = ClientRequest::all();
        $selectedUserId = $request->get('user_id');
        $selectedRequestId = $request->get('request_id');

        return view('admin.messages.create', compact('users', 'requests', 'selectedUserId', 'selectedRequestId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'body'       => 'required|string|max:2000',
            'request_id' => 'nullable|exists:requests,id',
            'files'      => 'nullable|array|max:5',
            'files.*'    => 'file|max:65536',
        ], [
            'files.*.max' => 'حجم الملف يتجاوز الحد الأقصى (64MB)',
            'files.max'   => 'بحد أقصى 5 ملفات في الرسالة الواحدة',
        ]);

        // الطلب المرتبط لازم يكون تابعاً للعميل المحدد
        if (!empty($data['request_id'])) {
            $belongs = ClientRequest::where('id', $data['request_id'])
                ->where('user_id', $data['user_id'])
                ->exists();

            if (!$belongs) {
                return back()
                    ->withInput()
                    ->withErrors(['request_id' => 'الطلب المحدد لا يخص هذا العميل']);
            }
        }

        $message = Message::create([
            'user_id'    => $data['user_id'],
            'admin_id'   => Auth::guard('admin')->id(),
            'request_id' => $data['request_id'] ?? null,
            'body'       => $data['body'],
        ]);

        foreach ($request->file('files', []) as $file) {
            $path = $file->store("messages/{$message->user_id}/{$message->id}", 'local');

            MessageAttachment::create([
                'message_id'    => $message->id,
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'size'          => $file->getSize(),
            ]);
        }

        // إرسال إشعار بالإيميل إلى بريد العميل المستلم
        try {
            $message->load('attachments');
            $message->user->notify(new NewMessageNotification($message));
        } catch (\Throwable $e) {
            Log::warning('فشل إرسال إيميل إشعار الرسالة: ' . $e->getMessage());
        }

        return redirect()->route('admin.messages.create')
            ->with('success', 'تم إرسال الرسالة بنجاح ووصل إشعار إلى بريد العميل');
    }
}
