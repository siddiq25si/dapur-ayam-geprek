<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login', ['isAdminLogin' => false]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::guard('pelanggan')->attempt($validated + ['role' => 'pelanggan'])) {
            return back()->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ])->withInput();
        }

        $request->session()->regenerate();

        $pelanggan = Auth::guard('pelanggan')->user();

        return redirect()->route('home')
            ->with('success', 'Login berhasil! Selamat datang, '.$pelanggan->nama.'.');
    }

    public function showAdminLogin(): View
    {
        return view('auth.login', ['isAdminLogin' => true]);
    }

    public function loginAdmin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::guard('admin')->attempt($validated + ['role' => 'admin'])) {
            return back()->withErrors([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ])->withInput();
        }

        $request->session()->regenerate();

        $admin = Auth::guard('admin')->user();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Selamat datang kembali, '.$admin->nama.'!');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pelanggan',
        ]);

        Pelanggan::create([
            'id_user' => $user->id_user,
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
        ]);

        Auth::guard('pelanggan')->login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Pendaftaran berhasil! Akun pelanggan Anda siap digunakan.');
    }

    public function logoutPelanggan(Request $request): RedirectResponse
    {
        Auth::guard('pelanggan')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun pelanggan.');
    }

    public function logoutAdmin(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari panel admin.');
    }
}
