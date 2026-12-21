<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// حجز طاولة بالمطعم (من الموقع، بدون ما يكون الزبون نزيل بالضرورة)
class TableReservation extends Model
{
    protected $fillable = [
        'code', 'user_id', 'name', 'email', 'phone', 'date', 'time',
        'party_size', 'notes', 'status', 'locale',
    ];

    protected $casts = ['date' => 'date:Y-m-d', 'party_size' => 'integer'];

    protected $appends = ['status_label'];

    public const STATUSES = [
        'pending'   => 'reservation_status.pending',
        'confirmed' => 'reservation_status.confirmed',
        'cancelled' => 'reservation_status.cancelled',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return isset(self::STATUSES[$this->status]) ? __(self::STATUSES[$this->status]) : $this->status;
    }
}
