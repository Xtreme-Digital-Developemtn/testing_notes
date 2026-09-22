<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ReleaseNote;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ClientReleaseNoteController extends Controller
{
    public function index()
    {
        $releaseNotes = ReleaseNote::active()->latest()->get();

        return view('client.release_notes.index', compact('releaseNotes'));
    }

    public function image($id)
    {
        if (!Auth::check() && !Auth::guard('admin')->check()) {
            abort(403);
        }

        $note = ReleaseNote::findOrFail($id);

        if (!$note->image_path || !Storage::disk('local')->exists($note->image_path)) {
            abort(404);
        }

        $path = Storage::disk('local')->path($note->image_path);

        return response()->file($path, [
            'Content-Type'        => Storage::disk('local')->mimeType($note->image_path),
            'Content-Disposition' => 'inline; filename="' . basename($note->image_path) . '"',
        ]);
    }
}