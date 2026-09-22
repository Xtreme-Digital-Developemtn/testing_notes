<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReleaseNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminReleaseNoteController extends Controller
{
    public function index()
    {
        $releaseNotes = ReleaseNote::latest()->get();

        return view('admin.release_notes.index', compact('releaseNotes'));
    }

    public function create()
    {
        return view('admin.release_notes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'version'     => 'required|string|max:50',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:5120',
            'is_active'   => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('release_notes', 'local');
        }

        ReleaseNote::create([
            'version'     => $data['version'],
            'title'       => $data['title'],
            'description' => $data['description'],
            'image_path'  => $imagePath,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.releaseNotes.index')
            ->with('success', 'تم إضافة التحديث بنجاح');
    }

    public function edit($id)
    {
        $note = ReleaseNote::findOrFail($id);

        return view('admin.release_notes.edit', compact('note'));
    }

    public function update(Request $request, $id)
    {
        $note = ReleaseNote::findOrFail($id);

        $data = $request->validate([
            'version'     => 'required|string|max:50',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:5120',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($note->image_path && Storage::disk('local')->exists($note->image_path)) {
                Storage::disk('local')->delete($note->image_path);
            }

            $data['image_path'] = $request->file('image')->store('release_notes', 'local');
        }

        $note->update([
            'version'     => $data['version'],
            'title'       => $data['title'],
            'description' => $data['description'],
            'image_path'  => $data['image_path'] ?? $note->image_path,
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.releaseNotes.index')
            ->with('success', 'تم تحديث التحديث بنجاح');
    }

    public function destroy($id)
    {
        $note = ReleaseNote::findOrFail($id);

        if ($note->image_path && Storage::disk('local')->exists($note->image_path)) {
            Storage::disk('local')->delete($note->image_path);
        }

        $note->delete();

        return redirect()->route('admin.releaseNotes.index')
            ->with('success', 'تم حذف التحديث بنجاح');
    }
}