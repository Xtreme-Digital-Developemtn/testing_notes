<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\MessageAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ClientMessageController extends Controller
{
    public function index()
    {
        $messages = Message::where('user_id', Auth::id())
            ->with(['admin', 'request', 'attachments'])
            ->latest()
            ->paginate(15);

        return view('client.messages.index', compact('messages'));
    }

    public function markAsRead($id)
    {
        $message = Message::where('user_id', Auth::id())->findOrFail($id);
        $message->update(['is_read' => true]);

        return back();
    }

    public function attachment($id)
    {
        $attachment = MessageAttachment::with('message')->findOrFail($id);

        if ($attachment->message->user_id !== Auth::id()) {
            abort(403);
        }

        if (!Storage::disk('local')->exists($attachment->path)) {
            abort(404);
        }

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }
}
