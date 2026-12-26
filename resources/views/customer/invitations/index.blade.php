@extends('layouts.dashboard')

@section('title', 'Undangan Saya')
@section('header', 'Daftar Undangan Saya')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <p class="text-xs text-taupe">Setiap undangan memiliki masa aktif selama <strong>4 bulan</strong> sejak dibuat.</p>
        @if(auth()->user()->kuota > 0)
            <a href="{{ route('customer.invitations.create') }}" class="px-5 py-2.5 bg-obsidian text-ivory text-[10px] uppercase tracking-[0.2em] hover:bg-terracotta">
                + Buat Undangan Baru
            </a>
        @endif
    </div>

    @if($invitations->isEmpty())
        <div class="bg-ivory border border-hairline p-10 text-center">
            <p class="font-serif text-2xl mb-2">Belum Ada Undangan</p>
            <p class="text-xs text-taupe mb-6">Anda belum membuat undangan digital. Gunakan 1 kuota untuk mulai membuat.</p>
            @if(auth()->user()->kuota > 0)
                <a href="{{ route('customer.invitations.create') }}" class="inline-block px-6 py-3 bg-obsidian text-ivory text-[10px] uppercase tracking-[0.2em]">
                    Buat Undangan Sekarang
                </a>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($invitations as$inv)
                <div class="bg-ivory border border-hairline p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-[10px] uppercase tracking-[0.2em] text-terracotta">{{ $inv->template->nama ?? 'Template' }}</span>
                            <span class="px-2.5 py-0.5 text-[10px] uppercase {{ $inv->isExpired() ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ $inv->isExpired() ? 'Kadaluarsa' : 'Aktif' }}
                            </span>
                        </div>
                        <h3 class="font-serif text-2xl mb-1">{{ $inv->judul_undangan }}</h3>
                        <p class="text-xs text-taupe mb-4">{{ $inv->nama_pria }} & {{$inv->nama_wanita }}</p>
                        <p class="text-[11px] text-obsidian/70">
                            Link Undangan: <a href="{{ route('public.invitation', $inv->slug) }}" target="_blank" class="underline text-terracotta">/u/{{ $inv->slug }}</a>
                        </p>
                        <p class="text-[11px] text-taupe mt-1">
                            Aktif sampai: <strong>{{ $inv->expired_at ? $inv->expired_at->format('d M Y') : '-' }}</strong>
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-2 mt-6 pt-4 border-t border-hairline">
                        <a href="{{ route('customer.invitations.edit', $inv) }}" class="py-2.5 bg-obsidian text-ivory text-center text-[10px] uppercase tracking-[0.18em] hover:bg-terracotta">
                            Edit Konten
                        </a>
                        <a href="{{ route('customer.recap.index', $inv->id) }}" class="py-2.5 border border-obsidian text-center text-[10px] uppercase tracking-[0.18em] hover:bg-obsidian hover:text-ivory">
                            Rekap RSVP
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection