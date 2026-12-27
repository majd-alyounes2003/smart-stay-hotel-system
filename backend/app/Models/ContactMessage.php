<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// رسالة من صفحة "اتصل بنا"
class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'locale', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];

    /** Validation for messages sent from the website or the app. */
    public static function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'min:2', 'max:100'],
            'email'   => ['required', 'email:rfc', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{6,30}$/'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }
}
