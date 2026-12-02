<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman register.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Buat user baru. Password otomatis di-encrypt (cast 'hashed').
     * role default 'user', is_active default true, dan TIDAK bisa di-set dari request.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'username' => $request->input('username'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'class_unit' => $request->input('class_unit'),
            'nis' => $request->filled('nis') ? $request->input('nis') : null,
            'password' => $request->input('password'),
            'user_type' => $request->input('user_type', 'siswa'),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
