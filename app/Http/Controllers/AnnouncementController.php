<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    // List semua announcement dengan pagination
    public function index()
    {
        $announcements = Announcement::with('user')->paginate(10);
        return view('announcements.index', compact('announcements'));
    }

    // Form create announcement baru
    public function create()
    {
        return view('announcements.create');
    }

    // Simpan announcement baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            // is_pinned integer
            'is_pinned' => 'nullable|integer',
        ]);

        // Tambahkan user_id dari user yang sedang login Auth id
        $validated['user_id'] = Auth::id();
        Announcement::create($validated);
        return redirect()->route('announcements.index')->with('success', 'Announcement berhasil ditambahkan.');
    }

    // Tampilkan detail announcement
    public function show($id)
    {
        $announcement = Announcement::with('user')->findOrFail($id);
        return view('announcements.show', compact('announcement'));
    }

    // Form edit announcement
    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('announcements.edit', compact('announcement'));
    }

    // Update announcement
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            // is_pinned integer
            'is_pinned' => 'nullable|integer',
        ]);

        // user_id perlu update ketika user id login
        $validated['user_id'] = Auth::id();

        Announcement::findOrFail($id)->update($validated);
        return redirect()->route('announcements.index')->with('success', 'Announcement berhasil diubah.');
    }

    // Hapus announcement
    public function destroy($id)
    {
        Announcement::destroy($id);
        return redirect()->route('announcements.index')->with('success', 'Announcement berhasil dihapus.');
    }
}