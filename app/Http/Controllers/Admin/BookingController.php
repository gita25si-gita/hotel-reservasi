<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PointHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::with(['room', 'user'])->latest();

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_reservasi', 'like', "%{$search}%")
                  ->orWhere('nama_tamu', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['room', 'user']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu pembayaran,Menunggu verifikasi,Terkonfirmasi,Selesai,Ditolak',
        ]);

        $booking->update(['status' => $validated['status']]);

        // Poin reward otomatis setelah check-out (1 poin per Rp10.000), hanya sekali per reservasi
        if ($validated['status'] === 'Selesai' && $booking->user_id) {
            $sudahAda = PointHistory::where('booking_id', $booking->id)->where('tipe', 'masuk')->exists();
            $poin = intdiv((int) $booking->total, 10000);

            if (! $sudahAda && $poin > 0) {
                PointHistory::create([
                    'user_id' => $booking->user_id,
                    'booking_id' => $booking->id,
                    'tipe' => 'masuk',
                    'poin' => $poin,
                    'keterangan' => "Check-out {$booking->kode_reservasi}",
                ]);
                $booking->user()->increment('poin', $poin);
            }
        }

        return back()->with('success', "Status reservasi {$booking->kode_reservasi} berhasil diperbarui menjadi {$validated['status']}.");
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $kode = $booking->kode_reservasi;
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', "Data reservasi {$kode} berhasil dihapus.");
    }
}