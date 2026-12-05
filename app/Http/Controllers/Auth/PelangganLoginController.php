<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PelangganLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PelangganLoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.pelanggan.login');
    }

    public function login(PelangganLoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        // 1. Cek login sebagai Admin / Superadmin terlebih dahulu
        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $admin = Auth::guard('admin')->user();

            if (! $admin->is_active) {
                Auth::guard('admin')->logout();

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akun admin Anda telah dinonaktifkan. Hubungi superadmin.']);
            }

            $request->session()->regenerate();

            $intended = session()->pull('url.intended');
            $target   = ($intended && str_contains($intended, '/admin'))
                ? $intended
                : route('admin.dashboard');

            return redirect($target)
                ->with('success', 'Selamat datang, ' . $admin->name . '!');
        }

        // 2. Jika bukan admin, cek login sebagai Pelanggan
        if (Auth::guard('pelanggan')->attempt($credentials, $remember)) {
            $pelanggan = Auth::guard('pelanggan')->user();

            if (! $pelanggan->is_active) {
                Auth::guard('pelanggan')->logout();

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi kami untuk informasi lebih lanjut.']);
            }

            $request->session()->regenerate();

            $intended = session()->pull('url.intended');
            $target   = ($intended && ! str_contains($intended, '/admin'))
                ? $intended
                : route('pelanggan.dashboard');

            return redirect($target)
                ->with('success', 'Selamat datang kembali, ' . $pelanggan->name . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password tidak sesuai.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('pelanggan')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('pelanggan.login')
            ->with('success', 'Anda berhasil keluar. Sampai jumpa!');
    }
}
