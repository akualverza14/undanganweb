@extends('layouts.dashboard')

@section('title', 'Semua Undangan')
@section('header', 'Monitoring Semua Undangan')

@section('content')
    <div class="bg-ivory border border-hairline overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-alabaster border-b border-hairline text-[10px] uppercase tracking-[0.18em] text-taupe">
                <tr>
                    <th class="p-4">Judul / Mempelai</th>
                    <th class="p-4">Pemilik (Customer)</th>
                    <th class="p-4">Template</th>
                    <th class="p-4">Masa Aktif s/d</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse($invitations as $inv)
                    <tr>
                        <td class="p-4 font-medium">{{ $inv->judul_undangan }}</td>
                        <td class="p-4">{{ $inv->user->name ?? '-' }}</td>
                        <td class="p-4">{{ $inv->template->nama ?? '-' }}</td>
                        <td class="p-4">{{ $inv->expired_at ? \Carbon\Carbon::parse($inv->expired_at)->format('d M Y') : '-' }}</td>
                        <td class="p-4 uppercase text-[10px] font-medium">{{ $inv->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-taupe">Belum ada undangan yang dibuat customer.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $invitations->links() }}</div>
@endsection