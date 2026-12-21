<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// رسالة من صفحة "اتصل بنا"
class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'locale', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];
}
