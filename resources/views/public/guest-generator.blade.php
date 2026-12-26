@extends('layouts.app')
@section('title', "Input Tamu — {$invitation->panggilan_pria} & {$invitation->panggilan_wanita}")

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12 space-y-8">
    <div class="bg-white border border-stone-200 p-6">
        <p class="text-xs uppercase tracking-widest text-stone-400">Generator Link Tamu Undangan</p>
        <h1 class="font-serif text-2xl mt-1">{{ $invitation->panggilan_pria }} & {{ $invitation->panggilan_wanita }}</h1>

        <form action="{{ route('guest.generator.store', [$invitation->slug, $token]) }}" method="POST" class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <input type="text" name="nama" placeholder="Nama Tamu *" required class="border border-stone-300 px-3 py-2 text-sm">
            <input type="text" name="no_hp" placeholder="No. WA (628xxx)" class="border border-stone-300 px-3 py-2 text-sm">
            <button type="submit" class="bg-stone-900 text-white py-2 text-xs uppercase tracking-widest">Buat Link Tamu</button>
        </form>
    </div>

    <div class="bg-white border border-stone-200 p-6 space-y-3">
        <h2 class="font-serif text-lg">Daftar Link Tamu ({{ $guests->count() }})</h2>
        @foreach($guests as $g)
            @php
                $link = url("/{$invitation->slug}?to={$g->kode_unik}");
                $msg = urlencode("Kepada Yth. {$g->nama},\n\nKami mengundang Anda ke pernikahan {$invitation->panggilan_pria} & {$invitation->panggilan_wanita}.\nLink undangan:\n{$link}");
            @endphp
            <div class="flex flex-wrap justify-between items-center py-2.5 border-b border-stone-100 text-sm gap-2">
                <span class="font-medium">{{ $g->nama }}</span>
                <div class="space-x-2">
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $link }}'); Swal.fire('Tersalin!','Link tamu disalin','success')" class="underline text-xs">Salin Link</button>
                    <a href="https://wa.me/{{ $g->no_hp }}?text={{ $msg }}" target="_blank" class="bg-emerald-700 text-white px-2.5 py-1 text-xs">Kirim WA</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection