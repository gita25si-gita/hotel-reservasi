<?php

namespace App\Http\Controllers;

use App\Models\Room;

class KamarController extends Controller
{
    /**
     * Menampilkan halaman daftar kamar dari database via Eloquent.
     */
    public function index()
    {
        // Mengambil data kamar beserta galeri fotonya (eager loading)
        $rooms = Room::with('images')->orderBy('id')->get();
        $kamars = $rooms;

        return view('pages.room', compact('rooms', 'kamars'));
    }

    /**
     * Menampilkan halaman detail kamar berdasarkan slug.
     */
    public function show(string $slug)
    {
        // Mencari kamar berdasarkan slug; otomatis 404 jika tidak ditemukan
        $kamar = Room::with('images')->where('slug', $slug)->firstOrFail();

        // Mengambil kamar lainnya sebagai rekomendasi di halaman detail
        $kamarLainnya = Room::with('images')
            ->where('id', '!=', $kamar->id)
            ->orderBy('id')
            ->get();

        return view('pages.room-detail', compact('kamar', 'kamarLainnya'));
    }
}