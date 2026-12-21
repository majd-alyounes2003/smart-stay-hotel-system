<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// تسجيل الدخول والخروج وإنشاء حساب للموقع
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'الإيميل أو كلمة السر غلط.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->homeFor(Auth::user()));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'password'  => ['required', 'min:8', 'confirmed'],
            'allergies' => ['nullable', 'string', 'max:255'],
        ]);

        $data['role'] = 'guest'; // التسجيل من الموقع دايماً نزيل
        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'أهلاً فيك! انعمل حسابك بنجاح.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // كل دور إلو صفحة رئيسية
    private function homeFor(User $user): string
    {
        return match ($user->role) {
            'admin', 'receptionist' => route('admin.dashboard'),
            'chef'                  => route('kitchen.index'),
            default                 => route('home'),
        };
    }
}
