<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        // cek user exist
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        // validasi adanya input email dan pass
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required',]
        ]);

        // cocok, generate sesi
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            Log::info('User berhasil login! Email: ' . $request->email);

            return redirect()->intended('dashboard');
        }

        // handle error login
        return back()->withErrors([
            'email' => 'Email atau Password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info('User berhasil logout!');

        return redirect()->route('home');
    }
}
