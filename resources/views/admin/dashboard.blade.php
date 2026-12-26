@extends('layouts.dashboard')
@section('title', 'Admin Dashboard — CHARA')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white border border-stone-200 p-6">
        <p class="text-xs uppercase tracking-widest text-stone-400">Total Customer</p>
        <p class="font-serif text-4xl mt-2">{{ $stats['total_customers'] }}</p>
    </div>
    <div class="bg-white border border-stone-200 p-6">
        <p class="text-xs uppercase tracking-widest text-stone-400">Total Undangan Aktif</p>
        <p class="font-serif text-4xl mt-2">{{ $stats['total_invitations'] }}</p>
    </div>
    <div class="bg-white border border-stone-200 p-6">
        <p class="text-xs uppercase tracking-widest text-stone-400">Template Aktif</p>
        <p class="font-serif text-4xl mt-2">{{ $stats['total_templates'] }}</p>
    </div>
</div>

<div class="bg-white border border-stone-200 p-6">
    <h3 class="font-serif text-xl mb-4">Log Aktivitas Terbaru</h3>
    <div class="divide-y divide-stone-100 text-sm">
        @foreach($recentLogs as $log)
            <div class="py-3 flex justify-between gap-4">
                <div>
                    <span class="font-semibold text-xs uppercase bg-stone-100 px-2 py-0.5 mr-2">{{ $log->aksi }}</span>
                    <span>{{ $log->deskripsi }}</span>
                </div>
                <span class="text-xs text-stone-400 whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</span>
            </div>
        @endforeach
    </div>
</div>
@endsection