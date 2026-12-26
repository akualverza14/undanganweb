@extends('layouts.dashboard')
@section('title', 'Top-Up Saldo — ENAI Invitation')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="font-serif text-3xl text-stone-900">Top-Up Saldo</h1>
        <p class="text-sm text-stone-500 mt-1">Ajukan top-up saldo dan unggah bukti pembayaran untuk dikonfirmasi Admin.</p>
    </div>

    <div class="bg-white border border-stone-200 px-6 py-4 rounded-xl">
        <p class="text-[11px] uppercase tracking-widest text-stone-400">Saldo Aktif Anda</p>
        <p class="font-serif text-2xl text-stone-900 mt-0.5">
            Rp {{ number_format((float) ($user->saldo ?? 0), 0, ',', '.') }}
        </p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Form Ajukan Top-Up --}}
    <div class="lg:col-span-1 bg-white border border-stone-200 p-6 rounded-xl h-fit">
        <h2 class="font-serif text-xl text-stone-900 mb-4">Form Pengajuan Top-Up</h2>

        <form action="{{ route('customer.topup.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1.5">Nominal Top-Up (Rp)</label>
                <input type="number" name="nominal" value="{{ old('nominal') }}" min="10000" step="1000" required
                    placeholder="Contoh: 100000"
                    class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-stone-900">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1.5">Metode / Tujuan Transfer</label>
                <input type="text" name="metode_pembayaran" value="{{ old('metode_pembayaran') }}" required
                    placeholder="Contoh: BCA / Mandiri / QRIS / GoPay"
                    class="w-full border border-stone-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-stone-900">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1.5">Bukti Pembayaran (JPG/PNG/WEBP, maks 2MB)</label>
                <input type="file" name="bukti_pembayaran" accept="image/jpeg,image/png,image/webp" required
                    class="w-full border border-stone-300 rounded-xl px-3 py-2 text-xs bg-stone-50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-stone-900 file:text-white file:text-xs">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1.5">Catatan (Opsional)</label>
                <textarea name="catatan_customer" rows="2" placeholder="Nama pengirim atau catatan tambahan..."
                    class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-stone-900">{{ old('catatan_customer') }}</textarea>
            </div>

            <button type="submit"
                class="w-full bg-stone-900 text-white py-3 px-5 rounded-xl text-xs uppercase tracking-widest hover:bg-stone-800 transition cursor-pointer">
                Kirim Bukti & Ajukan Top-Up
            </button>
        </form>
    </div>

    {{-- Riwayat Pengajuan Top-Up --}}
    <div class="lg:col-span-2 bg-white border border-stone-200 p-6 rounded-xl">
        <h2 class="font-serif text-xl text-stone-900 mb-4">Riwayat Top-Up Saya</h2>

        @if($topUps->isEmpty())
            <p class="text-sm text-stone-400 py-8 text-center">Belum ada pengajuan top-up.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                        <tr>
                            <th class="py-3 pr-3">Kode / Tanggal</th>
                            <th class="py-3 px-3">Nominal</th>
                            <th class="py-3 px-3">Bukti</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 pl-3">Catatan Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($topUps as $item)
                            <tr>
                                <td class="py-3 pr-3">
                                    <p class="font-semibold text-stone-900">{{ $item->kode_transaksi }}</p>
                                    <p class="text-xs text-stone-400">{{ $item->created_at->format('d M Y H:i') }} · {{ $item->metode_pembayaran }}</p>
                                </td>
                                <td class="py-3 px-3">
                                    <p class="font-semibold text-stone-900">Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}</p>
                                    @if($item->status === 'approved' && $item->nominal_disetujui !== null)
                                        <p class="text-xs text-emerald-700">Masuk: Rp {{ number_format((float) $item->nominal_disetujui, 0, ',', '.') }}</p>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}" target="_blank"
                                        class="underline text-xs text-stone-700 hover:text-stone-900">
                                        Lihat Bukti
                                    </a>
                                </td>
                                <td class="py-3 px-3">
                                    @if($item->status === 'approved')
                                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Disetujui
                                        </span>
                                    @elseif($item->status === 'rejected')
                                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 pl-3 text-xs text-stone-600">
                                    {{ $item->catatan_admin ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection