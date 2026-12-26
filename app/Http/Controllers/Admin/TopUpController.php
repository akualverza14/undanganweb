<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BalanceHistory;
use App\Models\TopUp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TopUpController extends Controller
{
    public function index()
    {
        $topUps = TopUp::with(['user', 'verifier'])
            ->latest()
            ->get();

        return view('admin.topup.index', compact('topUps'));
    }

    public function approve(Request $request, TopUp $topUp)
    {
        if ($topUp->status !== 'pending') {
            return back()->with('error', 'Pengajuan top-up ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'nominal_disetujui' => ['required', 'numeric', 'min:1000'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($topUp, $validated) {
            $lockedTopUp = TopUp::where('id', $topUp->id)->lockForUpdate()->firstOrFail();

            if ($lockedTopUp->status !== 'pending') {
                return;
            }

            $user = User::where('id', $lockedTopUp->user_id)->lockForUpdate()->firstOrFail();
            $nominalMasuk = (float) $validated['nominal_disetujui'];
            $saldoSebelum = (float) $user->saldo;
            $saldoSesudah = $saldoSebelum + $nominalMasuk;

            $user->update([
                'saldo' => $saldoSesudah,
            ]);

            $lockedTopUp->update([
                'nominal_disetujui' => $nominalMasuk,
                'status' => 'approved',
                'catatan_admin' => $validated['catatan_admin'] ?? null,
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            BalanceHistory::create([
                'user_id' => $user->id,
                'tipe' => 'masuk',
                'nominal' => $nominalMasuk,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'keterangan' => 'Top-Up Saldo (' . $lockedTopUp->kode_transaksi . ')',
                'referensi_type' => TopUp::class,
                'referensi_id' => $lockedTopUp->id,
            ]);
        });

        return back()->with('success', 'Top-up berhasil dikonfirmasi dan saldo customer telah ditambahkan.');
    }

    public function reject(Request $request, TopUp $topUp)
    {
        if ($topUp->status !== 'pending') {
            return back()->with('error', 'Pengajuan top-up ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:500'],
        ], [
            'catatan_admin.required' => 'Harap isi alasan penolakan.',
        ]);

        $topUp->update([
            'status' => 'rejected',
            'catatan_admin' => $validated['catatan_admin'],
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan top-up telah ditolak.');
    }
}