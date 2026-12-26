<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invitation->judul ?? trim(($invitation->panggilan_pria ?? '') . ' & ' . ($invitation->panggilan_wanita ?? '')) ?: 'Undangan Pernikahan' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html, body {
            scroll-behavior: smooth;
        }
        .invitation-cover-hidden {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s ease;
        }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 overflow-hidden">
    @php
        $pria = $invitation->panggilan_pria ?? $invitation->nama_lengkap_pria ?? 'Mempelai Pria';
        $wanita = $invitation->panggilan_wanita ?? $invitation->nama_lengkap_wanita ?? 'Mempelai Wanita';
        $guestName = request()->query('to', 'Tamu Undangan');
        $musicUrl = $invitation->link_musik ?? null;
    @endphp

    {{-- Cover / Sampul Undangan --}}
    <div id="invitation-cover" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/95 text-stone-100 px-6">
        <div class="relative z-10 max-w-md w-full text-center space-y-6">
            <p class="text-xs uppercase tracking-[0.3em] text-stone-300">The Wedding Of</p>
            <h1 class="text-4xl font-serif tracking-wide">{{ $pria }} & {{ $wanita }}</h1>
            <div class="space-y-1 text-sm text-stone-300">
                <p>Kepada Yth.</p>
                <p class="text-base font-semibold text-white">{{ $guestName }}</p>
            </div>
            <button
                type="button"
                id="btnBukaUndangan"
                onclick="openInvitation()"
                class="relative z-50 pointer-events-auto inline-flex items-center justify-center px-7 py-3 rounded-full bg-amber-600 hover:bg-amber-500 text-white text-sm font-medium tracking-wide cursor-pointer transition"
            >
                Buka Undangan
            </button>
        </div>
    </div>

    {{-- Konten Utama Undangan --}}
    <main id="invitation-content" class="min-h-screen py-16 px-4 max-w-3xl mx-auto space-y-10">
        <section class="bg-white border border-stone-200 rounded-2xl p-8 text-center space-y-3 shadow-sm">
            <p class="text-xs uppercase tracking-[0.25em] text-stone-500">Undangan Pernikahan</p>
            <h2 class="text-3xl font-serif text-stone-900">{{ $invitation->nama_lengkap_pria ?? $pria }} & {{ $invitation->nama_lengkap_wanita ?? $wanita }}</h2>
            <p class="text-sm text-stone-600">
                {{ $invitation->ortu_pria ?? '-' }} • {{ $invitation->ortu_wanita ?? '-' }}
            </p>
        </section>

        <section class="bg-white border border-stone-200 rounded-2xl p-8 space-y-4 shadow-sm">
            <h3 class="text-xl font-serif text-stone-900 border-b border-stone-100 pb-2">Waktu & Lokasi Acara</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-xl bg-stone-50">
                    <p class="font-semibold text-stone-800">Akad</p>
                    <p class="text-stone-600 mt-1">{{ $invitation->tanggal_akad ?? $invitation->tanggal_acara ?? '-' }}</p>
                    <p class="text-stone-500 mt-1">{{ $invitation->lokasi_akad ?? $invitation->lokasi ?? '-' }}</p>
                </div>
                <div class="p-4 rounded-xl bg-stone-50">
                    <p class="font-semibold text-stone-800">Resepsi</p>
                    <p class="text-stone-600 mt-1">{{ $invitation->tanggal_resepsi ?? $invitation->tanggal_acara ?? '-' }}</p>
                    <p class="text-stone-500 mt-1">{{ $invitation->lokasi_resepsi ?? $invitation->lokasi ?? '-' }}</p>
                </div>
            </div>
        </section>

        @if (!empty($invitation->galleries) && count($invitation->galleries) > 0)
            <section class="bg-white border border-stone-200 rounded-2xl p-8 space-y-4 shadow-sm">
                <h3 class="text-xl font-serif text-stone-900 border-b border-stone-100 pb-2">Galeri</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach ($invitation->galleries as $gallery)
                        @php
                            $imgPath = $gallery->path ?? $gallery->foto ?? $gallery->image ?? null;
                        @endphp
                        @if ($imgPath)
                            <img src="{{ asset('storage/' . ltrim($imgPath, '/')) }}" alt="Galeri" class="w-full h-44 object-cover rounded-xl">
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        <section class="bg-white border border-stone-200 rounded-2xl p-8 space-y-5 shadow-sm">
            <h3 class="text-xl font-serif text-stone-900 border-b border-stone-100 pb-2">Ucapan & Doa</h3>
            @if (session('success'))
                <div class="p-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('invitation.wish', $invitation->slug) }}" method="POST" class="space-y-3">
                @csrf
                <input type="text" name="nama_pengirim" required placeholder="Nama Anda" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
                <textarea name="ucapan" rows="3" required placeholder="Tulis ucapan & doa restu" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm"></textarea>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-stone-900 text-white text-sm hover:bg-stone-800">
                    Kirim Ucapan
                </button>
            </form>

            @if (!empty($invitation->wishes) && count($invitation->wishes) > 0)
                <div class="space-y-3 pt-4 border-t border-stone-100">
                    @foreach ($invitation->wishes as $wish)
                        <div class="p-3 rounded-lg bg-stone-50 text-sm">
                            <p class="font-semibold text-stone-800">{{ $wish->nama_pengirim ?? 'Tamu' }}</p>
                            <p class="text-stone-600 mt-1">{{ $wish->ucapan ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    @if ($musicUrl)
        <audio id="bg-music" loop preload="none">
            <source src="{{ str_starts_with($musicUrl, 'http') ? $musicUrl : asset('storage/' . ltrim($musicUrl, '/')) }}">
        </audio>
    @endif

    <script>
        (function () {
            function openInvitation() {
                var cover =
                    document.getElementById('invitation-cover') ||
                    document.getElementById('cover') ||
                    document.querySelector('[data-invitation-cover]') ||
                    document.querySelector('.invitation-cover');

                if (cover) {
                    cover.classList.add('invitation-cover-hidden');
                    cover.style.pointerEvents = 'none';
                    setTimeout(function () {
                        cover.style.display = 'none';
                    }, 350);
                }

                document.body.classList.remove('overflow-hidden');
                document.documentElement.classList.remove('overflow-hidden');
                document.body.style.overflow = 'auto';
                document.documentElement.style.overflow = 'auto';

                var audio = document.getElementById('bg-music') || document.querySelector('audio');
                if (audio && typeof audio.play === 'function') {
                    audio.play().catch(function () {});
                }
            }

            window.openInvitation = openInvitation;

            document.addEventListener('DOMContentLoaded', function () {
                var btn = document.getElementById('btnBukaUndangan');
                if (btn) {
                    btn.addEventListener('click', function (e) {
                        e.preventDefault();
                        openInvitation();
                    });
                }
            });
        })();
    </script>
</body>
</html>