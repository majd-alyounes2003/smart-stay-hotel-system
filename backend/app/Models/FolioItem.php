<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// بند واحد بالفاتورة الموحّدة
class FolioItem extends Model
{
    protected $fillable = ['booking_id', 'description', 'amount', 'source'];

    protected $casts = ['amount' => 'float'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
