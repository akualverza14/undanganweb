@extends('layouts.dashboard')
@section('title', 'Log Aktivitas — CHARA')
@section('content')
<div class="bg-white border border-stone-200 p-6">
    <h2 class="font-serif text-2xl mb-4">Log Aktivitas Sistem</h2>
    <div class="divide-y text-sm">
        @foreach($logs as $log)
            <div class="py-3 flex justify-between">
                <div><span class="text-xs font-bold bg-stone-100 px-2 py-0.5 mr-2">{{ $log->aksi }}</span>{{ $log->deskripsi }}</div>
                <span class="text-xs text-stone-400">{{ $log->created_at->format('d M Y H:i') }}</span>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection