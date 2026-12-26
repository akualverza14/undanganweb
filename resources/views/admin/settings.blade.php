@extends('layouts.dashboard')

@section('title', 'Pengaturan WhatsApp')
@section('header', 'Pengaturan Nomor WhatsApp Admin')

@section('content')
    <div class="max-w-lg bg-ivory border border-hairline p-6 sm:p-8">
        <p class="text-xs text-taupe mb-6">
            Nomor ini digunakan di seluruh tombol <strong>Request Kuota via WhatsApp</strong> pada dashboard customer maupun halaman katalog depan.
        </p>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1.5">Nomor WhatsApp Admin (Contoh: 6281234567890)</label>
                <input type="text" name="admin_whatsapp" value="{{ old('admin_whatsapp', $adminWa) }}" required
                       class="w-full px-4 py-2.5 bg-alabaster/60 border border-hairline text-sm">
            </div>
            <button type="submit" class="px-6 py-3 bg-obsidian text-ivory text-[10px] uppercase tracking-[0.22em] hover:bg-terracotta transition-colors">
                Simpan Nomor WhatsApp
            </button>
        </form>
    </div>
@endsection