<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->status) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin.']);
            }

            $request->session()->regenerate();

            ActivityLog::create([
                'user_id' => $user->id,
                'aksi' => 'Login',
                'deskripsi' => 'User ' . $user->email . ' berhasil login.',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $user->isAdmin()
                ? redirect()->intended(route('admin.dashboard'))
                : redirect()->intended(route('customer.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_whatsapp' => ['required', 'string', 'max:25', 'unique:users,no_whatsapp'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
            'no_whatsapp.unique' => 'Nomor WhatsApp ini sudah digunakan akun lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $wa = preg_replace('/[^0-9]/', '', $validated['no_whatsapp']);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_whatsapp' => $wa,
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'kuota' => 0,
            'status' => true,
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'aksi' => 'Registrasi',
            'deskripsi' => 'Customer baru mendaftar: ' . $user->email . ' (kuota awal 0).',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Auth::login($user);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Registrasi berhasil! Saldo kuota Anda saat ini adalah 0.');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'aksi' => 'Logout',
                'deskripsi' => 'User logout dari sistem.',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}