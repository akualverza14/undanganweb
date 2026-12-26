@extends('layouts.dashboard')
@section('title', 'Manajemen User & Kuota — ENAI Invitation')

@section('content')
<div class="bg-white border border-stone-200 rounded-2xl p-6">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
        <h2 class="font-serif text-2xl">Manajemen User & Saldo Kuota</h2>
        <span class="text-xs text-stone-500">Total Customer Terdaftar: {{ $customers->count() }}</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr>
                    <th class="py-3 pr-4">Customer</th>
                    <th class="py-3 pr-4">Terdaftar</th>
                    <th class="py-3 pr-4">Saldo Kuota</th>
                    <th class="py-3 pr-4">Penyesuaian Kuota</th>
                    <th class="py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach($customers as $cust)
                <tr>
                    <td class="py-4 pr-4">
                        <div class="font-medium text-stone-900">{{ $cust->name }}</div>
                        <div class="text-xs text-stone-500">{{ $cust->email }}</div>
                    </td>
                    <td class="py-4 pr-4 text-xs text-stone-500 whitespace-nowrap">
                        {{ optional($cust->created_at)->format('d M Y') }}
                    </td>
                    <td class="py-4 pr-4">
                        <span class="inline-block px-2.5 py-1 rounded-md text-xs font-medium {{ $cust->kuota > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">
                            {{ $cust->kuota }} Kuota
                        </span>
                    </td>
                    <td class="py-4 pr-4">
                        <form action="{{ route('admin.users.quota', $cust->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                            @csrf
                            <select name="jenis" class="border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                                <option value="tambah">+ Tambah</option>
                                <option value="kurang">- Kurangi</option>
                            </select>
                            <input type="number" name="jumlah" value="1" min="1" class="w-16 border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs" required>
                            <input type="text" name="keterangan" placeholder="Catatan (opsional, mis: Pembayaran WA)" class="border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs">
                            <button type="submit" class="bg-stone-900 text-white rounded-lg px-3.5 py-1.5 text-xs uppercase tracking-wider hover:bg-stone-800 transition">
                                Simpan
                            </button>
                        </form>
                    </td>
                    <td class="py-4 text-right whitespace-nowrap">
                        <form action="{{ route('admin.users.destroy', $cust->id) }}" method="POST" class="inline-block"
                              onsubmit="return confirm('Yakin ingin menghapus akun customer {{ $cust->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white rounded-lg px-3 py-1.5 text-xs uppercase tracking-wider hover:bg-red-700 transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection