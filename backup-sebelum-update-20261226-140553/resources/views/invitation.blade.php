<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $inv = $invitation ?? null;
        $groomNick = $inv->panggilan_pria ?? $inv->nama_panggilan_pria ?? 'Eza';
        $brideNick = $inv->panggilan_wanita ?? $inv->nama_panggilan_wanita ?? 'Nailah';
        $groomInitial = mb_strtoupper(mb_substr((string) $groomNick, 0, 1));
        $brideInitial = mb_strtoupper(mb_substr((string) $brideNick, 0, 1));
        $coupleInitials = trim($groomInitial . ' & ' . $brideInitial, ' &');
    @endphp
    <title>The Wedding of {{ $groomNick }} & {{ $brideNick }} — Royal Ethnic</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Great+Vibes&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Sacramento&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        royal: {
                            maroon: '#4A0E17',
                            maroonDark: '#2E070D',
                            espresso: '#24130F',
                            cream: '#FAF5EB',
                            creamDark: '#EFE5D1',
                            gold: '#C59B27',
                            goldLight: '#E5C158',
                            goldDark: '#8F6B13',
                        }
                    },
                    fontFamily: {
                        cinzel: ['"Cinzel Decorative"', 'serif'],
                        playfair: ['"Playfair Display"', 'serif'],
                        lora: ['"Lora"', 'serif'],
                        script: ['"Great Vibes"', 'cursive'],
                        sacramento: ['"Sacramento"', 'cursive'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        .bg-batik-pattern {
            background-color: #2E070D;
            background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23C59B27' stroke-width='0.8' stroke-opacity='0.14'%3E%3Cpath d='M40 0L80 40L40 80L0 40Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6'/%3E%3Cpath d='M40 12C45 25 55 35 68 40C55 45 45 55 40 68C35 55 25 45 12 40C25 35 35 25 40 12Z'/%3E%3Ccircle cx='0' cy='0' r='10'/%3E%3Ccircle cx='80' cy='0' r='10'/%3E%3Ccircle cx='0' cy='80' r='10'/%3E%3Ccircle cx='80' cy='80' r='10'/%3E%3C/g%3E%3C/svg%3E");
        }

        .bg-batik-cream {
            background-color: #FAF5EB;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23C59B27' stroke-width='0.7' stroke-opacity='0.13'%3E%3Cpath d='M30 0L60 30L30 60L0 30Z'/%3E%3Ccircle cx='30' cy='30' r='10'/%3E%3Ccircle cx='30' cy='30' r='3'/%3E%3C/g%3E%3C/svg%3E");
        }

        .bg-vintage-paper {
            background-color: #F4EFEA;
            background-image:
                radial-gradient(rgba(82, 65, 50, 0.22) 1px, transparent 0),
                radial-gradient(rgba(120, 95, 72, 0.16) 1.2px, transparent 0),
                radial-gradient(rgba(60, 48, 38, 0.14) 0.8px, transparent 0),
                linear-gradient(180deg, rgba(255,255,255,0.35) 0%, rgba(235,226,216,0.35) 100%);
            background-size: 46px 46px, 73px 73px, 29px 29px, 100% 100%;
            background-position: 0 0, 19px 27px, 7px 13px, 0 0;
        }

        .story-reveal {
            opacity: 0;
            transform: translateY(36px);
            transition: opacity 0.85s cubic-bezier(0.22, 1, 0.36, 1), transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .story-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .gold-gradient-text {
            background: linear-gradient(135deg, #FCE38A 0%, #C59B27 50%, #F3D06B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gold-gradient-bg {
            background: linear-gradient(135deg, #D4AF37 0%, #AA801C 50%, #E5C158 100%);
        }

        .gold-border-glow {
            box-shadow: 0 0 25px rgba(197, 155, 39, 0.22);
        }

        .cover-transition {
            transition: transform 0.95s cubic-bezier(0.77, 0, 0.175, 1), opacity 0.85s ease;
        }
        .cover-opened {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spinSlow 9s linear infinite;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #24130F;
        }
        ::-webkit-scrollbar-thumb {
            background: #C59B27;
            border-radius: 9999px;
        }
    </style>
</head>
<body class="bg-royal-espresso text-royal-cream font-sans antialiased overflow-x-hidden selection:bg-royal-gold selection:text-royal-maroonDark">
    @php
        $resolveMedia = function (?string $path, string $fallback) {
            if (!$path) {
                return $fallback;
            }
            if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
                return $path;
            }
            $clean = ltrim($path, '/');
            if (\Illuminate\Support\Str::startsWith($clean, 'storage/')) {
                return asset($clean);
            }
            return asset('storage/' . $clean);
        };

        $groomFull = $inv->nama_lengkap_pria ?? $inv->nama_pria ?? 'Alverza Ramadhan, S.Kom.';
        $brideFull = $inv->nama_lengkap_wanita ?? $inv->nama_wanita ?? 'Nailah Aswana, S.Kom.';
        $groomParents = $inv->ortu_pria ?? 'Bapak Ir. Hendra Wijaya & Ibu Hj. Ratna Kusuma';
        $brideParents = $inv->ortu_wanita ?? 'Bapak Drs. Ahmad Fauzi & Ibu Siti Aminah, M.Pd.';

        $groomPhoto = $resolveMedia($inv->foto_pria ?? null, 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80');
        $bridePhoto = $resolveMedia($inv->foto_wanita ?? null, 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80');
        $heroBgPhoto = $resolveMedia($inv->thumbnail ?? $inv->foto_cover ?? null, 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1400&q=80');

        $musicUrl = !empty($inv?->link_musik)
            ? $resolveMedia($inv->link_musik, asset('musik.mp3'))
            : asset('musik.mp3');

        $events = $inv?->events ?? collect();
        $akadEvent = $events->firstWhere('jenis', 'akad') ?? $events->first();
        $resepsiEvent = $events->firstWhere('jenis', 'resepsi') ?? $events->skip(1)->first() ?? $akadEvent;

        $akadDateRaw = $akadEvent->tanggal ?? $akadEvent->tanggal_acara ?? null;
        $resepsiDateRaw = $resepsiEvent->tanggal ?? $resepsiEvent->tanggal_acara ?? null;

        $akadDateObj = null;
        if (!empty($akadDateRaw)) {
            try { $akadDateObj = \Carbon\Carbon::parse($akadDateRaw); } catch (\Throwable $e) {}
        }
        $resepsiDateObj = null;
        if (!empty($resepsiDateRaw)) {
            try { $resepsiDateObj = \Carbon\Carbon::parse($resepsiDateRaw); } catch (\Throwable $e) {}
        }

        $primaryDateObj = $akadDateObj ?? $resepsiDateObj;
        $dateDisplay = $primaryDateObj ? $primaryDateObj->locale('id')->translatedFormat('l, d F Y') : 'Sabtu, 27 Februari 2027';
        $countdownTarget = $primaryDateObj ? $primaryDateObj->format('Y-m-d\T08:00:00') : '2027-02-27T08:00:00';

        $splitVenueAndAddress = function (?string $raw, string $defaultVenue, string $defaultAddress) {
            $text = trim((string) $raw);
            if ($text === '' || $text === '-') {
                return [$defaultVenue, $defaultAddress];
            }
            $lines = preg_split('/\r\n|\r|\n/', $text);
            $lines = array_values(array_filter(array_map('trim', $lines), fn ($l) => $l !== ''));
            if (count($lines) >= 2) {
                return [$lines[0], implode(', ', array_slice($lines, 1))];
            }
            return [$defaultVenue, $lines[0]];
        };
        $ev1Date = $akadDateObj ? $akadDateObj->locale('id')->translatedFormat('l, d F Y') : $dateDisplay;
        $ev1Time = $akadEvent->jam ?? $akadEvent->waktu_mulai ?? '08.00 - 10.00 WIB';
        [$ev1Venue, $ev1Address] = $splitVenueAndAddress($akadEvent->alamat ?? $akadEvent->alamat_lengkap ?? '', 'Lokasi Akad Nikah', 'Jl. Taman Mini Indonesia Indah, Pinang Ranti, Kec. Makasar, Jakarta Timur');
        $ev1Map = $akadEvent->link_maps ?? $akadEvent->link_gmaps ?? ('https://maps.google.com/?q=' . urlencode($ev1Address));

        $ev2Date = $resepsiDateObj ? $resepsiDateObj->locale('id')->translatedFormat('l, d F Y') : $dateDisplay;
        $ev2Time = $resepsiEvent->jam ?? $resepsiEvent->waktu_mulai ?? '11.00 - 15.00 WIB';
        [$ev2Venue, $ev2Address] = $splitVenueAndAddress($resepsiEvent->alamat ?? $resepsiEvent->alamat_lengkap ?? ($akadEvent->alamat ?? ''), 'Lokasi Resepsi', $ev1Address);
        $ev2Map = $resepsiEvent->link_maps ?? $resepsiEvent->link_gmaps ?? ('https://maps.google.com/?q=' . urlencode($ev2Address));

        $storiesCol = $inv?->loveStories ?? collect();
        $storiesData = $storiesCol->count() > 0
            ? $storiesCol->map(fn ($s) => [
                'title' => $s->judul ?? $s->judul_cerita ?? 'Momen',
                'locationYear' => $s->periode ?? $s->tahun_momen ?? '',
                'desc' => $s->isi ?? $s->isi_cerita ?? '',
            ])->values()->all()
            : [
                [
                    'title' => 'Kenalan',
                    'locationYear' => 'KAMPUS, 2025',
                    'desc' => 'Berawal dari kerja kelompok bareng dan sering main game bareng, menjadi awal mula perkenalan kami yang tak terduga.',
                ],
                [
                    'title' => 'Menikah',
                    'locationYear' => 'BINJAI, FEBRUARI 2027',
                    'desc' => 'InsyaAllah kami akan mengikrarkan janji suci pernikahan untuk membangun keluarga yang sakinah, mawaddah, warahmah.',
                ],
            ];

        $galleryFallback = [
            'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1606800052052-a08af7148866?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=800&q=80',
        ];
        $galleriesCol = $inv?->galleries ?? collect();
        $galleryData = $galleriesCol->count() > 0
            ? $galleriesCol->map(fn ($g) => $resolveMedia($g->foto ?? $g->file_foto ?? null, $galleryFallback[0]))->values()->all()
            : $galleryFallback;

        $walletsCol = $inv?->wallets ?? $inv?->digitalWallets ?? collect();
        $walletsData = $walletsCol->count() > 0
            ? $walletsCol->map(fn ($w) => [
                'bank' => $w->penyedia ?? $w->nama_bank_ewallet ?? 'BANK',
                'number' => $w->no_rekening ?? $w->nomor_rekening ?? '',
                'holder' => $w->atas_nama ?? '',
            ])->values()->all()
            : [
                ['bank' => 'BANK BCA', 'number' => '7310984521', 'holder' => $groomFull],
                ['bank' => 'BANK MANDIRI', 'number' => '1370019283746', 'holder' => $brideFull],
            ];

        $wishesCol = $inv?->wishes ?? collect();
        $initialWishes = $wishesCol->count() > 0
            ? $wishesCol->map(fn ($w) => [
                'name' => $w->nama_pengirim ?? $w->nama ?? 'Tamu',
                'status' => 'Hadir',
                'guests' => 'Tamu Undangan',
                'message' => $w->ucapan ?? $w->pesan ?? '',
                'time' => optional($w->created_at)->diffForHumans() ?? 'Baru saja',
            ])->values()->all()
            : [
                [
                    'name' => 'Bayu Zhahran',
                    'status' => 'Hadir',
                    'guests' => 'Pasangan',
                    'message' => 'Selamat menempuh hidup baru! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah.',
                    'time' => 'Baru saja',
                ],
            ];

        $slug = $inv->slug ?? null;
        $rsvpActionUrl = ($slug && \Illuminate\Support\Facades\Route::has('invitation.rsvp')) ? route('invitation.rsvp', $slug) : '#';
        $wishActionUrl = ($slug && \Illuminate\Support\Facades\Route::has('invitation.wish')) ? route('invitation.wish', $slug) : '#';
    @endphp

    <script>
        const WEDDING_CONFIG = {
            musicUrl: @json($musicUrl),
            groomNick: @json($groomNick),
            brideNick: @json($brideNick),
            initials: @json($coupleInitials),
            groomFull: @json($groomFull),
            groomOrder: "Putra dari",
            groomParents: @json($groomParents),
            groomOrigin: "Medan",
            groomInstagram: "@ezaaaa.rmdhann",
            groomPhoto: @json($groomPhoto),
            brideFull: @json($brideFull),
            brideOrder: "Putri dari",
            brideParents: @json($brideParents),
            brideOrigin: "Binjai",
            brideInstagram: "@naywnaa",
            bridePhoto: @json($bridePhoto),
            dateDisplay: @json($dateDisplay),
            countdownTarget: @json($countdownTarget),
            heroBgPhoto: @json($heroBgPhoto),
            event1: {
                title: "Akad Nikah",
                date: @json($ev1Date),
                time: @json($ev1Time),
                venue: @json($ev1Venue),
                address: @json($ev1Address),
                mapUrl: @json($ev1Map)
            },
            event2: {
                title: "Resepsi Pernikahan",
                date: @json($ev2Date),
                time: @json($ev2Time),
                venue: @json($ev2Venue),
                address: @json($ev2Address),
                mapUrl: @json($ev2Map)
            },
            loveStory: @json($storiesData),
            gallery: @json($galleryData),
            bankAccounts: @json($walletsData),
            giftAddress: {
                recipient: @json($groomFull . ' / ' . $brideFull),
                phone: "0831-6671-0875",
                address: @json($ev2Address)
            },
            turutMengundangGroom: ["Kel. Besar Mempelai Pria", "Sahabat & Kerabat Dekat"],
            turutMengundangBride: ["Kel. Besar Mempelai Wanita", "Sahabat & Kerabat Dekat"],
            rsvpUrl: @json($rsvpActionUrl),
            wishUrl: @json($wishActionUrl),
            initialWishes: @json($initialWishes)
        };
    </script>

    <!-- 1. SAMPUL UNDANGAN -->
    <section id="cover-overlay" class="fixed inset-0 z-50 flex items-center justify-center bg-batik-pattern cover-transition px-4 py-6 overflow-y-auto">
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-royal-maroonDark/75 to-black/80 pointer-events-none"></div>
        <div class="relative z-10 w-full max-w-lg mx-auto border-2 border-royal-gold/70 rounded-3xl bg-royal-maroonDark/90 backdrop-blur-md p-6 sm:p-10 text-center gold-border-glow shadow-2xl">
            <p class="font-cinzel text-xs sm:text-sm tracking-[0.25em] uppercase text-royal-goldLight mb-2">The Wedding Of</p>
            <h1 class="font-script text-5xl sm:text-6xl md:text-7xl gold-gradient-text py-2 leading-tight" id="cover-couple-names">{{ $groomNick }} & {{ $brideNick }}</h1>
            <div class="flex items-center justify-center gap-3 my-3">
                <span class="h-[1px] w-12 bg-gradient-to-r from-transparent to-royal-gold"></span>
                <span class="font-playfair italic text-sm sm:text-base text-royal-cream/90" id="cover-date">{{ $dateDisplay }}</span>
                <span class="h-[1px] w-12 bg-gradient-to-l from-transparent to-royal-gold"></span>
            </div>
            <div class="mt-6 mb-7 p-4 sm:p-5 rounded-2xl border border-royal-gold/40 bg-black/35 backdrop-blur-sm">
                <p class="text-xs sm:text-sm text-royal-cream/75 mb-1">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                <p class="font-playfair font-bold text-lg sm:text-xl text-royal-goldLight tracking-wide" id="guest-name-display">Tamu Undangan Spesial</p>
                <p class="text-[11px] text-royal-cream/55 mt-1.5 italic">*Mohon maaf apabila ada kesalahan penulisan nama/gelar</p>
            </div>
            <button type="button" onclick="openInvitation()" class="group relative inline-flex items-center justify-center gap-2.5 px-8 py-3.5 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-sm sm:text-base tracking-wider uppercase shadow-lg hover:scale-105 active:scale-95 transition-all duration-300 cursor-pointer">
                <i class="fa-solid fa-envelope-open-text transition-transform group-hover:rotate-12"></i>
                <span>Buka Undangan</span>
            </button>
        </div>
    </section>

    <!-- KONTEN UTAMA -->
    <main id="main-invitation" class="relative pb-28">
        <section id="section-hero" class="relative min-h-screen flex flex-col items-center justify-center text-center px-4 py-16 bg-batik-pattern overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img id="hero-bg-img" src="{{ $heroBgPhoto }}" alt="Wedding Couple" class="w-full h-full object-cover opacity-25 mix-blend-luminosity">
                <div class="absolute inset-0 bg-gradient-to-b from-royal-maroonDark/80 via-royal-maroonDark/65 to-royal-espresso"></div>
            </div>
            <div class="relative z-10 max-w-2xl mx-auto">
                <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-5 rounded-full border-2 border-royal-gold flex items-center justify-center bg-royal-maroonDark/80 shadow-xl gold-border-glow">
                    <span id="hero-initials" class="font-cinzel font-bold text-2xl sm:text-3xl gold-gradient-text">{{ $coupleInitials }}</span>
                </div>
                <p class="font-cinzel text-xs sm:text-sm tracking-[0.3em] uppercase text-royal-goldLight mb-3">We Are Getting Married</p>
                <h2 id="hero-couple-names" class="font-script text-5xl sm:text-7xl gold-gradient-text py-2">{{ $groomNick }} & {{ $brideNick }}</h2>
                <p id="hero-date" class="font-playfair italic text-base sm:text-lg text-royal-cream/90 mt-2 mb-8">{{ $dateDisplay }}</p>
                <div class="rounded-3xl border border-royal-gold/60 bg-royal-maroonDark/80 backdrop-blur-md p-6 sm:p-8 shadow-2xl gold-border-glow">
                    <p class="font-cinzel text-xs tracking-[0.25em] uppercase text-royal-goldLight mb-5">Menuju Hari Bahagia</p>
                    <div class="grid grid-cols-4 gap-2.5 sm:gap-4 max-w-md mx-auto mb-6">
                        <div class="rounded-2xl bg-black/40 border border-royal-gold/40 py-3 px-2"><span id="cd-days" class="block font-cinzel font-bold text-2xl sm:text-3xl text-royal-goldLight">00</span><span class="text-[10px] sm:text-xs uppercase tracking-wider text-royal-cream/70">Hari</span></div>
                        <div class="rounded-2xl bg-black/40 border border-royal-gold/40 py-3 px-2"><span id="cd-hours" class="block font-cinzel font-bold text-2xl sm:text-3xl text-royal-goldLight">00</span><span class="text-[10px] sm:text-xs uppercase tracking-wider text-royal-cream/70">Jam</span></div>
                        <div class="rounded-2xl bg-black/40 border border-royal-gold/40 py-3 px-2"><span id="cd-minutes" class="block font-cinzel font-bold text-2xl sm:text-3xl text-royal-goldLight">00</span><span class="text-[10px] sm:text-xs uppercase tracking-wider text-royal-cream/70">Menit</span></div>
                        <div class="rounded-2xl bg-black/40 border border-royal-gold/40 py-3 px-2"><span id="cd-seconds" class="block font-cinzel font-bold text-2xl sm:text-3xl text-royal-goldLight">00</span><span class="text-[10px] sm:text-xs uppercase tracking-wider text-royal-cream/70">Detik</span></div>
                    </div>
                    <a id="btn-save-calendar" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full border border-royal-gold text-royal-goldLight hover:bg-royal-gold hover:text-royal-maroonDark font-semibold text-xs sm:text-sm transition-all">
                        <i class="fa-regular fa-calendar-plus"></i><span>Simpan di Google Calendar</span>
                    </a>
                </div>
            </div>
        </section>

        <section id="section-couple" class="relative bg-batik-cream text-royal-espresso py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="max-w-4xl mx-auto text-center">
                <p class="font-playfair font-bold text-xl sm:text-2xl text-royal-maroon mb-2">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center mt-10">
                    <div class="rounded-3xl bg-white border-2 border-royal-gold/60 p-7 sm:p-8 shadow-xl">
                        <div class="w-36 h-36 sm:w-44 sm:h-44 mx-auto mb-5 rounded-full p-1.5 gold-gradient-bg shadow-lg">
                            <img id="groom-photo" src="{{ $groomPhoto }}" alt="Mempelai Pria" class="w-full h-full object-cover rounded-full">
                        </div>
                        <h3 id="groom-name" class="font-playfair font-bold text-2xl sm:text-3xl text-royal-maroon mb-1">{{ $groomFull }}</h3>
                        <p id="groom-order" class="text-xs uppercase tracking-widest text-royal-goldDark font-semibold mb-1">Putra dari</p>
                        <p id="groom-parents" class="text-sm text-royal-espresso/85 font-medium mb-2">{{ $groomParents }}</p>
                        <p class="text-xs text-royal-espresso/65 mb-4"><i class="fa-solid fa-location-dot text-royal-goldDark mr-1"></i><span id="groom-origin">Medan</span></p>
                        <a id="groom-ig" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-royal-maroon text-royal-goldLight text-xs font-semibold"><i class="fa-brands fa-instagram"></i><span id="groom-ig-text">@ezaaaa.rmdhann</span></a>
                    </div>
                    <div class="rounded-3xl bg-white border-2 border-royal-gold/60 p-7 sm:p-8 shadow-xl">
                        <div class="w-36 h-36 sm:w-44 sm:h-44 mx-auto mb-5 rounded-full p-1.5 gold-gradient-bg shadow-lg">
                            <img id="bride-photo" src="{{ $bridePhoto }}" alt="Mempelai Wanita" class="w-full h-full object-cover rounded-full">
                        </div>
                        <h3 id="bride-name" class="font-playfair font-bold text-2xl sm:text-3xl text-royal-maroon mb-1">{{ $brideFull }}</h3>
                        <p id="bride-order" class="text-xs uppercase tracking-widest text-royal-goldDark font-semibold mb-1">Putri dari</p>
                        <p id="bride-parents" class="text-sm text-royal-espresso/85 font-medium mb-2">{{ $brideParents }}</p>
                        <p class="text-xs text-royal-espresso/65 mb-4"><i class="fa-solid fa-location-dot text-royal-goldDark mr-1"></i><span id="bride-origin">Binjai</span></p>
                        <a id="bride-ig" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-royal-maroon text-royal-goldLight text-xs font-semibold"><i class="fa-brands fa-instagram"></i><span id="bride-ig-text">@naywnaa</span></a>
                    </div>
                </div>
            </div>
        </section>

        <section id="section-events" class="relative bg-batik-pattern py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="relative z-10 max-w-4xl mx-auto text-center">
                <h2 class="font-cinzel font-bold text-3xl sm:text-4xl gold-gradient-text mb-12">Rangkaian Acara</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="rounded-3xl border-2 border-royal-gold/70 bg-royal-maroonDark/90 p-7 sm:p-8 shadow-2xl">
                        <h3 id="ev1-title" class="font-cinzel font-bold text-2xl text-royal-goldLight mb-4">Akad Nikah</h3>
                        <p id="ev1-date" class="text-sm text-white mb-1">{{ $ev1Date }}</p>
                        <p id="ev1-time" class="text-sm text-royal-cream/85 mb-3">{{ $ev1Time }}</p>
                        <p id="ev1-venue" class="font-playfair font-bold text-royal-goldLight">{{ $ev1Venue }}</p>
                        <p id="ev1-address" class="text-xs text-royal-cream/75 mb-5">{{ $ev1Address }}</p>
                        <a id="ev1-map" href="{{ $ev1Map }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-xs uppercase">Buka Google Maps</a>
                    </div>
                    <div class="rounded-3xl border-2 border-royal-gold/70 bg-royal-maroonDark/90 p-7 sm:p-8 shadow-2xl">
                        <h3 id="ev2-title" class="font-cinzel font-bold text-2xl text-royal-goldLight mb-4">Resepsi Pernikahan</h3>
                        <p id="ev2-date" class="text-sm text-white mb-1">{{ $ev2Date }}</p>
                        <p id="ev2-time" class="text-sm text-royal-cream/85 mb-3">{{ $ev2Time }}</p>
                        <p id="ev2-venue" class="font-playfair font-bold text-royal-goldLight">{{ $ev2Venue }}</p>
                        <p id="ev2-address" class="text-xs text-royal-cream/75 mb-5">{{ $ev2Address }}</p>
                        <a id="ev2-map" href="{{ $ev2Map }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-xs uppercase">Buka Google Maps</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="section-story" class="relative bg-batik-pattern py-16 sm:py-24 px-4 border-t-4 border-royal-gold overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-royal-maroonDark/75 via-royal-maroonDark/55 to-royal-espresso/85 pointer-events-none"></div>
            <div class="relative z-10 max-w-xl mx-auto bg-vintage-paper border-2 border-royal-gold rounded-3xl px-6 sm:px-12 py-14 sm:py-20 text-center shadow-2xl gold-border-glow">
                <svg class="w-12 h-12 text-royal-goldDark absolute top-3 left-3 opacity-60 pointer-events-none" viewBox="0 0 100 100" fill="none">
                    <path d="M5 95V25C5 13.9543 13.9543 5 25 5H95" stroke="currentColor" stroke-width="2.5"/>
                    <circle cx="24" cy="24" r="5" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <svg class="w-12 h-12 text-royal-goldDark absolute top-3 right-3 opacity-60 pointer-events-none transform scale-x-[-1]" viewBox="0 0 100 100" fill="none">
                    <path d="M5 95V25C5 13.9543 13.9543 5 25 5H95" stroke="currentColor" stroke-width="2.5"/>
                    <circle cx="24" cy="24" r="5" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <svg class="w-12 h-12 text-royal-goldDark absolute bottom-3 left-3 opacity-60 pointer-events-none transform scale-y-[-1]" viewBox="0 0 100 100" fill="none">
                    <path d="M5 95V25C5 13.9543 13.9543 5 25 5H95" stroke="currentColor" stroke-width="2.5"/>
                    <circle cx="24" cy="24" r="5" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <svg class="w-12 h-12 text-royal-goldDark absolute bottom-3 right-3 opacity-60 pointer-events-none transform scale-[-1]" viewBox="0 0 100 100" fill="none">
                    <path d="M5 95V25C5 13.9543 13.9543 5 25 5H95" stroke="currentColor" stroke-width="2.5"/>
                    <circle cx="24" cy="24" r="5" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <div class="story-reveal is-visible mb-10 sm:mb-12">
                    <p class="font-cinzel text-[11px] tracking-[0.25em] uppercase text-royal-goldDark mb-2">
                        Perjalanan Cinta
                    </p>
                    <h2 class="font-sacramento text-6xl sm:text-7xl text-[#1a1a1a] leading-[0.88] tracking-normal select-none">
                        Our Love<br>Story
                    </h2>
                </div>
                <div id="love-story-container" class="flex flex-col items-center"></div>
            </div>
        </section>

        <section id="section-gallery" class="relative bg-batik-cream text-royal-espresso py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="max-w-5xl mx-auto text-center">
                <h2 class="font-cinzel font-bold text-3xl sm:text-4xl text-royal-maroon mb-10">Galeri Foto</h2>
                <div id="gallery-grid" class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6"></div>
            </div>
        </section>

        <section id="section-gift" class="relative bg-batik-pattern py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="relative z-10 max-w-3xl mx-auto text-center">
                <h2 class="font-cinzel font-bold text-3xl sm:text-4xl gold-gradient-text mb-6">Kado Digital</h2>
                <button type="button" onclick="toggleGiftBox()" class="inline-flex items-center gap-2 px-6 py-3 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-xs uppercase mb-8 cursor-pointer">Tampilkan / Sembunyikan Rekening</button>
                <div id="gift-cards-wrapper" class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-left mb-8"></div>
                <div class="rounded-3xl border border-royal-gold/50 bg-black/35 p-6">
                    <p id="gift-recipient" class="font-semibold text-sm text-white mb-1"></p>
                    <p id="gift-address-text" class="text-xs text-royal-cream/80 mb-4"></p>
                    <button type="button" onclick="copyGiftAddress()" class="px-4 py-2 rounded-full border border-royal-gold text-royal-goldLight text-xs font-bold cursor-pointer">Salin Alamat Pengiriman</button>
                </div>
            </div>
        </section>

        <section id="section-rsvp" class="relative bg-batik-cream text-royal-espresso py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="max-w-4xl mx-auto">
                <h2 class="font-cinzel font-bold text-3xl sm:text-4xl text-royal-maroon text-center mb-10">Doa Restu & Ucapan</h2>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <form id="rsvp-form" action="{{ $wishActionUrl }}" method="POST" onsubmit="handleRsvpSubmit(event)" class="lg:col-span-5 rounded-3xl bg-white border-2 border-royal-gold/60 p-6 shadow-xl space-y-4 h-fit">
                        @csrf
                        <input type="text" name="nama_pengirim" id="rsvp-name" required placeholder="Nama Lengkap" class="w-full px-4 py-2.5 rounded-xl border border-royal-gold/50 bg-royal-cream/40 text-sm">
                        <div class="grid grid-cols-2 gap-3">
                            <select name="kehadiran" id="rsvp-status" class="px-3 py-2.5 rounded-xl border border-royal-gold/50 bg-royal-cream/40 text-sm">
                                <option value="Hadir">Hadir</option>
                                <option value="Tidak Hadir">Tidak Hadir</option>
                                <option value="Masih Ragu">Masih Ragu</option>
                            </select>
                            <select name="jumlah_tamu" id="rsvp-guests" class="px-3 py-2.5 rounded-xl border border-royal-gold/50 bg-royal-cream/40 text-sm">
                                <option value="1">1 Orang</option>
                                <option value="2">2 Orang</option>
                                <option value="4">Keluarga</option>
                            </select>
                        </div>
                        <textarea name="ucapan" id="rsvp-message" rows="3" required placeholder="Tuliskan doa dan ucapan..." class="w-full px-4 py-2.5 rounded-xl border border-royal-gold/50 bg-royal-cream/40 text-sm"></textarea>
                        <button type="submit" class="w-full py-3 rounded-xl bg-royal-maroon text-royal-goldLight font-bold text-sm uppercase cursor-pointer">Kirim Ucapan</button>
                    </form>
                    <div class="lg:col-span-7 rounded-3xl bg-royal-maroonDark text-royal-cream border-2 border-royal-gold/60 p-6 shadow-xl">
                        <div class="flex items-center justify-between border-b border-royal-gold/30 pb-3 mb-4">
                            <h3 class="font-playfair font-bold text-lg text-royal-goldLight">Doa & Ucapan Tamu</h3>
                            <span id="wishes-count" class="px-3 py-1 rounded-full bg-royal-gold/20 text-royal-goldLight text-xs font-semibold">0 Ucapan</span>
                        </div>
                        <div id="wishes-list" class="space-y-3.5 max-h-[380px] overflow-y-auto pr-2"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative bg-royal-maroonDark py-16 px-4 border-t-4 border-royal-gold text-center">
            <p class="font-script text-5xl gold-gradient-text" id="footer-couple-names">{{ $groomNick }} & {{ $brideNick }}</p>
        </section>
    </main>

        <nav class="fixed bottom-4 left-1/2 -translate-x-1/2 z-40 w-[94%] max-w-md bg-royal-maroonDark/95 backdrop-blur-md border border-royal-gold/60 rounded-full px-3 py-2 shadow-2xl">
        <ul class="flex items-center justify-around text-[11px] font-medium text-royal-cream/85">
            <li>
                <a href="#section-hero" class="flex flex-col items-center gap-0.5 py-1 px-2 hover:text-royal-goldLight transition">
                    <i class="fa-solid fa-house text-sm text-royal-gold"></i>
                    <span>Home</span>
                </a>
            </li>
            <li>
                <a href="#section-couple" class="flex flex-col items-center gap-0.5 py-1 px-2 hover:text-royal-goldLight transition">
                    <i class="fa-solid fa-heart text-sm text-royal-gold"></i>
                    <span>Mempelai</span>
                </a>
            </li>
            <li>
                <a href="#section-events" class="flex flex-col items-center gap-0.5 py-1 px-2 hover:text-royal-goldLight transition">
                    <i class="fa-solid fa-calendar-days text-sm text-royal-gold"></i>
                    <span>Acara</span>
                </a>
            </li>
            <li>
                <a href="#section-gallery" class="flex flex-col items-center gap-0.5 py-1 px-2 hover:text-royal-goldLight transition">
                    <i class="fa-solid fa-images text-sm text-royal-gold"></i>
                    <span>Galeri</span>
                </a>
            </li>
            <li>
                <a href="#section-gift" class="flex flex-col items-center gap-0.5 py-1 px-2 hover:text-royal-goldLight transition">
                    <i class="fa-solid fa-gift text-sm text-royal-gold"></i>
                    <span>Kado</span>
                </a>
            </li>
            <li>
                <a href="#section-rsvp" class="flex flex-col items-center gap-0.5 py-1 px-2 hover:text-royal-goldLight transition">
                    <i class="fa-solid fa-comment-dots text-sm text-royal-gold"></i>
                    <span>Ucapan</span>
                </a>
            </li>
        </ul>
    </nav>

    <button id="music-toggle-btn" type="button" onclick="toggleAudio()" class="fixed top-4 right-4 z-40 w-11 h-11 rounded-full gold-gradient-bg text-royal-maroonDark shadow-xl flex items-center justify-center cursor-pointer">
        <i id="music-icon" class="fa-solid fa-compact-disc text-xl"></i>
    </button>

    <audio id="bg-music" loop preload="auto"></audio>

    <div id="lightbox-modal" onclick="closeLightbox()" class="fixed inset-0 z-50 hidden bg-black/90 items-center justify-center p-4">
        <img id="lightbox-img" src="" alt="Preview Foto" class="max-h-[85vh] max-w-full rounded-2xl border-2 border-royal-gold">
    </div>

    <div id="toast-box" class="fixed top-5 left-1/2 -translate-x-1/2 z-50 hidden items-center gap-2 px-5 py-3 rounded-full bg-royal-gold text-royal-maroonDark font-bold text-xs shadow-2xl">
        <span id="toast-message">Berhasil disalin!</span>
    </div>

    <script>
        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, function (m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                if (m === '"') return '&quot;';
                return '&#39;';
            });
        }

        function populateInvitationData() {
            const bgMusicEl = document.getElementById('bg-music');
            if (bgMusicEl && WEDDING_CONFIG.musicUrl) bgMusicEl.src = WEDDING_CONFIG.musicUrl;

            const coupleShort = `${WEDDING_CONFIG.groomNick} & ${WEDDING_CONFIG.brideNick}`;
            document.getElementById('hero-bg-img').src = WEDDING_CONFIG.heroBgPhoto;
            document.getElementById('groom-photo').src = WEDDING_CONFIG.groomPhoto;
            document.getElementById('bride-photo').src = WEDDING_CONFIG.bridePhoto;
            if (document.getElementById('ev1-venue')) document.getElementById('ev1-venue').textContent = WEDDING_CONFIG.event1.venue; document.getElementById('ev1-map').href = WEDDING_CONFIG.event1.mapUrl;
            if (document.getElementById('ev2-venue')) document.getElementById('ev2-venue').textContent = WEDDING_CONFIG.event2.venue; document.getElementById('ev2-map').href = WEDDING_CONFIG.event2.mapUrl;

            const guestName = new URLSearchParams(window.location.search).get('to');
            if (guestName && guestName.trim() !== '') {
                document.getElementById('guest-name-display').textContent = guestName;
                document.getElementById('rsvp-name').value = guestName;
            }

            const calTitle = encodeURIComponent(`Pernikahan ${coupleShort}`);
            const calLoc = encodeURIComponent(`${WEDDING_CONFIG.event1.venue}, ${WEDDING_CONFIG.event1.address}`);
            document.getElementById('btn-save-calendar').href = `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${calTitle}&location=${calLoc}`;

            const totalStories = WEDDING_CONFIG.loveStory.length;
            document.getElementById('love-story-container').innerHTML = WEDDING_CONFIG.loveStory.map((item, idx) => {
                const isLast = idx === totalStories - 1;
                const dividerSvg = !isLast ? `
                    <div class="story-reveal is-visible my-8 sm:my-10 w-full max-w-xs sm:max-w-sm mx-auto flex items-center justify-center">
                        <svg class="w-full h-7 text-[#c46b15]" viewBox="0 0 360 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <line x1="28" y1="14" x2="146" y2="14" stroke="currentColor" stroke-width="1.5"/>
                            <line x1="214" y1="14" x2="332" y2="14" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M4 14L20 9.5L26 14L20 18.5L4 14Z" fill="currentColor"/>
                            <path d="M26 14C29 10 33 10 35 14C33 18 29 18 26 14Z" fill="currentColor"/>
                            <circle cx="38" cy="14" r="1.8" fill="currentColor"/>
                            <path d="M356 14L340 9.5L334 14L340 18.5L356 14Z" fill="currentColor"/>
                            <path d="M334 14C331 10 327 10 325 14C327 18 331 18 334 14Z" fill="currentColor"/>
                            <circle cx="322" cy="14" r="1.8" fill="currentColor"/>
                            <path d="M180 4L184 9L180 14L176 9L180 4Z" fill="currentColor"/>
                            <path d="M180 24L184 19L180 14L176 19L180 24Z" fill="currentColor"/>
                            <path d="M175 14C169 8 159 9 159 15C159 19 164 21 167 18C169 16 167 13 164 14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M185 14C191 8 201 9 201 15C201 19 196 21 193 18C191 16 193 13 196 14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <circle cx="148" cy="14" r="2.2" fill="currentColor"/>
                            <circle cx="212" cy="14" r="2.2" fill="currentColor"/>
                        </svg>
                    </div>
                ` : '';
                return `
                    <article class="w-full max-w-md mx-auto text-center">
                        <h3 class="story-reveal is-visible font-sacramento text-4xl sm:text-5xl text-[#1a1a1a] mb-1 leading-tight">${escapeHtml(item.title)}</h3>
                        <p class="story-reveal is-visible font-lora font-semibold text-xs sm:text-sm tracking-[0.14em] uppercase text-[#b86214] mb-4">${escapeHtml(item.locationYear)}</p>
                        <p class="story-reveal is-visible font-lora text-sm sm:text-[15px] text-[#222222] leading-relaxed px-2">${escapeHtml(item.desc)}</p>
                    </article>
                    ${dividerSvg}
                `;
            }).join('');

            document.getElementById('gallery-grid').innerHTML = WEDDING_CONFIG.gallery.map((src, idx) => `
                <div onclick="openLightbox('${src}')" class="group relative aspect-[4/5] rounded-2xl overflow-hidden border-2 border-royal-gold/50 cursor-pointer shadow-lg">
                    <img src="${src}" alt="Prewedding ${idx + 1}" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
            `).join('');

            document.getElementById('gift-cards-wrapper').innerHTML = WEDDING_CONFIG.bankAccounts.map(acc => `
                <div class="rounded-3xl border-2 border-royal-gold/60 bg-gradient-to-br from-royal-maroonDark to-royal-espresso p-6 shadow-xl">
                    <p class="font-cinzel font-bold text-lg text-royal-goldLight mb-3">${escapeHtml(acc.bank)}</p>
                    <p class="font-mono text-xl font-bold text-white mb-1">${escapeHtml(acc.number)}</p>
                    <p class="text-xs text-royal-cream/80 mb-4">a.n. ${escapeHtml(acc.holder)}</p>
                    <button type="button" onclick="copyText('${acc.number}', 'Nomor rekening disalin!')" class="px-4 py-2 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-xs cursor-pointer">Salin No. Rekening</button>
                </div>
            `).join('');

            document.getElementById('gift-recipient').textContent = `${WEDDING_CONFIG.giftAddress.recipient} (${WEDDING_CONFIG.giftAddress.phone})`;
            document.getElementById('gift-address-text').textContent = WEDDING_CONFIG.giftAddress.address;
        }

        let isPlaying = false;
        function toggleAudio() {
            const audio = document.getElementById('bg-music');
            const icon = document.getElementById('music-icon');
            if (!audio) return;
            if (isPlaying && !audio.paused) {
                audio.pause(); isPlaying = false; icon.classList.remove('animate-spin-slow');
            } else {
                audio.play().then(() => { isPlaying = true; icon.classList.add('animate-spin-slow'); }).catch(() => {});
            }
        }
                        function openInvitation() {
            const cover = document.getElementById('cover-overlay');
            if (cover) {
                cover.classList.add('cover-opened', 'hidden');
                cover.style.setProperty('pointer-events', 'none', 'important');
                cover.style.setProperty('opacity', '0', 'important');
                setTimeout(() => {
                    cover.style.setProperty('display', 'none', 'important');
                }, 400);
            }
            document.documentElement.classList.remove('overflow-hidden');
            document.body.classList.remove('overflow-hidden');
            document.documentElement.style.overflowY = 'auto';
            document.body.style.overflowY = 'auto';

            try {
                if (typeof toggleAudio === 'function') {
                    const res = toggleAudio();
                    if (res && typeof res.catch === 'function') res.catch(() => {});
                } else if (typeof playBackgroundMusic === 'function') {
                    const res = playBackgroundMusic();
                    if (res && typeof res.catch === 'function') res.catch(() => {});
                }
            } catch (e) {}
        }
        window.openInvitation = openInvitation;
        function updateCountdown() {
            const diff = new Date(WEDDING_CONFIG.countdownTarget).getTime() - Date.now();
            if (Number.isNaN(diff) || diff <= 0) return;
            document.getElementById('cd-days').textContent = String(Math.floor(diff / 86400000)).padStart(2, '0');
            document.getElementById('cd-hours').textContent = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
            document.getElementById('cd-minutes').textContent = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
            document.getElementById('cd-seconds').textContent = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
        }
        function copyText(text, msg) {
            if (navigator.clipboard) navigator.clipboard.writeText(text);
            showToast(msg);
        }
        function copyGiftAddress() {
            copyText(`${WEDDING_CONFIG.giftAddress.recipient} - ${WEDDING_CONFIG.giftAddress.address}`, 'Alamat pengiriman disalin!');
        }
        function showToast(msg) {
            const t = document.getElementById('toast-box');
            document.getElementById('toast-message').textContent = msg;
            t.classList.remove('hidden'); t.classList.add('flex');
            setTimeout(() => { t.classList.add('hidden'); t.classList.remove('flex'); }, 2500);
        }
        function toggleGiftBox() {
            document.getElementById('gift-cards-wrapper').classList.toggle('hidden');
        }
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = src;
            const m = document.getElementById('lightbox-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function closeLightbox() {
            const m = document.getElementById('lightbox-modal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }

        let wishesState = Array.isArray(WEDDING_CONFIG.initialWishes) ? [...WEDDING_CONFIG.initialWishes] : [];
        function renderWishes(wishes) {
            document.getElementById('wishes-count').textContent = `${wishes.length} Ucapan`;
            document.getElementById('wishes-list').innerHTML = wishes.map(w => `
                <div class="rounded-2xl bg-black/35 border border-royal-gold/25 p-4">
                    <div class="flex justify-between gap-2 mb-1">
                        <span class="font-bold text-sm text-royal-goldLight">${escapeHtml(w.name)}</span>
                        <span class="text-[10px] text-royal-cream/70">${escapeHtml(w.status)} • ${escapeHtml(w.guests)}</span>
                    </div>
                    <p class="text-xs text-royal-cream/90 mb-1">${escapeHtml(w.message)}</p>
                    <span class="text-[10px] text-royal-cream/50">${escapeHtml(w.time || 'Baru saja')}</span>
                </div>
            `).join('');
        }
        function handleRsvpSubmit(e) {
            e.preventDefault();
            const nama = document.getElementById('rsvp-name').value.trim();
            const status = document.getElementById('rsvp-status').value;
            const guests = document.getElementById('rsvp-guests').value;
            const msg = document.getElementById('rsvp-message').value.trim();
            if (!nama || !msg) return;
            const csrf = e.target.querySelector('input[name="_token"]')?.value || '';
            const reqs = [];
            if (WEDDING_CONFIG.wishUrl && WEDDING_CONFIG.wishUrl !== '#') {
                reqs.push(fetch(WEDDING_CONFIG.wishUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nama_pengirim: nama, ucapan: msg })
                }).catch(() => null));
            }
            if (WEDDING_CONFIG.rsvpUrl && WEDDING_CONFIG.rsvpUrl !== '#') {
                reqs.push(fetch(WEDDING_CONFIG.rsvpUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nama_tamu: nama, kehadiran: status, jumlah_tamu: Number(guests) || 1, catatan: msg })
                }).catch(() => null));
            }
            Promise.all(reqs).then(() => {
                wishesState.unshift({ name: nama, status, guests: guests === '4' ? 'Keluarga' : `${guests} Orang`, message: msg, time: 'Baru saja' });
                renderWishes(wishesState);
                document.getElementById('rsvp-message').value = '';
                showToast('Ucapan berhasil dikirim!');
            });
        }
        function initStoryScrollAnimation() {
            const els = document.querySelectorAll('#section-story .story-reveal');
            if (!('IntersectionObserver' in window)) { els.forEach(el => el.classList.add('is-visible')); return; }
            const obs = new IntersectionObserver((entries, o) => {
                entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('is-visible'); o.unobserve(entry.target); } });
            }, { threshold: 0.1 });
            els.forEach(el => obs.observe(el));
        }

        window.addEventListener('DOMContentLoaded', () => {
            populateInvitationData();
            initStoryScrollAnimation();
            updateCountdown();
            setInterval(updateCountdown, 1000);
            renderWishes(wishesState);
        });
    </script>
<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('#btn-buka-undangan, button[onclick*="openInvitation"]');
    if (!btn) return;
    e.preventDefault();
    if (typeof window.openInvitation === 'function') {
        window.openInvitation();
    } else {
        const cover = document.getElementById('cover-overlay');
        if (cover) {
            cover.classList.add('cover-opened', 'hidden');
            cover.style.setProperty('pointer-events', 'none', 'important');
            cover.style.setProperty('opacity', '0', 'important');
            cover.style.setProperty('display', 'none', 'important');
        }
        document.documentElement.classList.remove('overflow-hidden');
        document.body.classList.remove('overflow-hidden');
        document.documentElement.style.overflowY = 'auto';
        document.body.style.overflowY = 'auto';
    }
}, true);
</script>
</body>
</html>