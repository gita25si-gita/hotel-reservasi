<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingAddon extends Model
{
    protected $fillable = ['booking_id', 'addon_id', 'nama', 'harga', 'satuan', 'jumlah', 'subtotal'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
