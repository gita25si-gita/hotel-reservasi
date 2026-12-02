<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home');
    }

    public function layanan(): View
    {
        $layananList = [
            [
                'id' => 'restoran',
                'ikon' => 'fa-utensils',
                'kategori' => 'KULINER & BERSANTAP',
                'nama' => 'Archata Fine Dining & Lounge',
                'deskripsi' => 'Nikmati hidangan khas Nusantara dan sajian internasional yang diracik langsung oleh chef berpengalaman dalam suasana hangat dan elegan.',
                'jam' => '06.00 – 23.00 WIB',
                'jadwal' => '06.00 – 23.00 WIB',
                'jam_operasional' => '06.00 – 23.00 WIB',
                'lokasi' => 'Lantai Dasar, Sayap Timur',
                'img' => 'about-1.jpg',
                'sorotan' => ['Sarapan Prasmanan', 'Menu A La Carte', 'Private Dining Room'],
            ],
            [
                'id' => 'spa',
                'ikon' => 'fa-spa',
                'kategori' => 'RELAKSASI & KESEHATAN',
                'nama' => 'Archata Wellness & Spa',
                'deskripsi' => 'Manjakan tubuh dan pikiran Anda dengan perawatan pijat tradisional aromaterapi, sauna, serta paket relaksasi eksklusif.',
                'jam' => '09.00 – 21.00 WIB',
                'jadwal' => '09.00 – 21.00 WIB',
                'jam_operasional' => '09.00 – 21.00 WIB',
                'lokasi' => 'Lantai 2, Area Taman',
                'img' => 'about-2.jpg',
                'sorotan' => ['Pijat Aromaterapi', 'Sauna & Jacuzzi', 'Perawatan Wajah'],
            ],
            [
                'id' => 'kolam-renang',
                'ikon' => 'fa-swimming-pool',
                'kategori' => 'REKREASI',
                'nama' => 'Infinity Pool & Poolside Bar',
                'deskripsi' => 'Kolam renang luar ruangan dengan pemandangan kota Pekanbaru yang menenangkan, dilengkapi area bersantai dan minuman segar.',
                'jam' => '06.00 – 20.00 WIB',
                'jadwal' => '06.00 – 20.00 WIB',
                'jam_operasional' => '06.00 – 20.00 WIB',
                'lokasi' => 'Lantai 3, Rooftop Terrace',
                'img' => 'about-3.jpg',
                'sorotan' => ['Kolam Dewasa & Anak', 'Handuk Gratis', 'Poolside Refreshment'],
            ],
            [
                'id' => 'fitness',
                'ikon' => 'fa-dumbbell',
                'kategori' => 'KEBUGARAN',
                'nama' => 'Archata Fitness Center',
                'deskripsi' => 'Pusat kebugaran modern dengan peralatan kardio dan angkat beban lengkap yang dapat diakses oleh seluruh tamu menginap.',
                'jam' => '24 Jam (Akses Kartu Kamar)',
                'jadwal' => '24 Jam (Akses Kartu Kamar)',
                'jam_operasional' => '24 Jam (Akses Kartu Kamar)',
                'lokasi' => 'Lantai 2',
                'img' => 'about-4.jpg',
                'sorotan' => ['Alat Kardio Modern', 'Area Free Weights', 'Instruktur Pribadi'],
            ],
        ];

        return view('pages.layanan', compact('layananList'));
    }

    public function reward(): View
    {
        $user = Auth::user();

        if ($user) {
            $saldoPoin = (int) $user->poin;
            $nilaiPotongan = intdiv($saldoPoin, 500) * 50000;
            $riwayatPoin = $user->pointHistories()
                ->take(10)
                ->get()
                ->map(fn ($item) => [
                    'keterangan' => $item->keterangan,
                    'tanggal' => $item->created_at->translatedFormat('d M Y, H:i'),
                    'tipe' => $item->tipe,
                    'poin' => $item->poin,
                ])
                ->toArray();
        } else {
            $saldoPoin = 0;
            $nilaiPotongan = 0;
            $riwayatPoin = [];
        }

        return view('pages.reward', compact('saldoPoin', 'nilaiPotongan', 'riwayatPoin'));
    }
}