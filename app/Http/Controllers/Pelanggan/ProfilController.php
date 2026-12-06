<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelanggan\UpdatePasswordRequest;
use App\Http\Requests\Pelanggan\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function show(): View
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        return view('pelanggan.profil.show', compact('pelanggan'));
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        $validated = $request->validated();

        $pelanggan->update([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'phone'     => $validated['phone'] ?? null,
            'address'   => $validated['address'] ?? null,
            'band_name' => $validated['band_name'] ?? null,
        ]);

        return redirect()
            ->route('pelanggan.profil.show')
            ->with('success', 'Data pribadi dan profil band berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $pelanggan->update([
            'password' => $request->validated('password'),
        ]);

        return redirect()
            ->route('pelanggan.profil.show')
            ->with('success_password', 'Kata sandi Anda berhasil diubah.');
    }
}
