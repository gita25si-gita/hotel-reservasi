<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\BookingAddon;
use App\Models\PointHistory;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BookingController extends Controller
{
    private const BIAYA_ANTAR_JEMPUT = 150000;
    private const POIN_TUKAR = 500;
    private const POTONGAN_POIN = 50000;
    private const BATAS_BAYAR_JAM = 2;

    public function create()
    {
        $rooms = Room::where('is_active', true)->orderBy('harga')->get();

        $addons = Addon::where('is_active', true)->orderBy('nama')->get();

        return view('pages.booking', compact('rooms', 'addons'));
    }

    public function store(Request $request)
    {
        Booking::syncStatuses();

        $request->validate([
            'nama_tamu' => 'required|string|max:100',
            'email'     => 'required|email',
            'no_hp'     => 'required|string|max:20',
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'kamar'     => 'required|string',
            'dewasa'    => 'nullable|integer|min:1|max:10',
            'anak'      => 'nullable|integer|min:0|max:10',
            'addons'    => 'nullable|array',
            'addons.*'  => 'integer',
        ]);

        $room = Room::where('is_active', true)
            ->where(fn ($q) => $q->where('nama', $request->kamar)->orWhere('slug', $request->kamar))
            ->first();

        if (! $room) {
            return back()->withInput()->withErrors(['kamar' => 'Tipe kamar tidak tersedia atau sedang dalam perawatan.']);
        }

        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $jumlahMalam = $checkIn->diffInDays($checkOut);

        // Cegah pemesanan ganda pada kamar & tanggal yang sama (jika kolom stok tersedia)
        if (Schema::hasColumn('rooms', 'stok')) {
            $terpakai = Booking::where('room_id', $room->id)
                ->whereIn('status', ['Menunggu pembayaran', 'Menunggu verifikasi', 'Terkonfirmasi'])
                ->where('check_in', '<', $checkOut->toDateString())
                ->where('check_out', '>', $checkIn->toDateString())
                ->count();

            if ($terpakai >= max(1, (int) $room->stok)) {
                return back()->withInput()->withErrors(['kamar' => 'Kamar ini sudah penuh pada tanggal yang dipilih.']);
            }
        }

        $user = $request->user();
        $subtotalKamar = $room->harga * $jumlahMalam;
        // Fasilitas tambahan: hanya yang masih aktif; harga dihitung ulang di server
        $addonTerpilih = Addon::where('is_active', true)
            ->whereIn('id', (array) $request->input('addons', []))
            ->get()
            ->map(function ($addon) use ($jumlahMalam) {
                $pengali = $addon->satuan === 'per malam' ? $jumlahMalam : 1;

                return [
                    'addon_id' => $addon->id,
                    'nama'     => $addon->nama,
                    'harga'    => $addon->harga,
                    'satuan'   => $addon->satuan,
                    'jumlah'   => $pengali,
                    'subtotal' => $addon->harga * $pengali,
                ];
            });
        $subtotalAddon = (int) $addonTerpilih->sum('subtotal');

        $biayaAntarJemput = $request->has('antar_jemput') ? self::BIAYA_ANTAR_JEMPUT : 0;
        $tukarPoin = $request->has('tukar_poin') && (int) $user->poin >= self::POIN_TUKAR;
        $potonganPoin = $tukarPoin ? self::POTONGAN_POIN : 0;
        $total = max(0, $subtotalKamar + $subtotalAddon + $biayaAntarJemput - $potonganPoin);

        $catatan = [];
        if ($request->filled('permintaan')) {
            $catatan[] = $request->permintaan;
        }
        if ($request->has('antar_jemput')) {
            $catatan[] = 'Antar jemput: ' . ($request->arah_jemput ?: '-')
                . ' | Waktu: ' . ($request->waktu_jemput ?: '-')
                . ' | No. penerbangan/kereta: ' . ($request->no_penerbangan ?: '-');
        }

        $booking = DB::transaction(function () use ($request, $user, $room, $jumlahMalam, $biayaAntarJemput, $potonganPoin, $total, $tukarPoin, $catatan, $addonTerpilih) {
            do {
                $kode = 'ARC-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
            } while (Booking::where('kode_reservasi', $kode)->exists());

            $booking = Booking::create([
                'kode_reservasi'     => $kode,
                'user_id'            => $user->id,
                'room_id'            => $room->id,
                'nama_tamu'          => $request->nama_tamu,
                'email'              => $request->email,
                'no_hp'              => $request->no_hp,
                'check_in'           => $request->check_in,
                'check_out'          => $request->check_out,
                'jumlah_malam'       => $jumlahMalam,
                'dewasa'             => $request->dewasa ?? 2,
                'anak'               => $request->anak ?? 0,
                'harga_per_malam'    => $room->harga,
                'biaya_antar_jemput' => $biayaAntarJemput,
                'antar_jemput'       => $request->has('antar_jemput'),
                'potongan_poin'      => $potonganPoin,
                'total'              => $total,
                'status'             => 'Menunggu pembayaran',
                'permintaan'         => $catatan ? implode("\n", $catatan) : null,
                'batas_bayar'        => now()->addHours(self::BATAS_BAYAR_JAM),
            ]);

            foreach ($addonTerpilih as $baris) {
                BookingAddon::create($baris + ['booking_id' => $booking->id]);
            }

            if ($tukarPoin) {
                $user->decrement('poin', self::POIN_TUKAR);
                PointHistory::create([
                    'user_id'    => $user->id,
                    'booking_id' => $booking->id,
                    'tipe'       => 'keluar',
                    'poin'       => self::POIN_TUKAR,
                    'keterangan' => "Ditukar untuk {$kode}",
                ]);
            }

            return $booking;
        });

        $booking->kirimNotifikasiDibuat();

        return redirect()->route('booking.pembayaran', ['kode' => $booking->kode_reservasi]);
    }

    public function pembayaran(Request $request)
    {
        Booking::syncStatuses();

        $booking = $this->bookingMilikUser($request, $request->query('kode'));

        if (! $booking) {
            return redirect()->route('booking.riwayat');
        }

        if (! in_array($booking->status, ['Menunggu pembayaran', 'Ditolak'])) {
            return redirect()->route('booking.riwayat');
        }

        return view('pages.pembayaran', compact('booking'));
    }

    public function storePembayaran(Request $request)
    {
        Booking::syncStatuses();

        $request->validate([
            'kode'             => 'required|string',
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'bukti_pembayaran.required' => 'Silakan pilih file bukti transfer terlebih dahulu.',
            'bukti_pembayaran.mimes'    => 'Format file harus JPG, PNG, atau PDF.',
            'bukti_pembayaran.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        $booking = $this->bookingMilikUser($request, $request->kode);

        if (! $booking || ! in_array($booking->status, ['Menunggu pembayaran', 'Ditolak'])) {
            return redirect()->route('booking.riwayat')
                ->with('galat', 'Reservasi ini tidak dapat menerima bukti pembayaran lagi (mungkin sudah lewat batas bayar).');
        }

        $file = $request->file('bukti_pembayaran');
        $namaFile = $booking->kode_reservasi . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('assets/bukti_bayar'), $namaFile);

        // Status berubah otomatis: bukti terunggah -> menunggu verifikasi admin (atomik agar tidak mengirim email ganda)
        $statusLama = $booking->status;
        $berubah = Booking::where('id', $booking->id)
            ->whereIn('status', ['Menunggu pembayaran', 'Ditolak'])
            ->update([
                'bukti_bayar' => $namaFile,
                'status'      => 'Menunggu verifikasi',
            ]);

        if ($berubah !== 1) {
            return redirect()->route('booking.riwayat')
                ->with('galat', 'Reservasi ini tidak dapat menerima bukti pembayaran lagi (mungkin sudah lewat batas bayar).');
        }

        $booking->bukti_bayar = $namaFile;
        $booking->status = 'Menunggu verifikasi';
        $booking->kirimNotifikasiStatus('Menunggu verifikasi', $statusLama);

        return redirect()->route('booking.riwayat')->with(
            'sukses',
            'Bukti pembayaran berhasil dikirim! Pesanan Anda sedang menunggu verifikasi admin.'
        );
    }

    public function riwayat(Request $request)
    {
        Booking::syncStatuses();

        $bookings = Booking::with(['room', 'addons'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('pages.riwayat-reservasi', compact('bookings'));
    }

    private function bookingMilikUser(Request $request, ?string $kode): ?Booking
    {
        if (! $kode) {
            return null;
        }

        return Booking::with(['room', 'addons'])
            ->where('user_id', $request->user()->id)
            ->where('kode_reservasi', $kode)
            ->first();
    }
}