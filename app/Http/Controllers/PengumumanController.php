<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    /**
     * Tampilkan daftar pengumuman RT
     */
    public function index(Request $request)
    {
        if (Auth::check() && Auth::user()->isWarga()) {
            return redirect()->route('portal-warga.pengumuman');
        }

        $search = $request->query('search');

        $pengumumans = Pengumuman::with('author')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            })
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->get();

        return view('pengumuman.index', compact('pengumumans'));
    }

    /**
     * Simpan pengumuman baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Penting,Kerja Bakti,Rapat,Informasi',
            'content' => 'nullable|string',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
            'is_pinned' => 'nullable|boolean',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('pengumuman-attachments', 'public');
        }

        Pengumuman::create([
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content ?? '',
            'event_date' => $request->event_date,
            'location' => $request->location,
            'attachment' => $attachmentPath,
            'is_pinned' => $request->has('is_pinned'),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman baru berhasil diterbitkan.');
    }

    /**
     * Toggle status pinned pengumuman
     */
    public function togglePin($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->update(['is_pinned' => !$pengumuman->is_pinned]);

        return redirect()->route('pengumuman.index')->with('success', 'Status pin pengumuman berhasil diperbarui.');
    }

    /**
     * Hapus pengumuman
     */
    public function destroy($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        if ($pengumuman->attachment && Storage::disk('public')->exists($pengumuman->attachment)) {
            Storage::disk('public')->delete($pengumuman->attachment);
        }
        $pengumuman->delete();

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    /**
     * Update pengumuman
     */
    public function update(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Penting,Kerja Bakti,Rapat,Informasi',
            'content' => 'nullable|string',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
        ]);

        $pengumuman->update([
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content ?? '',
            'event_date' => $request->event_date,
            'location' => $request->location,
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }
}
