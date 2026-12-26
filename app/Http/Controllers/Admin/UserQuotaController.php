<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\QuotaHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserQuotaController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')->latest()->get();
        return view('admin.users.index', compact('customers'));
    }

    public function updateQuota(Request $request, User $user)
    {
        $request->validate([
            'jenis' => ['required', 'in:tambah,kurang'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->jenis === 'kurang' && $user->kuota < $request->jumlah) {
            return back()->with('error', 'Saldo kuota customer tidak mencukupi untuk dikurangi.');
        }

        DB::transaction(function () use ($request, $user) {
            if ($request->jenis === 'tambah') {
                $user->increment('kuota', $request->jumlah);
            } else {
                $user->decrement('kuota', $request->jumlah);
            }

            // FR-QUO-06: Catat riwayat perubahan kuota
            QuotaHistory::create([
                'user_id' => $user->id,
                'admin_id' => Auth::id(),
                'jumlah' => $request->jumlah,
                'jenis' => $request->jenis,
                'keterangan' => $request->keterangan ?? 'Penyesuaian kuota oleh admin',
            ]);

            // FR-LOG-01: Catat log aktivitas
            ActivityLog::record(
                'UPDATE_QUOTA',
                "Admin " . Auth::user()->name . " melakukan {$request->jenis} {$request->jumlah} kuota untuk {$user->name}"
            );
        });

        return back()->with('success', "Kuota {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id() || ($user->role ?? '') === 'admin') {
            return back()->with('error', 'Akun admin tidak dapat dihapus.');
        }

        DB::transaction(function () use ($user) {
            $deletedName = $user->name;
            $deletedEmail = $user->email;

            QuotaHistory::where('user_id', $user->id)->delete();

            if (method_exists($user, 'invitations')) {
                $user->invitations()->delete();
            }

            $user->delete();

            ActivityLog::record(
                'DELETE_USER',
                "Admin " . Auth::user()->name . " menghapus akun customer {$deletedName} ({$deletedEmail})"
            );
        });

        return back()->with('success', 'Akun customer berhasil dihapus.');
    }
}