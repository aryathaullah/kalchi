<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Hanya akun dengan role admin yang boleh login
        $credentials['role'] = 'admin';

        // 3. Cek email, password, dan role ke database
        if (Auth::attempt($credentials)) {
            // Ganti session ID setelah login (keamanan)
            $request->session()->regenerate();

            return redirect()->intended('/admin/products');
        }

        // 4. Gagal login: kembali ke form + pesan error, email tetap terisi
        return back()->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
