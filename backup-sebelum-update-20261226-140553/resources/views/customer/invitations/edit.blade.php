@extends('layouts.dashboard')

@section('title', 'Edit Undangan')
@section('header', 'Kustomisasi Konten Undangan')

@section('content')
    @php
        $templateSlug = strtolower((string) (optional($invitation->template)->slug ?? ''));
        $templateName = strtolower((string) (optional($invitation->template)->nama ?? ''));
        $isBudiSiti = in_array($templateSlug, ['budi-siti', 'undangan-budi-siti'], true)
            || str_contains($templateName, 'budi')
            || str_contains($templateName, 'siti');
        $isMarlon = in_array($templateSlug, ['marlon-lastiar', 'undangan-marlon-lastiar', 'sora-monochrome'], true)
            || str_contains($templateName, 'marlon')
            || str_contains($templateName, 'lastiar');
        $isRoyalEthnic = ! $isBudiSiti && ! $isMarlon;

        $akadEvent = $invitation->events->firstWhere('jenis', 'akad');
        $resepsiEvent = $invitation->events->firstWhere('jenis', 'resepsi') ?? $akadEvent;

        $stories = old('love_stories');
        if ($stories === null) {
            $stories = $invitation->loveStories->map(fn ($s) => [
                'judul' => $s->judul,
                'periode' => $s->periode,
                'isi' => $s->isi,
            ])->values()->all();
        }
        if (empty($stories)) {
            $stories = [
                ['judul' => 'Kenalan', 'periode' => 'KAMPUS, 2025', 'isi' => ''],
                ['judul' => 'Menikah', 'periode' => 'BINJAI, 2027', 'isi' => ''],
            ];
        }

        $wallets = old('wallets');
        if ($wallets === null) {
            $wallets = $invitation->wallets->map(fn ($w) => [
                'penyedia' => $w->penyedia,
                'no_rekening' => $w->no_rekening,
                'atas_nama' => $w->atas_nama,
            ])->values()->all();
        }
        if (empty($wallets)) {
            $wallets = [
                ['penyedia' => 'BANK BCA', 'no_rekening' => '', 'atas_nama' => ''],
            ];
        }

        $resolvePreview = function (?string $path) {
            if (! $path) {
                return null;
            }
            if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }
            $clean = ltrim($path, '/');
            return \Illuminate\Support\Str::startsWith($clean, 'storage/') ? asset($clean) : asset('storage/' . $clean);
        };

        $previewPria = $resolvePreview($invitation->foto_pria);
        $previewWanita = $resolvePreview($invitation->foto_wanita);
        $thumbPath = (string) ($invitation->thumbnail ?? '');
        $isCustomThumb = $thumbPath !== '' && ! \Illuminate\Support\Str::contains(strtolower($thumbPath), ['templates/', 'default', 'budi-siti', 'royal-ethnic', 'marlon-lastiar', 'catalog']);
        $previewThumb = $isCustomThumb ? $resolvePreview($thumbPath) : null;
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3 bg-alabaster p-4 border border-hairline rounded-xl">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm font-semibold text-obsidian">{{ $invitation->judul_undangan }}</p>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider {{ $isBudiSiti ? 'bg-slate-800 text-amber-200' : ($isMarlon ? 'bg-[#4C2D1D] text-[#FAF5EE]' : 'bg-[#4A0E17] text-[#E5C158]') }}">
                    Template: {{ optional($invitation->template)->nama ?? '-' }}
                </span>
            </div>
            <p class="text-xs text-taupe mt-0.5">
                Link Preview / Publik:
                <a href="{{ url('/' . $invitation->slug) }}" target="_blank" class="underline text-terracotta">{{ url('/' . $invitation->slug) }}</a>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ url('/' . $invitation->slug) }}" target="_blank" class="px-4 py-2.5 border border-obsidian text-obsidian text-[10px] uppercase tracking-[0.2em] rounded-lg hover:bg-obsidian hover:text-ivory transition">
                Lihat Hasil
            </a>
            @if(!$invitation->is_active)
                <a href="{{ route('customer.invitations.checkout', $invitation->id) }}" class="px-4 py-2.5 bg-terracotta text-ivory text-[10px] uppercase tracking-[0.2em] rounded-lg hover:opacity-90 transition">
                    Checkout / Upload Bukti
                </a>
            @endif
            <a href="{{ route('customer.guests.index', $invitation->id) }}" class="px-4 py-2.5 bg-obsidian text-ivory text-[10px] uppercase tracking-[0.2em] rounded-lg hover:bg-terracotta transition">
                Kelola Tamu & RSVP →
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg space-y-1">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('customer.invitations.update', $invitation->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- 1. TEMPLATE, BACKGROUND & MUSIK --}}
        <section class="bg-ivory border border-hairline p-6 rounded-xl space-y-4">
            <h2 class="font-serif text-2xl text-obsidian">1. Desain Template & Musik</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Template Undangan</label>
                    <select name="template_id" class="w-full px-3 py-2.5 bg-white border border-hairline rounded-lg text-sm">
                        @foreach(($templates ?? collect()) as $tpl)
                            <option value="{{ $tpl->id }}" {{ (int) $invitation->template_id === (int) $tpl->id ? 'selected' : '' }}>{{ $tpl->nama }}</option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-taupe mt-1">Jika ganti template, klik Simpan agar kolom edit ikut menyesuaikan template baru.</p>
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Link Musik Latar (Opsional)</label>
                    <input type="url" name="link_musik" value="{{ old('link_musik', $invitation->link_musik) }}" placeholder="https://.../musik.mp3" class="w-full px-3 py-2.5 bg-white border border-hairline rounded-lg text-sm">
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-4 pt-2">
                @if($previewThumb)
                    <img src="{{ $previewThumb }}" alt="Cover" class="w-16 h-16 rounded-lg object-cover border border-hairline">
                @endif
                <div class="flex-1 min-w-[220px]">
                    <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">
                        {{ $isMarlon ? 'Foto Pasangan di Dalam Amplop (Opsional, maks. 2MB)' : 'Foto Background Hero (Opsional, maks. 2MB)' }}
                    </label>
                    <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="text-xs w-full">
                    <p class="text-[10px] text-taupe mt-1">
                        {{ $isMarlon ? 'Tampil di dalam amplop terbuka di bagian atas undangan Marlon & Lastiar.' : 'Jika tidak upload, otomatis memakai foto background bawaan template yang bersih (tanpa teks contoh).' }}
                    </p>
                </div>
            </div>
        </section>

        {{-- 2. FOTO & DATA KEDUA MEMPELAI --}}
        @if($isMarlon)
            <section class="bg-ivory border border-hairline p-6 rounded-xl space-y-4">
                <div>
                    <h2 class="font-serif text-2xl text-obsidian">2. Nama Mempelai & Orang Tua</h2>
                    <p class="text-xs text-taupe mt-0.5">Sesuai kartu Info Upacara pada template Marlon & Lastiar (foto pasangan diatur pada Foto Amplop di bagian 1).</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 bg-white border border-hairline rounded-xl space-y-3">
                        <h3 class="font-serif text-xl text-obsidian">Mempelai Pria</h3>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Panggilan (Sampul & Footer) *</label>
                            <input type="text" name="panggilan_pria" value="{{ old('panggilan_pria', $invitation->panggilan_pria) }}" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Lengkap *</label>
                            <input type="text" name="nama_lengkap_pria" value="{{ old('nama_lengkap_pria', $invitation->nama_lengkap_pria) }}" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Orang Tua (Bapak & Ibu) *</label>
                            <input type="text" name="ortu_pria" value="{{ old('ortu_pria', $invitation->ortu_pria) }}" placeholder="Tigor Panjaitan & Nirmala Panjaitan" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                    </div>

                    <div class="p-4 bg-white border border-hairline rounded-xl space-y-3">
                        <h3 class="font-serif text-xl text-obsidian">Mempelai Wanita</h3>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Panggilan (Sampul & Footer) *</label>
                            <input type="text" name="panggilan_wanita" value="{{ old('panggilan_wanita', $invitation->panggilan_wanita) }}" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Lengkap *</label>
                            <input type="text" name="nama_lengkap_wanita" value="{{ old('nama_lengkap_wanita', $invitation->nama_lengkap_wanita) }}" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Orang Tua (Bapak & Ibu) *</label>
                            <input type="text" name="ortu_wanita" value="{{ old('ortu_wanita', $invitation->ortu_wanita) }}" placeholder="Janathan Tampubolon & Tiurma Tampubolon" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                    </div>
                </div>
            </section>
        @else
            <section class="bg-ivory border border-hairline p-6 rounded-xl space-y-4">
                <h2 class="font-serif text-2xl text-obsidian">2. Foto & Data Kedua Mempelai</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Mempelai Pria --}}
                    <div class="p-4 bg-white border border-hairline rounded-xl space-y-3">
                        <h3 class="font-serif text-xl text-obsidian">Mempelai Pria</h3>
                        <div class="flex items-center gap-4">
                            <div class="w-20 h-20 rounded-full overflow-hidden border border-hairline bg-alabaster shrink-0 flex items-center justify-center text-[10px] text-taupe">
                                @if($previewPria)
                                    <img src="{{ $previewPria }}" alt="Foto Pria" class="w-full h-full object-cover">
                                @else
                                    Bawaan
                                @endif
                            </div>
                            <div class="flex-1">
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Upload Foto Pria (Maks. 2MB)</label>
                                <input type="file" name="foto_pria" accept="image/jpeg,image/png,image/webp" class="text-xs w-full">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Panggilan (Tampil di Judul) *</label>
                            <input type="text" name="panggilan_pria" value="{{ old('panggilan_pria', $invitation->panggilan_pria) }}" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        @if(!$isBudiSiti)
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Lengkap & Gelar *</label>
                                <input type="text" name="nama_lengkap_pria" value="{{ old('nama_lengkap_pria', $invitation->nama_lengkap_pria) }}" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Orang Tua *</label>
                                <input type="text" name="ortu_pria" value="{{ old('ortu_pria', $invitation->ortu_pria) }}" placeholder="Putra dari Bpk. ... & Ibu ..." required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                            </div>
                        @else
                            <input type="hidden" name="nama_lengkap_pria" value="{{ old('nama_lengkap_pria', $invitation->nama_lengkap_pria ?: $invitation->panggilan_pria) }}">
                            <input type="hidden" name="ortu_pria" value="{{ old('ortu_pria', $invitation->ortu_pria ?: '-') }}">
                        @endif
                    </div>

                    {{-- Mempelai Wanita --}}
                    <div class="p-4 bg-white border border-hairline rounded-xl space-y-3">
                        <h3 class="font-serif text-xl text-obsidian">Mempelai Wanita</h3>
                        <div class="flex items-center gap-4">
                            <div class="w-20 h-20 rounded-full overflow-hidden border border-hairline bg-alabaster shrink-0 flex items-center justify-center text-[10px] text-taupe">
                                @if($previewWanita)
                                    <img src="{{ $previewWanita }}" alt="Foto Wanita" class="w-full h-full object-cover">
                                @else
                                    Bawaan
                                @endif
                            </div>
                            <div class="flex-1">
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Upload Foto Wanita (Maks. 2MB)</label>
                                <input type="file" name="foto_wanita" accept="image/jpeg,image/png,image/webp" class="text-xs w-full">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Panggilan (Tampil di Judul) *</label>
                            <input type="text" name="panggilan_wanita" value="{{ old('panggilan_wanita', $invitation->panggilan_wanita) }}" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        @if(!$isBudiSiti)
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Lengkap & Gelar *</label>
                                <input type="text" name="nama_lengkap_wanita" value="{{ old('nama_lengkap_wanita', $invitation->nama_lengkap_wanita) }}" required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Orang Tua *</label>
                                <input type="text" name="ortu_wanita" value="{{ old('ortu_wanita', $invitation->ortu_wanita) }}" placeholder="Putri dari Bpk. ... & Ibu ..." required class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                            </div>
                        @else
                            <input type="hidden" name="nama_lengkap_wanita" value="{{ old('nama_lengkap_wanita', $invitation->nama_lengkap_wanita ?: $invitation->panggilan_wanita) }}">
                            <input type="hidden" name="ortu_wanita" value="{{ old('ortu_wanita', $invitation->ortu_wanita ?: '-') }}">
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{-- 3. ACARA (MENYESUAIKAN TEMPLATE) --}}
        @if($isBudiSiti)
            <section class="bg-ivory border border-hairline p-6 rounded-xl space-y-4">
                <div>
                    <h2 class="font-serif text-2xl text-obsidian">3. Rincian Acara & Lokasi Peta</h2>
                    <p class="text-xs text-taupe mt-0.5">Sesuai tampilan template Budi & Siti: data ini langsung mengisi Tanggal, Waktu, Tempat, Countdown, dan Google Maps.</p>
                </div>
                <div class="p-4 bg-white border border-hairline rounded-xl grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Tanggal Acara *</label>
                        <input type="date" name="resepsi_tanggal" value="{{ old('resepsi_tanggal', optional($resepsiEvent)->tanggal) }}" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Waktu Acara *</label>
                        <input type="text" name="resepsi_jam" value="{{ old('resepsi_jam', optional($resepsiEvent)->jam) }}" placeholder="Pukul 10.00 WIB selesai" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Tempat & Alamat (Dipakai untuk Peta Google Maps) *</label>
                        <textarea name="resepsi_alamat" rows="2" placeholder="STMIK Kaputama Binjai, Jl. Veteran No. 4A-4B Binjai" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">{{ old('resepsi_alamat', optional($resepsiEvent)->alamat) }}</textarea>
                    </div>
                </div>
            </section>
        @elseif($isMarlon)
            <section class="bg-ivory border border-hairline p-6 rounded-xl space-y-4">
                <div>
                    <h2 class="font-serif text-2xl text-obsidian">3. Info Upacara, Pesta Adat / Resepsi & Lokasi</h2>
                    <p class="text-xs text-taupe mt-0.5">Otomatis mengisi kartu Info Upacara, Info Resepsi, Kalender Mini, Countdown, Google Maps, dan Susunan Acara.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 bg-white border border-hairline rounded-xl space-y-3">
                        <h3 class="font-serif text-xl text-obsidian">Pemberkatan / Upacara</h3>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Tanggal Acara *</label>
                            <input type="date" name="akad_tanggal" min="2020-01-01" max="2100-12-31" value="{{ old('akad_tanggal', optional($akadEvent)->tanggal) }}" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Jam Pemberkatan / Upacara *</label>
                            <input type="text" name="akad_jam" value="{{ old('akad_jam', optional($akadEvent)->jam) }}" placeholder="17:30" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Tempat & Alamat *</label>
                            <textarea name="akad_alamat" rows="3" placeholder="Gereja HKBP Balige&#10;Balige, Sumatera Utara" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">{{ old('akad_alamat', optional($akadEvent)->alamat) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Link Google Maps (Opsional)</label>
                            <input type="url" name="akad_maps" value="{{ old('akad_maps', optional($akadEvent)->link_maps) }}" placeholder="https://maps.google.com/..." class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                    </div>

                    <div class="p-4 bg-white border border-hairline rounded-xl space-y-3">
                        <h3 class="font-serif text-xl text-obsidian">Pesta Adat / Resepsi</h3>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Tanggal Resepsi *</label>
                            <input type="date" name="resepsi_tanggal" min="2020-01-01" max="2100-12-31" value="{{ old('resepsi_tanggal', optional($resepsiEvent)->tanggal) }}" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Jam Resepsi *</label>
                            <input type="text" name="resepsi_jam" value="{{ old('resepsi_jam', optional($resepsiEvent)->jam) }}" placeholder="19:00" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nama Gedung & Alamat (Untuk Peta) *</label>
                            <textarea name="resepsi_alamat" rows="3" placeholder="Gedung Serbaguna Balige&#10;Balige III, Kabupaten Toba, Sumatera Utara" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">{{ old('resepsi_alamat', optional($resepsiEvent)->alamat) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Link Google Maps (Opsional)</label>
                            <input type="url" name="resepsi_maps" value="{{ old('resepsi_maps', optional($resepsiEvent)->link_maps) }}" placeholder="https://maps.google.com/..." class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                    </div>
                </div>
            </section>
        @else
            <section class="bg-ivory border border-hairline p-6 rounded-xl space-y-4">
                <h2 class="font-serif text-2xl text-obsidian">3. Rangkaian Acara (Tempat & Jalan)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-4 bg-white border border-hairline rounded-xl space-y-3">
                        <h3 class="font-serif text-xl text-obsidian">Akad Nikah</h3>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Tanggal Akad</label>
                            <input type="date" name="akad_tanggal" value="{{ old('akad_tanggal', optional($akadEvent)->tanggal) }}" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Jam Akad</label>
                            <input type="text" name="akad_jam" value="{{ old('akad_jam', optional($akadEvent)->jam) }}" placeholder="08.00 - 10.00 WIB" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Tempat & Alamat Jalan Akad</label>
                            <textarea name="akad_alamat" rows="3" placeholder="Gedung Sasana Kriya (Ballroom Utama)&#10;Jl. Taman Mini Indonesia Indah, Jakarta Timur" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">{{ old('akad_alamat', optional($akadEvent)->alamat) }}</textarea>
                            <p class="text-[10px] text-taupe mt-1">Tips: <strong>Baris 1</strong> = Nama Tempat/Gedung (tampil kuning), <strong>Baris 2</strong> = Alamat Jalan.</p>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Link Google Maps (Opsional)</label>
                            <input type="url" name="akad_maps" value="{{ old('akad_maps', optional($akadEvent)->link_maps) }}" placeholder="https://maps.google.com/..." class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                    </div>

                    <div class="p-4 bg-white border border-hairline rounded-xl space-y-3">
                        <h3 class="font-serif text-xl text-obsidian">Resepsi Pernikahan</h3>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Tanggal Resepsi</label>
                            <input type="date" name="resepsi_tanggal" value="{{ old('resepsi_tanggal', optional($resepsiEvent)->tanggal) }}" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Jam Resepsi</label>
                            <input type="text" name="resepsi_jam" value="{{ old('resepsi_jam', optional($resepsiEvent)->jam) }}" placeholder="11.00 - 15.00 WIB" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Tempat & Alamat Jalan Resepsi</label>
                            <textarea name="resepsi_alamat" rows="3" placeholder="Gedung Sasana Kriya (Grand Hall)&#10;Jl. Taman Mini Indonesia Indah, Jakarta Timur" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">{{ old('resepsi_alamat', optional($resepsiEvent)->alamat) }}</textarea>
                            <p class="text-[10px] text-taupe mt-1">Tips: <strong>Baris 1</strong> = Nama Tempat/Gedung (tampil kuning), <strong>Baris 2</strong> = Alamat Jalan.</p>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Link Google Maps (Opsional)</label>
                            <input type="url" name="resepsi_maps" value="{{ old('resepsi_maps', optional($resepsiEvent)->link_maps) }}" placeholder="https://maps.google.com/..." class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- 4. PERJALANAN CINTA (KHUSUS ROYAL ETHNIC) --}}
        @if($isRoyalEthnic)
            <section class="bg-ivory border border-hairline p-6 rounded-xl space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-serif text-2xl text-obsidian">4. Perjalanan Cinta (Our Love Story)</h2>
                        <p class="text-xs text-taupe">Cerita ini muncul di bagian "Our Love Story". Bebas tambah atau hapus momen.</p>
                    </div>
                    <button type="button" onclick="addStoryRow()" class="px-3.5 py-2 rounded-lg border border-obsidian text-[11px] uppercase tracking-wider hover:bg-obsidian hover:text-ivory transition">
                        + Tambah Momen
                    </button>
                </div>
                <input type="hidden" name="love_stories_present" value="1">
                <div id="story-rows" class="space-y-3">
                    @foreach($stories as $i => $st)
                        <div class="story-row p-4 bg-white border border-hairline rounded-xl space-y-2.5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Judul Momen</label>
                                    <input type="text" name="love_stories[{{ $i }}][judul]" value="{{ $st['judul'] ?? '' }}" placeholder="Contoh: Kenalan" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                                </div>
                                <div>
                                    <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Lokasi & Tahun</label>
                                    <input type="text" name="love_stories[{{ $i }}][periode]" value="{{ $st['periode'] ?? '' }}" placeholder="Contoh: KAMPUS, 2025" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Isi Cerita</label>
                                <textarea name="love_stories[{{ $i }}][isi]" rows="2" placeholder="Ceritakan singkat momen tersebut..." class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">{{ $st['isi'] ?? '' }}</textarea>
                            </div>
                            <div class="text-right">
                                <button type="button" onclick="this.closest('.story-row').remove()" class="text-[11px] text-red-600 underline">Hapus Momen</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- GALERI FOTO (OPSIONAL UNTUK SEMUA TEMPLATE) --}}
        <section class="bg-ivory border border-hairline p-6 rounded-xl space-y-4">
            <div>
                <h2 class="font-serif text-2xl text-obsidian">{{ $isRoyalEthnic ? '5' : '4' }}. Galeri Foto <span class="text-sm font-sans text-taupe">(Opsional)</span></h2>
                <p class="text-xs text-taupe mt-0.5">
                    Tidak wajib diisi — jika dikosongkan, undangan otomatis menampilkan <strong>galeri foto bawaan</strong> dari template. Upload di bawah jika ingin mengganti dengan foto sendiri (maks. 10 foto).
                </p>
            </div>

            <div>
                <input type="file" name="galleries[]" multiple accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-obsidian file:text-ivory hover:file:bg-terracotta border border-hairline rounded-lg p-1.5 bg-white">
            </div>

            @if($invitation->galleries->count() > 0)
                <div class="pt-2">
                    <p class="text-[11px] text-taupe mb-2">Foto galeri yang sudah diupload (centang untuk menghapus):</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-3">
                        @foreach($invitation->galleries as $gal)
                            @php $galUrl = $resolvePreview($gal->foto); @endphp
                            <label class="block border border-hairline rounded-lg overflow-hidden bg-white cursor-pointer">
                                <img src="{{ $galUrl }}" alt="Galeri" class="w-full aspect-[4/5] object-cover">
                                <div class="p-1.5 flex items-center gap-1.5 text-[11px] text-red-600">
                                    <input type="checkbox" name="delete_gallery_ids[]" value="{{ $gal->id }}">
                                    <span>Hapus</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        {{-- 6. TANDA KASIH / REKENING DIGITAL (KHUSUS ROYAL ETHNIC) --}}
        @if($isRoyalEthnic)
            <section class="bg-ivory border border-hairline p-6 rounded-xl space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-serif text-2xl text-obsidian">6. Tanda Kasih (Rekening & E-Wallet)</h2>
                        <p class="text-xs text-taupe">Edit nama bank/e-wallet, nomor rekening, dan nama pemilik rekening.</p>
                    </div>
                    <button type="button" onclick="addWalletRow()" class="px-3.5 py-2 rounded-lg border border-obsidian text-[11px] uppercase tracking-wider hover:bg-obsidian hover:text-ivory transition">
                        + Tambah Rekening
                    </button>
                </div>
                <input type="hidden" name="wallets_present" value="1">
                <div id="wallet-rows" class="space-y-3">
                    @foreach($wallets as $j => $wl)
                        <div class="wallet-row p-4 bg-white border border-hairline rounded-xl grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            <div class="sm:col-span-3">
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Bank / E-Wallet</label>
                                <input type="text" name="wallets[{{ $j }}][penyedia]" value="{{ $wl['penyedia'] ?? '' }}" placeholder="BANK BCA / DANA" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                            </div>
                            <div class="sm:col-span-4">
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nomor Rekening</label>
                                <input type="text" name="wallets[{{ $j }}][no_rekening]" value="{{ $wl['no_rekening'] ?? '' }}" placeholder="7310984521" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                            </div>
                            <div class="sm:col-span-4">
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Atas Nama</label>
                                <input type="text" name="wallets[{{ $j }}][atas_nama]" value="{{ $wl['atas_nama'] ?? '' }}" placeholder="Nama Pemilik Rekening" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" onclick="this.closest('.wallet-row').remove()" class="text-[11px] text-red-600 underline pb-2">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- INFO DOA RESTU & RSVP --}}
        <section class="bg-alabaster border border-hairline p-5 rounded-xl text-xs text-obsidian/80 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="font-semibold text-obsidian">{{ $isRoyalEthnic ? '7' : '5' }}. {{ $isBudiSiti ? 'Konfirmasi Kehadiran (RSVP) & Ucapan' : ($isMarlon ? 'Konfirmasi Kehadiran, Ucapan & AI Wish Formatter' : 'Doa Restu & Ucapan Tamu') }} (Otomatis Aktif)</p>
                <p class="mt-0.5">Tamu bisa langsung mengisi konfirmasi kehadiran & ucapan di halaman undangan. Semua data masuk ke menu Rekap.</p>
            </div>
            <a href="{{ route('customer.recap.index', $invitation->id) }}" class="px-4 py-2 rounded-lg border border-obsidian text-[11px] uppercase tracking-wider hover:bg-obsidian hover:text-ivory transition">
                Lihat Ucapan Masuk
            </a>
        </section>

        <div class="sticky bottom-4 z-20 flex justify-end">
            <button type="submit" class="px-8 py-3.5 bg-obsidian text-ivory text-xs uppercase tracking-[0.2em] rounded-xl shadow-lg hover:bg-terracotta transition">
                Simpan Semua Perubahan Undangan
            </button>
        </div>
    </form>

    @if($isRoyalEthnic)
        <script>
            let storyIndex = {{ count($stories) }};
            let walletIndex = {{ count($wallets) }};

            function addStoryRow() {
                const container = document.getElementById('story-rows');
                const idx = storyIndex++;
                const html = `
                    <div class="story-row p-4 bg-white border border-hairline rounded-xl space-y-2.5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Judul Momen</label>
                                <input type="text" name="love_stories[${idx}][judul]" placeholder="Contoh: Tunangan" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Lokasi & Tahun</label>
                                <input type="text" name="love_stories[${idx}][periode]" placeholder="Contoh: BINJAI, 2026" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Isi Cerita</label>
                            <textarea name="love_stories[${idx}][isi]" rows="2" placeholder="Ceritakan singkat momen tersebut..." class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm"></textarea>
                        </div>
                        <div class="text-right">
                            <button type="button" onclick="this.closest('.story-row').remove()" class="text-[11px] text-red-600 underline">Hapus Momen</button>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', html);
            }

            function addWalletRow() {
                const container = document.getElementById('wallet-rows');
                const idx = walletIndex++;
                const html = `
                    <div class="wallet-row p-4 bg-white border border-hairline rounded-xl grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Bank / E-Wallet</label>
                            <input type="text" name="wallets[${idx}][penyedia]" placeholder="BANK MANDIRI / GOPAY" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Nomor Rekening</label>
                            <input type="text" name="wallets[${idx}][no_rekening]" placeholder="1370019283746" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block text-[10px] uppercase tracking-[0.18em] text-taupe mb-1">Atas Nama</label>
                            <input type="text" name="wallets[${idx}][atas_nama]" placeholder="Nama Pemilik Rekening" class="w-full px-3 py-2 bg-alabaster/40 border border-hairline rounded-lg text-sm">
                        </div>
                        <div class="sm:col-span-1 text-right">
                            <button type="button" onclick="this.closest('.wallet-row').remove()" class="text-[11px] text-red-600 underline pb-2">Hapus</button>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', html);
            }
        </script>
    @endif
@endsection
