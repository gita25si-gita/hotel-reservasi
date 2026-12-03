<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class KamarController extends Controller
{
    public function index()
    {
        $rooms = Room::with('images')->orderBy('id')->get();
        $kamars = $rooms;

        return view('pages.room', compact('rooms', 'kamars'));
    }

    public function show(string $slug)
    {
        $hasSlugColumn = Schema::hasColumn('rooms', 'slug');

        if ($hasSlugColumn) {
            $kamar = Room::with('images')->where('slug', $slug)->first();
        } else {
            $kamar = Room::with('images')->get()->first(function ($item) use ($slug) {
                $nama = $item->nama ?? $item->name ?? $item->tipe ?? '';
                return Str::slug($nama) === Str::slug($slug);
            });
        }

        // Fallback data bawaan jika tabel rooms kosong atau belum diisi
        if (!$kamar) {
            $defaults = [
                'standard' => (object) [
                    'id'         => 1,
                    'nama'       => 'Standard',
                    'slug'       => 'standard',
                    'harga'      => 850000,
                    'bath'       => '1 Kamar Mandi',
                    'bed'        => '1 King / Twin Bed',
                    'ukuran'     => '28 m²',
                    'kapasitas'  => '2 Dewasa',
                    'deskripsi'  => 'Kamar elegan bernuansa hangat dengan pencahayaan lembut, tempat tidur nyaman, dan fasilitas modern untuk peristirahatan Anda.',
                    'foto_utama' => 'assets/img/room-1.jpg',
                    'fasilitas'  => ['AC', 'Wi-Fi Cepat', 'Smart TV', 'Kamar Mandi Dalam', 'Pembuat Kopi & Teh'],
                    'images'     => collect(),
                ],
                'deluxe' => (object) [
                    'id'         => 2,
                    'nama'       => 'Deluxe',
                    'slug'       => 'deluxe',
                    'harga'      => 1250000,
                    'bath'       => '1 Kamar Mandi',
                    'bed'        => '1 King Bed',
                    'ukuran'     => '38 m²',
                    'kapasitas'  => '2 Dewasa, 1 Anak',
                    'deskripsi'  => 'Kamar lebih luas dengan balkon pribadi, area duduk santai, dan pemandangan taman tropis Hotel Archata yang menenangkan.',
                    'foto_utama' => 'assets/img/room-2.jpg',
                    'fasilitas'  => ['AC Sentral', 'Wi-Fi Cepat', 'Smart TV 43"', 'Meja Kerja', 'Kamar Mandi Dalam', 'Mini Bar'],
                    'images'     => collect(),
                ],
                'suite' => (object) [
                    'id'         => 3,
                    'nama'       => 'Suite',
                    'slug'       => 'suite',
                    'harga'      => 2800000,
                    'bath'       => 'Bathtub & Rain Shower',
                    'bed'        => '1 Super King Bed',
                    'ukuran'     => '65 m²',
                    'kapasitas'  => '3 Dewasa, 2 Anak',
                    'deskripsi'  => 'Suite eksklusif dengan ruang tamu terpisah, bathtub mewah, akses lounge pribadi, dan layanan kamar prioritas.',
                    'foto_utama' => 'assets/img/room-3.jpg',
                    'fasilitas'  => ['AC Sentral', 'Wi-Fi Prioritas', 'Smart TV 55"', 'Bathtub & Rain Shower', 'Ruang Tamu Pribadi', 'Akses Lounge'],
                    'images'     => collect(),
                ],
            ];

            $key = Str::slug($slug);
            abort_unless(isset($defaults[$key]), 404);
            $kamar = $defaults[$key];
            $kamarLainnya = collect($defaults)->except($key)->values();

            return view('pages.room-detail', compact('kamar', 'kamarLainnya'));
        }

        $kamarLainnya = Room::with('images')
            ->where('id', '!=', $kamar->id)
            ->orderBy('id')
            ->get();

        return view('pages.room-detail', compact('kamar', 'kamarLainnya'));
    }
}