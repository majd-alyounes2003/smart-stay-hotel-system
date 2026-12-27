<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // HasApiTokens: لازم ليقدر تطبيق Flutter يسجّل دخول بالـ Token
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'allergies'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',   // كلمة السر بتتشفّر تلقائياً (bcrypt)
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function tableReservations()
    {
        return $this->hasMany(TableReservation::class);
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'receptionist', 'chef']);
    }

    // الحجز الحالي اللي النزيل ساكن فيه (مشان "أضف إلى فاتورة الغرفة")
    public function activeBooking(): ?Booking
    {
        return $this->bookings()->where('status', 'checked_in')->latest()->first();
    }

    // بيحوّل "مكسرات, حليب" لمصفوفة ["مكسرات","حليب"]
    public function allergyList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->allergies))));
    }

    /** Allergies as canonical keys (works whatever language the guest typed them in). */
    public function allergyKeys(): array
    {
        return array_values(array_unique(array_map('allergen_key', $this->allergyList())));
    }
}
