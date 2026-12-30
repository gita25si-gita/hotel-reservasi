<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $query = Review::with(['user', 'room', 'booking'])->latest();

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->integer('room_id'));
        }
        if ($request->filled('rating')) {
            $query->where('rating', $request->integer('rating'));
        }
        if ($request->input('status') === 'tampil') {
            $query->where('is_hidden', false);
        } elseif ($request->input('status') === 'disembunyikan') {
            $query->where('is_hidden', true);
        }

        $reviews = $query->paginate(10)->withQueryString();

        $rekap = [
            'total' => Review::count(),
            'rata_rata' => round((float) Review::visible()->avg('rating'), 1),
            'disembunyikan' => Review::where('is_hidden', true)->count(),
            'belum_dibalas' => Review::whereNull('balasan')->count(),
        ];

        // Sebaran bintang (untuk rekap evaluasi manajemen)
        $sebaran = [];
        for ($i = 5; $i >= 1; $i--) {
            $sebaran[$i] = Review::where('rating', $i)->count();
        }

        $rooms = Room::orderBy('nama')->get(['id', 'nama']);

        return view('admin.reviews.index', compact('reviews', 'rekap', 'sebaran', 'rooms'));
    }

    public function reply(Request $request, Review $review): RedirectResponse
    {
        $validated = $request->validate([
            'balasan' => 'required|string|max:1000',
        ]);

        $review->update([
            'balasan' => $validated['balasan'],
            'dibalas_at' => now(),
        ]);

        return back()->with('success', 'Balasan resmi hotel berhasil disimpan.');
    }

    public function toggleVisibility(Review $review): RedirectResponse
    {
        $review->update(['is_hidden' => ! $review->is_hidden]);

        return back()->with(
            'success',
            $review->is_hidden ? 'Ulasan disembunyikan dari tamu.' : 'Ulasan ditampilkan kembali.'
        );
    }
}
