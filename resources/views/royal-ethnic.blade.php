<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Wedding of Eza & Nailah — Royal Ethnic</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Cinzel Decorative, Playfair Display, Great Vibes, Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Great+Vibes&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Sacramento&display=swap" rel="stylesheet">
    
    <!-- Font Awesome untuk Ikon -->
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
        /* Pola Batik / Songket SVG Seamless sebagai Background Texture */
        .bg-batik-pattern {
            background-color: #2E070D;
            background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23C59B27' stroke-width='0.8' stroke-opacity='0.14'%3E%3Cpath d='M40 0L80 40L40 80L0 40Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6'/%3E%3Cpath d='M40 12C45 25 55 35 68 40C55 45 45 55 40 68C35 55 25 45 12 40C25 35 35 25 40 12Z'/%3E%3Ccircle cx='0' cy='0' r='10'/%3E%3Ccircle cx='80' cy='0' r='10'/%3E%3Ccircle cx='0' cy='80' r='10'/%3E%3Ccircle cx='80' cy='80' r='10'/%3E%3C/g%3E%3C/svg%3E");
        }

        .bg-batik-cream {
            background-color: #FAF5EB;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23C59B27' stroke-width='0.7' stroke-opacity='0.13'%3E%3Cpath d='M30 0L60 30L30 60L0 30Z'/%3E%3Ccircle cx='30' cy='30' r='10'/%3E%3Ccircle cx='30' cy='30' r='3'/%3E%3C/g%3E%3C/svg%3E");
        }

        /* Tekstur Kertas Vintage Berbintik Halus (Sesuai Referensi Our Love Story) */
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

        /* Animasi Scroll Entrance untuk Bagian Our Love Story */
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

        /* Bingkai Emas Bergradasi */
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

        /* Animasi Cover Slide Up */
        .cover-transition {
            transition: transform 0.95s cubic-bezier(0.77, 0, 0.175, 1), opacity 0.85s ease;
        }
        .cover-opened {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }

        /* Animasi Piringan Musik Berputar */
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spinSlow 9s linear infinite;
        }

        /* Animasi Floating Halus */
        @keyframes floatGentle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .animate-float {
            animation: floatGentle 4s ease-in-out infinite;
        }

        /* Custom Scrollbar */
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

    <!-- ===================================================================== -->
    <!-- KONFIGURASI DATA UNDANGAN (SILAKAN UBAH SEMUA DATA DI BAGIAN JS INI)   -->
    <!-- ===================================================================== -->
    <script>
        const DEMO_CONFIG = {
            // 0. File Musik Latar (.mp3) — Tinggal taruh file 'musik.mp3' di folder yang sama
            musicUrl: "{{ asset('music/1.mp3') }}",

            // 1. Nama Panggilan & Inisial
            groomNick: "Eza",
            brideNick: "Nailah",
            initials: "E & N",

            // 2. Nama Lengkap, Gelar & Orang Tua
            groomFull: "Alverza Ramadhan, S.Kom.",
            groomOrder: "Putra Keempat dari",
            groomParents: "Bapak Ir. Hendra Wijaya & Ibu Hj. Ratna Kusuma",
            groomOrigin: "Medan",
            groomInstagram: "@ezaaaa.rmdhann",
            groomPhoto: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80",

            brideFull: "Nailah Aswana, S.Kom.",
            brideOrder: "Putri Pertama dari",
            brideParents: "Bapak Drs. Ahmad Fauzi & Ibu Siti Aminah, M.Pd.",
            brideOrigin: "Binjai",
            brideInstagram: "@naywnaa",
            bridePhoto: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80",

            // 3. Tanggal Utama & Target Countdown (Format: YYYY-MM-DDTHH:MM:SS)
            dateDisplay: "Sabtu, 27 Februari 2027",
            countdownTarget: "2027-02-27T08:00:00",
            heroBgPhoto: "https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1400&q=80",

            // 4. Detail Acara 1 (Akad Nikah)
            event1: {
                title: "Akad Nikah",
                date: "Sabtu, 27 Februari 2027",
                time: "08.00 - 10.00 WIB",
                venue: "Gedung Sasana Kriya (Ballroom Utama)",
                address: "Jl. Taman Mini Indonesia Indah, Pinang Ranti, Kec. Makasar, Jakarta Timur",
                mapUrl: "https://maps.google.com/?q=Sasana+Kriya+TMII+Jakarta"
            },

            // 5. Detail Acara 2 (Resepsi)
            event2: {
                title: "Resepsi Pernikahan",
                date: "Sabtu, 27 Februari 2027",
                time: "11.00 - 15.00 WIB",
                venue: "Gedung Sasana Kriya (Grand Hall)",
                address: "Jl. Taman Mini Indonesia Indah, Pinang Ranti, Kec. Makasar, Jakarta Timur",
                mapUrl: "https://maps.google.com/?q=Sasana+Kriya+TMII+Jakarta"
            },

            // 6. Love Story (Cerita Cinta — Mudah Diubah Sesuai Momen Anda)
            loveStory: [
                {
                    title: "Kenalan",
                    locationYear: "KAMPUS, 2025",
                    desc: "Berawal dari kerja kelompok bareng dan sering main game bareng, menjadi awal mula perkenalan kami yang tak terduga."
                },
                {
                    title: "Jadian",
                    locationYear: "KAMPUS, 2026",
                    desc: "Setelah setahun saling mengenal karakter dan sikap masing-masing, kami memutuskan untuk melangkah bersama dalam satu tujuan yang serius."
                },
                {
                    title: "Tunangan",
                    locationYear: "BINJAI, 2036",
                    desc: "Di hadapan kedua keluarga besar, niat baik itu diikat secara resmi dalam prosesi lamaran penuh haru, restu, dan kebahagiaan."
                },
                {
                    title: "Menikah",
                    locationYear: "BINJAI, FEBRUARI 2038",
                    desc: "InsyaAllah pada 2 Februari 2038, kami akan mengikrarkan janji suci pernikahan untuk membangun keluarga yang sakinah, mawaddah, warahmah."
                }
            ],

            // 7. Galeri Foto Prewedding
            gallery: [
                "https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1606800052052-a08af7148866?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=800&q=80",
                "https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=800&q=80"
            ],

            // 8. Rekening Kado Digital & Alamat Kado Fisik
            bankAccounts: [
                {
                    bank: "BANK BCA",
                    number: "7310984521",
                    holder: "Alverza Ramadhan"
                },
                {
                    bank: "BANK MANDIRI",
                    number: "1370019283746",
                    holder: "Nailah Aswana"
                }
            ],
            giftAddress: {
                recipient: "Alverza Ramadhan / Nailah Aswana",
                phone: "0831-6671-0875",
                address: "Jl. Cendana No. 28, RT 04/RW 02, Binjai Utara 12110"
            },

            // 9. Turut Mengundang
            turutMengundangGroom: [
                "Kel. Besar Bpk. H. Soemarno (Medan)",
                "Kel. Besar Bpk. Ir. Bambang Sutrisno (Jakarta)",
                "Kel. Besar Ibu Hj. Hartini (Semarang)",
                "Rekan Alumni Teknik Sipil UGM"
            ],
            turutMengundangBride: [
                "Kel. Besar Bpk. H. Abdul Rahman (Binjai)",
                "Kel. Besar Bpk. Drs. Wahyu Hidayat (Bandung)",
                "Kel. Besar Ibu Hj. Nurhayati (Surabaya)",
                "Rekan Alumni Ilmu Komputer UNS"
            ]
        };

        // Data customer dari Laravel. Kosong (null) = halaman demo.
        const DATA = {{ \Illuminate\Support\Js::from($data ?? null) }};
        const SLUG = {{ \Illuminate\Support\Js::from($slug ?? 'demo') }};

        const isEmpty = v => v === null || v === undefined || v === '';
        const clean = o => Object.fromEntries(Object.entries(o || {}).filter(([, v]) => !isEmpty(v)));

        // Customer TIDAK memakai nama, foto, atau rekening contoh.
        function buildConfig() {
            if (!DATA) return DEMO_CONFIG;
            const d = clean(DATA);
            const blankEvent = title => ({ title, date: '', time: '', venue: '', address: '', mapUrl: '' });
            const c = {
                musicUrl: DEMO_CONFIG.musicUrl, heroBgPhoto: DEMO_CONFIG.heroBgPhoto,
                groomNick: '', brideNick: '', groomFull: '', brideFull: '',
                groomOrder: 'Putra dari', brideOrder: 'Putri dari',
                groomParents: '', brideParents: '', groomOrigin: '', brideOrigin: '',
                groomInstagram: '', brideInstagram: '', groomPhoto: '', bridePhoto: '',
                dateDisplay: '', countdownTarget: '',
                loveStory: [], gallery: [], bankAccounts: [],
                turutMengundangGroom: [], turutMengundangBride: [],
                ...d
            };
            c.initials = d.initials || `${c.groomNick.charAt(0)} & ${c.brideNick.charAt(0)}`;
            c.event1 = { ...blankEvent('Akad Nikah'), ...clean(d.event1) };
            c.event2 = { ...blankEvent('Resepsi Pernikahan'), ...clean(d.event2) };
            c.giftAddress = { recipient: '', phone: '', address: '', ...clean(d.giftAddress) };
            for (const e of [c.event1, c.event2]) if (!/^https?:\/\//i.test(e.mapUrl)) e.mapUrl = '';
            return c;
        }
        const WEDDING_CONFIG = buildConfig();
        WEDDING_CONFIG.musicUrl = DEMO_CONFIG.musicUrl;
    </script>

    <!-- ===================================================================== -->
    <!-- 1. SAMPUL UNDANGAN (COVER OVERLAY LOCK SCREEN)                        -->
    <!-- ===================================================================== -->
    <section id="cover-overlay" class="fixed inset-0 z-50 flex items-center justify-center bg-batik-pattern cover-transition px-4 py-6 overflow-y-auto">
        <!-- Lapisan Vignette Gelap -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-royal-maroonDark/75 to-black/80 pointer-events-none"></div>

        <!-- Bingkai Ornamen Utama Cover -->
        <div class="relative z-10 w-full max-w-lg mx-auto border-2 border-royal-gold/70 rounded-3xl bg-royal-maroonDark/90 backdrop-blur-md p-6 sm:p-10 text-center gold-border-glow shadow-2xl">
            <!-- Ornamen Sudut SVG (Atas Kiri & Kanan) -->
            <svg class="w-16 h-16 sm:w-20 sm:h-20 text-royal-gold absolute top-2 left-2 opacity-85 pointer-events-none" viewBox="0 0 100 100" fill="none">
                <path d="M5 95V25C5 13.9543 13.9543 5 25 5H95" stroke="currentColor" stroke-width="2.5"/>
                <path d="M14 80V30C14 21.1634 21.1634 14 30 14H80" stroke="currentColor" stroke-width="1.2" stroke-dasharray="4 3"/>
                <circle cx="24" cy="24" r="6" stroke="currentColor" stroke-width="1.5"/>
                <path d="M24 12C27 18 30 21 36 24C30 27 27 30 24 36C21 30 18 27 12 24C18 21 21 18 24 12Z" fill="currentColor" fill-opacity="0.4"/>
            </svg>
            <svg class="w-16 h-16 sm:w-20 sm:h-20 text-royal-gold absolute top-2 right-2 opacity-85 pointer-events-none transform scale-x-[-1]" viewBox="0 0 100 100" fill="none">
                <path d="M5 95V25C5 13.9543 13.9543 5 25 5H95" stroke="currentColor" stroke-width="2.5"/>
                <path d="M14 80V30C14 21.1634 21.1634 14 30 14H80" stroke="currentColor" stroke-width="1.2" stroke-dasharray="4 3"/>
                <circle cx="24" cy="24" r="6" stroke="currentColor" stroke-width="1.5"/>
                <path d="M24 12C27 18 30 21 36 24C30 27 27 30 24 36C21 30 18 27 12 24C18 21 21 18 24 12Z" fill="currentColor" fill-opacity="0.4"/>
            </svg>
            <!-- Ornamen Sudut SVG (Bawah Kiri & Kanan) -->
            <svg class="w-16 h-16 sm:w-20 sm:h-20 text-royal-gold absolute bottom-2 left-2 opacity-85 pointer-events-none transform scale-y-[-1]" viewBox="0 0 100 100" fill="none">
                <path d="M5 95V25C5 13.9543 13.9543 5 25 5H95" stroke="currentColor" stroke-width="2.5"/>
                <circle cx="24" cy="24" r="6" stroke="currentColor" stroke-width="1.5"/>
            </svg>
            <svg class="w-16 h-16 sm:w-20 sm:h-20 text-royal-gold absolute bottom-2 right-2 opacity-85 pointer-events-none transform scale-[-1]" viewBox="0 0 100 100" fill="none">
                <path d="M5 95V25C5 13.9543 13.9543 5 25 5H95" stroke="currentColor" stroke-width="2.5"/>
                <circle cx="24" cy="24" r="6" stroke="currentColor" stroke-width="1.5"/>
            </svg>

            <!-- Gunungan / Mahkota Etnik Kecil di Atas -->
            <div class="flex justify-center mb-3 animate-float">
                <svg class="w-14 h-16 text-royal-gold" viewBox="0 0 80 96" fill="none">
                    <path d="M40 4C40 4 72 34 72 64C72 78 60 88 40 88C20 88 8 78 8 64C8 34 40 4 40 4Z" stroke="currentColor" stroke-width="2" fill="currentColor" fill-opacity="0.1"/>
                    <path d="M40 16C40 16 60 38 60 62C60 72 52 79 40 79C28 79 20 72 20 62C20 38 40 16 40 16Z" stroke="currentColor" stroke-width="1.2"/>
                    <circle cx="40" cy="54" r="7" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M40 28V79M25 56H55" stroke="currentColor" stroke-width="1" stroke-opacity="0.7"/>
                </svg>
            </div>

            <p class="font-cinzel text-xs sm:text-sm tracking-[0.25em] uppercase text-royal-goldLight mb-2">
                The Wedding Of
            </p>

            <!-- Nama Mempelai -->
            <h1 class="font-script text-5xl sm:text-6xl md:text-7xl gold-gradient-text py-2 leading-tight" id="cover-couple-names">
                Eza & Nailah
            </h1>

            <div class="flex items-center justify-center gap-3 my-3">
                <span class="h-[1px] w-12 bg-gradient-to-r from-transparent to-royal-gold"></span>
                <span class="font-playfair italic text-sm sm:text-base text-royal-cream/90" id="cover-date">
                    Sabtu, 14 November 2026
                </span>
                <span class="h-[1px] w-12 bg-gradient-to-l from-transparent to-royal-gold"></span>
            </div>

            <!-- Kotak Sapaan Tamu (Bisa otomatis membaca ?to=Nama+Tamu di URL) -->
            <div class="mt-6 mb-7 p-4 sm:p-5 rounded-2xl border border-royal-gold/40 bg-black/35 backdrop-blur-sm">
                <p class="text-xs sm:text-sm text-royal-cream/75 mb-1">
                    Kepada Yth. Bapak/Ibu/Saudara/i
                </p>
                <p class="font-playfair font-bold text-lg sm:text-xl text-royal-goldLight tracking-wide" id="guest-name-display">
                    Tamu Undangan Spesial
                </p>
                <p class="text-[11px] text-royal-cream/55 mt-1.5 italic">
                    *Mohon maaf apabila ada kesalahan penulisan nama/gelar
                </p>
            </div>

            <!-- Tombol Buka Undangan -->
            <button onclick="openInvitation()" class="group relative inline-flex items-center justify-center gap-2.5 px-8 py-3.5 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-sm sm:text-base tracking-wider uppercase shadow-lg hover:scale-105 active:scale-95 transition-all duration-300 cursor-pointer">
                <i class="fa-solid fa-envelope-open-text transition-transform group-hover:rotate-12"></i>
                <span>Buka Undangan</span>
            </button>
        </div>
    </section>

    <!-- ===================================================================== -->
    <!-- KONTEN UTAMA UNDANGAN (TERLIHAT SETELAH SAMPUL DIBUKA)                 -->
    <!-- ===================================================================== -->
    <main id="main-invitation" class="relative pb-28">

        <!-- ================================================================= -->
        <!-- 2. HERO SECTION & SAVE THE DATE COUNTDOWN                         -->
        <!-- ================================================================= -->
        <section id="section-hero" class="relative min-h-screen flex flex-col items-center justify-center text-center px-4 py-16 bg-batik-pattern overflow-hidden">
            <!-- Foto Background Transparan dengan Overlay Gelap -->
            <div class="absolute inset-0 z-0">
                <img id="hero-bg-img" src="" alt="Wedding Couple" class="w-full h-full object-cover opacity-25 mix-blend-luminosity">
                <div class="absolute inset-0 bg-gradient-to-b from-royal-maroonDark/80 via-royal-maroonDark/65 to-royal-espresso"></div>
            </div>

            <div class="relative z-10 max-w-2xl mx-auto">
                <!-- Monogram Emas -->
                <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-5 rounded-full border-2 border-royal-gold flex items-center justify-center bg-royal-maroonDark/80 shadow-xl gold-border-glow">
                    <span id="hero-initials" class="font-cinzel font-bold text-2xl sm:text-3xl gold-gradient-text">A & A</span>
                </div>

                <p class="font-cinzel text-xs sm:text-sm tracking-[0.3em] uppercase text-royal-goldLight mb-3">
                    We Are Getting Married
                </p>

                <h2 id="hero-couple-names" class="font-script text-5xl sm:text-7xl gold-gradient-text py-2">
                    Eza & Nailah
                </h2>

                <p id="hero-date" class="font-playfair italic text-base sm:text-lg text-royal-cream/90 mt-2 mb-8">
                    Sabtu, 14 November 2026
                </p>

                <!-- Kotak Save The Date & Countdown -->
                <div class="rounded-3xl border border-royal-gold/60 bg-royal-maroonDark/80 backdrop-blur-md p-6 sm:p-8 shadow-2xl gold-border-glow">
                    <p class="font-cinzel text-xs tracking-[0.25em] uppercase text-royal-goldLight mb-5">
                        Menuju Hari Bahagia
                    </p>

                    <div class="grid grid-cols-4 gap-2.5 sm:gap-4 max-w-md mx-auto mb-6">
                        <div class="rounded-2xl bg-black/40 border border-royal-gold/40 py-3 px-2">
                            <span id="cd-days" class="block font-cinzel font-bold text-2xl sm:text-3xl text-royal-goldLight">00</span>
                            <span class="text-[10px] sm:text-xs uppercase tracking-wider text-royal-cream/70">Hari</span>
                        </div>
                        <div class="rounded-2xl bg-black/40 border border-royal-gold/40 py-3 px-2">
                            <span id="cd-hours" class="block font-cinzel font-bold text-2xl sm:text-3xl text-royal-goldLight">00</span>
                            <span class="text-[10px] sm:text-xs uppercase tracking-wider text-royal-cream/70">Jam</span>
                        </div>
                        <div class="rounded-2xl bg-black/40 border border-royal-gold/40 py-3 px-2">
                            <span id="cd-minutes" class="block font-cinzel font-bold text-2xl sm:text-3xl text-royal-goldLight">00</span>
                            <span class="text-[10px] sm:text-xs uppercase tracking-wider text-royal-cream/70">Menit</span>
                        </div>
                        <div class="rounded-2xl bg-black/40 border border-royal-gold/40 py-3 px-2">
                            <span id="cd-seconds" class="block font-cinzel font-bold text-2xl sm:text-3xl text-royal-goldLight">00</span>
                            <span class="text-[10px] sm:text-xs uppercase tracking-wider text-royal-cream/70">Detik</span>
                        </div>
                    </div>

                    <a id="btn-save-calendar" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full border border-royal-gold text-royal-goldLight hover:bg-royal-gold hover:text-royal-maroonDark font-semibold text-xs sm:text-sm transition-all">
                        <i class="fa-regular fa-calendar-plus"></i>
                        <span>Simpan di Google Calendar</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- 3. PROFIL MEMPELAI & AYAT SUCI                                    -->
        <!-- ================================================================= -->
        <section id="section-couple" class="relative bg-batik-cream text-royal-espresso py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="max-w-4xl mx-auto text-center">
                <!-- Bismillah & Ayat Suci -->
                <p class="font-playfair font-bold text-xl sm:text-2xl text-royal-maroon mb-2">
                    Assalamu’alaikum Warahmatullahi Wabarakatuh
                </p>
                <p class="text-xs sm:text-sm text-royal-espresso/80 max-w-2xl mx-auto leading-relaxed mb-8">
                    Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan acara pernikahan putra-putri kami:
                </p>

                <div class="max-w-2xl mx-auto mb-14 p-5 sm:p-6 rounded-2xl bg-white/80 border border-royal-gold/50 shadow-md">
                    <p class="font-playfair italic text-sm sm:text-base text-royal-maroon leading-relaxed mb-2">
                        “Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu isteri-isteri dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya diantaramu rasa kasih dan sayang.”
                    </p>
                    <p class="font-cinzel font-bold text-xs tracking-widest text-royal-goldDark uppercase">
                        — QS. Ar-Rum : 21 —
                    </p>
                </div>

                <!-- Kartu Mempelai Pria & Wanita -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                    <!-- Mempelai Pria -->
                    <div class="rounded-3xl bg-white border-2 border-royal-gold/60 p-7 sm:p-8 shadow-xl relative">
                        <div class="w-36 h-36 sm:w-44 sm:h-44 mx-auto mb-5 rounded-full p-1.5 gold-gradient-bg shadow-lg">
                            <img id="groom-photo" src="" alt="Mempelai Pria" onerror="this.src='https://placehold.co/400x400/2E070D/E5C158?text=Mempelai+Pria'" class="w-full h-full object-cover rounded-full">
                        </div>
                        <h3 id="groom-name" class="font-playfair font-bold text-2xl sm:text-3xl text-royal-maroon mb-1">
                            Alverza Ramadhan, S.Kom.
                        </h3>
                        <p id="groom-order" class="text-xs uppercase tracking-widest text-royal-goldDark font-semibold mb-1">
                            Putra Keempat dari
                        </p>
                        <p id="groom-parents" class="text-sm text-royal-espresso/85 font-medium mb-2">
                            Bapak Ir. Hendra Wijaya & Ibu Hj. Ratna Kusuma
                        </p>
                        <p class="text-xs text-royal-espresso/65 mb-4">
                            <i class="fa-solid fa-location-dot text-royal-goldDark mr-1"></i>
                            <span id="groom-origin">Medan</span>
                        </p>
                        <a id="groom-ig" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-royal-maroon text-royal-goldLight text-xs font-semibold hover:bg-royal-maroonDark transition">
                            <i class="fa-brands fa-instagram"></i>
                            <span id="groom-ig-text">@ezaaaa.rmdhann</span>
                        </a>
                    </div>

                    <!-- Mempelai Wanita -->
                    <div class="rounded-3xl bg-white border-2 border-royal-gold/60 p-7 sm:p-8 shadow-xl relative">
                        <div class="w-36 h-36 sm:w-44 sm:h-44 mx-auto mb-5 rounded-full p-1.5 gold-gradient-bg shadow-lg">
                            <img id="bride-photo" src="" alt="Mempelai Wanita" onerror="this.src='https://placehold.co/400x400/2E070D/E5C158?text=Mempelai+Wanita'" class="w-full h-full object-cover rounded-full">
                        </div>
                        <h3 id="bride-name" class="font-playfair font-bold text-2xl sm:text-3xl text-royal-maroon mb-1">
                            Nailah Aswana, S.Kom.
                        </h3>
                        <p id="bride-order" class="text-xs uppercase tracking-widest text-royal-goldDark font-semibold mb-1">
                            Putri Pertama dari
                        </p>
                        <p id="bride-parents" class="text-sm text-royal-espresso/85 font-medium mb-2">
                            Bapak Drs. Ahmad Fauzi & Ibu Siti Aminah, M.Pd.
                        </p>
                        <p class="text-xs text-royal-espresso/65 mb-4">
                            <i class="fa-solid fa-location-dot text-royal-goldDark mr-1"></i>
                            <span id="bride-origin">Binjai</span>
                        </p>
                        <a id="bride-ig" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-royal-maroon text-royal-goldLight text-xs font-semibold hover:bg-royal-maroonDark transition">
                            <i class="fa-brands fa-instagram"></i>
                            <span id="bride-ig-text">@naywnaa</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- 4. RANGKAIAN ACARA (AKAD & RESEPSI)                                -->
        <!-- ================================================================= -->
        <section id="section-events" class="relative bg-batik-pattern py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="absolute inset-0 bg-royal-maroonDark/75 pointer-events-none"></div>

            <div class="relative z-10 max-w-4xl mx-auto text-center">
                <p class="font-cinzel text-xs tracking-[0.25em] text-royal-goldLight uppercase mb-2">
                    Save The Date
                </p>
                <h2 class="font-cinzel font-bold text-3xl sm:text-4xl gold-gradient-text mb-12">
                    Rangkaian Acara
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Kartu Acara 1 -->
                    <div class="rounded-3xl border-2 border-royal-gold/70 bg-royal-maroonDark/90 p-7 sm:p-8 shadow-2xl gold-border-glow flex flex-col justify-between">
                        <div>
                            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl gold-gradient-bg text-royal-maroonDark flex items-center justify-center text-2xl shadow">
                                <i class="fa-solid fa-ring"></i>
                            </div>
                            <h3 id="ev1-title" class="font-cinzel font-bold text-2xl text-royal-goldLight mb-4">
                                Akad Nikah
                            </h3>
                            <div class="space-y-2 text-sm text-royal-cream/90 mb-6">
                                <p class="font-semibold text-base text-white">
                                    <i class="fa-regular fa-calendar text-royal-gold mr-2"></i>
                                    <span id="ev1-date">Sabtu, 14 November 2026</span>
                                </p>
                                <p>
                                    <i class="fa-regular fa-clock text-royal-gold mr-2"></i>
                                    <span id="ev1-time">08.00 - 10.00 WIB</span>
                                </p>
                                <div class="pt-3 border-t border-royal-gold/25 mt-3">
                                    <p id="ev1-venue" class="font-playfair font-bold text-base text-royal-goldLight mb-1">
                                        Gedung Sasana Kriya (Ballroom Utama)
                                    </p>
                                    <p id="ev1-address" class="text-xs text-royal-cream/75 leading-relaxed">
                                        Jl. Taman Mini Indonesia Indah, Pinang Ranti, Kec. Makasar, Jakarta Timur
                                    </p>
                                </div>
                            </div>
                        </div>
                        <a id="ev1-map" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-xs sm:text-sm uppercase tracking-wider hover:scale-105 transition">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <span>Buka Google Maps</span>
                        </a>
                    </div>

                    <!-- Kartu Acara 2 -->
                    <div class="rounded-3xl border-2 border-royal-gold/70 bg-royal-maroonDark/90 p-7 sm:p-8 shadow-2xl gold-border-glow flex flex-col justify-between">
                        <div>
                            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl gold-gradient-bg text-royal-maroonDark flex items-center justify-center text-2xl shadow">
                                <i class="fa-solid fa-champagne-glasses"></i>
                            </div>
                            <h3 id="ev2-title" class="font-cinzel font-bold text-2xl text-royal-goldLight mb-4">
                                Resepsi Pernikahan
                            </h3>
                            <div class="space-y-2 text-sm text-royal-cream/90 mb-6">
                                <p class="font-semibold text-base text-white">
                                    <i class="fa-regular fa-calendar text-royal-gold mr-2"></i>
                                    <span id="ev2-date">Sabtu, 14 November 2026</span>
                                </p>
                                <p>
                                    <i class="fa-regular fa-clock text-royal-gold mr-2"></i>
                                    <span id="ev2-time">11.00 - 15.00 WIB</span>
                                </p>
                                <div class="pt-3 border-t border-royal-gold/25 mt-3">
                                    <p id="ev2-venue" class="font-playfair font-bold text-base text-royal-goldLight mb-1">
                                        Gedung Sasana Kriya (Grand Hall)
                                    </p>
                                    <p id="ev2-address" class="text-xs text-royal-cream/75 leading-relaxed">
                                        Jl. Taman Mini Indonesia Indah, Pinang Ranti, Kec. Makasar, Jakarta Timur
                                    </p>
                                </div>
                            </div>
                        </div>
                        <a id="ev2-map" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-xs sm:text-sm uppercase tracking-wider hover:scale-105 transition">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <span>Buka Google Maps</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- 5. OUR LOVE STORY (SERASI DENGAN TEMA ROYAL ETHNIC)               -->
        <!-- ================================================================= -->
        <section id="section-story" class="relative bg-batik-pattern py-16 sm:py-24 px-4 border-t-4 border-royal-gold overflow-hidden">
            <!-- Lapisan Vignette Gelap Agar Menyatu dengan Section Atas & Bawah -->
            <div class="absolute inset-0 bg-gradient-to-b from-royal-maroonDark/75 via-royal-maroonDark/55 to-royal-espresso/85 pointer-events-none"></div>

            <!-- Kontainer Kertas Krem Berbintik dengan Bingkai Emas Royal Ethnic -->
            <div class="relative z-10 max-w-xl mx-auto bg-vintage-paper border-2 border-royal-gold rounded-3xl px-6 sm:px-12 py-14 sm:py-20 text-center shadow-2xl gold-border-glow">
                <!-- Ornamen Sudut Emas Halus -->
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

                <!-- Judul Utama 2 Baris -->
                <div class="story-reveal mb-10 sm:mb-12">
                    <p class="font-cinzel text-[11px] tracking-[0.25em] uppercase text-royal-goldDark mb-2">
                        Perjalanan Cinta
                    </p>
                    <h2 class="font-sacramento text-6xl sm:text-7xl text-[#1a1a1a] leading-[0.88] tracking-normal select-none">
                        Our Love<br>Story
                    </h2>
                </div>

                <!-- Container Item Cerita yang Di-render Otomatis dari WEDDING_CONFIG.loveStory -->
                <div id="love-story-container" class="flex flex-col items-center">
                    <!-- Diisi otomatis via JavaScript -->
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- 6. GALERI FOTO PRE-WEDDING (DENGAN LIGHTBOX)                      -->
        <!-- ================================================================= -->
        <section id="section-gallery" class="relative bg-batik-cream text-royal-espresso py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="max-w-5xl mx-auto text-center">
                <p class="font-cinzel text-xs tracking-[0.25em] text-royal-goldDark uppercase mb-2">
                    Momen Bahagia
                </p>
                <h2 class="font-cinzel font-bold text-3xl sm:text-4xl text-royal-maroon mb-10">
                    Galeri Foto
                </h2>

                <div id="gallery-grid" class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                    <!-- Diisi otomatis via JavaScript -->
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- 7. WEDDING GIFT (KADO DIGITAL & ALAMAT KADO)                      -->
        <!-- ================================================================= -->
        <section id="section-gift" class="relative bg-batik-pattern py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="absolute inset-0 bg-royal-maroonDark/80 pointer-events-none"></div>

            <div class="relative z-10 max-w-3xl mx-auto text-center">
                <p class="font-cinzel text-xs tracking-[0.25em] text-royal-goldLight uppercase mb-2">
                    Tanda Kasih
                </p>
                <h2 class="font-cinzel font-bold text-3xl sm:text-4xl gold-gradient-text mb-4">
                    Kado Digital
                </h2>
                <p class="text-xs sm:text-sm text-royal-cream/85 max-w-xl mx-auto leading-relaxed mb-8">
                    Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Namun jika memberi adalah ungkapan tanda kasih, Anda dapat memberi kado secara cashless maupun pengiriman kado fisik.
                </p>

                <button onclick="toggleGiftBox()" class="inline-flex items-center gap-2 px-6 py-3 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-xs sm:text-sm uppercase tracking-wider shadow-lg hover:scale-105 transition mb-8 cursor-pointer">
                    <i class="fa-solid fa-gift"></i>
                    <span>Tampilkan / Sembunyikan Rekening</span>
                </button>

                <!-- Kartu Rekening -->
                <div id="gift-cards-wrapper" class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-left mb-8">
                    <!-- Diisi otomatis via JavaScript -->
                </div>

                <!-- Alamat Pengiriman Kado Fisik -->
                <div class="rounded-3xl border border-royal-gold/50 bg-black/35 p-6 text-center">
                    <p class="font-cinzel font-bold text-sm text-royal-goldLight uppercase tracking-wider mb-2">
                        <i class="fa-solid fa-box-open mr-1.5"></i> Pengiriman Kado Fisik
                    </p>
                    <p id="gift-recipient" class="font-semibold text-sm text-white mb-1"></p>
                    <p id="gift-address-text" class="text-xs sm:text-sm text-royal-cream/80 mb-4"></p>
                    <button onclick="copyGiftAddress()" class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-royal-gold text-royal-goldLight hover:bg-royal-gold hover:text-royal-maroonDark text-xs font-bold transition cursor-pointer">
                        <i class="fa-regular fa-copy"></i>
                        <span>Salin Alamat Pengiriman</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- 8. BUKU TAMU & DOA RESTU                                          -->
        <!-- ================================================================= -->
        <section id="section-rsvp" class="relative bg-batik-cream text-royal-espresso py-16 sm:py-24 px-4 border-t-4 border-royal-gold">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <p class="font-cinzel text-xs tracking-[0.25em] text-royal-goldDark uppercase mb-2">
                        Untaian Kata & Kehadiran
                    </p>
                    <h2 class="font-cinzel font-bold text-3xl sm:text-4xl text-royal-maroon">
                        Doa Restu & Ucapan
                    </h2>
                    <div class="w-24 h-0.5 bg-royal-gold mx-auto mt-4"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <!-- Form Kehadiran & Ucapan -->
                    <div class="lg:col-span-5 rounded-3xl bg-white border-2 border-royal-gold/60 p-6 sm:p-7 shadow-xl h-fit">
                        <h3 class="font-playfair font-bold text-xl text-royal-maroon mb-4">
                            Kirim Ucapan & Kehadiran
                        </h3>
                        <form id="rsvp-form" onsubmit="handleRsvpSubmit(event)" class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-royal-espresso/75 mb-1">Nama Lengkap</label>
                                <input type="text" id="rsvp-name" required placeholder="Masukkan nama Anda" class="w-full px-4 py-2.5 rounded-xl border border-royal-gold/50 bg-royal-cream/40 text-sm focus:outline-none focus:border-royal-maroon">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-royal-espresso/75 mb-1">Kehadiran</label>
                                    <select id="rsvp-status" class="w-full px-3 py-2.5 rounded-xl border border-royal-gold/50 bg-royal-cream/40 text-sm focus:outline-none focus:border-royal-maroon">
                                        <option value="Hadir">Hadir</option>
                                        <option value="Tidak Hadir">Tidak Hadir</option>
                                        <option value="Masih Ragu">Masih Ragu</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-royal-espresso/75 mb-1">Jumlah Tamu</label>
                                    <select id="rsvp-guests" class="w-full px-3 py-2.5 rounded-xl border border-royal-gold/50 bg-royal-cream/40 text-sm focus:outline-none focus:border-royal-maroon">
                                        <option value="1 Orang">1 Orang</option>
                                        <option value="2 Orang">2 Orang</option>
                                        <option value="Keluarga">Keluarga</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-royal-espresso/75 mb-1">Doa & Ucapan</label>
                                <textarea id="rsvp-message" rows="3" required placeholder="Tuliskan doa dan ucapan hangat untuk kedua mempelai..." class="w-full px-4 py-2.5 rounded-xl border border-royal-gold/50 bg-royal-cream/40 text-sm focus:outline-none focus:border-royal-maroon"></textarea>
                            </div>

                            <button type="submit" class="w-full py-3 rounded-xl bg-royal-maroon text-royal-goldLight hover:bg-royal-maroonDark font-bold text-sm tracking-wider uppercase shadow-md transition cursor-pointer">
                                <i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Ucapan
                            </button>
                        </form>
                    </div>

                    <!-- Daftar Ucapan Tamu -->
                    <div class="lg:col-span-7 rounded-3xl bg-royal-maroonDark text-royal-cream border-2 border-royal-gold/60 p-6 sm:p-7 shadow-xl flex flex-col">
                        <div class="flex items-center justify-between border-b border-royal-gold/30 pb-3 mb-4">
                            <h3 class="font-playfair font-bold text-lg text-royal-goldLight">
                                Doa & Ucapan Tamu
                            </h3>
                            <span id="wishes-count" class="px-3 py-1 rounded-full bg-royal-gold/20 text-royal-goldLight text-xs font-semibold">
                                0 Ucapan
                            </span>
                        </div>

                        <div id="wishes-list" class="space-y-3.5 max-h-[380px] overflow-y-auto pr-2">
                            <!-- Diisi otomatis via JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- 9. TURUT MENGUNDANG & FOOTER PENUTUP                              -->
        <!-- ================================================================= -->
        <section class="relative bg-royal-maroonDark py-16 px-4 border-t-4 border-royal-gold text-center">
            <div class="max-w-4xl mx-auto">
                <p class="font-cinzel text-xs tracking-[0.25em] text-royal-goldLight uppercase mb-2">
                    Keluarga Besar
                </p>
                <h2 class="font-cinzel font-bold text-2xl sm:text-3xl gold-gradient-text mb-8">
                    Turut Mengundang
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-left mb-12">
                    <div class="rounded-2xl border border-royal-gold/35 bg-black/25 p-5">
                        <h3 class="font-playfair font-bold text-royal-goldLight text-base mb-3 border-b border-royal-gold/20 pb-2">
                            Kel. Mempelai Pria
                        </h3>
                        <ul id="turut-groom-list" class="space-y-1.5 text-xs sm:text-sm text-royal-cream/85 list-disc list-inside">
                            <!-- Diisi via JS -->
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-royal-gold/35 bg-black/25 p-5">
                        <h3 class="font-playfair font-bold text-royal-goldLight text-base mb-3 border-b border-royal-gold/20 pb-2">
                            Kel. Mempelai Wanita
                        </h3>
                        <ul id="turut-bride-list" class="space-y-1.5 text-xs sm:text-sm text-royal-cream/85 list-disc list-inside">
                            <!-- Diisi via JS -->
                        </ul>
                    </div>
                </div>

                <!-- Closing -->
                <div class="max-w-xl mx-auto pt-6 border-t border-royal-gold/25">
                    <p class="text-xs sm:text-sm text-royal-cream/80 leading-relaxed mb-4">
                        Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kedua mempelai.
                    </p>
                    <p class="font-playfair font-semibold text-base text-royal-goldLight mb-4">
                        Wassalamu’alaikum Warahmatullahi Wabarakatuh
                    </p>
                    <p class="font-script text-4xl sm:text-5xl gold-gradient-text" id="footer-couple-names">
                        Eza & Nailah
                    </p>
                </div>
            </div>
        </section>
    </main>

    <!-- ===================================================================== -->
    <!-- 10. FLOATING BOTTOM NAVIGATION BAR & TOMBOL MUSIK                     -->
    <!-- ===================================================================== -->
    <!-- Tombol Musik Melayang (Kanan Atas / Bawah) -->
    <button id="music-toggle-btn" onclick="toggleAudio()" title="Putar / Jeda Musik Latar" class="fixed top-4 right-4 z-40 w-11 h-11 rounded-full gold-gradient-bg text-royal-maroonDark shadow-xl flex items-center justify-center border-2 border-white/50 cursor-pointer transition-transform hover:scale-110">
        <i id="music-icon" class="fa-solid fa-compact-disc text-xl"></i>
    </button>

    <!-- Bottom Pill Navigation Bar -->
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

    <!-- Elemen Audio MP3 untuk Musik Latar -->
    <audio id="bg-music" loop preload="auto"></audio>

    <!-- ===================================================================== -->
    <!-- MODAL LIGHTBOX GALERI & TOAST NOTIFICATION                            -->
    <!-- ===================================================================== -->
    <div id="lightbox-modal" onclick="closeLightbox()" class="fixed inset-0 z-50 hidden bg-black/90 backdrop-blur-sm items-center justify-center p-4">
        <button onclick="closeLightbox()" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-royal-gold text-royal-maroonDark font-bold text-lg flex items-center justify-center cursor-pointer">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <img id="lightbox-img" src="" alt="Preview Foto" class="max-h-[85vh] max-w-full rounded-2xl border-2 border-royal-gold shadow-2xl">
    </div>

    <!-- Toast Notification (Pengganti alert) -->
    <div id="toast-box" class="fixed top-5 left-1/2 -translate-x-1/2 z-50 hidden items-center gap-2.5 px-5 py-3 rounded-full bg-royal-gold text-royal-maroonDark font-bold text-xs sm:text-sm shadow-2xl border border-white/40 transition-all">
        <i class="fa-solid fa-circle-check"></i>
        <span id="toast-message">Berhasil disalin!</span>
    </div>

    <!-- ===================================================================== -->
    <!-- SCRIPT LOGIKA INTERAKTIF & MUSIK AMBIENT PENTATONIK                   -->
    <!-- ===================================================================== -->
    <script>
        function hideEmptySections() {
            if (!DATA) return;
            const c = WEDDING_CONFIG;
            const hide = el => el && (el.style.display = 'none');
            const sec = id => document.getElementById(id);
            const navHide = id => { hide(sec(id)); hide(document.querySelector(`nav a[href="#${id}"]`)?.parentElement); };
            if (!c.loveStory.length) hide(sec('section-story'));
            if (!c.gallery.length) navHide('section-gallery');
            if (!c.bankAccounts.length && !c.giftAddress.address) navHide('section-gift');
            if (!c.giftAddress.address) hide(sec('gift-address-text').parentElement);
            if (!c.bankAccounts.length) hide(document.querySelector('[onclick="toggleGiftBox()"]'));
            if (!c.turutMengundangGroom.length) hide(sec('turut-groom-list').parentElement);
            if (!c.turutMengundangBride.length) hide(sec('turut-bride-list').parentElement);
            if (!c.turutMengundangGroom.length && !c.turutMengundangBride.length) {
                const grid = sec('turut-groom-list').parentElement.parentElement;
                hide(grid); hide(grid.previousElementSibling); hide(grid.previousElementSibling.previousElementSibling);
            }
            for (const who of ['groom', 'bride']) {
                if (!c[who + 'Instagram']) hide(sec(who + '-ig'));
                if (!c[who + 'Origin']) hide(sec(who + '-origin').parentElement);
                if (!c[who + 'Parents']) { hide(sec(who + '-parents')); hide(sec(who + '-order')); }
            }
            for (const n of [1, 2]) {
                const e = c['event' + n];
                if (!e.date && !e.venue) hide(sec(`ev${n}-title`).closest('.rounded-3xl'));
                if (!e.mapUrl) hide(sec(`ev${n}-map`));
            }
        }

        // 1. Inisialisasi Data dari WEDDING_CONFIG ke DOM
        function populateInvitationData() {
            // Set sumber file MP3 dari WEDDING_CONFIG
            const bgMusicEl = document.getElementById('bg-music');
            if (bgMusicEl && WEDDING_CONFIG.musicUrl) {
                bgMusicEl.src = WEDDING_CONFIG.musicUrl;
            }

            const coupleShort = `${WEDDING_CONFIG.groomNick} & ${WEDDING_CONFIG.brideNick}`;
            document.title = `The Wedding of ${coupleShort}`;

            // Cover & Hero & Footer
            document.getElementById('cover-couple-names').textContent = coupleShort;
            document.getElementById('hero-couple-names').textContent = coupleShort;
            document.getElementById('footer-couple-names').textContent = coupleShort;
            document.getElementById('hero-initials').textContent = WEDDING_CONFIG.initials;
            document.getElementById('cover-date').textContent = WEDDING_CONFIG.dateDisplay;
            document.getElementById('hero-date').textContent = WEDDING_CONFIG.dateDisplay;
            document.getElementById('hero-bg-img').src = WEDDING_CONFIG.heroBgPhoto;

            // Baca parameter URL ?to=Nama+Tamu
            const urlParams = new URLSearchParams(window.location.search);
            const guestName = urlParams.get('to');
            if (guestName && guestName.trim() !== "") {
                document.getElementById('guest-name-display').textContent = guestName;
                document.getElementById('rsvp-name').value = guestName;
            }

            // Link Google Calendar
            const calTitle = encodeURIComponent(`Pernikahan ${coupleShort}`);
            const calDetails = encodeURIComponent(`Acara Pernikahan ${WEDDING_CONFIG.groomFull} & ${WEDDING_CONFIG.brideFull}`);
            const calLocation = encodeURIComponent(WEDDING_CONFIG.event1.venue + ", " + WEDDING_CONFIG.event1.address);
            document.getElementById('btn-save-calendar').href = `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${calTitle}&details=${calDetails}&location=${calLocation}`;

            // Profil Mempelai Pria
            document.getElementById('groom-photo').src = WEDDING_CONFIG.groomPhoto;
            document.getElementById('groom-name').textContent = WEDDING_CONFIG.groomFull;
            document.getElementById('groom-order').textContent = WEDDING_CONFIG.groomOrder;
            document.getElementById('groom-parents').textContent = WEDDING_CONFIG.groomParents;
            document.getElementById('groom-origin').textContent = WEDDING_CONFIG.groomOrigin;
            document.getElementById('groom-ig-text').textContent = WEDDING_CONFIG.groomInstagram;
            document.getElementById('groom-ig').href = `https://instagram.com/${WEDDING_CONFIG.groomInstagram.replace('@', '')}`;

            // Profil Mempelai Wanita
            document.getElementById('bride-photo').src = WEDDING_CONFIG.bridePhoto;
            document.getElementById('bride-name').textContent = WEDDING_CONFIG.brideFull;
            document.getElementById('bride-order').textContent = WEDDING_CONFIG.brideOrder;
            document.getElementById('bride-parents').textContent = WEDDING_CONFIG.brideParents;
            document.getElementById('bride-origin').textContent = WEDDING_CONFIG.brideOrigin;
            document.getElementById('bride-ig-text').textContent = WEDDING_CONFIG.brideInstagram;
            document.getElementById('bride-ig').href = `https://instagram.com/${WEDDING_CONFIG.brideInstagram.replace('@', '')}`;

            // Detail Acara 1 & 2
            document.getElementById('ev1-title').textContent = WEDDING_CONFIG.event1.title;
            document.getElementById('ev1-date').textContent = WEDDING_CONFIG.event1.date;
            document.getElementById('ev1-time').textContent = WEDDING_CONFIG.event1.time;
            document.getElementById('ev1-venue').textContent = WEDDING_CONFIG.event1.venue;
            document.getElementById('ev1-address').textContent = WEDDING_CONFIG.event1.address;
            document.getElementById('ev1-map').href = WEDDING_CONFIG.event1.mapUrl;

            document.getElementById('ev2-title').textContent = WEDDING_CONFIG.event2.title;
            document.getElementById('ev2-date').textContent = WEDDING_CONFIG.event2.date;
            document.getElementById('ev2-time').textContent = WEDDING_CONFIG.event2.time;
            document.getElementById('ev2-venue').textContent = WEDDING_CONFIG.event2.venue;
            document.getElementById('ev2-address').textContent = WEDDING_CONFIG.event2.address;
            document.getElementById('ev2-map').href = WEDDING_CONFIG.event2.mapUrl;

            // Render Love Story (Tata Letak Rata Tengah Tanpa Kartu + Divider Ukiran Tembaga)
            const storyContainer = document.getElementById('love-story-container');
            const totalStories = WEDDING_CONFIG.loveStory.length;
            storyContainer.innerHTML = WEDDING_CONFIG.loveStory.map((item, idx) => {
                const isLast = idx === totalStories - 1;
                const dividerSvg = !isLast ? `
                    <div class="story-reveal my-8 sm:my-10 w-full max-w-xs sm:max-w-sm mx-auto flex items-center justify-center" style="transition-delay: 140ms;">
                        <svg class="w-full h-7 text-[#c46b15]" viewBox="0 0 360 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Garis Kiri & Kanan -->
                            <line x1="28" y1="14" x2="146" y2="14" stroke="currentColor" stroke-width="1.5"/>
                            <line x1="214" y1="14" x2="332" y2="14" stroke="currentColor" stroke-width="1.5"/>
                            
                            <!-- Ujung Panah/Daun Etnik Kiri -->
                            <path d="M4 14L20 9.5L26 14L20 18.5L4 14Z" fill="currentColor"/>
                            <path d="M26 14C29 10 33 10 35 14C33 18 29 18 26 14Z" fill="currentColor"/>
                            <circle cx="38" cy="14" r="1.8" fill="currentColor"/>

                            <!-- Ujung Panah/Daun Etnik Kanan -->
                            <path d="M356 14L340 9.5L334 14L340 18.5L356 14Z" fill="currentColor"/>
                            <path d="M334 14C331 10 327 10 325 14C327 18 331 18 334 14Z" fill="currentColor"/>
                            <circle cx="322" cy="14" r="1.8" fill="currentColor"/>

                            <!-- Ukiran Sulur Simetris Tengah -->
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
                        <h3 class="story-reveal font-sacramento text-4xl sm:text-5xl text-[#1a1a1a] mb-1 leading-tight">
                            ${esc(item.title)}
                        </h3>
                        <p class="story-reveal font-lora font-semibold text-xs sm:text-sm tracking-[0.14em] uppercase text-[#b86214] mb-4" style="transition-delay: 80ms;">
                            ${esc(item.locationYear)}
                        </p>
                        <p class="story-reveal font-lora text-sm sm:text-[15px] text-[#222222] leading-relaxed px-2" style="transition-delay: 140ms;">
                            ${esc(item.desc)}
                        </p>
                    </article>
                    ${dividerSvg}
                `;
            }).join('');

            // Render Galeri Foto
            const galleryGrid = document.getElementById('gallery-grid');
            galleryGrid.innerHTML = WEDDING_CONFIG.gallery.map(esc).map((src, idx) => `
                <div onclick="openLightbox('${src}')" class="group relative aspect-[4/5] rounded-2xl overflow-hidden border-2 border-royal-gold/50 cursor-pointer shadow-lg">
                    <img src="${src}" alt="Prewedding ${idx + 1}" loading="lazy" onerror="this.src='https://placehold.co/600x750/2E070D/E5C158?text=Foto+${idx+1}'" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-royal-maroonDark/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="w-10 h-10 rounded-full bg-royal-gold text-royal-maroonDark flex items-center justify-center shadow">
                            <i class="fa-solid fa-magnifying-glass-plus"></i>
                        </span>
                    </div>
                </div>
            `).join('');

            // Render Kartu Rekening Kado Digital
            const giftWrapper = document.getElementById('gift-cards-wrapper');
            giftWrapper.innerHTML = WEDDING_CONFIG.bankAccounts.map(acc => `
                <div class="rounded-3xl border-2 border-royal-gold/60 bg-gradient-to-br from-royal-maroonDark to-royal-espresso p-6 shadow-xl relative overflow-hidden">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-cinzel font-bold text-lg text-royal-goldLight tracking-wider">${esc(acc.bank)}</span>
                        <i class="fa-solid fa-credit-card text-royal-gold text-xl"></i>
                    </div>
                    <p class="font-mono text-xl sm:text-2xl font-bold text-white tracking-widest mb-1">${esc(acc.number)}</p>
                    <p class="text-xs sm:text-sm text-royal-cream/80 mb-5">a.n. <span class="font-semibold text-royal-goldLight">${esc(acc.holder)}</span></p>
                    <button onclick="copyText('${esc(acc.number)}', 'Nomor rekening berhasil disalin!')" class="inline-flex items-center gap-2 px-4 py-2 rounded-full gold-gradient-bg text-royal-maroonDark font-bold text-xs hover:scale-105 transition cursor-pointer">
                        <i class="fa-regular fa-copy"></i>
                        <span>Salin No. Rekening</span>
                    </button>
                </div>
            `).join('');

            // Alamat Kado Fisik
            document.getElementById('gift-recipient').textContent = `${WEDDING_CONFIG.giftAddress.recipient} (${WEDDING_CONFIG.giftAddress.phone})`;
            document.getElementById('gift-address-text').textContent = WEDDING_CONFIG.giftAddress.address;

            // Turut Mengundang
            document.getElementById('turut-groom-list').innerHTML = WEDDING_CONFIG.turutMengundangGroom.map(n => `<li>${esc(n)}</li>`).join('');
            document.getElementById('turut-bride-list').innerHTML = WEDDING_CONFIG.turutMengundangBride.map(n => `<li>${esc(n)}</li>`).join('');
        }

        // 2. Fungsi Buka Undangan & Pemutar File Musik MP3
        let isPlaying = false;

        function playBackgroundMusic() {
            const audio = document.getElementById('bg-music');
            const icon = document.getElementById('music-icon');
            if (!audio) return;

            audio.play().then(() => {
                isPlaying = true;
                icon.classList.add('animate-spin-slow');
            }).catch((err) => {
                console.warn("File musik.mp3 belum tersedia atau autoplay dibatasi:", err);
                isPlaying = false;
                icon.classList.remove('animate-spin-slow');
            });
        }

        function toggleAudio() {
            const audio = document.getElementById('bg-music');
            const icon = document.getElementById('music-icon');
            if (!audio) return;

            if (isPlaying && !audio.paused) {
                audio.pause();
                isPlaying = false;
                icon.classList.remove('animate-spin-slow');
                showToast("Musik latar dijeda");
            } else {
                audio.play().then(() => {
                    isPlaying = true;
                    icon.classList.add('animate-spin-slow');
                    showToast("Musik latar diputar");
                }).catch(() => {
                    showToast("Pastikan file musik.mp3 ada di folder yang sama");
                });
            }
        }

        function openInvitation() {
            const cover = document.getElementById('cover-overlay');
            cover.classList.add('cover-opened');
            playBackgroundMusic();
        }

        // 3. Countdown Timer Real-Time
        function updateCountdown() {
            const targetTime = new Date(WEDDING_CONFIG.countdownTarget).getTime();
            const now = new Date().getTime();
            const diff = targetTime - now;

            if (!(diff > 0)) {
                document.getElementById('cd-days').textContent = "00";
                document.getElementById('cd-hours').textContent = "00";
                document.getElementById('cd-minutes').textContent = "00";
                document.getElementById('cd-seconds').textContent = "00";
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById('cd-days').textContent = String(days).padStart(2, '0');
            document.getElementById('cd-hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('cd-minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('cd-seconds').textContent = String(seconds).padStart(2, '0');
        }

        // 4. Fitur Salin Teks & Toast Notification
        function copyText(text, successMsg) {
            const tempInput = document.createElement('textarea');
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            showToast(successMsg);
        }

        function copyGiftAddress() {
            const fullAddr = `${WEDDING_CONFIG.giftAddress.recipient} (${WEDDING_CONFIG.giftAddress.phone}) - ${WEDDING_CONFIG.giftAddress.address}`;
            copyText(fullAddr, "Alamat pengiriman kado berhasil disalin!");
        }

        let toastTimeout;
        function showToast(msg) {
            const toast = document.getElementById('toast-box');
            document.getElementById('toast-message').textContent = msg;
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 2800);
        }

        function toggleGiftBox() {
            const wrapper = document.getElementById('gift-cards-wrapper');
            wrapper.classList.toggle('hidden');
        }

        // 5. Lightbox Galeri
        function openLightbox(src) {
            const modal = document.getElementById('lightbox-modal');
            document.getElementById('lightbox-img').src = src;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLightbox() {
            const modal = document.getElementById('lightbox-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // 6. RSVP & Buku Tamu (Tersimpan di localStorage)
        const STORAGE_KEY = 'wishes_' + SLUG;
        const demoWishes = [
            {
                name: "Bayu Zhahran",
                status: "Hadir",
                guests: "Pasangan",
                message: "Selamat menempuh hidup baru Ejokk & Nailah!    Semoga menjadi keluarga yang sakinah, mawaddah, warahmah hingga maut memisahkan.",
                time: "Baru saja"
            },
            {
                name: "Anis Aulia",
                status: "Hadir",
                guests: "2 Orang",
                message: "MasyaAllah lancar sampai hari H yaaa Nailah cantikkkk! Langgeng juga ya dari jaman kulian.",
                time: "2 jam lalu"
            },
            {
                name: "Bpk. Wahyu Hidayat",
                status: "Hadir",
                guests: "Keluarga",
                message: "Barakallahu lakuma wa baraka ‘alaikuma wa jama’a bainakuma fi khair. Selamat berbahagia untuk kedua keluarga besar.",
                time: "1 hari lalu"
            }
        ];

        const defaultWishes = DATA ? [] : demoWishes;

        function loadWishes() {
            let wishes = [];
            try {
                const saved = localStorage.getItem(STORAGE_KEY);
                wishes = saved ? JSON.parse(saved) : defaultWishes;
            } catch (e) {
                wishes = defaultWishes;
            }
            renderWishes(wishes);
        }

        function renderWishes(wishes) {
            const listEl = document.getElementById('wishes-list');
            document.getElementById('wishes-count').textContent = `${wishes.length} Ucapan`;

            listEl.innerHTML = wishes.map(w => {
                const badgeColor = w.status === 'Hadir'
                    ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40'
                    : 'bg-amber-500/20 text-amber-300 border-amber-500/40';

                return `
                    <div class="rounded-2xl bg-black/35 border border-royal-gold/25 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <span class="font-bold text-sm text-royal-goldLight">${escapeHtml(w.name)}</span>
                            <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-semibold ${badgeColor}">
                                ${escapeHtml(w.status)} • ${escapeHtml(w.guests)}
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-royal-cream/90 leading-relaxed mb-2">${escapeHtml(w.message)}</p>
                        <span class="text-[10px] text-royal-cream/50"><i class="fa-regular fa-clock mr-1"></i>${w.time}</span>
                    </div>
                `;
            }).join('');
        }

        function handleRsvpSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('rsvp-name').value.trim();
            const status = document.getElementById('rsvp-status').value;
            const guests = document.getElementById('rsvp-guests').value;
            const message = document.getElementById('rsvp-message').value.trim();

            if (!name || !message) return;

            let wishes = [];
            try {
                const saved = localStorage.getItem(STORAGE_KEY);
                wishes = saved ? JSON.parse(saved) : [...defaultWishes];
            } catch (err) {
                wishes = [...defaultWishes];
            }

            wishes.unshift({
                name,
                status,
                guests,
                message,
                time: "Baru saja"
            });

            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(wishes));
            } catch (err) {}

            renderWishes(wishes);
            document.getElementById('rsvp-message').value = '';
            showToast("Terima kasih! Konfirmasi & ucapan Anda telah terkirim.");
        }

        function esc(v) { return escapeHtml(String(v ?? '')); }

        function escapeHtml(str) {
            return str.replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[m]);
        }

        // 7. Scroll Entrance Observer untuk Bagian Our Love Story
        function initStoryScrollAnimation() {
            const revealElements = document.querySelectorAll('#section-story .story-reveal');
            if (!('IntersectionObserver' in window)) {
                revealElements.forEach(el => el.classList.add('is-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.15,
                rootMargin: '0px 0px -40px 0px'
            });

            revealElements.forEach(el => observer.observe(el));
        }

        // Jalankan saat halaman selesai dimuat
        window.addEventListener('DOMContentLoaded', () => {
            populateInvitationData();
            hideEmptySections();
            initStoryScrollAnimation();
            updateCountdown();
            setInterval(updateCountdown, 1000);
            loadWishes();
        });
    </script>
</body>
</html>