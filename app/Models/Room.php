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

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}