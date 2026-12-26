@extends('layouts.dashboard')
@section('title', 'Pengaturan WhatsApp — CHARA')
@section('content')
<div class="max-w-lg bg-white border border-stone-200 p-6">
    <h2 class="font-serif text-2xl mb-4">Pengaturan Nomor WhatsApp Admin</h2>
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs uppercase text-stone-500 mb-1">Nomor WhatsApp Admin (Awali 62)</label>
            <input type="text" name="admin_whatsapp" value="{{ $adminWa }}" required class="w-full border border-stone-300 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="bg-stone-900 text-white px-6 py-2.5 text-xs uppercase tracking-widest">Simpan Pengaturan</button>
    </form>
</div>
@endsection