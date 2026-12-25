<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    // Tampilkan form login penjual
    public function form()
    {
        return view('auth.login');
    }

    // Proses login
    public function masuk(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email',
            Rule::in(['ita@gmail.com', 'admin@gmail.com'])],
            'password' => 'required',
        ]);

        if (Auth::attempt($data, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('penjual.pesanan.index');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    // Logout
    public function keluar(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
