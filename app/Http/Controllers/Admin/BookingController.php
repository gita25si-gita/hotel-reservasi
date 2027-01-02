<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        Booking::syncStatuses();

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
        Booking::syncStatuses();
        $booking->refresh()->load('addons');
        $booking->load(['room', 'user']);
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Satu-satunya aksi admin pada status: menyetujui atau menolak bukti pembayaran.
     * Status lain berubah otomatis mengikuti aksi tamu dan tanggal menginap.
     */
    public function verifikasi(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'aksi' => 'required|in:terima,tolak',
        ]);

        if ($booking->status !== 'Menunggu verifikasi') {
            return back()->with('error', "Reservasi {$booking->kode_reservasi} tidak sedang menunggu verifikasi.");
        }

        $terima = $validated['aksi'] === 'terima';
        $statusBaru = $terima ? 'Terkonfirmasi' : 'Ditolak';

        $berubah = Booking::where('id', $booking->id)
            ->where('status', 'Menunggu verifikasi')
            ->update(['status' => $statusBaru]);

        if ($berubah !== 1) {
            return back()->with('error', "Reservasi {$booking->kode_reservasi} tidak sedang menunggu verifikasi.");
        }

        $booking->status = $statusBaru;
        $booking->kirimNotifikasiStatus($statusBaru, 'Menunggu verifikasi');

        return back()->with('success', $terima
            ? "Pembayaran {$booking->kode_reservasi} diverifikasi. Reservasi terkonfirmasi."
            : "Pembayaran {$booking->kode_reservasi} ditolak. Tamu dapat mengunggah ulang bukti bayar.");
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $kode = $booking->kode_reservasi;
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', "Data reservasi {$kode} berhasil dihapus.");
    }
}