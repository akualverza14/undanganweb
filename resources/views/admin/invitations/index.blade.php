@extends('layouts.dashboard')
@section('title', 'ACC Pembayaran — CHARA')
@section('content')
<div class="bg-white border border-stone-200 p-6">
    <h2 class="font-serif text-2xl mb-6">ACC Pembayaran & Monitoring Undangan</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full text-left text-sm">
        <thead class="border-b text-xs uppercase text-stone-500">
            <tr>
                <th class="py-3">Mempelai & Slug</th>
                <th class="py-3">Pemilik</th>
                <th class="py-3">Bukti Bayar</th>
                <th class="py-3">Berakhir</th>
                <th class="py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($invitations as $inv)
            @php
                $latestOrder = $inv->orders->first();
                $proofUrl = !empty($latestOrder?->payment_proof) ? asset('storage/' . $latestOrder->payment_proof) : null;
            @endphp
            <tr>
                <td class="py-3">
                    <strong>{{ $inv->panggilan_pria }} & {{ $inv->panggilan_wanita }}</strong>
                    <div class="text-xs text-stone-400">/{{ $inv->slug }}</div>
                    <div class="text-[11px] mt-0.5">
                        @if($inv->is_active)
                            <span class="text-emerald-700 font-semibold">Aktif</span>
                        @else
                            <span class="text-amber-700 font-semibold">Menunggu ACC</span>
                        @endif
                    </div>
                </td>
                <td class="py-3 text-stone-500">{{ $inv->user->name }}</td>
                <td class="py-3">
                    @if($proofUrl)
                        <button type="button"
                                onclick="openProofModal('{{ $proofUrl }}')"
                                class="inline-flex items-center gap-2 text-xs text-blue-700 underline hover:text-blue-900">
                            <img src="{{ $proofUrl }}" alt="Bukti" class="w-10 h-10 object-cover rounded border">
                            <span>Lihat Bukti</span>
                        </button>
                        @if($latestOrder->amount)
                            <div class="text-[11px] text-stone-500">Rp {{ number_format($latestOrder->amount, 0, ',', '.') }}</div>
                        @endif
                    @else
                        <span class="text-xs text-stone-400">Belum upload</span>
                    @endif
                </td>
                <td class="py-3 {{ $inv->isExpired() ? 'text-red-600 font-semibold' : '' }}">
                    {{ $inv->tayang_berakhir ? $inv->tayang_berakhir->format('d M Y') : '-' }}
                </td>
                <td class="py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ url('/' . $inv->slug) }}" target="_blank" class="underline text-xs">Buka</a>

                    @if(!$inv->is_active)
                        <form action="{{ route('admin.invitations.approve', $inv->id) }}" method="POST" class="inline">
                            @csrf
                            <button class="bg-blue-700 text-white px-2.5 py-1 text-xs rounded">Approve</button>
                        </form>
                    @endif

                    <form action="{{ route('admin.invitations.extend', $inv->id) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button class="bg-emerald-700 text-white px-2.5 py-1 text-xs rounded">+4 Bulan</button>
                    </form>

                    <form action="{{ route('admin.invitations.destroy', $inv->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus undangan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 underline text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div id="proofModal"
     onclick="closeProofModal()"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 cursor-pointer">
    <img id="proofModalImg"
         src=""
         alt="Bukti Pembayaran"
         class="max-h-[92vh] max-w-[92vw] object-contain">
</div>

<script>
    function openProofModal(url) {
        const modal = document.getElementById('proofModal');
        const img = document.getElementById('proofModalImg');
        if (!modal || !img) return;
        img.src = url;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeProofModal() {
        const modal = document.getElementById('proofModal');
        const img = document.getElementById('proofModalImg');
        if (!modal || !img) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        img.src = '';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeProofModal();
        }
    });
</script>
@endsection