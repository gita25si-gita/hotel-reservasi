<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}