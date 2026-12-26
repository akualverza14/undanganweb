<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Undangan — {{ $invitation->slug }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-900 min-h-screen py-8 px-4">
    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow p-6 md:p-8 space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b pb-4">
            <div>
                <h1 class="text-2xl font-bold">Edit Undangan</h1>
                <p class="text-sm text-stone-500">Slug: /u/{{ $invitation->slug }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ url('/u/' . $invitation->slug) }}" target="_blank" class="px-4 py-2 rounded-lg bg-amber-600 text-white text-sm font-semibold">Lihat Undangan</a>
                <a href="{{ route('customer.dashboard') }}" class="px-4 py-2 rounded-lg bg-stone-200 text-stone-800 text-sm font-semibold">Kembali</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customer.invitations.update', $invitation) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- Template --}}
            <section class="space-y-3">
                <h2 class="text-lg font-bold">1. Pilih Template</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($templates as $tpl)
                        <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer {{ (int) old('template_id', $invitation->template_id) === (int) $tpl->id ? 'border-amber-600 bg-amber-50' : 'border-stone-200' }}">
                            <input type="radio" name="template_id" value="{{ $tpl->id }}" {{ (int) old('template_id', $invitation->template_id) === (int) $tpl->id ? 'checked' : '' }} class="text-amber-600">
                            <div>
                                <div class="font-semibold text-sm">{{ $tpl->nama }}</div>
                                <div class="text-xs text-stone-500">{{ $tpl->kategori }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </section>

            {{-- Data Mempelai --}}
            <section class="space-y-4">
                <h2 class="text-lg font-bold">2. Data Mempelai</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 border rounded-xl space-y-3">
                        <p class="font-semibold text-sm">Mempelai Pria</p>
                        <input type="text" name="panggilan_pria" value="{{ old('panggilan_pria', $invitation->panggilan_pria) }}" placeholder="Nama Panggilan Pria" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="text" name="nama_lengkap_pria" value="{{ old('nama_lengkap_pria', $invitation->nama_lengkap_pria) }}" placeholder="Nama Lengkap Pria" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="text" name="ortu_pria" value="{{ old('ortu_pria', $invitation->ortu_pria) }}" placeholder="Orang Tua Pria" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="file" name="foto_pria" accept="image/*" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div class="p-4 border rounded-xl space-y-3">
                        <p class="font-semibold text-sm">Mempelai Wanita</p>
                        <input type="text" name="panggilan_wanita" value="{{ old('panggilan_wanita', $invitation->panggilan_wanita) }}" placeholder="Nama Panggilan Wanita" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="text" name="nama_lengkap_wanita" value="{{ old('nama_lengkap_wanita', $invitation->nama_lengkap_wanita) }}" placeholder="Nama Lengkap Wanita" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="text" name="ortu_wanita" value="{{ old('ortu_wanita', $invitation->ortu_wanita) }}" placeholder="Orang Tua Wanita" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="file" name="foto_wanita" accept="image/*" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="date" name="tanggal_acara" value="{{ old('tanggal_acara', optional($invitation->tanggal_acara)->format('Y-m-d') ?? $invitation->tanggal_acara) }}" class="border rounded-lg px-3 py-2 text-sm">
                    <input type="text" name="lokasi" value="{{ old('lokasi', $invitation->lokasi) }}" placeholder="Alamat Utama / Kirim Kado" class="border rounded-lg px-3 py-2 text-sm">
                    <input type="text" name="link_musik" value="{{ old('link_musik', $invitation->link_musik) }}" placeholder="URL / Path Musik MP3" class="border rounded-lg px-3 py-2 text-sm">
                </div>
            </section>

            {{-- Rangkaian Acara --}}
            @php
                $events = $invitation->events ?? collect();
                $ev0 = $events->first();
                $ev1 = $events->skip(1)->first();
            @endphp
            <section class="space-y-4">
                <h2 class="text-lg font-bold">3. Rangkaian Acara</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 border rounded-xl space-y-2.5">
                        <p class="font-semibold text-sm">Acara 1 (Akad Nikah)</p>
                        <input type="text" name="events[0][judul]" value="{{ old('events.0.judul', $ev0->judul ?? 'Akad Nikah') }}" placeholder="Judul Acara" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="date" name="events[0][tanggal]" value="{{ old('events.0.tanggal', $ev0->tanggal ?? '') }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="text" name="events[0][waktu]" value="{{ old('events.0.waktu', $ev0->waktu ?? '08.00 - 10.00 WIB') }}" placeholder="Waktu" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="text" name="events[0][lokasi]" value="{{ old('events.0.lokasi', $ev0->lokasi ?? $invitation->lokasi_akad) }}" placeholder="Nama Gedung / Lokasi" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <textarea name="events[0][alamat]" rows="2" placeholder="Alamat Lengkap" class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('events.0.alamat', $ev0->alamat ?? $invitation->lokasi) }}</textarea>
                        <input type="url" name="events[0][link_maps]" value="{{ old('events.0.link_maps', $ev0->link_maps ?? '') }}" placeholder="Link Google Maps" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div class="p-4 border rounded-xl space-y-2.5">
                        <p class="font-semibold text-sm">Acara 2 (Resepsi Pernikahan)</p>
                        <input type="text" name="events[1][judul]" value="{{ old('events.1.judul', $ev1->judul ?? 'Resepsi Pernikahan') }}" placeholder="Judul Acara" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="date" name="events[1][tanggal]" value="{{ old('events.1.tanggal', $ev1->tanggal ?? '') }}" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="text" name="events[1][waktu]" value="{{ old('events.1.waktu', $ev1->waktu ?? '11.00 - 15.00 WIB') }}" placeholder="Waktu" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <input type="text" name="events[1][lokasi]" value="{{ old('events.1.lokasi', $ev1->lokasi ?? $invitation->lokasi_resepsi) }}" placeholder="Nama Gedung / Lokasi" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <textarea name="events[1][alamat]" rows="2" placeholder="Alamat Lengkap" class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('events.1.alamat', $ev1->alamat ?? $invitation->lokasi) }}</textarea>
                        <input type="url" name="events[1][link_maps]" value="{{ old('events.1.link_maps', $ev1->link_maps ?? '') }}" placeholder="Link Google Maps" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
            </section>

            {{-- Perjalanan Cinta --}}
            @php
                $stories = ($invitation->loveStories ?? collect())->values();
                $defaultStories = [
                    ['judul' => 'Kenalan', 'lokasi_tahun' => 'KAMPUS, 2025', 'deskripsi' => 'Berawal dari kerja kelompok bareng dan sering main game bareng, menjadi awal mula perkenalan kami yang tak terduga.'],
                    ['judul' => 'Jadian', 'lokasi_tahun' => 'KAMPUS, 2026', 'deskripsi' => 'Setelah setahun saling mengenal karakter dan sikap masing-masing, kami memutuskan untuk melangkah bersama dalam satu tujuan yang serius.'],
                    ['judul' => 'Tunangan', 'lokasi_tahun' => 'BINJAI, 2036', 'deskripsi' => 'Di hadapan kedua keluarga besar, niat baik itu diikat secara resmi dalam prosesi lamaran penuh haru, restu, dan kebahagiaan.'],
                    ['judul' => 'Menikah', 'lokasi_tahun' => 'BINJAI, FEBRUARI 2038', 'deskripsi' => 'InsyaAllah pada 2 Februari 2038, kami akan mengikrarkan janji suci pernikahan untuk membangun keluarga yang sakinah, mawaddah, warahmah.'],
                ];
            @endphp
            <section class="space-y-4">
                <h2 class="text-lg font-bold">4. Perjalanan Cinta (Our Love Story)</h2>
                <div class="space-y-3">
                    @for ($i = 0; $i < 4; $i++)
                        @php $st = $stories->get($i); @endphp
                        <div class="p-4 border rounded-xl grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="text" name="love_stories[{{ $i }}][judul]" value="{{ old("love_stories.$i.judul", $st->judul ?? $defaultStories[$i]['judul']) }}" placeholder="Judul Cerita" class="border rounded-lg px-3 py-2 text-sm">
                            <input type="text" name="love_stories[{{ $i }}][lokasi_tahun]" value="{{ old("love_stories.$i.lokasi_tahun", $st->lokasi_tahun ?? $defaultStories[$i]['lokasi_tahun']) }}" placeholder="Lokasi, Tahun" class="border rounded-lg px-3 py-2 text-sm">
                            <textarea name="love_stories[{{ $i }}][deskripsi]" rows="2" placeholder="Deskripsi cerita" class="md:col-span-2 border rounded-lg px-3 py-2 text-sm">{{ old("love_stories.$i.deskripsi", $st->deskripsi ?? $defaultStories[$i]['deskripsi']) }}</textarea>
                        </div>
                    @endfor
                </div>
            </section>

            {{-- Kado Digital --}}
            @php
                $wallets = ($invitation->wallets ?? collect())->values();
            @endphp
            <section class="space-y-4">
                <h2 class="text-lg font-bold">5. Rekening Kado Digital</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @for ($i = 0; $i < 2; $i++)
                        @php $wl = $wallets->get($i); @endphp
                        <div class="p-4 border rounded-xl space-y-2.5">
                            <input type="text" name="wallets[{{ $i }}][bank]" value="{{ old("wallets.$i.bank", $wl->bank ?? ($i === 0 ? 'BANK BCA' : 'BANK MANDIRI')) }}" placeholder="Nama Bank" class="w-full border rounded-lg px-3 py-2 text-sm">
                            <input type="text" name="wallets[{{ $i }}][no_rekening]" value="{{ old("wallets.$i.no_rekening", $wl->no_rekening ?? '') }}" placeholder="Nomor Rekening" class="w-full border rounded-lg px-3 py-2 text-sm">
                            <input type="text" name="wallets[{{ $i }}][atas_nama]" value="{{ old("wallets.$i.atas_nama", $wl->atas_nama ?? '') }}" placeholder="Atas Nama" class="w-full border rounded-lg px-3 py-2 text-sm">
                        </div>
                    @endfor
                </div>
            </section>

            {{-- Galeri & Thumbnail --}}
            <section class="space-y-4">
                <h2 class="text-lg font-bold">6. Thumbnail & Galeri Foto</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Thumbnail</label>
                        <input type="file" name="thumbnail" accept="image/*" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tambah Foto Galeri (Maks. 10)</label>
                        <input type="file" name="galleries[]" multiple accept="image/*" class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
            </section>

            <div class="flex justify-end pt-4 border-t">
                <button type="submit" class="px-6 py-3 rounded-xl bg-stone-900 text-amber-300 font-bold text-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>