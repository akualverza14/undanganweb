@extends('layouts.dashboard')

@section('title', 'Buat Undangan Baru')
@section('header', 'Buat Undangan Baru')

@section('content')
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    @php
        $templateCollection = collect($templates ?? []);

        $findTemplateByKeyword = function (array $keywords) use ($templateCollection) {
            return $templateCollection->first(function ($t) use ($keywords) {
                $slug = strtolower((string) ($t->slug ?? ''));
                $nama = strtolower((string) ($t->nama ?? ($t->judul ?? '')));
                foreach ($keywords as $kw) {
                    $needle = strtolower($kw);
                    if ($slug === $needle || str_contains($slug, $needle) || str_contains($nama, $needle)) {
                        return true;
                    }
                }
                return false;
            });
        };

        $royalTpl  = $findTemplateByKeyword(['royal-ethnic', 'royal ethnic', 'eza']);
        $budiTpl   = $findTemplateByKeyword(['budi-siti', 'budi', 'siti']);
        $marlonTpl = $findTemplateByKeyword(['marlon-lastiar', 'marlon', 'lastiar', 'sora', 'monochrome']);

        $firstDbId = optional($templateCollection->first())->id;
        $royalId   = (string) ($royalTpl->id ?? ($firstDbId ?? '1'));
        $budiId    = (string) ($budiTpl->id ?? ($firstDbId ?? '2'));
        $marlonId  = (string) ($marlonTpl->id ?? ($firstDbId ?? '3'));

        $catalogOptions = collect([
            [
                'id' => $royalId,
                'slug' => 'royal-ethnic',
                'judul' => 'Eza & Nailah',
                'sub' => 'Adat & Nusantara',
                'deskripsi' => $royalTpl->deskripsi ?? 'Nuansa marun & aksen emas etnik dengan ornamen klasik.',
            ],
            [
                'id' => $budiId,
                'slug' => 'budi-siti',
                'judul' => 'Budi & Siti',
                'sub' => 'Klasik Editorial',
                'deskripsi' => $budiTpl->deskripsi ?? 'Nuansa navy & aksen emas elegan dengan countdown, galeri, dan RSVP.',
            ],
            [
                'id' => $marlonId,
                'slug' => 'marlon-lastiar',
                'judul' => 'Marlon & Lastiar',
                'sub' => 'Minimalis & Modern',
                'deskripsi' => $marlonTpl->deskripsi ?? 'Nuansa coklat hangat & krem editorial yang klasik dan intim.',
            ],
        ]);

        $requestedTemplate = strtolower((string) request('template', old('template_id', '')));
        $defaultSelected = old('template_id');

        if (!$defaultSelected) {
            if (!empty($selectedTemplateId)) {
                $defaultSelected = (string) $selectedTemplateId;
            } elseif ($requestedTemplate) {
                $matched = $catalogOptions->first(function ($opt) use ($requestedTemplate) {
                    return strtolower((string) $opt['id']) === $requestedTemplate
                        || strtolower((string) $opt['slug']) === $requestedTemplate
                        || str_contains(strtolower((string) $opt['judul']), $requestedTemplate);
                });
                $defaultSelected = $matched ? (string) $matched['id'] : $royalId;
            } else {
                $defaultSelected = $royalId;
            }
        }

        $isRoyalSelected = (string) $defaultSelected === (string) $royalId;
    @endphp

    <div class="max-w-3xl bg-ivory border border-hairline p-6 sm:p-8">
        <div class="mb-6 p-4 bg-alabaster border border-hairline text-xs">
            Simpan undangan sebagai <strong>Draft</strong> terlebih dahulu (tidak memotong kuota di awal), lalu aktifkan melalui checkout QRIS. Masa tayang aktif selama <strong>4 Bulan</strong>.
        </div>

        <form action="{{ route('customer.invitations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-2">Pilih Desain Template *</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($catalogOptions as $opt)
                        @php
                            $optId = (string) $opt['id'];
                            $isChecked = (string) $defaultSelected === $optId;
                        @endphp
                        <label class="border {{ $isChecked ? 'border-obsidian bg-alabaster/60' : 'border-hairline' }} p-4 cursor-pointer hover:border-obsidian flex items-start gap-3">
                            <input type="radio" name="template_id" value="{{ $optId }}" {{ $isChecked ? 'checked' : '' }} class="mt-1 template-radio">
                            <div>
                                <p class="font-serif text-lg">
                                    {{ $opt['judul'] }}
                                    @if(!empty($opt['sub']))
                                        <span class="text-[11px] text-taupe font-sans">({{ $opt['sub'] }})</span>
                                    @endif
                                </p>
                                <p class="text-[11px] text-taupe">{{ $opt['deskripsi'] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1.5">Judul Undangan</label>
                <input type="text" name="judul_undangan" value="{{ old('judul_undangan') }}" placeholder="Contoh: The Wedding of Romeo & Juliet" class="w-full px-4 py-2.5 bg-alabaster/60 border border-hairline text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-hairline">
                <div class="space-y-3">
                    <h3 class="font-serif text-xl">Mempelai Pria</h3>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Nama Lengkap Pria *</label>
                        <input type="text" name="nama_lengkap_pria" value="{{ old('nama_lengkap_pria') }}" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Nama Panggilan *</label>
                        <input type="text" name="panggilan_pria" value="{{ old('panggilan_pria') }}" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Nama Orang Tua *</label>
                        <input type="text" name="ortu_pria" value="{{ old('ortu_pria') }}" placeholder="Putra dari Bpk. ... & Ibu ..." required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Foto Mempelai Pria (Maks. 2MB)</label>
                        <input type="file" name="foto_pria" accept="image/jpg,image/jpeg,image/png,image/webp" class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-xs">
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="font-serif text-xl">Mempelai Wanita</h3>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Nama Lengkap Wanita *</label>
                        <input type="text" name="nama_lengkap_wanita" value="{{ old('nama_lengkap_wanita') }}" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Nama Panggilan *</label>
                        <input type="text" name="panggilan_wanita" value="{{ old('panggilan_wanita') }}" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Nama Orang Tua *</label>
                        <input type="text" name="ortu_wanita" value="{{ old('ortu_wanita') }}" placeholder="Putri dari Bpk. ... & Ibu ..." required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Foto Mempelai Wanita (Maks. 2MB)</label>
                        <input type="file" name="foto_wanita" accept="image/jpg,image/jpeg,image/png,image/webp" class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-xs">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-hairline">
                <div id="thumbnail-field-wrapper" data-royal-id="{{ $royalId }}" class="{{ $isRoyalSelected ? 'hidden' : '' }}">
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Thumbnail Undangan *</label>
                    <input type="file" id="thumbnail-input" name="thumbnail" accept="image/jpg,image/jpeg,image/png,image/webp" {{ $isRoyalSelected ? '' : 'required' }} class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-xs">
                </div>
                <div class="{{ $isRoyalSelected ? 'sm:col-span-2' : '' }}" id="music-field-wrapper">
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Link Musik (Opsional)</label>
                    <input type="url" name="link_musik" value="{{ old('link_musik') }}" placeholder="https://..." class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-hairline">
                <div class="space-y-3">
                    <h3 class="font-serif text-xl">Akad</h3>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Tanggal Akad *</label>
                        <input type="date" name="akad_tanggal" min="2020-01-01" max="2100-12-31" value="{{ old('akad_tanggal') }}" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Jam Akad *</label>
                        <input type="text" name="akad_jam" value="{{ old('akad_jam') }}" placeholder="08.00 WIB" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Alamat Akad *</label>
                        <input type="text" name="akad_alamat" value="{{ old('akad_alamat') }}" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="font-serif text-xl">Resepsi</h3>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Tanggal Resepsi *</label>
                        <input type="date" name="resepsi_tanggal" min="2020-01-01" max="2100-12-31" value="{{ old('resepsi_tanggal') }}" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Jam Resepsi *</label>
                        <input type="text" name="resepsi_jam" value="{{ old('resepsi_jam') }}" placeholder="11.00 - 14.00 WIB" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1">Alamat Resepsi *</label>
                        <input type="text" name="resepsi_alamat" value="{{ old('resepsi_alamat') }}" required class="w-full px-3 py-2 bg-alabaster/60 border border-hairline text-sm">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 bg-obsidian text-ivory text-[10px] uppercase tracking-[0.22em] hover:bg-terracotta transition-colors">
                Simpan Draft Undangan
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const wrapper = document.getElementById('thumbnail-field-wrapper');
            const input = document.getElementById('thumbnail-input');
            const musicWrapper = document.getElementById('music-field-wrapper');
            const radios = document.querySelectorAll('.template-radio');

            if (!wrapper || !input || radios.length === 0) return;

            const royalId = String(wrapper.dataset.royalId || '');

            function syncThumbnailVisibility() {
                const checked = document.querySelector('.template-radio:checked');
                const isRoyal = checked && String(checked.value) === royalId;

                if (isRoyal) {
                    wrapper.classList.add('hidden');
                    input.required = false;
                    input.value = '';
                    if (musicWrapper) musicWrapper.classList.add('sm:col-span-2');
                } else {
                    wrapper.classList.remove('hidden');
                    input.required = true;
                    if (musicWrapper) musicWrapper.classList.remove('sm:col-span-2');
                }
            }

            syncThumbnailVisibility();
            radios.forEach((radio) => {
                radio.addEventListener('change', syncThumbnailVisibility);
            });
        });
    </script>
@endsection