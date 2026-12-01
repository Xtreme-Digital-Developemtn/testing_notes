<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\TestNote;
use App\Models\TestNoteMediaFile;
use App\Models\TestNoteReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ClientTestNoteController extends Controller
{
    public function index(Request $request)
    {
        $query = TestNote::where('user_id', Auth::id());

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

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $testNotes = $query->latest()->paginate(10);

        return view('client.test-notes.index', compact('testNotes'));
    }

    public function create()
    {
        return view('client.test-notes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:low,medium,high',
            'platform'    => 'required|in:web,mobile',
            'phase'       => 'required|integer|between:1,5',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'video'       => 'nullable|mimes:mp4,mov|max:65536',
            'document'    => 'nullable|mimes:pdf|max:20480',
        ]);

        $testNote = TestNote::create([
            'user_id'     => Auth::id(),
            'title'       => $data['title'],
            'description' => $data['description'],
            'priority'    => $data['priority'],
            'platform'    => $data['platform'],
            'phase'       => $data['phase'],
            'status'      => 'not_started',
        ]);

        $userId = Auth::id();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store("test-notes/{$userId}/{$testNote->id}", 'local');
            $testNote->update(['image_path' => $path]);

            TestNoteMediaFile::create([
                'user_id'       => $userId,
                'test_note_id'  => $testNote->id,
                'type'          => 'image',
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'size'          => $file->getSize(),
            ]);
        }

        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $path = $file->store("test-notes/{$userId}/{$testNote->id}", 'local');
            $testNote->update(['video_path' => $path]);

            TestNoteMediaFile::create([
                'user_id'       => $userId,
                'test_note_id'  => $testNote->id,
                'type'          => 'video',
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'size'          => $file->getSize(),
            ]);
        }

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $path = $file->store("test-notes/{$userId}/{$testNote->id}", 'local');

            TestNoteMediaFile::create([
                'user_id'       => $userId,
                'test_note_id'  => $testNote->id,
                'type'          => 'document',
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'size'          => $file->getSize(),
            ]);
        }

        return redirect()->route('client.testNotes.index')
            ->with('success', 'تم رفع الملاحظة بنجاح');
    }

    public function show($id)
    {
        $testNote = TestNote::where('user_id', Auth::id())
            ->with(['mediaFiles', 'replies.user', 'replies.admin'])
            ->findOrFail($id);

        return view('client.test-notes.show', compact('testNote'));
    }

    public function rate(Request $request, $id)
    {
        $data = $request->validate([
            'rating' => 'required|in:yes,no',
        ]);

        $testNote = TestNote::where('user_id', Auth::id())->findOrFail($id);

        if ($testNote->status !== 'solved') {
            return redirect()->route('client.testNotes.show', $id)
                ->with('error', 'لا يمكنك التقييم إلا بعد حل الملاحظة');
        }

        $testNote->update(['client_rating' => $data['rating']]);

        return redirect()->route('client.testNotes.show', $id)
            ->with('success', $data['rating'] === 'yes'
                ? 'شكراً لتأكيدك، تم تسجيل تقييمك بنجاح'
                : 'تم تسجيل تقييمك، سيتم التواصل معك');
    }

    public function reply(Request $request, $id)
    {
        $data = $request->validate([
            'body'  => 'required|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $testNote = TestNote::where('user_id', Auth::id())->findOrFail($id);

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
            'user_id'      => Auth::id(),
            'body'         => $data['body'],
            'image_path'   => $imagePath,
        ]);

        return redirect()->route('client.testNotes.show', $id)
            ->with('success', 'تم إضافة تعليقك بنجاح');
    }
}
