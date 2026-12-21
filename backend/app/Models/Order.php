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

    public const STATUSES = [
        'new'       => 'جديد',
        'preparing' => 'عم يتحضّر',
        'ready'     => 'جاهز',
        'delivered' => 'انسلّم',
        'cancelled' => 'ملغى',
    ];

    public const TYPES = [
        'room_service' => 'روم سيرفس',
        'table'        => 'طاولة بالمطعم',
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
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
