<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Tema {{ $template->nama }} — CHARA</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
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
</head>
<body class="bg-ivory text-obsidian font-sans antialiased selection:bg-obsidian selection:text-ivory">

    @php
        $isMonochrome = str_contains(strtolower($template->slug), 'monochrome') || str_contains(strtolower($template->slug), 'celine');
        $isHeritage   = str_contains(strtolower($template->slug), 'kirana') || str_contains(strtolower($template->slug), 'adat') || str_contains(strtolower($template->slug), 'nusantara');

        $accentClass = $isMonochrome ? 'text-obsidian' : ($isHeritage ? 'text-amber-800' : 'text-terracotta');
        $bgTheme     = $isMonochrome ? 'bg-zinc-50' : ($isHeritage ? 'bg-stone-100' : 'bg-ivory');
    @endphp

    <!-- =====================================================================
         BANNER PREVIEW ATAS (FLOATING BAR)
    ====================================================================== -->
    <div class="sticky top-0 z-50 bg-obsidian text-ivory border-b border-ivory/15 px-4 sm:px-8 py-3">
        <div class="max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}#katalog" class="text-[10px] uppercase tracking-[0.22em] text-ivory/70 hover:text-ivory transition-colors">
                    ← Kembali
                </a>
                <span class="text-ivory/30">|</span>
                <p class="text-[10px] uppercase tracking-[0.22em]">
                    Mode Pratinjau: <span class="font-semibold text-amber-300">{{ $template->nama }}</span>
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('customer.invitations.create', ['template' => $template->slug]) }}"
                   class="bg-ivory text-obsidian px-5 py-2 rounded-full text-[10px] uppercase tracking-[0.22em] font-medium hover:bg-terracotta hover:text-ivory transition-colors">
                    Gunakan Tema Ini
                </a>
            </div>
        </div>
    </div>

    <!-- =====================================================================
         SAMPUL UNDANGAN (COVER)
    ====================================================================== -->
    <section class="min-h-[90vh] flex flex-col items-center justify-center text-center px-6 py-20 {{ $bgTheme }} border-b border-hairline relative overflow-hidden">
        <div class="max-w-xl mx-auto space-y-6">
            <p class="text-[10px] uppercase tracking-[0.32em] text-taupe">The Wedding Celebration of</p>

            <h1 class="font-serif text-5xl sm:text-7xl font-light tracking-tight text-obsidian">
                Arka <span class="italic {{ $accentClass }}">&</span> Naya
            </h1>

            <p class="text-xs sm:text-sm text-obsidian/70 font-light tracking-widest uppercase">
                Sabtu, 24 Oktober 2026 • Binjai & Medan
            </p>

            <div class="w-44 h-56 mx-auto my-6 overflow-hidden border border-hairline bg-alabaster p-2">
                <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=700&q=80"
                     alt="Arka & Naya"
                     class="w-full h-full object-cover {{ $isMonochrome ? 'grayscale contrast-125' : '' }}">
            </div>

            <div class="bg-ivory/90 border border-hairline px-6 py-4 max-w-xs mx-auto">
                <p class="text-[9px] uppercase tracking-[0.24em] text-taupe">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                <p class="font-serif text-xl text-obsidian mt-1">Tamu Undangan</p>
            </div>

            <div class="pt-2">
                <a href="#mempelai" class="inline-block bg-obsidian text-ivory px-8 py-3.5 rounded-full text-[10px] uppercase tracking-[0.24em] hover:bg-terracotta transition-colors">
                    Buka Undangan
                </a>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         PROFIL MEMPELAI
    ====================================================================== -->
    <section id="mempelai" class="py-20 px-6 border-b border-hairline bg-ivory">
        <div class="max-w-3xl mx-auto text-center space-y-12">
            <div class="space-y-3">
                <p class="text-[10px] uppercase tracking-[0.28em] {{ $accentClass }}">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
                <p class="text-xs sm:text-sm text-obsidian/70 font-light leading-relaxed max-w-lg mx-auto">
                    Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan acara pernikahan putra-putri kami:
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-10 items-center pt-4">
                <div class="space-y-2">
                    <p class="text-[9px] uppercase tracking-[0.24em] text-taupe">Mempelai Pria</p>
                    <h2 class="font-serif text-3xl text-obsidian">Arka Pratama, S.Kom.</h2>
                    <p class="text-xs text-obsidian/65 font-light">Putra pertama dari Bapak Hendra Wijaya & Ibu Ratna Sari</p>
                </div>

                <div class="space-y-2">
                    <p class="text-[9px] uppercase tracking-[0.24em] text-taupe">Mempelai Wanita</p>
                    <h2 class="font-serif text-3xl text-obsidian">Naya Putri Maharani, S.E.</h2>
                    <p class="text-xs text-obsidian/65 font-light">Putri kedua dari Bapak Surya Darma & Ibu Kartika Dewi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         WAKTU & LOKASI ACARA
    ====================================================================== -->
    <section class="py-20 px-6 border-b border-hairline {{ $bgTheme }}">
        <div class="max-w-3xl mx-auto text-center space-y-10">
            <div>
                <p class="text-[10px] uppercase tracking-[0.28em] text-taupe mb-2">Save The Date</p>
                <h2 class="font-serif text-4xl font-light text-obsidian">Rangkaian Acara</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-ivory border border-hairline p-8 space-y-3">
                    <p class="text-[10px] uppercase tracking-[0.24em] {{ $accentClass }}">Akad Nikah</p>
                    <h3 class="font-serif text-2xl text-obsidian">Sabtu, 24 Oktober 2026</h3>
                    <p class="text-xs text-obsidian/70 font-light">Pukul 08.30 – 10.30 WIB</p>
                    <p class="text-xs text-taupe font-light pt-2 border-t border-hairline">
                        Masjid Agung Kota Binjai<br>Jl. Soekarno-Hatta, Binjai
                    </p>
                </div>

                <div class="bg-ivory border border-hairline p-8 space-y-3">
                    <p class="text-[10px] uppercase tracking-[0.24em] {{ $accentClass }}">Resepsi Pernikahan</p>
                    <h3 class="font-serif text-2xl text-obsidian">Sabtu, 24 Oktober 2026</h3>
                    <p class="text-xs text-obsidian/70 font-light">Pukul 11.00 – 15.00 WIB</p>
                    <p class="text-xs text-taupe font-light pt-2 border-t border-hairline">
                        Grand Ballroom Binjai<br>Jl. Veteran, Kec. Binjai Kota
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         FOOTER DEMO & CTA PESAN
    ====================================================================== -->
    <footer class="py-16 px-6 text-center bg-ivory space-y-5">
        <p class="font-serif text-3xl text-obsidian">Tertarik dengan Tema {{ $template->nama }}?</p>
        <p class="text-xs text-obsidian/65 font-light max-w-md mx-auto">
            Silakan masuk ke dashboard untuk memesan tema ini dan mulai mengisi data undangan pernikahan Anda.
        </p>
        <div class="pt-2">
            <a href="{{ route('customer.invitations.create', ['template' => $template->slug]) }}"
               class="inline-block bg-obsidian text-ivory px-8 py-3.5 rounded-full text-[10px] uppercase tracking-[0.24em] hover:bg-terracotta transition-colors">
                Pesan Tema {{ $template->nama }} Sekarang
            </a>
        </div>
        <p class="text-[10px] uppercase tracking-[0.22em] text-taupe pt-6">
            CHARA — Curated Digital Wedding Invitations
        </p>
    </footer>

</body>
</html>