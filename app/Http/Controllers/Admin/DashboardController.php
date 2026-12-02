<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahKamar = Room::count();
        $totalTamu = User::where('role', 'tamu')->count();

        $statistikBooking = DB::table('bookings')
            ->selectRaw("
                COUNT(*) as total_booking,
                SUM(CASE WHEN status = 'Menunggu verifikasi' THEN 1 ELSE 0 END) as menunggu_verifikasi,
                COALESCE(SUM(CASE WHEN status = 'Terkonfirmasi' THEN total ELSE 0 END), 0) as pendapatan_terkonfirmasi
            ")
            ->first();

        $ringkasan = [
            'jumlah_kamar' => $jumlahKamar,
            'menunggu_verifikasi' => (int) ($statistikBooking->menunggu_verifikasi ?? 0),
            'total_tamu' => $totalTamu,
            'total_booking' => (int) ($statistikBooking->total_booking ?? 0),
            'pendapatan_terkonfirmasi' => (int) ($statistikBooking->pendapatan_terkonfirmasi ?? 0),
        ];

        return view('admin.dashboard', compact('ringkasan'));
    }
}