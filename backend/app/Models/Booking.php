<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'code', 'user_id', 'room_id', 'check_in', 'check_out',
        'guests', 'status', 'total_room', 'paid',
    ];

    protected $casts = [
        'check_in'   => 'date:Y-m-d',
        'check_out'  => 'date:Y-m-d',
        'total_room' => 'float',
        'paid'       => 'boolean',
    ];

    // بنضيف المجموع الكلي واسم الحالة للـ JSON تلقائياً
    protected $appends = ['folio_total', 'status_label', 'nights'];

    // status => translation key (lang/*.json)
    public const STATUSES = [
        'confirmed'   => 'booking_status.confirmed',
        'checked_in'  => 'booking_status.checked_in',
        'checked_out' => 'booking_status.checked_out',
        'cancelled'   => 'booking_status.cancelled',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function folioItems()
    {
        return $this->hasMany(FolioItem::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getFolioTotalAttribute(): float
    {
        return (float) $this->folioItems()->sum('amount');
    }

    public function getStatusLabelAttribute(): string
    {
        return isset(self::STATUSES[$this->status]) ? __(self::STATUSES[$this->status]) : $this->status;
    }

    public function getNightsAttribute(): int
    {
        return (int) $this->check_in->diffInDays($this->check_out);
    }
}
