<?php

namespace App\Http\Controllers;

use App\Models\Room;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda Hotel Archata.
     */
    public function index()
    {
        $rooms = Room::with('images')->orderBy('id')->get();
        $kamars = $rooms;

        return view('home', compact('rooms', 'kamars'));
    }

   public function layanan()
    {
        $layananList = [
            [
                'id' => 'restoran',
                'nama' => 'Restoran & Lounge',
                'kategori' => 'Kuliner',
                'ikon' => 'fa-utensils',
                'img' => 'about-1.jpg',
                'deskripsi' => 'Sajian kuliner nusantara dan internasional dengan suasana hangat sepanjang hari.',
                'sorotan' => ['Sarapan prasmanan', 'Menu nusantara & western', 'Area santai'],
                'jam' => '06.00 – 22.00 WIB',
                'lokasi' => 'Lantai 1',
            ],
            [
                'id' => 'spa',
                'nama' => 'Spa & Relaksasi',
                'kategori' => 'Wellness',
                'ikon' => 'fa-spa',
                'img' => 'about-2.jpg',
                'deskripsi' => 'Perawatan tubuh dan relaksasi untuk memulihkan energi setelah perjalanan.',
                'sorotan' => ['Terapi pijat', 'Aromaterapi', 'Suasana tenang'],
                'jam' => '09.00 – 21.00 WIB',
                'lokasi' => 'Lantai 2',
            ],
            [
                'id' => 'kolam-renang',
                'nama' => 'Kolam Renang',
                'kategori' => 'Rekreasi',
                'ikon' => 'fa-swimming-pool',
                'img' => 'room-1.jpg',
                'deskripsi' => 'Area bersantai dan berenang dengan pemandangan nyaman untuk tamu menginap.',
                'sorotan' => ['Akses tamu menginap', 'Kursi santai', 'Bersih & terawat'],
                'jam' => '06.00 – 20.00 WIB',
                'lokasi' => 'Lantai 2',
            ],
            [
                'id' => 'antar-jemput',
                'nama' => 'Antar-Jemput Bandara',
                'kategori' => 'Transportasi',
                'ikon' => 'fa-shuttle-van',
                'img' => 'room-2.jpg',
                'deskripsi' => 'Layanan penjemputan dan pengantaran tamu menuju bandara dengan jadwal terkoordinasi.',
                'sorotan' => ['Jadwal fleksibel', 'Pengemudi ramah', 'Perjalanan nyaman'],
                'jam' => 'Sesuai Reservasi',
                'lokasi' => 'Lobby Utama',
            ],
        ];

        return view('pages.layanan', compact('layananList'));
    }
    public function reward()
    {
        return view('pages.reward');
    }
}