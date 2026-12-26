<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\QuotaHistory;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $invitations = Invitation::where('user_id', $user->id)->latest()->get();
        $quotaHistories = QuotaHistory::where('user_id', $user->id)->latest()->get();
        $adminWa = Setting::where('key', 'admin_whatsapp')->value('value') ?? '6281234567890';

        // Format pesan WhatsApp otomatis berisi Nama & Email customer sesuai BRD (FR-QUO-05)
        $waText = "Halo Admin CHARA, saya ingin request penambahan kuota undangan.\n\nNama: {$user->name}\nEmail: {$user->email}";
        $waUrl = "https://wa.me/{$adminWa}?text=" . urlencode($waText);

        return view('customer.dashboard', compact('user', 'invitations', 'quotaHistories', 'waUrl'));
    }

    public function profile()
    {
        return view('customer.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'no_whatsapp' => ['required', 'string', 'max:25', 'unique:users,no_whatsapp,' . $user->id],
        ]);

        $wa = preg_replace('/[^0-9]/', '', $validated['no_whatsapp']);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_whatsapp' => $wa,
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'aksi' => 'Update Profil',
            'deskripsi' => 'Customer memperbarui data profil.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'aksi' => 'Ganti Password',
            'deskripsi' => 'Customer mengganti password akun.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}