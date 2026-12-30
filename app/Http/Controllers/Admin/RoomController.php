<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::withCount(['reviews as jumlah_ulasan' => fn ($q) => $q->where('is_hidden', false)])
            ->withAvg(['reviews as rating_rata' => fn ($q) => $q->where('is_hidden', false)], 'rating')
            ->latest()
            ->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kapasitas' => 'required|string|max:100',
            'bed' => 'nullable|string|max:100',
            'bath' => 'nullable|string|max:100',
            'ukuran' => 'nullable|string|max:50',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['nama']) . '-' . Str::random(4);

        Room::create($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Tipe kamar baru berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kapasitas' => 'required|string|max:100',
            'bed' => 'nullable|string|max:100',
            'bath' => 'nullable|string|max:100',
            'ukuran' => 'nullable|string|max:50',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    /** Tutup kamar sementara (Perawatan) atau buka kembali (Aktif). */
    public function toggleStatus(Room $room): RedirectResponse
    {
        $room->update(['is_active' => ! $room->is_active]);

        return back()->with('success', $room->is_active
            ? "Kamar {$room->nama} diaktifkan kembali dan bisa dipesan."
            : "Kamar {$room->nama} masuk masa perawatan dan tidak bisa dipesan.");
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}