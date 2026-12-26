@extends('layouts.dashboard')
@section('title', 'Dashboard — ENAI Invitation')

@section('content')
@php
    $user = auth()->user();
    $invitationList = $invitations ?? collect();
@endphp

<div class="space-y-6">
    <div class="bg-white border border-[#E5E0D8] rounded-2xl p-5 sm:p-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl sm:text-4xl text-[#161614]">
                Selamat datang, {{ $user->name ?? 'Customer' }}
            </h1>
            <p class="text-sm text-[#7C756C] mt-1">
                Buat draft undangan, lakukan pembayaran QRIS, lalu konfirmasi ke admin untuk aktivasi 4 bulan.
            </p>
        </div>

        <a
            href="{{ \Illuminate\Support\Facades\Route::has('customer.invitations.create') ? route('customer.invitations.create') : url('/customer/invitations/create') }}"
            class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#161614] text-[#FAF8F5] text-xs uppercase tracking-widest font-medium hover:opacity-90 transition shrink-0"
        >
            + Buat Undangan Baru
        </a>
    </div>

    <div class="bg-white border border-[#E5E0D8] rounded-2xl p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="font-serif text-2xl text-[#161614]">Undangan Saya</h2>
        </div>

        {{-- Android / Mobile --}}
        <div class="space-y-3 md:hidden">
            @forelse($invitationList as $inv)
                @php
                    $showUrl = \Illuminate\Support\Facades\Route::has('invitations.show') ? route('invitations.show', $inv->slug) : url('/u/' . $inv->slug);
                    $editUrl = \Illuminate\Support\Facades\Route::has('customer.invitations.edit') ? route('customer.invitations.edit', $inv->id) : url('/customer/invitations/' . $inv->id . '/edit');
                    $guestsUrl = \Illuminate\Support\Facades\Route::has('customer.guests.index') ? route('customer.guests.index', $inv->id) : url('/customer/invitations/' . $inv->id . '/guests');
                    $recapUrl = \Illuminate\Support\Facades\Route::has('customer.recap.index') ? route('customer.recap.index', $inv->id) : url('/customer/invitations/' . $inv->id . '/recap');
                    $checkoutUrl = \Illuminate\Support\Facades\Route::has('customer.invitations.checkout') ? route('customer.invitations.checkout', $inv->id) : url('/customer/invitations/' . $inv->id . '/checkout');
                    $latestOrder = $inv->orders->first();
                    $hasProof = !empty($latestOrder?->payment_proof);
                    if ($inv->is_active) {
                        $statusLabel = 'Aktif';
                        $statusClass = 'bg-emerald-100 text-emerald-900';
                    } elseif ($hasProof) {
                        $statusLabel = 'Menunggu ACC Admin';
                        $statusClass = 'bg-blue-100 text-blue-900';
                    } else {
                        $statusLabel = 'Draft / Belum Bayar';
                        $statusClass = 'bg-amber-100 text-amber-900';
                    }
                @endphp
                <div class="border border-[#E5E0D8] rounded-xl p-4 bg-[#FAF8F5]/60 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-semibold text-sm text-[#161614]">
                                {{ $inv->judul ?? trim(($inv->panggilan_pria ?? '') . ' & ' . ($inv->panggilan_wanita ?? '')) }}
                            </p>
                            <p class="text-xs text-[#7C756C] break-all mt-0.5">/{{ $inv->slug }}</p>
                        </div>
                        <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium {{ $statusClass }} whitespace-nowrap">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <p class="text-xs text-[#7C756C]">
                        Template: <span class="text-[#161614]">{{ optional($inv->template)->nama ?? '-' }}</span>
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-[#E5E0D8]/70 text-xs">
                        <a href="{{ $showUrl }}" target="_blank" class="underline text-[#161614]">Lihat</a>
                        <a href="{{ $editUrl }}" class="underline text-[#161614]">Edit</a>
                        <a href="{{ $guestsUrl }}" class="underline text-teal-700 font-medium">Tamu</a>
                        <a href="{{ $recapUrl }}" class="underline text-[#9E5B40] font-medium">Rekap</a>
                        @if(!$inv->is_active)
                            <form action="{{ route('customer.invitations.destroy', $inv->id) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan pesanan undangan /{{ $inv->slug }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="underline text-red-600 font-medium cursor-pointer">Batal</button>
                            </form>
                            <a href="{{ $checkoutUrl }}" class="ml-auto inline-flex items-center px-3.5 py-1.5 rounded-lg bg-[#161614] text-[#FAF8F5] font-medium whitespace-nowrap">
                                Aktifkan Undangan
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-stone-500 py-6 text-center">
                    Belum ada undangan. Klik tombol <strong>+ Buat Undangan Baru</strong> untuk mulai membuat draft.
                </p>
            @endforelse
        </div>

        {{-- Desktop --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#E5E0D8] text-[11px] uppercase tracking-widest text-[#7C756C]">
                        <th class="py-3 pr-4">Mempelai</th>
                        <th class="py-3 px-4">Template</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 pl-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E0D8]/70">
                    @forelse($invitationList as $inv)
                        @php
                            $showUrl = \Illuminate\Support\Facades\Route::has('invitations.show') ? route('invitations.show', $inv->slug) : url('/u/' . $inv->slug);
                            $editUrl = \Illuminate\Support\Facades\Route::has('customer.invitations.edit') ? route('customer.invitations.edit', $inv->id) : url('/customer/invitations/' . $inv->id . '/edit');
                            $guestsUrl = \Illuminate\Support\Facades\Route::has('customer.guests.index') ? route('customer.guests.index', $inv->id) : url('/customer/invitations/' . $inv->id . '/guests');
                            $recapUrl = \Illuminate\Support\Facades\Route::has('customer.recap.index') ? route('customer.recap.index', $inv->id) : url('/customer/invitations/' . $inv->id . '/recap');
                            $checkoutUrl = \Illuminate\Support\Facades\Route::has('customer.invitations.checkout') ? route('customer.invitations.checkout', $inv->id) : url('/customer/invitations/' . $inv->id . '/checkout');
                            $latestOrder = $inv->orders->first();
                            $hasProof = !empty($latestOrder?->payment_proof);
                            if ($inv->is_active) {
                                $statusLabel = 'Aktif';
                                $statusClass = 'bg-emerald-100 text-emerald-900';
                            } elseif ($hasProof) {
                                $statusLabel = 'Menunggu ACC Admin';
                                $statusClass = 'bg-blue-100 text-blue-900';
                            } else {
                                $statusLabel = 'Draft / Belum Bayar';
                                $statusClass = 'bg-amber-100 text-amber-900';
                            }
                        @endphp
                        <tr>
                            <td class="py-3.5 pr-4">
                                <div class="font-semibold text-[#161614]">
                                    {{ $inv->judul ?? trim(($inv->panggilan_pria ?? '') . ' & ' . ($inv->panggilan_wanita ?? '')) }}
                                </div>
                                <div class="text-xs text-[#7C756C]">/{{ $inv->slug }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-[#161614]">{{ optional($inv->template)->nama ?? '-' }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $statusClass }} whitespace-nowrap">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-3.5 pl-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3 text-xs">
                                    <a href="{{ $showUrl }}" target="_blank" class="underline text-[#161614]">Lihat</a>
                                    <a href="{{ $editUrl }}" class="underline text-[#161614]">Edit</a>
                                    <a href="{{ $guestsUrl }}" class="underline text-teal-700 font-medium">Tamu</a>
                                    <a href="{{ $recapUrl }}" class="underline text-[#9E5B40] font-medium">Rekap</a>
                                    @if(!$inv->is_active)
                                        <form action="{{ route('customer.invitations.destroy', $inv->id) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan pesanan undangan /{{ $inv->slug }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="underline text-red-600 font-medium cursor-pointer">Batal</button>
                                        </form>
                                        <a href="{{ $checkoutUrl }}" class="inline-flex items-center px-3.5 py-1.5 rounded-lg bg-[#161614] text-[#FAF8F5] font-medium">
                                            Aktifkan Undangan
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-stone-500">Belum ada undangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection