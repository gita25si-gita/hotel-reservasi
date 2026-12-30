<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $guarded = ['id'];

    public function images(): HasMany
    {
        return $this->hasMany(RoomImage::class)->orderBy('urutan');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Rata-rata rating dari ulasan yang tampil (dihitung otomatis). */
    public function averageRating(): ?float
    {
        $avg = $this->reviews()->visible()->avg('rating');

        return $avg === null ? null : round((float) $avg, 1);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}