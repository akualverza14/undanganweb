@extends('layouts.dashboard')
@section('title', 'Buat Undangan Baru — CHARA')

@section('content')
<div class="max-w-4xl mx-auto bg-white border border-stone-200 p-8">
    <h2 class="font-serif text-2xl mb-2">Buat Undangan Digital Baru</h2>
    <p class="text-sm text-stone-500 mb-6">Lengkapi data mempelai dan acara. Draft akan disimpan terlebih dahulu sebelum proses aktivasi/pembayaran.</p>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.invitations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <div class="border-b border-stone-200 pb-6 space-y-4">
            <h3 class="font-serif text-lg">1. Desain & Media Undangan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1">Pilih Template *</label>
                    <select name="template_id" required class="w-full border border-stone-300 px-3 py-2 text-sm">
                        @foreach($templates as $tpl)
                            <option value="{{ $tpl->id }}" {{ old('template_id') == $tpl->id ? 'selected' : '' }}>
                                {{ $tpl->nama }} ({{ $tpl->kategori }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1">Foto Sampul / Thumbnail (Opsional)</label>
<input type="file" name="thumbnail" accept="image/jpg,image/jpeg,image/png,image/webp" class="w-full text-sm border border-stone-300 p-1.5">
                </div>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1">Link Musik YouTube (Opsional)</label>
                <input type="url" name="link_musik" value="{{ old('link_musik') }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full border border-stone-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="border-b border-stone-200 pb-6 space-y-4">
            <h3 class="font-serif text-lg">2. Data Kedua Mempelai</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3 bg-stone-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider">Mempelai Pria</p>
                    <input type="text" name="nama_lengkap_pria" value="{{ old('nama_lengkap_pria') }}" placeholder="Nama Lengkap Pria *" required class="w-full border border-stone-300 px-3 py-2 text-sm bg-white">
                    <input type="text" name="panggilan_pria" value="{{ old('panggilan_pria') }}" placeholder="Nama Panggilan *" required class="w-full border border-stone-300 px-3 py-2 text-sm bg-white">
                    <input type="text" name="ortu_pria" value="{{ old('ortu_pria') }}" placeholder="Putra dari Bpk. ... & Ibu ... *" required class="w-full border border-stone-300 px-3 py-2 text-sm bg-white">
                    <div>
                        <label class="block text-[11px] text-stone-500 mb-1">Foto Pria (Opsional)</label>
                        <input type="file" name="foto_pria" accept="image/jpg,image/jpeg,image/png,image/webp" class="w-full text-xs">
                    </div>
                </div>

                <div class="space-y-3 bg-stone-50 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider">Mempelai Wanita</p>
                    <input type="text" name="nama_lengkap_wanita" value="{{ old('nama_lengkap_wanita') }}" placeholder="Nama Lengkap Wanita *" required class="w-full border border-stone-300 px-3 py-2 text-sm bg-white">
                    <input type="text" name="panggilan_wanita" value="{{ old('panggilan_wanita') }}" placeholder="Nama Panggilan *" required class="w-full border border-stone-300 px-3 py-2 text-sm bg-white">
                    <input type="text" name="ortu_wanita" value="{{ old('ortu_wanita') }}" placeholder="Putri dari Bpk. ... & Ibu ... *" required class="w-full border border-stone-300 px-3 py-2 text-sm bg-white">
                    <div>
                        <label class="block text-[11px] text-stone-500 mb-1">Foto Wanita (Opsional)</label>
                        <input type="file" name="foto_wanita" accept="image/jpg,image/jpeg,image/png,image/webp" class="w-full text-xs">
                    </div>
                </div>
            </div>
        </div>

        <div class="border-b border-stone-200 pb-6 space-y-4">
            <h3 class="font-serif text-lg">3. Detail Acara (Akad & Resepsi)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider">Akad Nikah *</p>
                    <input type="date" name="akad_tanggal" value="{{ old('akad_tanggal') }}" required class="w-full border border-stone-300 px-3 py-2 text-sm">
                    <input type="text" name="akad_jam" value="{{ old('akad_jam') }}" placeholder="08.00 WIB - Selesai *" required class="w-full border border-stone-300 px-3 py-2 text-sm">
                    <textarea name="akad_alamat" rows="2" placeholder="Alamat Lengkap Lokasi Akad *" required class="w-full border border-stone-300 px-3 py-2 text-sm">{{ old('akad_alamat') }}</textarea>
                    <input type="url" name="akad_maps" value="{{ old('akad_maps') }}" placeholder="Link Google Maps (Opsional)" class="w-full border border-stone-300 px-3 py-2 text-sm">
                </div>

                <div class="space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider">Resepsi *</p>
                    <input type="date" name="resepsi_tanggal" value="{{ old('resepsi_tanggal') }}" required class="w-full border border-stone-300 px-3 py-2 text-sm">
                    <input type="text" name="resepsi_jam" value="{{ old('resepsi_jam') }}" placeholder="11.00 - 14.00 WIB *" required class="w-full border border-stone-300 px-3 py-2 text-sm">
                    <textarea name="resepsi_alamat" rows="2" placeholder="Alamat Lengkap Lokasi Resepsi *" required class="w-full border border-stone-300 px-3 py-2 text-sm">{{ old('resepsi_alamat') }}</textarea>
                    <input type="url" name="resepsi_maps" value="{{ old('resepsi_maps') }}" placeholder="Link Google Maps (Opsional)" class="w-full border border-stone-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="font-serif text-lg">4. Galeri, Cerita Cinta & Dompet Digital (Opsional)</h3>
            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1">Foto Galeri (Pilih hingga 10 foto, maks 2MB/foto)</label>
                <input type="file" name="galleries[]" multiple accept="image/jpg,image/jpeg,image/png,image/webp" class="w-full text-sm border border-stone-300 p-2">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 bg-stone-50 p-4">
                <p class="md:col-span-3 text-xs font-bold uppercase">Cerita Cinta Pertama</p>
                <input type="text" name="stories[0][judul]" value="{{ old('stories.0.judul') }}" placeholder="Judul (mis: Pertama Bertemu)" class="border border-stone-300 px-3 py-2 text-sm bg-white">
                <input type="text" name="stories[0][periode]" value="{{ old('stories.0.periode') }}" placeholder="Tahun/Periode (mis: 2022)" class="border border-stone-300 px-3 py-2 text-sm bg-white">
                <input type="text" name="stories[0][isi]" value="{{ old('stories.0.isi') }}" placeholder="Cerita singkat..." class="border border-stone-300 px-3 py-2 text-sm bg-white">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 bg-stone-50 p-4">
                <p class="md:col-span-3 text-xs font-bold uppercase">Dompet Digital / Amplop</p>
                <input type="text" name="wallets[0][penyedia]" value="{{ old('wallets.0.penyedia') }}" placeholder="Bank / E-Wallet (mis: BCA)" class="border border-stone-300 px-3 py-2 text-sm bg-white">
                <input type="text" name="wallets[0][no_rekening]" value="{{ old('wallets.0.no_rekening') }}" placeholder="Nomor Rekening" class="border border-stone-300 px-3 py-2 text-sm bg-white">
                <input type="text" name="wallets[0][atas_nama]" value="{{ old('wallets.0.atas_nama') }}" placeholder="Atas Nama" class="border border-stone-300 px-3 py-2 text-sm bg-white">
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('customer.dashboard') }}" class="px-6 py-3 border border-stone-300 text-xs uppercase tracking-widest">Batal</a>
            <button type="submit" class="px-8 py-3 bg-stone-900 text-white text-xs uppercase tracking-widest hover:bg-stone-800">
                Simpan Draft Undangan
            </button>
        </div>
    </form>
</div>
@endsection