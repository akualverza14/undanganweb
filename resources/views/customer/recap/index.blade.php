@extends('layouts.dashboard')
@section('title', 'Rekap RSVP & Ucapan — CHARA')

@section('content')
@php
    $summary = $summary ?? ['hadir' => 0, 'tidak_hadir' => 0, 'ragu' => 0];
    $rsvps = $rsvps ?? collect();
    $wishes = $wishes ?? collect();
@endphp
<div class="space-y-8">
    <div class="flex flex-wrap justify-between items-center gap-4 no-print">
        <h2 class="font-serif text-2xl">Rekap Kehadiran & Ucapan</h2>
        <div class="flex gap-3">
            <a href="{{ route('customer.recap.csv', $invitation->id) }}" class="bg-emerald-700 text-white px-4 py-2 text-xs uppercase tracking-widest">Ekspor Excel (CSV)</a>
            <button type="button" onclick="window.print()" class="bg-stone-900 text-white px-4 py-2 text-xs uppercase tracking-widest">Cetak / Simpan PDF</button>
        </div>
    </div>

    @if($invitations->count() > 1)
        <div class="flex flex-wrap gap-2 no-print">
            @foreach($invitations as $i)
                <a href="{{ route('customer.recap.index', $i->id) }}" class="px-3 py-2 text-xs border {{ $i->id === $invitation->id ? 'bg-stone-900 text-white border-stone-900' : 'bg-white border-stone-300' }}">{{ $i->judul_undangan }}</a>
            @endforeach
        </div>
    @endif
    <p class="text-sm text-stone-500">{{ $invitation->judul_undangan }} · data masuk otomatis saat tamu mengisi form di undangan.</p>

    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white border border-stone-200 p-5">
            <p class="text-xs uppercase text-stone-400">Total Hadir</p>
            <p class="font-serif text-3xl text-emerald-700 mt-1">{{ $summary['hadir'] ?? 0 }} Orang</p>
        </div>
        <div class="bg-white border border-stone-200 p-5">
            <p class="text-xs uppercase text-stone-400">Tidak Hadir</p>
            <p class="font-serif text-3xl text-red-600 mt-1">{{ $summary['tidak_hadir'] ?? 0 }}</p>
        </div>
        <div class="bg-white border border-stone-200 p-5">
            <p class="text-xs uppercase text-stone-400">Ragu-ragu</p>
            <p class="font-serif text-3xl text-amber-600 mt-1">{{ $summary['ragu'] ?? 0 }}</p>
        </div>
    </div>

    <div class="bg-white border border-stone-200 p-6">
        <h3 class="font-serif text-xl mb-4">Daftar Konfirmasi RSVP ({{ $rsvps->count() }})</h3>
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr><th class="py-2">Nama Tamu</th><th class="py-2">Status</th><th class="py-2">Jumlah</th><th class="py-2">Waktu</th></tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @if($rsvps->isEmpty())
                <tr><td colspan="4" class="py-4 text-stone-500">Belum ada konfirmasi dari tamu.</td></tr>
                @endif
                @foreach($rsvps as $r)
                <tr>
                    <td class="py-2.5 font-medium">{{ $r->nama_tamu ?? $r->nama ?? '-' }}</td>
                    <td class="py-2.5 uppercase text-xs">{{ str_replace('_', ' ', $r->status_kehadiran ?? $r->kehadiran ?? '-') }}</td>
                    <td class="py-2.5">{{ $r->jumlah_orang ?? $r->jumlah_tamu ?? 1 }} org</td>
                    <td class="py-2.5 text-xs text-stone-400">{{ optional($r->created_at)->format('d M Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white border border-stone-200 p-6 no-print">
        <h3 class="font-serif text-xl mb-4">Moderasi Buku Ucapan ({{ $wishes->count() }})</h3>
        <div class="divide-y divide-stone-100">
            @if($wishes->isEmpty())
                <p class="py-3 text-sm text-stone-500">Belum ada ucapan.</p>
            @endif
            @foreach($wishes as $w)
            <div class="py-3 flex justify-between items-start gap-4">
                <div>
                    <p class="font-semibold text-sm">{{ $w->nama ?? $w->nama_pengirim ?? '-' }}</p>
                    <p class="text-sm text-stone-600">{{ $w->pesan ?? $w->ucapan ?? '-' }}</p>
                </div>
                <form action="{{ route('customer.wishes.toggle', $w->id) }}" method="POST">
                    @csrf
                    <button class="text-xs border px-3 py-1 {{ ($w->is_visible ?? true) ? 'border-stone-300' : 'bg-red-50 border-red-300 text-red-600' }}">
                        {{ ($w->is_visible ?? true) ? 'Tampil (Sembunyikan)' : 'Disembunyikan (Tampilkan)' }}
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection