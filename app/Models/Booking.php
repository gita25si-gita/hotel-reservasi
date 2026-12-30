<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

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
        static::where('status', 'Menunggu pembayaran')
            ->whereNotNull('batas_bayar')
            ->where('batas_bayar', '<', now())
            ->update(['status' => 'Dibatalkan']);

        static::where('status', 'Terkonfirmasi')
            ->whereDate('check_out', '<=', now()->toDateString())
            ->get()
            ->each(function (Booking $booking) {
                DB::transaction(function () use ($booking) {
                    $booking->update(['status' => 'Selesai']);
                    $booking->berikanPoin();
                });
            });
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
