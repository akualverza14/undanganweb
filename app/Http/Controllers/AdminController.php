<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Catalog;
use App\Models\Invitation;
use App\Models\QuotaHistory;
use App\Models\Setting;
use App\Models\Template;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'active_invitations' => Invitation::where('status', 'aktif')->count(),
            'total_invitations' => Invitation::count(),
            'total_templates' => Template::where('is_active', true)->count(),
        ];

        $recentLogs = ActivityLog::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentLogs'));
    }

    // Manajemen User & Kuota
    public function users(Request $request)
    {
        $search = $request->query('search');
        $users = User::where('role', 'customer')
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_whatsapp', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('admin.users', compact('users', 'search'));
    }

    public function updateQuota(Request $request, User $user)
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:tambah,kurang'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['jenis'] === 'kurang' && $user->kuota < $validated['jumlah']) {
            return back()->with('error', 'Saldo kuota customer tidak mencukupi untuk dikurangi sejumlah tersebut.');
        }

        DB::transaction(function () use ($user, $validated, $request) {
            if ($validated['jenis'] === 'tambah') {
                $user->increment('kuota', $validated['jumlah']);
            } else {
                $user->decrement('kuota', $validated['jumlah']);
            }

            QuotaHistory::create([
                'user_id' => $user->id,
                'admin_id' => Auth::id(),
                'jenis' => $validated['jenis'],
                'jumlah' => $validated['jumlah'],
                'keterangan' => $validated['keterangan'] ?? ($validated['jenis'] === 'tambah' ? 'Penambahan kuota oleh Admin' : 'Pengurangan kuota oleh Admin'),
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'aksi' => 'Kelola Kuota',
                'deskripsi' => "Admin {$validated['jenis']} {$validated['jumlah']} kuota untuk {$user->email}.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return back()->with('success', "Kuota {$user->name} berhasil diperbarui.");
    }

    public function toggleUserStatus(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Akun Admin tidak dapat dinonaktifkan.');
        }

        $user->update(['status' => !$user->status]);
        $statusText = $user->status ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::create([
            'user_id' => Auth::id(),
            'aksi' => 'Status User',
            'deskripsi' => "Akun {$user->email} {$statusText} oleh Admin.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', "Akun {$user->name} berhasil {$statusText}.");
    }

    // Manajemen Template & Katalog
    public function templates()
    {
        $templates = Template::latest()->get();
        return view('admin.templates', compact('templates'));
    }

    public function toggleTemplate(Template $template)
    {
        $template->update(['is_active' => !$template->is_active]);
        Catalog::where('template_id', $template->id)->update(['is_active' => $template->is_active]);

        return back()->with('success', "Status template {$template->nama} berhasil diperbarui.");
    }

    // Monitoring Semua Undangan
    public function invitations()
    {
        $invitations = Invitation::with(['user', 'template'])->latest()->paginate(15);
        return view('admin.invitations', compact('invitations'));
    }

    // Log Aktivitas
    public function logs()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(20);
        return view('admin.logs', compact('logs'));
    }

    // Pengaturan WhatsApp Tunggal Admin
    public function settings()
    {
        $adminWa = Setting::where('key', 'admin_whatsapp')->value('value') ?? '6281234567890';
        return view('admin.settings', compact('adminWa'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'admin_whatsapp' => ['required', 'string', 'max:25'],
        ]);

        $wa = preg_replace('/[^0-9]/', '', $validated['admin_whatsapp']);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }

        Setting::updateOrCreate(['key' => 'admin_whatsapp'], ['value' => $wa]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'aksi' => 'Update Pengaturan',
            'deskripsi' => "Nomor WhatsApp Admin diubah menjadi {$wa}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Nomor WhatsApp Admin berhasil diperbarui.');
    }
}