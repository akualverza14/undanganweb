@extends('layouts.dashboard')
@section('title', 'Kelola Template — CHARA')
@section('content')
<div class="space-y-8">
    <form action="{{ route('admin.templates.store') }}" method="POST" class="bg-white border border-stone-200 p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf
        <h2 class="md:col-span-3 font-serif text-xl">Tambah Template Desain Baru</h2>
        <input type="text" name="nama" placeholder="Nama Template *" required class="border border-stone-300 px-3 py-2 text-sm">
        <input type="text" name="kategori" placeholder="Kategori (mis: Minimalis) *" required class="border border-stone-300 px-3 py-2 text-sm">
        <input type="text" name="thumbnail" placeholder="URL Gambar Thumbnail *" required class="border border-stone-300 px-3 py-2 text-sm">
        <input type="color" name="primary_color" value="#1c1917" title="Warna Teks" class="h-10 w-full border border-stone-300">
        <input type="color" name="bg_color" value="#faf8f5" title="Warna Latar" class="h-10 w-full border border-stone-300">
        <button type="submit" class="bg-stone-900 text-white text-xs uppercase tracking-widest">Simpan Template</button>
    </form>

    <div class="bg-white border border-stone-200 p-6">
        <table class="w-full text-left text-sm">
            <thead class="border-b text-xs uppercase text-stone-500"><tr><th class="py-2">Nama</th><th class="py-2">Kategori</th><th class="py-2">Status</th><th class="py-2 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y">
                @foreach($templates as $t)
                <tr>
                    <td class="py-3 font-medium">{{ $t->nama }}</td>
                    <td class="py-3 text-stone-500">{{ $t->kategori }}</td>
                    <td class="py-3">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td class="py-3 text-right">
                        <form action="{{ route('admin.templates.toggle', $t->id) }}" method="POST">
                            @csrf <button class="underline text-xs">{{ $t->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection