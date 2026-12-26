<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan form login
    public function login()
    {
        return view('auth.formlogin');
    }

    // Memproses login
    public function dologin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // attempt: mencari akun, memeriksa sandi, sekaligus membuat sesi login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();          // cegah session fixation

            return redirect()->intended('/foods')
                             ->with('success', 'Selamat datang, ' . Auth::user()->name);
        }

        // Pesan sengaja umum, supaya email terdaftar tidak bisa ditebak
        return redirect()->back()->with('error_message', 'Email atau password salah!');
    }

    // Keluar
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}