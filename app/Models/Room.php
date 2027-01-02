<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Room extends Model
{
    protected $guarded = ['id'];

    /** URL foto utama kamar (mendukung path lama "img/..." maupun "assets/img/..." dan "storage/..."). */
    public function fotoUrl(): string
    {
        $path = ltrim($this->foto_utama ?: 'assets/img/room-1.jpg', '/');

        if (! Str::startsWith($path, ['assets/', 'storage/'])) {
            $path = 'assets/' . (Str::startsWith($path, 'img/') ? $path : 'img/' . $path);
        }

        return asset($path);
    }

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