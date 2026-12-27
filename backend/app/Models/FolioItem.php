<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// بند واحد بالفاتورة الموحّدة
class FolioItem extends Model
{
    protected $fillable = ['booking_id', 'description', 'amount', 'source', 'meta'];

    protected $casts = ['amount' => 'float', 'meta' => 'array'];

    protected $appends = ['label'];

    /** Bill line text in the request language (older lines keep their stored text). */
    public function getLabelAttribute(): string
    {
        if (! empty($this->meta['key'])) {
            return __($this->meta['key'], i18n_params($this->meta['params'] ?? []));
        }

        return (string) $this->description;
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
