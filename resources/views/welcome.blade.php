<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENAI Invitation — Curated Digital Wedding Invitations</title>

    <!-- Google Fonts: Cormorant Garamond, Plus Jakarta Sans & Great Vibes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        script: ['"Great Vibes"', 'cursive'],
                    },
                    colors: {
                        ivory: '#FAF8F5',
                        alabaster: '#F2EFE9',
                        obsidian: '#161614',
                        taupe: '#7C756C',
                        terracotta: '#9E5B40',
                        hairline: '#E5E0D8',
                    }
                }
            }
        }
    </script>

    <!-- GSAP & ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <style>
        html {
            scroll-padding-top: 96px;
        }
        body {
            background-color: #FAF8F5;
            color: #161614;
            -webkit-font-smoothing: antialiased;
        }
        .paper-texture {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 10;
            opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        }
        .line-mask {
            display: block;
            overflow: hidden;
            padding-bottom: 0.08em;
        }
        .line-reveal {
            display: block;
            will-change: transform, opacity;
        }
        .royal-cover-preview {
            background-color: #2B070C;
            background-image: radial-gradient(circle at 50% 35%, rgba(92, 16, 26, 0.72) 0%, rgba(28, 4, 7, 0.96) 100%),
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23D4AF37' stroke-opacity='0.11' stroke-width='1'%3E%3Cpath d='M30 0L60 30L30 60L0 30Z'/%3E%3Ccircle cx='30' cy='30' r='8'/%3E%3C/g%3E%3C/svg%3E");
        }
        .budi-save-date-preview {
            background-color: #051629;
            background-image:
                radial-gradient(circle at 82% 22%, rgba(96, 138, 178, 0.24) 0%, rgba(5, 22, 41, 0) 48%),
                radial-gradient(circle at 88% 78%, rgba(110, 148, 184, 0.22) 0%, rgba(5, 22, 41, 0) 52%),
                linear-gradient(135deg, #041222 0%, #071D35 55%, #04101E 100%);
        }
        .marlon-cover-preview {
            background: radial-gradient(circle at 28% 22%, #673E29 0%, #52301F 52%, #3F2214 100%);
        }
    </style>
</head>
<body class="font-sans selection:bg-obsidian selection:text-ivory overflow-x-hidden">

    <div class="paper-texture"></div>

    @php
        $waAdmin = '6283166710875';
        $waCs    = '6289656610607';
        $waTextDefault = urlencode('Halo Admin ENAI Invitation, saya ingin bertanya mengenai pembuatan undangan pernikahan digital.');

        $mapEmbedUrl = 'https://maps.google.com/maps?q=STMIK%20Kaputama%20Jl.%20Veteran%20Binjai&t=&z=16&ie=UTF8&iwloc=&output=embed';
        try {
            if (class_exists('\App\Models\Setting')) {
                $mapEmbedUrl = \App\Models\Setting::getValue('studio_map_embed', $mapEmbedUrl);
            }
        } catch (\Throwable $e) {
        }

        $homeUrl      = \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/');
        $dashboardUrl = \Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : url('/dashboard');
        $loginUrl     = \Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login');
        $registerUrl  = \Illuminate\Support\Facades\Route::has('register') ? route('register') : url('/register');

        $royalViewUrl = \Illuminate\Support\Facades\Route::has('invitation.royal-ethnic')
            ? route('invitation.royal-ethnic')
            : (\Illuminate\Support\Facades\Route::has('template.demo') ? route('template.demo', 'royal-ethnic') : url('/royal-ethnic'));

        $budiViewUrl = \Illuminate\Support\Facades\Route::has('invitation.budi-siti')
            ? route('invitation.budi-siti')
            : (\Illuminate\Support\Facades\Route::has('template.demo') ? route('template.demo', 'budi-siti') : url('/budi-siti'));

        $marlonViewUrl = \Illuminate\Support\Facades\Route::has('invitation.marlon-lastiar')
            ? route('invitation.marlon-lastiar')
            : url('/marlon-lastiar');

        $makeDemoUrl = function ($slug) {
            if ($slug === 'royal-ethnic') {
                return \Illuminate\Support\Facades\Route::has('invitation.royal-ethnic')
                    ? route('invitation.royal-ethnic')
                    : url('/royal-ethnic');
            }
            if (in_array($slug, ['budi-siti', 'undangan-budi-siti'], true)) {
                return \Illuminate\Support\Facades\Route::has('invitation.budi-siti')
                    ? route('invitation.budi-siti')
                    : url('/budi-siti');
            }
            if (in_array($slug, ['marlon-lastiar', 'sora-monochrome'], true)) {
                return \Illuminate\Support\Facades\Route::has('invitation.marlon-lastiar')
                    ? route('invitation.marlon-lastiar')
                    : url('/marlon-lastiar');
            }
            if (\Illuminate\Support\Facades\Route::has('template.demo')) {
                return route('template.demo', $slug);
            }
            return url('/template/' . $slug);
        };

        $makeOrderUrl = function ($templateSlug) {
            if (\Illuminate\Support\Facades\Route::has('customer.invitations.create')) {
                return route('customer.invitations.create', ['template' => $templateSlug]);
            }
            return url('/invitations/create?template=' . $templateSlug);
        };

        $fallbackImages = [
            'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=650&q=80',
            'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=650&q=80',
            'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=650&q=80',
        ];

        $rawTemplates = collect($templates ?? []);

        $royalTpl = $rawTemplates->first(function ($t) {
            $slug = strtolower((string) ($t->slug ?? ''));
            $nama = strtolower((string) ($t->nama ?? $t->judul ?? ''));
            return $slug === 'royal-ethnic' || str_contains($nama, 'royal ethnic');
        });
        $royalOrderSlug = $royalTpl->slug ?? 'royal-ethnic';
        $royalPrice = (int) ($royalTpl->harga ?? ($royalTpl->price ?? 129000));

        $budiTpl = $rawTemplates->first(function ($t) {
            $slug = strtolower((string) ($t->slug ?? ''));
            $nama = strtolower((string) ($t->nama ?? $t->judul ?? ''));
            return in_array($slug, ['budi-siti', 'undangan-budi-siti'], true)
                || str_contains($nama, 'budi')
                || str_contains($nama, 'siti');
        });
        $budiOrderSlug = $budiTpl->slug ?? 'budi-siti';
        $budiPrice = (int) ($budiTpl->harga ?? ($budiTpl->price ?? 129000));

        $marlonTpl = $rawTemplates->first(function ($t) {
            $slug = strtolower((string) ($t->slug ?? ''));
            $nama = strtolower((string) ($t->nama ?? $t->judul ?? ''));
            return in_array($slug, ['marlon-lastiar', 'sora-monochrome'], true)
                || str_contains($nama, 'marlon')
                || str_contains($nama, 'lastiar');
        });
        $marlonOrderSlug = $marlonTpl->slug ?? 'marlon-lastiar';
        $marlonPrice = (int) ($marlonTpl->harga ?? ($marlonTpl->price ?? 129000));

        $activeCatalogs = collect([
            [
                'judul' => 'Eza & Nailah',
                'sub_label' => 'Adat & Nusantara',
                'cover_type' => 'royal',
                'thumbnail' => null,
                'harga' => $royalPrice > 0 ? $royalPrice : 129000,
                'view_url' => $royalViewUrl,
                'order_slug' => $royalOrderSlug,
            ],
            [
                'judul' => 'Budi & Siti',
                'sub_label' => 'Klasik Editorial',
                'cover_type' => 'budi_save_date',
                'thumbnail' => null,
                'harga' => $budiPrice > 0 ? $budiPrice : 129000,
                'view_url' => $budiViewUrl,
                'order_slug' => $budiOrderSlug,
            ],
            [
                'judul' => 'Marlon & Lastiar',
                'sub_label' => 'Minimalis & Modern',
                'cover_type' => 'marlon_lastiar',
                'thumbnail' => null,
                'harga' => $marlonPrice > 0 ? $marlonPrice : 129000,
                'view_url' => $marlonViewUrl,
                'order_slug' => $marlonOrderSlug,
            ],
        ]);

        $filterMapping = [
            0 => ['slug' => 'adat',   'label' => 'Adat & Nusantara'],
            1 => ['slug' => 'klasik', 'label' => 'Klasik Editorial'],
            2 => ['slug' => 'modern', 'label' => 'Minimalis & Modern'],
        ];
    @endphp

    <!-- 1. NAVBAR UTAMA -->
    <header class="sticky top-0 z-50 bg-ivory/95 backdrop-blur-md border-b border-hairline">
        <div class="max-w-[1440px] mx-auto px-6 md:px-14 h-20 flex items-center justify-between relative z-50">
            <a href="{{ $homeUrl }}" class="inline-flex flex-col items-center text-center leading-none group shrink-0">
                <span class="font-serif text-2xl sm:text-3xl tracking-[0.32em] pl-[0.32em] uppercase font-normal text-obsidian">
                    ENAI
                </span>
                <span class="text-[8px] sm:text-[9px] uppercase tracking-[0.36em] pl-[0.36em] text-taupe mt-1">
                    Invitation
                </span>
            </a>

            <nav id="main-nav-group" class="relative hidden md:flex items-center gap-2">
                <div id="main-nav-pill" class="pointer-events-none absolute top-0 left-0 bg-obsidian rounded-full transition-all duration-300 ease-out opacity-0"></div>

                <a href="#beranda" class="main-nav-link relative z-10 px-5 py-2 rounded-full text-[10px] uppercase tracking-[0.22em] transition-colors duration-300 text-ivory font-medium whitespace-nowrap">
                    Beranda
                </a>
                <a href="#katalog" class="main-nav-link relative z-10 px-5 py-2 rounded-full text-[10px] uppercase tracking-[0.22em] transition-colors duration-300 text-obsidian/75 whitespace-nowrap">
                    Katalog
                </a>
                <a href="#tentang" class="main-nav-link relative z-10 px-5 py-2 rounded-full text-[10px] uppercase tracking-[0.22em] transition-colors duration-300 text-obsidian/75 whitespace-nowrap">
                    Tentang
                </a>
                <a href="#contact" class="main-nav-link relative z-10 px-5 py-2 rounded-full text-[10px] uppercase tracking-[0.22em] transition-colors duration-300 text-obsidian/75 whitespace-nowrap">
                    Hubungi Kami
                </a>
            </nav>

            <div class="flex items-center gap-3 shrink-0">
                @auth
                    <a href="{{ $dashboardUrl }}" class="bg-obsidian text-ivory px-6 py-2.5 rounded-full text-[10px] uppercase tracking-[0.22em] hover:bg-terracotta transition-colors duration-300 whitespace-nowrap">
                        Dashboard
                    </a>
                @else
                    <a href="{{ $loginUrl }}" class="bg-obsidian text-ivory px-6 py-2.5 rounded-full text-[10px] uppercase tracking-[0.22em] hover:bg-terracotta transition-colors duration-300 whitespace-nowrap">
                        Masuk / Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- 2. HERO SECTION -->
    <section id="beranda" class="relative z-20 pt-8 pb-16 md:pt-10 md:pb-24 border-b border-hairline">
        <div class="max-w-[1440px] mx-auto px-6 md:px-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-start">

                <div class="lg:col-span-6 space-y-6">
                    <h1 class="font-serif text-5xl sm:text-6xl xl:text-[4.6rem] leading-[1.03] font-light tracking-tight text-obsidian">
                        <span class="line-mask">
                            <span class="line-reveal gsap-title">Bagikan Kabar</span>
                        </span>
                        <span class="line-mask">
                            <span class="line-reveal gsap-title">Bahagia Anda</span>
                        </span>
                        <span class="line-mask">
                            <span class="line-reveal gsap-title">dengan Cara yang</span>
                        </span>
                        <span class="line-mask">
                            <span class="line-reveal gsap-title italic text-terracotta">Lebih Bermakna.</span>
                        </span>
                    </h1>

                    <p class="gsap-hero text-sm sm:text-base text-obsidian/65 max-w-md font-light leading-relaxed">
                        Sambut orang-orang terkasih dengan kesan pertama yang tak terlupakan. Perpaduan estetika editorial yang tenang, tautan khusus untuk setiap nama tamu, dan pencatatan RSVP otomatis dalam satu genggaman.
                    </p>

                    <div class="gsap-hero flex flex-wrap items-center gap-4 pt-2">
                        <a href="#katalog" class="bg-obsidian text-ivory px-7 py-3.5 rounded-full text-[10px] uppercase tracking-[0.24em] hover:bg-terracotta transition-colors duration-300">
                            Jelajahi Katalog
                        </a>
                        @auth
                            <a href="{{ $dashboardUrl }}" class="border border-obsidian text-obsidian px-7 py-3.5 rounded-full text-[10px] uppercase tracking-[0.24em] hover:bg-obsidian hover:text-ivory transition-colors duration-300">
                                Kelola Undangan
                            </a>
                        @else
                            <a href="{{ $registerUrl }}" class="border border-obsidian text-obsidian px-7 py-3.5 rounded-full text-[10px] uppercase tracking-[0.24em] hover:bg-obsidian hover:text-ivory transition-colors duration-300">
                                Buat Akun Gratis
                            </a>
                        @endauth
                    </div>

                    <div class="gsap-hero grid grid-cols-3 gap-6 pt-8 border-t border-hairline max-w-md">
                        <div>
                            <p class="font-serif text-2xl sm:text-3xl text-obsidian">4 Bulan</p>
                            <p class="text-[9px] uppercase tracking-[0.2em] text-taupe mt-1">Masa Tayang</p>
                        </div>
                        <div>
                            <p class="font-serif text-2xl sm:text-3xl text-obsidian">Unlimited</p>
                            <p class="text-[9px] uppercase tracking-[0.2em] text-taupe mt-1">Link Tamu</p>
                        </div>
                        <div>
                            <p class="font-serif text-2xl sm:text-3xl text-obsidian">Excel & PDF</p>
                            <p class="text-[9px] uppercase tracking-[0.2em] text-taupe mt-1">Rekap RSVP</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 relative">
                    <div class="gsap-hero-media relative ml-auto w-full max-w-lg aspect-[4/5] overflow-hidden bg-alabaster border border-hairline">
                        <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1000&q=80" alt="Editorial Wedding" class="w-full h-full object-cover grayscale contrast-105 hover:scale-105 transition-transform duration-1000">
                        <div class="absolute inset-0 bg-obsidian/10 pointer-events-none"></div>
                    </div>

                    <div class="gsap-hero-card hidden sm:block absolute bottom-8 left-0 xl:left-6 w-72 bg-ivory border border-hairline p-7 shadow-xl">
                        <p class="text-[9px] uppercase tracking-[0.28em] text-taupe text-center">Pernikahan</p>
                        <h3 class="font-serif text-3xl text-center text-obsidian mt-2">Arka <span class="italic text-terracotta">&</span> Naya</h3>
                        <p class="text-[11px] text-taupe text-center mt-2 leading-relaxed">
                            Sabtu, 24 Oktober 2026<br>Uluwatu, Bali
                        </p>

                        <div class="mt-5 p-3 bg-alabaster/80 border border-hairline text-center">
                            <p class="text-[8px] uppercase tracking-[0.22em] text-taupe">Kepada Yth.</p>
                            <p class="text-xs font-medium text-obsidian mt-1">Bapak/Ibu Tamu Undangan</p>
                        </div>

                        <a href="#katalog" class="mt-5 block w-full bg-obsidian text-ivory text-center py-2.5 text-[9px] uppercase tracking-[0.24em] hover:bg-terracotta transition-colors">
                            Buka Undangan
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. KATALOG TEMA -->
    <section id="katalog" class="reveal-section relative z-20 py-20 md:py-28 border-b border-hairline">
        <div class="max-w-[1440px] mx-auto px-6 md:px-14">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end pb-8 mb-14 border-b border-hairline">
                <div class="lg:col-span-4">
                    <p class="reveal-item text-[10px] uppercase tracking-[0.28em] text-taupe mb-2">Koleksi Pilihan</p>
                    <h2 class="reveal-item font-serif text-4xl sm:text-5xl font-light text-obsidian">Katalog Tema</h2>
                </div>

                <div class="lg:col-span-8 flex lg:justify-end">
                    <div id="catalog-filter-group" class="reveal-item relative inline-flex flex-wrap items-center gap-1">
                        <div id="catalog-pill" class="pointer-events-none absolute top-0 left-0 bg-obsidian rounded-full transition-all duration-300 ease-out opacity-0"></div>

                        <button type="button" data-filter="all" class="catalog-tab relative z-10 px-4 py-2 rounded-full text-[10px] uppercase tracking-[0.2em] transition-colors duration-300 text-ivory font-medium cursor-pointer whitespace-nowrap">
                            Semua (0{{ $activeCatalogs->count() + 1 }})
                        </button>
                        <button type="button" data-filter="klasik" class="catalog-tab relative z-10 px-4 py-2 rounded-full text-[10px] uppercase tracking-[0.2em] transition-colors duration-300 text-taupe cursor-pointer whitespace-nowrap">
                            Klasik Editorial
                        </button>
                        <button type="button" data-filter="modern" class="catalog-tab relative z-10 px-4 py-2 rounded-full text-[10px] uppercase tracking-[0.2em] transition-colors duration-300 text-taupe cursor-pointer whitespace-nowrap">
                            Minimalis & Modern
                        </button>
                        <button type="button" data-filter="adat" class="catalog-tab relative z-10 px-4 py-2 rounded-full text-[10px] uppercase tracking-[0.2em] transition-colors duration-300 text-taupe cursor-pointer whitespace-nowrap">
                            Adat & Nusantara
                        </button>
                    </div>
                </div>
            </div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

                <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-28">
                    <p class="reveal-item text-[10px] uppercase tracking-[0.26em] text-terracotta">Kurasi Desain</p>
                    <h3 class="reveal-item font-serif text-3xl font-light text-obsidian leading-snug">
                        Setiap Seri Dirancang dengan Proporsi Tipografi yang Tenang.
                    </h3>
                    <p class="reveal-item text-xs sm:text-sm text-obsidian/65 font-light leading-relaxed">
                        Klik <strong>View</strong> untuk melihat pratinjau langsung contoh undangan. Pilih tema yang diinginkan dan masuk ke akun Anda untuk melakukan pemesanan melalui dashboard.
                    </p>
                </div>

                <div class="lg:col-span-8">
                    <div class="max-w-2xl ml-auto grid grid-cols-1 sm:grid-cols-2 gap-8">

                        @foreach($activeCatalogs as $index => $item)
                            @php
                                $coverType = $item['cover_type'] ?? null;
                                $catInfo = $filterMapping[$index] ?? ['slug' => 'klasik', 'label' => 'Klasik Editorial'];
                                $subLabel = $item['sub_label'] ?? $catInfo['label'];
                                $hargaText = ($item['harga'] ?? 0) > 0
                                    ? 'Rp ' . number_format($item['harga'], 0, ',', '.')
                                    : 'Rp 99.000';
                            @endphp

                            <article data-category="{{ $catInfo['slug'] }}" class="reveal-item catalog-card group flex flex-col justify-between bg-ivory border border-hairline p-4">
                                <div>
                                    @if($coverType === 'royal')
                                        <a href="{{ $item['view_url'] }}" target="_blank" class="block aspect-[4/5] royal-cover-preview border border-[#D4AF37]/40 overflow-hidden mb-3.5 relative p-2.5 flex items-center justify-center">
                                            <div class="w-full h-full rounded-[1.15rem] border border-[#D4AF37]/75 bg-[#2A060A]/90 px-3 py-3 flex flex-col items-center justify-between text-center relative group-hover:scale-[1.015] transition-transform duration-700">
                                                <svg class="w-5 h-5 text-[#D4AF37]/85 absolute top-1.5 left-1.5" viewBox="0 0 60 60" fill="none">
                                                    <path d="M5 34V14C5 9 9 5 14 5H34" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                                                    <path d="M12 38V16C12 13.8 13.8 12 16 12H38" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/>
                                                    <path d="M15 8L17 13L22 15L17 17L15 22L13 17L8 15L13 13L15 8Z" fill="currentColor" fill-opacity="0.45"/>
                                                </svg>
                                                <svg class="w-5 h-5 text-[#D4AF37]/85 absolute top-1.5 right-1.5 scale-x-[-1]" viewBox="0 0 60 60" fill="none">
                                                    <path d="M5 34V14C5 9 9 5 14 5H34" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                                                    <path d="M12 38V16C12 13.8 13.8 12 16 12H38" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/>
                                                    <path d="M15 8L17 13L22 15L17 17L15 22L13 17L8 15L13 13L15 8Z" fill="currentColor" fill-opacity="0.45"/>
                                                </svg>
                                                <svg class="w-4 h-4 text-[#D4AF37]/75 absolute bottom-1.5 left-1.5 scale-y-[-1]" viewBox="0 0 60 60" fill="none">
                                                    <path d="M5 30V14C5 9 9 5 14 5H30" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                                                    <circle cx="14" cy="14" r="4.5" stroke="currentColor" stroke-width="1.8"/>
                                                </svg>
                                                <svg class="w-4 h-4 text-[#D4AF37]/75 absolute bottom-1.5 right-1.5 scale-[-1]" viewBox="0 0 60 60" fill="none">
                                                    <path d="M5 30V14C5 9 9 5 14 5H30" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                                                    <circle cx="14" cy="14" r="4.5" stroke="currentColor" stroke-width="1.8"/>
                                                </svg>
                                                <svg class="w-6 h-7 text-[#D4AF37]" viewBox="0 0 72 92" fill="none">
                                                    <path d="M36 4C36 4 64 32 64 60C64 74 52 84 36 84C20 84 8 74 8 60C8 32 36 4 36 4Z" stroke="currentColor" stroke-width="2.4"/>
                                                    <path d="M36 16C36 16 52 36 52 58C52 68 45 75 36 75C27 75 20 68 20 58C20 36 36 16 36 16Z" stroke="currentColor" stroke-width="1.6"/>
                                                    <circle cx="36" cy="50" r="6" stroke="currentColor" stroke-width="1.8"/>
                                                    <line x1="36" y1="24" x2="36" y2="75" stroke="currentColor" stroke-width="1.2"/>
                                                    <line x1="22" y1="50" x2="50" y2="50" stroke="currentColor" stroke-width="1.2"/>
                                                </svg>
                                                <div>
                                                    <p class="text-[7px] uppercase tracking-[0.26em] text-[#E6C768]">
                                                        The Wedding Of
                                                    </p>
                                                    <p class="font-script text-[28px] text-[#E8C55B] leading-none my-0.5">
                                                        Eza & Nailah
                                                    </p>
                                                    <div class="flex items-center justify-center gap-1.5 mt-1">
                                                        <span class="h-[1px] w-4 bg-gradient-to-r from-transparent to-[#D4AF37]/75"></span>
                                                        <span class="font-serif italic text-[8.5px] text-[#F5EFE6]/95">Sabtu, 27 Februari 2027</span>
                                                        <span class="h-[1px] w-4 bg-gradient-to-l from-transparent to-[#D4AF37]/75"></span>
                                                    </div>
                                                </div>
                                                <div class="w-full rounded-lg border border-[#D4AF37]/45 bg-[#1B0306]/85 px-2 py-1.5">
                                                    <p class="text-[6px] text-[#F5EFE6]/80">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                                                    <p class="font-serif font-bold text-[9.5px] text-[#E8C55B] leading-tight">Tamu Undangan Spesial</p>
                                                    <p class="italic text-[5.2px] text-[#F5EFE6]/55 leading-tight">*Mohon maaf apabila ada kesalahan penulisan nama/gelar</p>
                                                </div>
                                                <span class="inline-flex items-center gap-1 px-3.5 py-1 rounded-full bg-gradient-to-r from-[#C89B3C] via-[#F2D272] to-[#C89B3C] text-[#2B070C] font-bold text-[6.8px] uppercase tracking-[0.14em] shadow">
                                                    <span>✉</span>
                                                    <span>Buka Undangan</span>
                                                </span>
                                            </div>
                                        </a>
                                    @elseif($coverType === 'budi_save_date')
                                        <a href="{{ $item['view_url'] }}" target="_blank" class="block aspect-[4/5] budi-save-date-preview border border-[#0E2E52] overflow-hidden mb-3.5 relative flex flex-col items-center justify-center px-3 py-5 text-center">
                                            <svg class="w-28 h-full text-[#8FB5D9]/20 absolute top-0 right-0 pointer-events-none" viewBox="0 0 140 240" fill="none">
                                                <circle cx="96" cy="48" r="24" stroke="currentColor" stroke-width="1.2"/>
                                                <circle cx="96" cy="48" r="14" stroke="currentColor" stroke-width="1"/>
                                                <circle cx="114" cy="96" r="28" stroke="currentColor" stroke-width="1.2"/>
                                                <circle cx="114" cy="96" r="16" stroke="currentColor" stroke-width="1"/>
                                                <circle cx="104" cy="176" r="26" stroke="currentColor" stroke-width="1.2"/>
                                                <circle cx="104" cy="176" r="15" stroke="currentColor" stroke-width="1"/>
                                                <path d="M106 16C92 64 98 135 112 224" stroke="currentColor" stroke-width="1.1"/>
                                            </svg>

                                            <div class="relative z-10 flex flex-col items-center justify-between h-full w-full py-1 group-hover:scale-[1.015] transition-transform duration-700">
                                                <span class="inline-block px-3.5 py-1 rounded-full bg-gradient-to-b from-[#E1C06D] to-[#B78B36] text-[#051424] text-[7px] font-bold uppercase tracking-[0.2em] shadow">
                                                    Save The Date
                                                </span>

                                                <div class="space-y-1.5">
                                                    <p class="font-serif text-[25px] text-[#F7F0DF] leading-none tracking-tight">
                                                        Budi <span class="font-serif font-semibold text-[#D9B155] mx-0.5">&</span> Siti
                                                    </p>
                                                    <p class="text-[7px] text-[#F7F0DF]/90 leading-snug max-w-[185px] mx-auto font-normal">
                                                        Bersama ini kami undang dengan penuh rasa syukur dan kebahagiaan hadiri resepsi pernikahan kami
                                                    </p>
                                                    <p class="font-serif text-[12px] font-semibold text-[#D9B155] pt-0.5">
                                                        Sabtu, 15 Januari 2027
                                                    </p>
                                                </div>

                                                <div class="w-full max-w-[192px] flex flex-col items-center">
                                                    <div class="w-full rounded-full border border-[#C89F46]/75 bg-[#06182C]/85 py-1.5 px-2 grid grid-cols-4 gap-0.5 text-center">
                                                        <div>
                                                            <span class="block font-serif text-[11.5px] font-bold text-[#E2BC63] leading-none">29</span>
                                                            <span class="block text-[4.8px] uppercase tracking-wider text-[#F7F0DF]/85 mt-0.5">Hari</span>
                                                        </div>
                                                        <div>
                                                            <span class="block font-serif text-[11.5px] font-bold text-[#E2BC63] leading-none">17</span>
                                                            <span class="block text-[4.8px] uppercase tracking-wider text-[#F7F0DF]/85 mt-0.5">Jam</span>
                                                        </div>
                                                        <div>
                                                            <span class="block font-serif text-[11.5px] font-bold text-[#E2BC63] leading-none">47</span>
                                                            <span class="block text-[4.8px] uppercase tracking-wider text-[#F7F0DF]/85 mt-0.5">Menit</span>
                                                        </div>
                                                        <div>
                                                            <span class="block font-serif text-[11.5px] font-bold text-[#E2BC63] leading-none">32</span>
                                                            <span class="block text-[4.8px] uppercase tracking-wider text-[#F7F0DF]/85 mt-0.5">Detik</span>
                                                        </div>
                                                    </div>

                                                    <svg class="w-3.5 h-3.5 text-[#D9B155] mt-1.5" viewBox="0 0 24 24" fill="none">
                                                        <path d="M6 5L12 11L18 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M6 12L12 18L18 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        </a>
                                    @elseif($coverType === 'marlon_lastiar')
                                        <a href="{{ $item['view_url'] }}" target="_blank" class="block aspect-[4/5] marlon-cover-preview border border-[#3F2214] overflow-hidden mb-3.5 relative p-4 flex items-center justify-center">
                                            <div class="w-full h-full bg-[#FAF7F2] rounded-[6px] px-3 py-4 flex flex-col items-center justify-center text-center shadow-lg relative overflow-hidden group-hover:scale-[1.015] transition-transform duration-700">
                                                <svg class="w-16 h-16 text-[#D8B48B]/45 absolute -top-2 -left-2 pointer-events-none" viewBox="0 0 80 80" fill="none">
                                                    <circle cx="24" cy="24" r="14" stroke="currentColor" stroke-width="1.4"/>
                                                    <circle cx="24" cy="24" r="7" fill="currentColor" fill-opacity="0.25"/>
                                                    <circle cx="44" cy="14" r="8" fill="#8B553D" fill-opacity="0.22"/>
                                                </svg>
                                                <svg class="w-16 h-16 text-[#D8B48B]/45 absolute -top-2 -right-2 scale-x-[-1] pointer-events-none" viewBox="0 0 80 80" fill="none">
                                                    <circle cx="24" cy="24" r="14" stroke="currentColor" stroke-width="1.4"/>
                                                    <circle cx="24" cy="24" r="7" fill="currentColor" fill-opacity="0.25"/>
                                                    <circle cx="44" cy="14" r="8" fill="#8B553D" fill-opacity="0.22"/>
                                                </svg>

                                                <div class="relative z-10 w-8 h-8 rounded-full bg-[#4C2D1D] text-[#FAF7F2] flex items-center justify-center mb-2.5 shadow">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                                                    </svg>
                                                </div>

                                                <div class="relative z-10 leading-[1.05] text-[#4C2D1D]">
                                                    <p class="font-serif text-[23px] font-normal">Marlon</p>
                                                    <p class="font-serif text-[12px] text-[#9D7E67] my-0.5">&</p>
                                                    <p class="font-serif text-[23px] font-normal">Lastiar</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-center gap-1.5 my-2 w-20 text-[#9D7E67] text-[8px]">
                                                    <span class="h-[1px] flex-1 bg-[#DED5C8]"></span>
                                                    <span>❦</span>
                                                    <span class="h-[1px] flex-1 bg-[#DED5C8]"></span>
                                                </div>

                                                <p class="relative z-10 font-serif text-[10px] text-[#7D614F]">18 September 2027</p>
                                                <p class="relative z-10 font-serif text-[8.5px] text-[#7D614F] mt-0.5">Dengan Sukacita Mengundang</p>

                                                <span class="relative z-10 mt-3 inline-flex items-center justify-center px-5 py-1 rounded-full bg-[#4C2D1D] text-[#FAF5EE] font-serif text-[9.5px] tracking-wide shadow">
                                                    Buka
                                                </span>
                                            </div>
                                        </a>
                                    @endif

                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="text-[9px] uppercase tracking-[0.2em] text-taupe">
                                                Series 0{{ $index + 1 }} — {{ $subLabel }}
                                            </p>
                                            <h3 class="font-serif text-2xl text-obsidian mt-0.5">
                                                {{ $item['judul'] }}
                                            </h3>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <p class="text-[9px] uppercase tracking-[0.18em] text-taupe">Harga</p>
                                            <p class="font-serif text-lg font-medium text-terracotta whitespace-nowrap">{{ $hargaText }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2.5 pt-3.5 mt-4 border-t border-hairline text-[10px] uppercase tracking-[0.18em]">
                                    <a href="{{ $item['view_url'] }}" target="_blank" class="text-center border border-obsidian text-obsidian py-2.5 hover:bg-alabaster transition-colors">
                                        View ↗
                                    </a>
                                    <a href="{{ $makeOrderUrl($item['order_slug']) }}" class="text-center bg-obsidian text-ivory py-2.5 hover:bg-terracotta transition-colors">
                                        Pesan
                                    </a>
                                </div>
                            </article>
                        @endforeach

                        <!-- Kartu Custom -->
                        <article data-category="custom" class="reveal-item catalog-card bg-alabaster/80 border border-hairline p-7 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-[9px] uppercase tracking-[0.24em] text-terracotta">Admin Assisted</p>
                                    <span class="font-serif text-base font-medium text-obsidian whitespace-nowrap">Mulai Rp 199.000</span>
                                </div>
                                <h3 class="font-serif text-3xl text-obsidian leading-tight mt-3">
                                    Custom Desain<br>Anda Sesuai<br>
                                </h3>
                                <p class="text-xs text-obsidian/70 leading-relaxed mt-4 font-light">
                                    Butuh kustomisasi warna, font, atau ingin undangan dibuatkan langsung oleh tim admin beserta link kelola tamu tanpa login?
                                </p>
                            </div>
                            <div class="mt-6 pt-4">
                                <a href="{{ $makeOrderUrl('custom') }}" class="block w-full text-center bg-obsidian text-ivory py-3 text-[10px] uppercase tracking-[0.22em] hover:bg-terracotta transition-colors duration-300">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </article>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. TENTANG & LOKASI STUDIO -->
    <section id="tentang" class="reveal-section relative z-20 py-20 md:py-28 border-b border-hairline bg-alabaster/40">
        <div class="max-w-[1440px] mx-auto px-6 md:px-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <div class="lg:col-span-5">
                    <p class="reveal-item text-[10px] uppercase tracking-[0.28em] text-terracotta mb-3">Filosofi & Layanan</p>
                    <h2 class="reveal-item font-serif text-4xl sm:text-5xl font-light text-obsidian leading-tight">
                        Dirancang untuk Mengabadikan Setiap Detail Momen.
                    </h2>
                    <p class="reveal-item text-sm text-obsidian/70 font-light leading-relaxed mt-5">
                        ENAI Invitation menggabungkan estetika tipografi majalah klasik dengan kemudahan manajemen tamu digital. Tanpa iklan, tanpa distraksi, dan responsif di setiap perangkat.
                    </p>

                    <div class="reveal-item mt-8 pt-6 border-t border-hairline space-y-2">
                        <p class="text-[10px] uppercase tracking-[0.24em] text-taupe">Studio & Basecamp</p>
                        <p class="font-serif text-xl text-obsidian">STMIK Kaputama Binjai</p>
                        <p class="text-xs text-obsidian/65 font-light leading-relaxed">
                            Jl. Veteran No. 4A–9A, Tangsi, Kec. Binjai Kota, Kota Binjai, Sumatera Utara 20714
                        </p>
                        <div class="pt-2">
                            <a href="https://maps.google.com/?q=STMIK+Kaputama+Jl.+Veteran+Binjai" target="_blank" class="inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.22em] text-terracotta hover:text-obsidian transition-colors">
                                <span>Buka di Google Maps</span>
                                <span>↗</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="reveal-item bg-ivory border border-hairline p-2.5 sm:p-3 shadow-sm">
                        <div class="relative w-full h-[340px] sm:h-[400px] overflow-hidden bg-alabaster">
                            <iframe
                                src="{{ $mapEmbedUrl }}"
                                class="w-full h-full border-0 grayscale-[20%] contrast-[1.02]"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Lokasi STMIK Kaputama Binjai">
                            </iframe>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 5. HUBUNGI KAMI -->
    <section id="contact" class="reveal-section relative z-20 py-24 md:py-32 border-b border-hairline bg-ivory">
        <div class="max-w-5xl mx-auto px-6 md:px-12">

            <div class="text-center max-w-xl mx-auto mb-16">
                <p class="reveal-item text-[10px] uppercase tracking-[0.28em] text-terracotta mb-3">Hubungi Kami</p>
                <h2 class="reveal-item font-serif text-4xl sm:text-5xl font-light text-obsidian">
                    Layanan Bantuan & Konsultasi
                </h2>
                <p class="reveal-item text-xs sm:text-sm text-obsidian/65 font-light leading-relaxed mt-4">
                    Pilih jalur komunikasi sesuai kebutuhan Anda. Tim Customer Service dan Admin kami siap mendampingi persiapan undangan digital Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">

                <div class="reveal-item bg-ivory border border-hairline p-8 sm:p-10 flex flex-col justify-between transition-colors duration-300 hover:border-obsidian/40">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-[10px] uppercase tracking-[0.24em] text-taupe">Jalur 01 — Konsultasi</span>
                            <span class="inline-flex items-center gap-1.5 text-[9px] uppercase tracking-[0.2em] text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Fast Response
                            </span>
                        </div>

                        <h3 class="font-serif text-3xl text-obsidian font-normal">
                            Customer Service
                        </h3>
                        <p class="text-xs text-obsidian/65 font-light leading-relaxed mt-3">
                            Hubungi Customer Service untuk pertanyaan umum, rekomendasi pemilihan tema, simulasi link tamu, serta panduan penggunaan fitur undangan.
                        </p>

                        <ul class="mt-6 pt-6 border-t border-hairline space-y-2.5 text-xs text-obsidian/75 font-light">
                            <li class="flex items-center gap-2.5">
                                <span class="text-terracotta">—</span>
                                <span>Konsultasi pemilihan tema & konsep acara</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-terracotta">—</span>
                                <span>Panduan pengisian data & sebar link tamu</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-terracotta">—</span>
                                <span>Layanan setiap hari • 09.00 – 21.00 WIB</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-8 pt-4">
                        <a href="https://wa.me/{{ $waCs }}?text={{ urlencode('Halo Customer Service ENAI Invitation, saya ingin bertanya dan berkonsultasi mengenai undangan pernikahan digital.') }}"
                           target="_blank"
                           class="block w-full text-center border border-obsidian text-obsidian py-3.5 text-[10px] uppercase tracking-[0.24em] hover:bg-obsidian hover:text-ivory transition-colors duration-300">
                            Hubungi Customer Service
                        </a>
                    </div>
                </div>

                <div class="reveal-item bg-obsidian text-ivory p-8 sm:p-10 flex flex-col justify-between shadow-xl">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-[10px] uppercase tracking-[0.24em] text-ivory/60">Jalur 02 — Aktivasi & Setup</span>
                            <span class="text-[9px] uppercase tracking-[0.2em] bg-terracotta text-ivory px-2.5 py-1">
                                Prioritas
                            </span>
                        </div>

                        <h3 class="font-serif text-3xl text-ivory font-normal">
                            Kontak Admin
                        </h3>
                        <p class="text-xs text-ivory/70 font-light leading-relaxed mt-3">
                            Hubungi Admin untuk pemesanan & pengisian saldo kuota, perpanjangan masa aktif undangan, kustomisasi khusus, atau kerja sama Wedding Organizer.
                        </p>

                        <ul class="mt-6 pt-6 border-t border-ivory/15 space-y-2.5 text-xs text-ivory/80 font-light">
                            <li class="flex items-center gap-2.5">
                                <span class="text-terracotta">—</span>
                                <span>Aktivasi kuota & konfirmasi pembayaran</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-terracotta">—</span>
                                <span>Layanan bantuan input data (Admin Assisted)</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-terracotta">—</span>
                                <span>Perpanjangan masa tayang & kemitraan WO</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-8 pt-4">
                        <a href="https://wa.me/{{ $waAdmin }}?text={{ urlencode('Halo Admin ENAI Invitation, saya ingin melakukan aktivasi kuota / pemesanan undangan.') }}"
                           target="_blank"
                           class="block w-full text-center bg-ivory text-obsidian py-3.5 text-[10px] uppercase tracking-[0.24em] font-medium hover:bg-terracotta hover:text-ivory transition-colors duration-300">
                            Hubungi Admin
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 6. FOOTER RINGKAS -->
    <footer class="relative z-20 py-10 bg-ivory">
        <div class="max-w-[1440px] mx-auto px-6 md:px-14 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-taupe">
            <a href="{{ $homeUrl }}" class="inline-flex flex-col items-center text-center leading-none">
                <span class="font-serif text-xl tracking-[0.32em] pl-[0.32em] uppercase text-obsidian">ENAI</span>
                <span class="text-[8px] uppercase tracking-[0.36em] pl-[0.36em] text-taupe mt-1">Invitation</span>
            </a>
            <p>© {{ date('Y') }} ENAI Invitation — Curated Digital Wedding Invitations.</p>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/{{ $waAdmin }}?text={{ $waTextDefault }}" target="_blank" class="fixed bottom-6 right-6 z-50 inline-flex items-center gap-2.5 bg-obsidian text-ivory px-5 py-3 rounded-full shadow-lg text-[10px] uppercase tracking-[0.22em] hover:bg-terracotta transition-colors duration-300">
        <svg class="w-4 h-4 fill-current text-emerald-400" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-3.825 3.113-6.937 6.937-6.937 1.856.001 3.598.723 4.907 2.034 1.31 1.311 2.031 3.054 2.03 4.908-.001 3.825-3.113 6.938-6.937 6.938z"/>
        </svg>
        <span>WhatsApp</span>
    </a>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof gsap !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });

                tl.from('.gsap-title', {
                    yPercent: 115,
                    opacity: 0,
                    duration: 1.15,
                    stagger: 0.14
                })
                .from('.gsap-hero', {
                    y: 28,
                    opacity: 0,
                    duration: 0.9,
                    stagger: 0.14
                }, '-=0.65')
                .from('.gsap-hero-media', {
                    scale: 1.06,
                    opacity: 0,
                    duration: 1.2
                }, 0.15)
                .from('.gsap-hero-card', {
                    y: 35,
                    opacity: 0,
                    duration: 1.0
                }, 0.55);

                document.querySelectorAll('.reveal-section').forEach((section) => {
                    const items = section.querySelectorAll('.reveal-item');
                    if (items.length === 0) return;

                    gsap.from(items, {
                        y: 24,
                        opacity: 0,
                        duration: 0.8,
                        stagger: 0.08,
                        ease: 'power3.out',
                        clearProps: 'transform',
                        scrollTrigger: {
                            trigger: section,
                            start: 'top 85%',
                            once: true
                        }
                    });
                });
            }

            function initSlidingPill(groupId, pillId, itemSelector, defaultTextClass, activeTextClass, onSelectCallback = null) {
                const group = document.getElementById(groupId);
                const pill = document.getElementById(pillId);
                const items = document.querySelectorAll(itemSelector);

                if (!group || !pill || items.length === 0) return;

                let activeItem = items[0];

                function movePill(target) {
                    const groupRect = group.getBoundingClientRect();
                    const itemRect = target.getBoundingClientRect();

                    if (itemRect.width === 0 || itemRect.height === 0) return;

                    pill.style.width = `${itemRect.width}px`;
                    pill.style.height = `${itemRect.height}px`;
                    pill.style.transform = `translate(${itemRect.left - groupRect.left}px, ${itemRect.top - groupRect.top}px)`;
                    pill.style.opacity = '1';

                    items.forEach(el => {
                        if (el === target) {
                            el.classList.remove(defaultTextClass);
                            el.classList.add(activeTextClass, 'font-medium');
                        } else {
                            el.classList.remove(activeTextClass, 'font-medium');
                            el.classList.add(defaultTextClass);
                        }
                    });
                }

                const refreshPill = () => movePill(activeItem);
                setTimeout(refreshPill, 60);
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(refreshPill);
                }
                window.addEventListener('resize', refreshPill);

                items.forEach(item => {
                    item.addEventListener('mouseenter', () => movePill(item));
                    item.addEventListener('click', () => {
                        activeItem = item;
                        movePill(activeItem);
                        if (onSelectCallback) onSelectCallback(item);
                    });
                });

                group.addEventListener('mouseleave', refreshPill);
            }

            initSlidingPill('main-nav-group', 'main-nav-pill', '.main-nav-link', 'text-obsidian/75', 'text-ivory');

            initSlidingPill('catalog-filter-group', 'catalog-pill', '.catalog-tab', 'text-taupe', 'text-ivory', (selectedTab) => {
                const filter = selectedTab.getAttribute('data-filter');
                document.querySelectorAll('.catalog-card').forEach(card => {
                    const cat = card.getAttribute('data-category');
                    card.style.display = (filter === 'all' || cat === filter) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>