<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ExtremeNote;
use App\Models\ExtremeNoteReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientExtremeNoteController extends Controller
{
    public function index(Request $request)
    {
        $query = ExtremeNote::where('user_id', Auth::id());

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

        $extremeNotes = $query->latest()->paginate(10);

        return view('client.extreme-notes.index', compact('extremeNotes'));
    }

    public function show($id)
    {
        $extremeNote = ExtremeNote::where('user_id', Auth::id())
            ->with(['mediaFiles', 'replies.user', 'replies.admin'])
            ->findOrFail($id);

        return view('client.extreme-notes.show', compact('extremeNote'));
    }

    public function rate(Request $request, $id)
    {
        $data = $request->validate([
            'rating' => 'required|in:yes,no',
        ]);

        $extremeNote = ExtremeNote::where('user_id', Auth::id())->findOrFail($id);

        if ($extremeNote->status !== 'solved') {
            return redirect()->route('client.extremeNotes.show', $id)
                ->with('error', 'لا يمكنك التقييم إلا بعد حل الملاحظة');
        }

        $extremeNote->update(['client_rating' => $data['rating']]);

        return redirect()->route('client.extremeNotes.show', $id)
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

        $extremeNote = ExtremeNote::where('user_id', Auth::id())->findOrFail($id);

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
            'user_id'         => Auth::id(),
            'body'            => $data['body'],
            'image_path'      => $imagePath,
        ]);

        return redirect()->route('client.extremeNotes.show', $id)
            ->with('success', 'تم إضافة تعليقك بنجاح');
    }
}
