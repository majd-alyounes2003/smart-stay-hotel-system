<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['number', 'room_type_id', 'floor', 'status'];

    // status => translation key (lang/*.json)
    public const STATUSES = [
        'available'   => 'room_status.available',
        'occupied'    => 'room_status.occupied',
        'dirty'       => 'room_status.dirty',
        'maintenance' => 'room_status.maintenance',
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
        return isset(self::STATUSES[$this->status]) ? __(self::STATUSES[$this->status]) : $this->status;
    }
}
