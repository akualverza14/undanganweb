@extends('layouts.dashboard')
@section('title', 'Konfirmasi Top-Up — Admin ENAI Invitation')

@section('content')
<div class="mb-8">
    <h1 class="font-serif text-3xl text-stone-900">Konfirmasi Top-Up Saldo</h1>
    <p class="text-sm text-stone-500 mt-1">Periksa bukti pembayaran customer, lalu setujui untuk mengisi saldo atau tolak pengajuan.</p>
</div>

<div class="bg-white border border-stone-200 p-6 rounded-xl">
    @if($topUps->isEmpty())
        <p class="text-sm text-stone-400 py-8 text-center">Belum ada pengajuan top-up dari customer.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="py-3 pr-3">Customer</th>
                        <th class="py-3 px-3">Detail Top-Up</th>
                        <th class="py-3 px-3">Bukti Bayar</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 pl-3">Aksi Konfirmasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 align-top">
                    @foreach($topUps as $item)
                        <tr>
                            <td class="py-4 pr-3">
                                <p class="font-semibold text-stone-900">{{ $item->user->name ?? '-' }}</p>
                                <p class="text-xs text-stone-400">{{ $item->user->email ?? '' }}</p>
                                <p class="text-xs text-stone-600 mt-1">
                                    Saldo saat ini: <strong>Rp {{ number_format((float) ($item->user->saldo ?? 0), 0, ',', '.') }}</strong>
                                </p>
                            </td>

                            <td class="py-4 px-3">
                                <p class="font-semibold text-stone-900">{{ $item->kode_transaksi }}</p>
                                <p class="text-sm font-semibold text-emerald-700 mt-0.5">
                                    Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-stone-500 mt-0.5">{{ $item->metode_pembayaran ?? '-' }} · {{ $item->created_at->format('d M Y H:i') }}</p>
                                @if($item->catatan_customer)
                                    <p class="text-xs text-stone-500 mt-1 italic">"{{ $item->catatan_customer }}"</p>
                                @endif
                            </td>

                            <td class="py-4 px-3">
                                <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}" target="_blank" class="inline-block group">
                                    <img src="{{ asset('storage/' . $item->bukti_pembayaran) }}" alt="Bukti Pembayaran"
                                        class="w-20 h-20 object-cover rounded-lg border border-stone-200 group-hover:opacity-90 transition">
                                    <span class="block text-[11px] underline text-stone-600 mt-1">Buka Gambar</span>
                                </a>
                            </td>

                            <td class="py-4 px-3">
                                @if($item->status === 'approved')
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Disetujui
                                    </span>
                                    @if($item->nominal_disetujui !== null)
                                        <p class="text-xs text-stone-600 mt-1">
                                            Masuk: Rp {{ number_format((float) $item->nominal_disetujui, 0, ',', '.') }}
                                        </p>
                                    @endif
                                @elseif($item->status === 'rejected')
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                        Menunggu ACC
                                    </span>
                                @endif

                                @if($item->catatan_admin)
                                    <p class="text-xs text-stone-500 mt-1">Catatan: {{ $item->catatan_admin }}</p>
                                @endif
                            </td>

                            <td class="py-4 pl-3 min-w-[260px]">
                                @if($item->status === 'pending')
                                    <div class="space-y-3">
                                        {{-- Form ACC & Isi Saldo --}}
                                        <form action="{{ route('admin.topup.approve', $item->id) }}" method="POST" class="space-y-2 p-3 bg-stone-50 rounded-xl border border-stone-200">
                                            @csrf
                                            <div>
                                                <label class="block text-[11px] text-stone-600 mb-1">Nominal Masuk ke Saldo (Rp)</label>
                                                <input type="number" name="nominal_disetujui" value="{{ (int) $item->nominal }}" min="1000" step="1000" required
                                                    class="w-full border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                                            </div>
                                            <div>
                                                <input type="text" name="catatan_admin" placeholder="Catatan admin (opsional)"
                                                    class="w-full border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs bg-white">
                                            </div>
                                            <button type="submit"
                                                class="w-full bg-emerald-700 text-white py-2 px-3 rounded-lg text-xs font-medium hover:bg-emerald-800 transition cursor-pointer">
                                                Konfirmasi & Isi Saldo
                                            </button>
                                        </form>

                                        {{-- Form Tolak --}}
                                        <form action="{{ route('admin.topup.reject', $item->id) }}" method="POST" class="flex gap-2">
                                            @csrf
                                            <input type="text" name="catatan_admin" required placeholder="Alasan ditolak..."
                                                class="flex-1 border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                                            <button type="submit"
                                                class="bg-red-600 text-white py-1.5 px-3 rounded-lg text-xs font-medium hover:bg-red-700 transition cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-stone-400">
                                        Diproses {{ $item->verified_at ? $item->verified_at->format('d M Y H:i') : '' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection