<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\TopUp;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TopUpController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $topUps = TopUp::where('user_id', $user->id)
            ->latest()
            ->get();

        return view('customer.topup.index', compact('user', 'topUps'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'min:10000'],
            'metode_pembayaran' => ['required', 'string', 'max:100'],
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'catatan_customer' => ['nullable', 'string', 'max:500'],
        ], [
            'nominal.min' => 'Minimal nominal top-up adalah Rp 10.000.',
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa gambar (JPG, PNG, WEBP).',
            'bukti_pembayaran.max' => 'Ukuran file bukti pembayaran maksimal 2 MB.',
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti-topup', 'public');

        TopUp::create([
            'user_id' => auth()->id(),
            'kode_transaksi' => 'TOP-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
            'nominal' => $validated['nominal'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'bukti_pembayaran' => $path,
            'status' => 'pending',
            'catatan_customer' => $validated['catatan_customer'] ?? null,
        ]);

        return redirect()
            ->route('customer.topup.index')
            ->with('success', 'Pengajuan top-up berhasil dikirim. Mohon tunggu konfirmasi Admin.');
    }
}