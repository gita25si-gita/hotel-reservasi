<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PointHistory;
use App\Models\Review;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Konsep modul (P2 - Controller, P9 - Eloquent ORM & Query Builder):
     * Menggabungkan Eloquent untuk data relasional (reservasi terbaru) dan
     * Laravel Query Builder (DB::table + groupBy, sum, count) untuk laporan statistik.
     */
    public function index(Request $request)
    {
        Booking::syncStatuses();

        $request->validate(['bulan' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/']]);
        $periode = Carbon::createFromFormat('Y-m-d', ($request->input('bulan') ?: now()->format('Y-m')) . '-01')->startOfMonth();

        // 1. Data Kartu Ringkasan
        $totalKamar = Room::count();
        $totalTamu = User::where('role', 'tamu')->count();

        $menungguVerifikasi = DB::table('bookings')
            ->where('status', 'Menunggu verifikasi')
            ->count();

        $pendapatanBulanIni = (int) DB::table('bookings')
            ->whereIn('status', ['Terkonfirmasi', 'Selesai'])
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        // Kartu ringkasan bulan terpilih (sesuai proposal)
        $bulanQuery = fn () => Booking::whereYear('check_in', $periode->year)->whereMonth('check_in', $periode->month);
        $ratingBulan = Review::visible()->whereYear('created_at', $periode->year)->whereMonth('created_at', $periode->month)->avg('rating');
        $kartu = [
            'reservasi' => $bulanQuery()->count(),
            'pendapatan' => (int) $bulanQuery()->whereIn('status', ['Terkonfirmasi', 'Selesai'])->sum('total'),
            'rating' => $ratingBulan ? round((float) $ratingBulan, 1) : null,
            'poin' => (int) PointHistory::where('tipe', 'masuk')->whereYear('created_at', $periode->year)->whereMonth('created_at', $periode->month)->sum('poin'),
        ];
        $ulasanTerbaru = Review::with(['user', 'room'])->latest()->take(3)->get();

        $ringkasan = [
            'total_kamar' => $totalKamar,
            'total_tamu' => $totalTamu,
            'menunggu_verifikasi' => $menungguVerifikasi,
            'pendapatan_bulan_ini' => $pendapatanBulanIni,
        ];

        // 2. Laporan Query Builder 1: Reservasi & Pendapatan per Bulan (MySQL DATE_FORMAT)
        $laporanPerBulan = DB::table('bookings')
            ->select(
                DB::raw("DATE_FORMAT(check_in, '%Y-%m') as bulan"),
                DB::raw('COUNT(*) as jumlah_reservasi'),
                DB::raw("COALESCE(SUM(CASE WHEN status IN ('Terkonfirmasi', 'Selesai') THEN total ELSE 0 END), 0) as total_pendapatan")
            )
            ->groupBy('bulan')
            ->orderBy('bulan', 'desc')
            ->limit(6)
            ->get()
            ->reverse()
            ->values();

        // 3. Laporan Query Builder 2: Pendapatan per Tipe Kamar (JOIN + groupBy + sum + count)
        $laporanPerKamar = DB::table('rooms')
            ->leftJoin('bookings', function ($join) {
                $join->on('rooms.id', '=', 'bookings.room_id')
                    ->whereIn('bookings.status', ['Terkonfirmasi', 'Selesai']);
            })
            ->select(
                'rooms.id',
                'rooms.nama',
                'rooms.harga',
                DB::raw('COUNT(bookings.id) as total_booking'),
                DB::raw('COALESCE(SUM(bookings.jumlah_malam), 0) as total_malam'),
                DB::raw('COALESCE(SUM(bookings.total), 0) as total_pendapatan')
            )
            ->groupBy('rooms.id', 'rooms.nama', 'rooms.harga')
            ->orderByDesc('total_pendapatan')
            ->get();

        // 4. Daftar 5 Reservasi Terbaru (Eloquent Eager Loading)
        $reservasiTerbaru = Booking::with(['room', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'ringkasan',
            'laporanPerBulan',
            'laporanPerKamar',
            'reservasiTerbaru',
            'periode',
            'kartu',
            'ulasanTerbaru'
        ));
    }
}