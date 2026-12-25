<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'booking_id', 'type', 'table_number',
        'status', 'total', 'charge_to_room', 'notes',
    ];

    protected $casts = ['total' => 'float', 'charge_to_room' => 'boolean'];

    protected $appends = ['status_label', 'type_label'];

    // status / type => translation key (lang/*.json)
    public const STATUSES = [
        'new'       => 'order_status.new',
        'preparing' => 'order_status.preparing',
        'ready'     => 'order_status.ready',
        'delivered' => 'order_status.delivered',
        'cancelled' => 'order_status.cancelled',
    ];

    public const TYPES = [
        'room_service' => 'order_type.room_service',
        'table'        => 'order_type.table',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return isset(self::STATUSES[$this->status]) ? __(self::STATUSES[$this->status]) : $this->status;
    }

    public function getTypeLabelAttribute(): string
    {
        return isset(self::TYPES[$this->type]) ? __(self::TYPES[$this->type]) : $this->type;
    }
}
