<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['number', 'room_type_id', 'floor', 'status'];

    public const STATUSES = [
        'available'   => 'جاهزة',
        'occupied'    => 'مشغولة',
        'dirty'       => 'بحاجة تنظيف',
        'maintenance' => 'صيانة',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
