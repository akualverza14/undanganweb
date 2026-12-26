@extends('layouts.dashboard')
@section('title', 'Kelola Katalog — CHARA')
@section('content')
<div class="space-y-8">
    <form action="{{ route('admin.catalogs.store') }}" method="POST" class="bg-white border border-stone-200 p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf
        <h2 class="md:col-span-3 font-serif text-xl">Tambah Item Katalog Publik</h2>
        <select name="template_id" required class="border border-stone-300 px-3 py-2 text-sm">
            @foreach($templates as $tpl)<option value="{{ $tpl->id }}">{{ $tpl->nama }}</option>@endforeach
        </select>
        <input type="text" name="judul" placeholder="Judul Katalog *" required class="border border-stone-300 px-3 py-2 text-sm">
        <input type="number" name="harga" value="149000" required class="border border-stone-300 px-3 py-2 text-sm">
        <input type="text" name="gambar" placeholder="URL Gambar Katalog *" required class="border border-stone-300 px-3 py-2 text-sm">
        <input type="number" name="urutan" value="1" required class="border border-stone-300 px-3 py-2 text-sm">
        <button type="submit" class="bg-stone-900 text-white text-xs uppercase tracking-widest">Tambah ke Katalog</button>
    </form>

    <div class="bg-white border border-stone-200 p-6">
        <table class="w-full text-left text-sm">
            <thead class="border-b text-xs uppercase text-stone-500"><tr><th class="py-2">Urutan</th><th class="py-2">Judul</th><th class="py-2">Harga</th><th class="py-2 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y">
                @foreach($catalogs as $c)
                <tr>
                    <td class="py-3">{{ $c->urutan }}</td>
                    <td class="py-3 font-medium">{{ $c->judul }}</td>
                    <td class="py-3">Rp {{ number_format($c->harga, 0, ',', '.') }}</td>
                    <td class="py-3 text-right">
                        <form action="{{ route('admin.catalogs.destroy', $c->id) }}" method="POST">
                            @csrf @method('DELETE') <button class="text-red-600 underline text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection