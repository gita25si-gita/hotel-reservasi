<?php

namespace App\Models;

use App\Notifications\ReservasiDibuat;
use App\Notifications\StatusReservasiBerubah;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Throwable;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_reservasi',
        'user_id',
        'room_id',
        'nama_tamu',
        'email',
        'no_hp',
        'check_in',
        'check_out',
        'jumlah_malam',
        'dewasa',
        'anak',
        'harga_per_malam',
        'biaya_antar_jemput',
        'potongan_poin',
        'total',
        'status',
        'bukti_bayar',
        'permintaan',
        'antar_jemput',
        'batas_bayar',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'harga_per_malam' => 'integer',
            'biaya_antar_jemput' => 'integer',
            'potongan_poin' => 'integer',
            'total' => 'integer',
            'antar_jemput' => 'boolean',
            'batas_bayar' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function addons(): HasMany
    {
        return $this->hasMany(BookingAddon::class);
    }

    /**
     * Sinkronkan status reservasi secara otomatis:
     *  - Menunggu pembayaran yang lewat batas bayar  -> Dibatalkan
     *  - Terkonfirmasi yang tanggal check-out-nya sudah lewat -> Selesai (+ poin reward)
     * Dipanggil setiap halaman reservasi dibuka, jadi tidak perlu scheduler.
     */
    public static function syncStatuses(): void
    {
        static::with(['user', 'room', 'addons'])
            ->where('status', 'Menunggu pembayaran')
            ->whereNotNull('batas_bayar')
            ->where('batas_bayar', '<', now())
            ->get()
            ->each(function (Booking $booking) {
                $berubah = static::where('id', $booking->id)
                    ->where('status', 'Menunggu pembayaran')
                    ->update(['status' => 'Dibatalkan']);

                if ($berubah === 1) {
                    $booking->status = 'Dibatalkan';
                    $booking->kirimNotifikasiStatus('Dibatalkan', 'Menunggu pembayaran');
                }
            });

        static::with(['user', 'room', 'addons'])
            ->where('status', 'Terkonfirmasi')
            ->whereDate('check_out', '<=', now()->toDateString())
            ->get()
            ->each(function (Booking $booking) {
                $berubah = DB::transaction(function () use ($booking) {
                    $affected = static::where('id', $booking->id)
                        ->where('status', 'Terkonfirmasi')
                        ->update(['status' => 'Selesai']);

                    if ($affected === 1) {
                        $booking->status = 'Selesai';
                        $booking->berikanPoin();
                    }

                    return $affected;
                });

                if ($berubah === 1) {
                    $booking->kirimNotifikasiStatus('Selesai', 'Terkonfirmasi');
                }
            });
    }

    public function kirimNotifikasiDibuat(): void
    {
        $this->kirimNotifikasi(new ReservasiDibuat($this));
    }

    public function kirimNotifikasiStatus(string $statusBaru, ?string $statusSebelumnya = null): void
    {
        $this->kirimNotifikasi(new StatusReservasiBerubah($this, $statusBaru, $statusSebelumnya));
    }

    /**
     * Kirim notifikasi email ke pemilik reservasi ($booking->user) atau fallback ke bookings.email.
     * Kegagalan email dicatat ke log dan tidak menggagalkan transaksi reservasi/verifikasi.
     */
    protected function kirimNotifikasi(Notification $notification): bool
    {
        try {
            $this->loadMissing(['user', 'room', 'addons']);

            if ($this->user && filled($this->user->email)) {
                $this->user->notify($notification);

                return true;
            }

            if (filled($this->email)) {
                NotificationFacade::route('mail', $this->email)->notify($notification);

                return true;
            }

            Log::warning('Notifikasi reservasi dilewati karena alamat email tidak tersedia', [
                'booking_id' => $this->id,
                'kode_reservasi' => $this->kode_reservasi,
                'notification' => $notification::class,
            ]);

            return false;
        } catch (Throwable $e) {
            Log::warning('Gagal mengirim email notifikasi reservasi', [
                'booking_id' => $this->id,
                'kode_reservasi' => $this->kode_reservasi,
                'notification' => $notification::class,
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /** 1 poin per Rp10.000, hanya sekali per reservasi. */
    public function berikanPoin(): void
    {
        $poin = intdiv((int) $this->total, 10000);
        if (! $this->user_id || $poin <= 0) {
            return;
        }

        $sudahAda = PointHistory::where('tipe', 'masuk')
            ->where(fn ($q) => $q->where('booking_id', $this->id)->orWhere('keterangan', "Check-out {$this->kode_reservasi}"))
            ->exists();

        if (! $sudahAda) {
            PointHistory::create([
                'user_id' => $this->user_id,
                'booking_id' => $this->id,
                'tipe' => 'masuk',
                'poin' => $poin,
                'keterangan' => "Check-out {$this->kode_reservasi}",
            ]);
            User::where('id', $this->user_id)->increment('poin', $poin);
        }
    }

    /** Warna badge Bootstrap untuk status. */
    public function badgeClass(): string
    {
        return match ($this->status) {
            'Menunggu verifikasi' => 'bg-warning text-dark',
            'Terkonfirmasi' => 'bg-success',
            'Selesai' => 'bg-primary',
            'Ditolak', 'Dibatalkan' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}