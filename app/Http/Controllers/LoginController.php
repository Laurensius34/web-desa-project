<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        return view('login.index', [
            'title' => 'Login',
            'active' => 'login',
    ]);
    }

    public function authenticate(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required']
    ]);

    if (Auth::attempt($credentials)) {
        // Cek apakah dia admin
        if (Auth::user()->is_admin) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // Jika login berhasil tapi BUKAN admin, langsung tendang keluar
        Auth::logout();
        return back()->with('loginError', 'Hanya Admin yang boleh masuk!');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->withInput();
}

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
