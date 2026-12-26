@extends('layouts.app')
@section('title', 'Masa Tayang Berakhir — CHARA')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6 text-center">
    <div class="max-w-md bg-white border border-stone-200 p-10">
        <p class="font-serif text-2xl tracking-widest mb-4">CHARA</p>
        <h1 class="font-serif text-xl text-stone-900 mb-2">Masa Tayang Undangan Telah Berakhir</h1>
        <p class="text-sm text-stone-500 leading-relaxed mb-6">
            Undangan pernikahan <strong>{{ $invitation->panggilan_pria }} & {{ $invitation->panggilan_wanita }}</strong> telah melewati batas masa aktif tayang 4 bulan.
        </p>
        <a href="{{ route('home') }}" class="inline-block bg-stone-900 text-white px-6 py-2.5 text-xs uppercase tracking-widest">
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection