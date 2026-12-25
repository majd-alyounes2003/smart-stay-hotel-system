<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// تسجيل الدخول للتطبيق عن طريق Token (Laravel Sanctum)
class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'password'  => ['required', 'min:8'],
            'allergies' => ['nullable', 'string', 'max:255'],
        ]);
        $data['role'] = 'guest';

        $user = User::create($data);
        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json(['user' => $user, 'token' => $token], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => __('msg.invalid_credentials')]);
        }

        return response()->json([
            'user'  => $user,
            'token' => $user->createToken('mobile')->plainTextToken,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => __('msg.logged_out')]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'user'           => $user,
            'active_booking' => $user->activeBooking()?->load('room.roomType'),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name'      => ['sometimes', 'string', 'max:100'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'allergies' => ['nullable', 'string', 'max:255'],
        ]);
        $request->user()->update($data);
        return response()->json(['user' => $request->user()->fresh()]);
    }
}
