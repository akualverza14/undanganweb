@extends('layouts.dashboard')

@section('title', 'Log Aktivitas')
@section('header', 'Log Aktivitas Sistem')

@section('content')
    <div class="bg-ivory border border-hairline overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-alabaster border-b border-hairline text-[10px] uppercase tracking-[0.18em] text-taupe">
                <tr>
                    <th class="p-4">Waktu</th>
                    <th class="p-4">User</th>
                    <th class="p-4">Aksi</th>
                    <th class="p-4">Deskripsi</th>
                    <th class="p-4">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @foreach($logs as $log)
                    <tr>
                        <td class="p-4 whitespace-nowrap">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td class="p-4">{{ $log->user->name ?? 'Tamu / Sistem' }}</td>
                        <td class="p-4 font-medium">{{ $log->aksi }}</td>
                        <td class="p-4 text-obsidian/70">{{ $log->deskripsi }}</td>
                        <td class="p-4 text-taupe">{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
@endsection