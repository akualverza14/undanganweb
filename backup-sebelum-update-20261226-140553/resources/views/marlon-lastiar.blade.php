@php
  $inv = $invitation ?? null;

  $resolveMedia = function (?string $path) {
      if (! $path) return '';
      if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) return $path;
      $clean = ltrim($path, '/');
      return \Illuminate\Support\Str::startsWith($clean, 'storage/') ? asset($clean) : asset('storage/' . $clean);
  };

  $isCatalogThumb = function (?string $path) {
      if (! $path) return true;
      return \Illuminate\Support\Str::contains(strtolower($path), ['templates/', 'default', 'budi-siti', 'royal-ethnic', 'marlon-lastiar', 'catalog']);
  };

  $p1Short = $inv ? ($inv->panggilan_pria ?: $inv->nama_lengkap_pria ?: 'Mempelai Pria') : 'Marlon';
  $p2Short = $inv ? ($inv->panggilan_wanita ?: $inv->nama_lengkap_wanita ?: 'Mempelai Wanita') : 'Lastiar';
  $p1Full = $inv ? ($inv->nama_lengkap_pria ?: $p1Short) : 'Marlon Panjaitan';
  $p2Full = $inv ? ($inv->nama_lengkap_wanita ?: $p2Short) : 'Lastiar Tampubolon';
  $p1Parents = $inv ? (($inv->ortu_pria && $inv->ortu_pria !== '-') ? $inv->ortu_pria : 'Keluarga Mempelai Pria') : 'Tigor Panjaitan & Nirmala Panjaitan';
  $p2Parents = $inv ? (($inv->ortu_wanita && $inv->ortu_wanita !== '-') ? $inv->ortu_wanita : 'Keluarga Mempelai Wanita') : 'Janathan Tampubolon & Tiurma Tampubolon';

  $events = $inv?->events ?? collect();
  $ev1Obj = $events->firstWhere('jenis', 'akad') ?? $events->first();
  $ev2Obj = $events->firstWhere('jenis', 'resepsi') ?? $events->skip(1)->first() ?? $ev1Obj;

  $splitVenueAddr = function (?string $raw, string $defaultVenue, string $defaultAddr) {
      $text = trim((string) $raw);
      if ($text === '' || $text === '-') return [$defaultVenue, $defaultAddr];
      $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text)), fn ($l) => $l !== ''));
      if (count($lines) >= 2) return [$lines[0], implode(', ', array_slice($lines, 1))];
      return [$lines[0], $lines[0]];
  };

  [$ev1Venue, $ev1Addr] = $splitVenueAddr($ev1Obj->alamat ?? null, 'Gereja HKBP Balige', 'Balige, Sumatera Utara');
  [$ev2Venue, $ev2Addr] = $splitVenueAddr($ev2Obj->alamat ?? null, 'Gedung Serbaguna Balige', 'Gedung Serbaguna HKBP Balige, Balige III, Kabupaten Toba, Sumatera Utara');

  $rawDate = $ev1Obj->tanggal ?? $ev2Obj->tanggal ?? null;
  try {
      $carbonDate = $rawDate ? \Carbon\Carbon::parse($rawDate)->setTime(17, 30, 0) : \Carbon\Carbon::parse('2027-09-18 17:30:00');
  } catch (\Throwable $e) {
      $carbonDate = \Carbon\Carbon::parse('2027-09-18 17:30:00');
  }

  $targetIso = $carbonDate->format('Y-m-d\TH:i:s') . '+07:00';
  $dateLabel = $rawDate ? $carbonDate->locale('id')->translatedFormat('d F Y') : '18 September 2027';

  $ev1Time = trim((string) ($ev1Obj->jam ?? ''));
  $ev1Time = $ev1Time !== '' ? $ev1Time : '17:30';
  $ev2Time = trim((string) ($ev2Obj->jam ?? ''));
  $ev2Time = $ev2Time !== '' ? $ev2Time : '19:00';

  $welcomeTime = $inv ? $ev1Time : '16:30';
  $city = $inv ? '' : 'Balige';
  $fullAddress = $inv ? trim($ev2Venue . ($ev2Addr && $ev2Addr !== $ev2Venue ? ', ' . $ev2Addr : '')) : 'Gedung Serbaguna HKBP Balige, Balige III, Kabupaten Toba, Sumatera Utara';
  $mapsQuery = $fullAddress ?: 'Gedung Serbaguna HKBP Balige';

  $heroPhotoUrl = '';
  if ($inv) {
      if (! $isCatalogThumb($inv->thumbnail ?? null)) {
          $heroPhotoUrl = $resolveMedia($inv->thumbnail);
      } elseif (! empty($inv->foto_pria)) {
          $heroPhotoUrl = $resolveMedia($inv->foto_pria);
      } elseif (! empty($inv->foto_wanita)) {
          $heroPhotoUrl = $resolveMedia($inv->foto_wanita);
      }
  }

  $defaultGallery = [
      ['url' => '', 'caption' => 'Momen Pertama', 'tone' => 'linear-gradient(155deg,#a98f74,#583928)'],
      ['url' => '', 'caption' => 'Senja di Taman', 'tone' => 'linear-gradient(155deg,#c9b399,#6f4d38)'],
      ['url' => '', 'caption' => 'Langkah Bersama', 'tone' => 'linear-gradient(155deg,#8d745c,#452a1c)'],
      ['url' => '', 'caption' => 'Menuju Hari Bahagia', 'tone' => 'linear-gradient(155deg,#bfa78c,#5f402e)'],
      ['url' => '', 'caption' => 'Janji Suci', 'tone' => 'linear-gradient(155deg,#9b7e64,#4d2f20)'],
      ['url' => '', 'caption' => 'Selamanya', 'tone' => 'linear-gradient(155deg,#d3bea3,#72523d)'],
  ];
  $galCol = $inv?->galleries ?? collect();
  $galleryData = $galCol->count() > 0
      ? $galCol->map(fn ($g, $idx) => [
          'url' => $resolveMedia($g->foto ?? null),
          'caption' => 'Foto ' . ($idx + 1),
          'tone' => 'linear-gradient(155deg,#a98f74,#583928)',
      ])->values()->all()
      : $defaultGallery;

  $timelineData = $inv
      ? [
          ['time' => $ev1Time, 'desc' => 'Upacara / Pemberkatan pernikahan'],
          ['time' => $ev2Time, 'desc' => 'Resepsi & ramah tamah'],
      ]
      : [
          ['time' => '16:30', 'desc' => 'Penyambutan keluarga kedua belah pihak'],
          ['time' => '17:30', 'desc' => 'Pemberkatan pernikahan'],
          ['time' => '18:45', 'desc' => 'Foto bersama di gereja'],
          ['time' => '19:30', 'desc' => 'Pesta adat dimulai'],
          ['time' => '20:00', 'desc' => 'Mangulosi oleh hula-hula'],
      ];

  $musicUrl = ($inv && !empty($inv->link_musik)) ? $resolveMedia($inv->link_musik) : '';

  $wishesCol = $inv?->wishes ?? collect();
  $initialWishes = $wishesCol->count() > 0
      ? $wishesCol->map(fn ($w) => [
          'guestName' => $w->nama ?? 'Tamu',
          'attendance' => 'hadir',
          'guestCount' => 1,
          'message' => $w->pesan ?? '',
          'aiFormatted' => false,
      ])->values()->all()
      : [
          [
              'guestName' => 'Raka & Nisa',
              'attendance' => 'hadir',
              'guestCount' => 2,
              'message' => "Selamat menempuh hidup baru untuk {$p1Short} dan {$p2Short}. Semoga Tuhan selalu memberkati perjalanan rumah tangga kalian dengan damai dan sukacita.",
              'aiFormatted' => false,
          ],
          [
              'guestName' => 'Keluarga Hutapea',
              'attendance' => 'hadir',
              'guestCount' => 3,
              'message' => 'Kiranya kasih dan kehangatan hari ini terus menyertai langkah kalian berdua hingga menua bersama.',
              'aiFormatted' => false,
          ],
      ];

  $slug = $inv->slug ?? null;
  $rsvpPostUrl = ($slug && \Illuminate\Support\Facades\Route::has('invitation.rsvp')) ? route('invitation.rsvp', $slug) : '';
  $wishPostUrl = ($slug && \Illuminate\Support\Facades\Route::has('invitation.wish')) ? route('invitation.wish', $slug) : '';
@endphp<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Undangan Pernikahan — {{ $p1Short }} &amp; {{ $p2Short }}</title>
  <meta
    name="description"
    content="Dengan penuh sukacita kami mengundang Bapak/Ibu/Saudara/i untuk hadir di hari bahagia Marlon Panjaitan & Lastiar Tampubolon."
  />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap"
    rel="stylesheet"
  />

  <style>
    :root {
      /* Palet warna utama sesuai referensi */
      --brown-deep: #4c2d1d;
      --brown-card: #583523;
      --brown-mid: #745540;
      --brown-soft: #9d7e67;
      --cream-paper: #f3efe8;
      --cream-card: #faf7f2;
      --cream-soft: #ede6da;
      --gold-seal: #d7b47c;
      --gold-deep: #b88f52;
      --swatch-peach: #e7c8ad;
      --surface-backdrop: #e6dfd4;
      --surface-input: #ffffff;
      --text-error: #9c2b23;

      --text-on-cream: #4c2d1d;
      --text-muted-cream: #7d614f;
      --text-on-brown: #faf5ee;
      --text-muted-brown: #dccbbd;
      --rule-cream: #ded5c8;
      --rule-brown: rgba(250, 245, 238, 0.28);

      --font-serif: "Cormorant Garamond", Georgia, serif;
      --font-sans: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;

      --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
      --radius-card: 10px;
      --radius-pill: 999px;
      --shadow-card: 0 20px 50px -15px rgba(34, 17, 9, 0.32);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    html,
    body {
      margin: 0;
      padding: 0;
      overflow-x: clip;
      background-color: var(--surface-backdrop);
      color: var(--text-on-cream);
      font-family: var(--font-serif);
      font-size: 16px;
      line-height: 1.55;
      scroll-behavior: smooth;
    }

    h1, h2, h3, p, dl, dd, dt, ul, figure {
      margin: 0;
    }

    :where(a, button, input, select, textarea, summary):focus-visible {
      outline: 2px solid var(--gold-seal);
      outline-offset: 2px;
    }

    /* =====================================================
       1. COVER OVERLAY ("Buka" Modal Splash Screen)
       ===================================================== */
    .cover-screen {
      position: fixed;
      inset: 0;
      z-index: 100;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      background:
        radial-gradient(circle at 28% 22%, #673e29 0%, #52301f 52%, #3f2214 100%);
      transition: opacity 0.65s var(--ease-out), transform 0.65s var(--ease-out), visibility 0.65s;
    }

    .cover-screen.is-opened {
      opacity: 0;
      transform: translateY(-14px);
      visibility: hidden;
      pointer-events: none;
    }

    .snow-canvas {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1;
    }

    .cover-card {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 39rem;
      padding: 1.75rem 2rem 2.25rem;
      background-color: var(--cream-card);
      border-radius: 6px;
      box-shadow: 0 26px 60px -12px rgba(20, 9, 4, 0.58);
      text-align: center;
      overflow: hidden;
    }

    .cover-heart-seal {
      position: relative;
      z-index: 3;
      width: 3rem;
      height: 3rem;
      margin: 0 auto 1.05rem;
      border-radius: 50%;
      background-color: var(--brown-deep);
      color: var(--cream-card);
      display: grid;
      place-items: center;
      box-shadow: 0 6px 16px rgba(45, 24, 14, 0.28);
    }

    .cover-bouquet {
      position: absolute;
      top: -0.35rem;
      width: clamp(9.5rem, 26vw, 13.75rem);
      height: clamp(9.5rem, 26vw, 13.75rem);
      pointer-events: none;
      z-index: 1;
    }

    .cover-bouquet-left {
      left: -0.35rem;
    }

    .cover-bouquet-right {
      right: -0.35rem;
      transform: scaleX(-1);
    }

    .cover-names {
      position: relative;
      z-index: 2;
      font-size: clamp(2.15rem, 4.4vw, 2.75rem);
      font-weight: 400;
      line-height: 1.04;
      letter-spacing: -0.01em;
      color: var(--text-on-cream);
    }

    .cover-amp {
      display: block;
      font-size: 1.15rem;
      margin: 0.1rem 0;
      color: var(--brown-soft);
    }

    .cover-divider {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.65rem;
      margin: 0.8rem auto;
      max-width: 8.5rem;
      color: var(--brown-soft);
      font-size: 0.75rem;
    }

    .cover-divider::before,
    .cover-divider::after {
      content: "";
      flex: 1;
      height: 1px;
      background-color: var(--rule-cream);
    }

    .cover-date {
      position: relative;
      z-index: 2;
      font-size: 1.05rem;
      color: var(--text-muted-cream);
    }

    .cover-invite-text {
      position: relative;
      z-index: 2;
      margin-top: 0.9rem;
      font-size: 1rem;
      color: var(--text-muted-cream);
    }

    .btn-pill {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      min-height: 2.75rem;
      padding: 0.6rem 2rem;
      border: 0;
      border-radius: var(--radius-pill);
      background-color: var(--brown-deep);
      color: var(--text-on-brown);
      font-family: var(--font-serif);
      font-size: 1.05rem;
      letter-spacing: 0.02em;
      cursor: pointer;
      text-decoration: none;
      box-shadow: 0 8px 20px -6px rgba(42, 22, 12, 0.45);
      transition:
        background-color 0.2s var(--ease-out),
        transform 0.2s var(--ease-out);
    }

    .btn-pill:hover:not(:disabled) {
      background-color: #3a2115;
      transform: translateY(-1px);
    }

    .btn-pill:disabled {
      opacity: 0.55;
      cursor: not-allowed;
    }

    .cover-open-btn {
      position: relative;
      z-index: 2;
      margin-top: 1.2rem;
      min-height: 2.5rem;
      padding: 0.5rem 2.25rem;
    }

    /* =====================================================
       2. KANVAS KERTAS TENGAH (Mobile-First Editorial Sheet)
       ===================================================== */
    .invitation-sheet {
      position: relative;
      width: 100%;
      max-width: 44rem;
      margin-inline: auto;
      background-color: var(--cream-paper);
      background-image:
        radial-gradient(rgba(120, 95, 75, 0.04) 1px, transparent 0);
      background-size: 22px 22px;
      box-shadow: 0 0 60px rgba(45, 29, 18, 0.12);
      overflow: hidden;
    }

    .section-kicker {
      text-align: center;
      font-family: var(--font-serif);
      font-size: 0.95rem;
      font-weight: 600;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--text-on-cream);
    }

    /* =====================================================
       3. HERO AMPLOP TERBUKA & WATERMARK GEREJA/KASTIL
       ===================================================== */
    .envelope-hero {
      position: relative;
      padding-top: 3rem;
      padding-bottom: 4.5rem;
      text-align: center;
      overflow: hidden;
    }

    .castle-watermark {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.14;
      pointer-events: none;
      color: #a99a89;
    }

    .envelope-stage {
      position: relative;
      z-index: 2;
      max-width: 24rem;
      margin: 2.5rem auto 0;
      padding: 0 1rem;
    }

    .envelope-wrapper {
      position: relative;
      width: 100%;
      padding-top: 4.25rem;
    }

    .envelope-flap {
      position: relative;
      width: 100%;
      height: 11rem;
      background-color: #653e2b;
      clip-path: polygon(50% 0%, 100% 65%, 100% 100%, 0% 100%, 0% 65%);
      border-top: 4px dotted var(--cream-paper);
    }

    .envelope-photo-card {
      position: relative;
      z-index: 2;
      width: 78%;
      aspect-ratio: 4 / 3;
      margin: -9.5rem auto 0;
      padding: 0.45rem;
      background-color: var(--cream-card);
      box-shadow: 0 12px 28px rgba(32, 16, 8, 0.25);
      transform: rotate(-3deg);
      transition: transform 0.6s var(--ease-out);
    }

    .envelope-photo-card img,
    .envelope-photo-fallback {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .envelope-photo-fallback {
      background: linear-gradient(155deg, #d7cbb8 0%, #9b846d 55%, #5c4333 100%);
      color: var(--cream-card);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      font-size: 0.9rem;
    }

    .envelope-pocket {
      position: relative;
      z-index: 3;
      height: 8.5rem;
      margin-top: -3.2rem;
      background:
        linear-gradient(155deg, #643d29 0%, var(--brown-card) 55%, #472919 100%);
      clip-path: polygon(0 0, 50% 42%, 100% 0, 100% 100%, 0 100%);
      border-radius: 0 0 6px 6px;
      box-shadow: 0 18px 36px -10px rgba(36, 19, 10, 0.45);
    }

    .wax-seal {
      position: relative;
      z-index: 4;
      width: 3.1rem;
      height: 3.1rem;
      margin: -6.3rem auto 3.2rem;
      border-radius: 50%;
      background: radial-gradient(circle at 35% 30%, #ebd2a4, var(--gold-seal) 55%, var(--gold-deep) 100%);
      color: #6a4920;
      display: grid;
      place-items: center;
      box-shadow:
        0 4px 10px rgba(34, 18, 8, 0.4),
        inset 0 1px 2px rgba(255, 248, 232, 0.7);
    }

    .envelope-ribbon {
      position: absolute;
      top: -0.9rem;
      left: -0.8rem;
      width: 3.5rem;
      height: 3.5rem;
      z-index: 5;
      pointer-events: none;
    }

    .envelope-bouquet-left {
      position: absolute;
      left: -2rem;
      top: 5rem;
      width: 9.5rem;
      height: 9.5rem;
      z-index: 4;
      pointer-events: none;
    }

    .envelope-bouquet-right {
      position: absolute;
      right: -2.2rem;
      bottom: -1.6rem;
      width: 10.5rem;
      height: 10.5rem;
      z-index: 4;
      transform: rotate(15deg) scaleX(-1);
      pointer-events: none;
    }

    /* =====================================================
       4. KARTU COKLAT (Info Upacara, Info Resepsi, Susunan)
       ===================================================== */
    .brown-card-section {
      position: relative;
      padding: 2rem 1.25rem 3.5rem;
    }

    @media (min-width: 40rem) {
      .brown-card-section {
        padding: 2.5rem 3.5rem 4rem;
      }
    }

    .names-preface {
      text-align: center;
      margin-bottom: 1.5rem;
      font-size: 2rem;
      line-height: 1.05;
      color: var(--text-on-cream);
    }

    .names-preface span {
      display: block;
      font-size: 1.1rem;
      color: var(--brown-soft);
    }

    .dark-card {
      position: relative;
      background-color: var(--brown-card);
      color: var(--text-on-brown);
      border-radius: var(--radius-card);
      padding: 2.75rem 1.5rem;
      text-align: center;
      box-shadow: var(--shadow-card);
    }

    @media (min-width: 40rem) {
      .dark-card {
        padding: 3.25rem 2.75rem;
      }
    }

    .card-bouquet {
      position: absolute;
      width: 10.5rem;
      height: 10.5rem;
      pointer-events: none;
      z-index: 3;
    }

    .card-bouquet-tr {
      top: 3rem;
      right: -2.4rem;
      transform: scaleX(-1) rotate(-10deg);
    }

    .card-bouquet-bl {
      bottom: 2.25rem;
      left: -2.5rem;
      transform: rotate(12deg);
    }

    .card-bouquet-ml {
      top: 36%;
      left: -2.75rem;
      transform: rotate(18deg);
    }

    .card-bouquet-br {
      bottom: -2rem;
      right: -2.25rem;
      transform: scaleX(-1) rotate(12deg);
    }

    .card-heading {
      font-size: 0.95rem;
      font-weight: 600;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--text-on-brown);
    }

    .parents-split {
      margin: 1.5rem auto;
      max-width: 24rem;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      font-size: 0.85rem;
      color: var(--text-muted-brown);
    }

    .parents-split > div:first-child {
      padding-right: 0.75rem;
      border-right: 1px solid var(--rule-brown);
    }

    .parents-split strong {
      display: block;
      font-weight: 500;
      color: var(--text-on-brown);
      margin-bottom: 0.2rem;
    }

    .card-intro-copy {
      max-width: 30ch;
      margin: 1.5rem auto;
      font-size: 1rem;
      color: var(--text-muted-brown);
    }

    .couple-full-names {
      margin: 1.75rem 0 2.25rem;
      font-size: clamp(1.85rem, 4.5vw, 2.35rem);
      line-height: 1.2;
      color: var(--text-on-brown);
    }

    .couple-full-names .amp {
      display: block;
      font-size: 1.25rem;
      margin: 0.35rem 0;
      color: var(--text-muted-brown);
    }

    .ceremony-block {
      margin-top: 2rem;
    }

    .ceremony-label {
      font-size: 0.82rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--text-on-brown);
    }

    .ceremony-venue {
      font-size: 1rem;
      color: var(--text-muted-brown);
      margin-top: 0.15rem;
    }

    .date-row-meta {
      display: flex;
      justify-content: center;
      gap: 2.25rem;
      margin-top: 0.65rem;
      font-size: 0.75rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--text-muted-brown);
    }

    .date-lockup {
      display: inline-flex;
      align-items: center;
      gap: 0.85rem;
      margin-top: 0.25rem;
    }

    .date-day-big {
      font-size: 2.85rem;
      line-height: 1;
      color: var(--text-on-brown);
      font-variant-numeric: tabular-nums;
    }

    .date-month-year {
      padding-left: 0.85rem;
      border-left: 1px solid var(--rule-brown);
      text-align: left;
      font-size: 0.95rem;
      line-height: 1.25;
      color: var(--text-on-brown);
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    /* =====================================================
       5. GALERI FOTO (3D Coverflow Carousel)
       ===================================================== */
    .gallery-section {
      padding: 3.5rem 0 2.5rem;
      text-align: center;
    }

    .coverflow-stage {
      position: relative;
      height: 22rem;
      margin-top: 2rem;
      perspective: 1100px;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      touch-action: pan-y;
    }

    .coverflow-track {
      position: relative;
      width: 100%;
      height: 100%;
      transform-style: preserve-3d;
    }

    .coverflow-slide {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 13.5rem;
      height: 18.5rem;
      border-radius: 8px;
      overflow: hidden;
      background-color: var(--brown-card);
      box-shadow: 0 18px 36px rgba(28, 14, 7, 0.25);
      cursor: pointer;
      transition:
        transform 0.55s var(--ease-out),
        opacity 0.55s var(--ease-out);
    }

    .coverflow-slide img,
    .slide-placeholder {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .slide-placeholder {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1.25rem;
      color: var(--cream-card);
      text-align: center;
      font-size: 0.95rem;
    }

    .gallery-arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      z-index: 20;
      width: 2.25rem;
      height: 2.25rem;
      border-radius: 50%;
      border: 1px solid rgba(76, 45, 29, 0.2);
      background-color: rgba(250, 247, 242, 0.85);
      color: var(--brown-deep);
      display: grid;
      place-items: center;
      cursor: pointer;
      transition: background-color 0.2s, transform 0.2s;
    }

    .gallery-arrow:hover {
      background-color: var(--cream-card);
      transform: translateY(-50%) scale(1.06);
    }

    .gallery-prev { left: 1rem; }
    .gallery-next { right: 1rem; }

    .gallery-counter {
      margin-top: 0.75rem;
      font-size: 0.85rem;
      color: var(--text-muted-cream);
      font-variant-numeric: tabular-nums;
    }

    /* =====================================================
       6. INFO RESEPSI, COUNTDOWN & MINI KALENDER
       ===================================================== */
    .resepsi-times {
      display: flex;
      justify-content: center;
      gap: 2.5rem;
      margin-top: 1.75rem;
    }

    .resepsi-times-label {
      font-size: 0.72rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--text-muted-brown);
    }

    .resepsi-times-val {
      margin-top: 0.2rem;
      font-size: 1.25rem;
      font-variant-numeric: tabular-nums;
      color: var(--text-on-brown);
    }

    .countdown-box {
      margin-top: 1.75rem;
    }

    .countdown-title {
      font-size: 0.75rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--text-muted-brown);
    }

    .countdown-line {
      margin-top: 0.35rem;
      font-size: 1.05rem;
      color: var(--text-on-brown);
      font-variant-numeric: tabular-nums;
    }

    .mini-calendar {
      margin: 1.75rem auto 0;
      max-width: 20rem;
      padding: 1.25rem 1rem 1.35rem;
      background-color: var(--cream-card);
      color: var(--text-on-cream);
      border-radius: 8px;
      box-shadow: 0 10px 24px rgba(24, 11, 5, 0.25);
    }

    .cal-month {
      font-family: var(--font-serif);
      font-style: italic;
      font-size: 1.35rem;
      color: var(--text-on-cream);
      margin-bottom: 0.75rem;
    }

    .cal-weekdays,
    .cal-days {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 0.25rem;
      text-align: center;
      font-variant-numeric: tabular-nums;
    }

    .cal-weekdays {
      padding-bottom: 0.45rem;
      margin-bottom: 0.45rem;
      border-bottom: 1px solid var(--brown-soft);
      font-size: 0.72rem;
      color: var(--text-muted-cream);
    }

    .cal-day {
      height: 1.85rem;
      display: grid;
      place-items: center;
      font-size: 0.85rem;
      color: var(--text-on-cream);
    }

    .cal-day.is-wedding {
      position: relative;
      color: var(--cream-card);
      font-weight: 600;
      font-size: 0.78rem;
    }

    .cal-day.is-wedding svg {
      position: absolute;
      width: 1.75rem;
      height: 1.75rem;
      z-index: 0;
      color: var(--brown-deep);
    }

    .cal-day.is-wedding span {
      position: relative;
      z-index: 1;
    }

    .add-calendar-btn {
      margin-top: 1.5rem;
      border: 0;
      background: transparent;
      color: var(--text-on-brown);
      font-family: var(--font-serif);
      font-size: 0.95rem;
      text-decoration: underline;
      text-underline-offset: 4px;
      cursor: pointer;
    }

    .rsvp-jump-wrap {
      margin-top: 1.75rem;
      text-align: center;
    }

    .rsvp-jump-btn {
      font-size: 0.82rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 0.7rem 1.75rem;
    }

    /* =====================================================
       7. LOKASI & MAPS + DRESS CODE
       ===================================================== */
    .venue-section {
      padding: 2rem 1.35rem 3.5rem;
      text-align: center;
    }

    @media (min-width: 40rem) {
      .venue-section {
        padding: 2rem 3.5rem 4rem;
      }
    }

    .venue-sub {
      margin-top: 0.45rem;
      font-size: 1rem;
      color: var(--text-muted-cream);
    }

    .map-frame-wrap {
      margin-top: 1.5rem;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid var(--rule-cream);
      background-color: var(--cream-card);
      box-shadow: 0 12px 28px rgba(45, 28, 16, 0.12);
    }

    .map-frame-wrap iframe {
      display: block;
      width: 100%;
      height: 17.5rem;
      border: 0;
    }

    .map-direction-row {
      margin-top: 1rem;
      display: flex;
      justify-content: center;
      gap: 1.25rem;
      flex-wrap: wrap;
      font-size: 0.95rem;
      color: var(--text-muted-cream);
    }

    .map-link {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      color: var(--text-on-cream);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .copy-addr-btn {
      border: 0;
      background: transparent;
      font-family: var(--font-serif);
      font-size: 0.95rem;
      color: var(--text-muted-cream);
      cursor: pointer;
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .dress-code-block {
      margin-top: 3rem;
    }

    .swatches {
      margin-top: 1rem;
      display: flex;
      justify-content: center;
      gap: 0.85rem;
    }

    .swatch {
      width: 2.25rem;
      height: 2.25rem;
      border-radius: 50%;
      border: 1px solid rgba(76, 45, 29, 0.25);
    }

    /* =====================================================
       8. SUSUNAN ACARA (Timeline Vertikal)
       ===================================================== */
    .timeline-list {
      position: relative;
      margin: 2.25rem auto 0;
      max-width: 26rem;
      text-align: left;
    }

    .timeline-row {
      position: relative;
      display: grid;
      grid-template-columns: 4.5rem 1.5rem 1fr;
      align-items: start;
      gap: 0.75rem;
      padding-bottom: 1.75rem;
    }

    .timeline-row:last-child {
      padding-bottom: 0;
    }

    .timeline-time {
      text-align: right;
      font-size: 1rem;
      font-variant-numeric: tabular-nums;
      color: var(--text-on-brown);
    }

    .timeline-axis {
      position: relative;
      display: flex;
      justify-content: center;
      height: 100%;
    }

    .timeline-dot {
      width: 0.45rem;
      height: 0.45rem;
      margin-top: 0.45rem;
      border-radius: 50%;
      background-color: var(--text-on-brown);
      position: relative;
      z-index: 2;
    }

    .timeline-row:not(:last-child) .timeline-axis::after {
      content: "";
      position: absolute;
      top: 0.7rem;
      bottom: -2rem;
      width: 1px;
      background-color: var(--rule-brown);
    }

    .timeline-desc {
      font-size: 1rem;
      color: var(--text-muted-brown);
      line-height: 1.35;
    }

    /* =====================================================
       9. RSVP & AI WISH FORMATTER + WISHLIST
       ===================================================== */
    .rsvp-section {
      padding: 2rem 1.25rem 4rem;
    }

    @media (min-width: 40rem) {
      .rsvp-section {
        padding: 2rem 3.5rem 4.5rem;
      }
    }

    .rsvp-card {
      background-color: var(--cream-card);
      border: 1px solid var(--rule-cream);
      border-radius: var(--radius-card);
      padding: 2.25rem 1.35rem;
      box-shadow: 0 12px 30px rgba(45, 29, 18, 0.08);
    }

    @media (min-width: 40rem) {
      .rsvp-card {
        padding: 2.75rem 2.5rem;
      }
    }

    .rsvp-sub {
      text-align: center;
      margin-top: 0.5rem;
      color: var(--text-muted-cream);
      font-size: 1rem;
    }

    .rsvp-form {
      margin-top: 1.75rem;
      display: flex;
      flex-direction: column;
      gap: 1.15rem;
      font-family: var(--font-sans);
    }

    .form-label {
      display: block;
      font-size: 0.85rem;
      font-weight: 500;
      color: var(--text-on-cream);
      margin-bottom: 0.35rem;
    }

    .form-control {
      width: 100%;
      min-height: 2.85rem;
      padding: 0.65rem 0.9rem;
      border: 1px solid var(--rule-cream);
      border-radius: 6px;
      background-color: var(--surface-input);
      color: var(--text-on-cream);
      font-family: var(--font-sans);
      font-size: 1rem;
      transition: border-color 0.2s;
    }

    .form-control:focus {
      border-color: var(--brown-deep);
    }

    .form-row-2 {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1rem;
    }

    @media (min-width: 34rem) {
      .form-row-2 {
        grid-template-columns: 1fr 1fr;
      }
    }

    .att-group {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.5rem;
    }

    .att-btn {
      min-height: 2.85rem;
      border: 1px solid var(--rule-cream);
      border-radius: 6px;
      background-color: var(--surface-input);
      color: var(--text-muted-cream);
      font-family: var(--font-sans);
      font-size: 0.875rem;
      font-weight: 500;
      cursor: pointer;
      transition: background-color 0.15s, color 0.15s, border-color 0.15s;
    }

    .att-btn[aria-pressed="true"] {
      background-color: var(--brown-deep);
      border-color: var(--brown-deep);
      color: var(--text-on-brown);
    }

    .ai-bar {
      margin-top: 0.6rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
    }

    .ai-tones {
      display: flex;
      flex-wrap: wrap;
      gap: 0.35rem;
      align-items: center;
    }

    .ai-tone-btn {
      min-height: 2rem;
      padding: 0 0.7rem;
      border: 1px solid var(--rule-cream);
      border-radius: var(--radius-pill);
      background: transparent;
      color: var(--text-muted-cream);
      font-family: var(--font-sans);
      font-size: 0.78rem;
      cursor: pointer;
    }

    .ai-tone-btn[aria-pressed="true"] {
      background-color: var(--cream-soft);
      border-color: var(--brown-mid);
      color: var(--brown-deep);
      font-weight: 600;
    }

    .ai-trigger-btn {
      min-height: 2.25rem;
      padding: 0 0.9rem;
      border: 1px solid var(--brown-deep);
      border-radius: var(--radius-pill);
      background-color: transparent;
      color: var(--brown-deep);
      font-family: var(--font-sans);
      font-size: 0.8rem;
      font-weight: 500;
      cursor: pointer;
      transition: background-color 0.15s, color 0.15s;
    }

    .ai-trigger-btn:hover:not(:disabled) {
      background-color: var(--brown-deep);
      color: var(--text-on-brown);
    }

    .ai-trigger-btn:disabled {
      opacity: 0.55;
      cursor: not-allowed;
    }

    .ai-suggestion-box {
      padding: 1rem;
      border: 1px solid var(--brown-soft);
      border-radius: 8px;
      background-color: var(--cream-paper);
    }

    .ai-suggestion-text {
      font-family: var(--font-serif);
      font-size: 1.1rem;
      color: var(--text-on-cream);
      margin-top: 0.35rem;
    }

    .ai-suggestion-actions {
      display: flex;
      gap: 0.5rem;
      margin-top: 0.75rem;
      flex-wrap: wrap;
    }

    .ai-settings {
      border-top: 1px solid var(--rule-cream);
      padding-top: 0.75rem;
      font-size: 0.8rem;
      color: var(--text-muted-cream);
    }

    .ai-settings summary {
      cursor: pointer;
      font-weight: 500;
      color: var(--text-on-cream);
    }

    .ai-settings-fields {
      margin-top: 0.65rem;
      display: grid;
      gap: 0.65rem;
    }

    .status-msg {
      font-size: 0.85rem;
      font-weight: 500;
    }

    .status-error { color: var(--text-error); }
    .status-ok { color: var(--brown-deep); }

    .wishes-block {
      margin-top: 2.5rem;
      padding-top: 2rem;
      border-top: 1px solid var(--rule-cream);
    }

    .wishes-top {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      margin-bottom: 1rem;
    }

    .wishes-top h3 {
      font-size: 1.5rem;
    }

    .wishes-total {
      font-family: var(--font-sans);
      font-size: 0.82rem;
      color: var(--text-muted-cream);
    }

    .wishes-feed {
      list-style: none;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: 0.9rem;
    }

    .wish-card {
      padding: 1rem 1.1rem;
      border-radius: 8px;
      background-color: var(--cream-paper);
      border: 1px solid var(--rule-cream);
    }

    .wish-head {
      display: flex;
      justify-content: space-between;
      gap: 0.5rem;
      font-family: var(--font-sans);
      font-size: 0.85rem;
    }

    .wish-name {
      font-weight: 600;
      color: var(--text-on-cream);
    }

    .wish-badge {
      color: var(--text-muted-cream);
    }

    .wish-body {
      margin-top: 0.45rem;
      font-size: 1.05rem;
      color: var(--text-on-cream);
    }

    .wish-ai-note {
      margin-top: 0.35rem;
      font-family: var(--font-sans);
      font-size: 0.75rem;
      color: var(--text-muted-cream);
    }

    /* Footer */
    .closing-footer {
      background-color: var(--brown-card);
      color: var(--text-on-brown);
      text-align: center;
      padding: 3rem 1.5rem;
    }

    .closing-footer h2 {
      color: var(--text-on-brown);
      font-size: 2rem;
      margin-top: 0.4rem;
    }

    .closing-footer p {
      color: var(--text-muted-brown);
      font-size: 0.95rem;
    }

    /* Tombol Musik Mengambang */
    .music-fab {
      position: fixed;
      right: 1.25rem;
      bottom: 1.25rem;
      z-index: 40;
      width: 2.85rem;
      height: 2.85rem;
      border-radius: 50%;
      border: 1px solid rgba(250, 245, 238, 0.35);
      background-color: var(--brown-deep);
      color: var(--cream-card);
      display: grid;
      place-items: center;
      cursor: pointer;
      box-shadow: 0 8px 20px rgba(24, 11, 5, 0.35);
      transition: transform 0.2s var(--ease-out);
    }

    .music-fab:hover {
      transform: scale(1.06);
    }

    /* Animasi scroll reveal halus */
    .reveal {
      opacity: 1;
      transform: translateY(0);
      transition: opacity 0.7s var(--ease-out), transform 0.7s var(--ease-out);
    }

    .js-ready .reveal:not(.is-visible) {
      opacity: 0;
      transform: translateY(18px);
    }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .cover-sparkle { animation: none; }
      .js-ready .reveal:not(.is-visible) {
        opacity: 1;
        transform: none;
      }
      *, *::before, *::after {
        transition-duration: 0.01ms !important;
      }
    }
  </style>
</head>
<body>
  <!-- Simbol SVG Buket Bunga Kering Botanis Berlapis -->
  <svg width="0" height="0" style="position:absolute;overflow:hidden" aria-hidden="true">
    <defs>
      <filter id="petal-soft-shadow" x="-15%" y="-15%" width="130%" height="130%">
        <feDropShadow dx="1" dy="2" stdDeviation="2.2" flood-color="#3c2012" flood-opacity="0.18" />
      </filter>
      <radialGradient id="rose-cream-grad" cx="42%" cy="38%" r="65%">
        <stop offset="0%" stop-color="#fffaf3" />
        <stop offset="58%" stop-color="#f7dfc4" />
        <stop offset="100%" stop-color="#e5b890" />
      </radialGradient>
      <radialGradient id="rose-petal-grad" cx="35%" cy="30%" r="72%">
        <stop offset="0%" stop-color="#fffdf9" />
        <stop offset="50%" stop-color="#f4d6b6" />
        <stop offset="100%" stop-color="#d8a378" />
      </radialGradient>
      <radialGradient id="mahogany-grad" cx="40%" cy="35%" r="70%">
        <stop offset="0%" stop-color="#9e674d" />
        <stop offset="55%" stop-color="#76432e" />
        <stop offset="100%" stop-color="#4e291b" />
      </radialGradient>
      <linearGradient id="leaf-olive-grad" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" stop-color="#b7a485" />
        <stop offset="100%" stop-color="#7d6b50" />
      </linearGradient>
      <linearGradient id="leaf-wheat-grad" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" stop-color="#ebd8bf" />
        <stop offset="100%" stop-color="#c3a784" />
      </linearGradient>

      <g id="dried-bouquet">
        <!-- 1. Bulu Pampas Kering (kipas lembut di latar belakang) -->
        <g stroke-linecap="round" fill="none">
          <!-- Plume 1 (kanan atas) -->
          <path d="M12 12 Q105 16 196 34" stroke="#d4bc9b" stroke-width="1.4" />
          <path d="M68 18 Q106 8 134 10 M84 20 Q124 12 156 16 M102 22 Q142 18 176 24 M120 24 Q158 22 190 30" stroke="#e8d6be" stroke-width="2.1" opacity="0.85" />
          <path d="M74 22 Q112 28 142 32 M94 25 Q134 32 164 38 M116 28 Q154 36 184 42" stroke="#dcc3a3" stroke-width="1.8" opacity="0.8" />
          <!-- Plume 2 (diagonal kanan) -->
          <path d="M10 20 Q88 54 174 88" stroke="#ccb28e" stroke-width="1.2" />
          <path d="M72 44 Q108 42 138 52 M92 52 Q128 52 158 64 M112 62 Q146 62 172 78" stroke="#ebd9c2" stroke-width="2" opacity="0.85" />
          <path d="M80 50 Q108 66 134 80 M102 60 Q130 76 156 90 M124 70 Q150 84 170 96" stroke="#d5ba98" stroke-width="1.8" opacity="0.78" />
          <!-- Plume 3 (bawah kiri) -->
          <path d="M18 14 Q28 106 54 198" stroke="#cbb08c" stroke-width="1.3" />
          <path d="M22 72 Q12 108 16 138 M26 94 Q16 130 22 160 M32 118 Q24 152 34 182" stroke="#e9d7bf" stroke-width="2.1" opacity="0.85" />
          <path d="M26 76 Q40 112 44 142 M32 100 Q46 134 50 164 M38 126 Q52 158 56 188" stroke="#d6bc9a" stroke-width="1.9" opacity="0.82" />
          <!-- Plume 4 (diagonal bawah) -->
          <path d="M16 16 Q58 92 106 168" stroke="#bfa27d" stroke-width="1.2" />
          <path d="M46 68 Q40 100 50 128 M58 88 Q54 120 66 146 M72 110 Q70 140 86 164" stroke="#e6d0b4" stroke-width="1.8" opacity="0.78" />
        </g>

        <!-- 2. Daun Ruscus & Eucalyptus Kering dengan Tulang Daun -->
        <g>
          <path d="M148 22 C164 12, 186 14, 202 22 C184 32, 162 32, 148 22 Z" fill="url(#leaf-olive-grad)" />
          <path d="M150 22 Q175 21 198 22" stroke="#68573f" stroke-width="0.7" fill="none" opacity="0.55" />

          <path d="M142 54 C162 46, 184 52, 198 66 C178 72, 156 68, 142 54 Z" fill="url(#leaf-wheat-grad)" />
          <path d="M144 55 Q170 59 194 65" stroke="#9e8261" stroke-width="0.7" fill="none" opacity="0.55" />

          <path d="M118 98 C138 96, 158 106, 170 122 C148 124, 130 114, 118 98 Z" fill="url(#leaf-olive-grad)" />
          <path d="M120 99 Q144 109 166 120" stroke="#62513a" stroke-width="0.7" fill="none" opacity="0.55" />

          <path d="M84 126 C94 144, 96 166, 90 184 C78 168, 76 146, 84 126 Z" fill="url(#leaf-olive-grad)" />
          <path d="M84 128 Q88 154 89 180" stroke="#62513a" stroke-width="0.7" fill="none" opacity="0.55" />

          <path d="M48 124 C42 146, 32 168, 16 184 C16 162, 28 140, 48 124 Z" fill="url(#leaf-olive-grad)" />
          <path d="M46 127 Q32 154 19 180" stroke="#62513a" stroke-width="0.7" fill="none" opacity="0.55" />

          <path d="M36 92 C22 108, 12 126, 6 146 C22 134, 32 114, 36 92 Z" fill="url(#leaf-wheat-grad)" />
          <path d="M16 48 C6 66, 4 88, 10 108 C22 92, 24 68, 16 48 Z" fill="url(#leaf-olive-grad)" />
        </g>

        <!-- 3. Ranting Baby's Breath (Gypsophila) & Bunga Kering Kecil -->
        <g>
          <path d="M116 42 Q144 40 168 48 M142 42 Q154 28 166 24 M134 74 Q152 84 166 96 M54 114 Q42 144 36 170 M68 122 Q68 146 72 168" stroke="#977e63" stroke-width="0.85" fill="none" />
          <!-- Kuntum kecil gyp -->
          <circle cx="168" cy="48" r="3.6" fill="#fbf3e7" />
          <circle cx="174" cy="44" r="2.8" fill="#f3dfc6" />
          <circle cx="164" cy="24" r="3.4" fill="#fffaf2" />
          <circle cx="170" cy="28" r="2.5" fill="#ebd2b5" />
          <circle cx="154" cy="34" r="3" fill="#faefe0" />
          <circle cx="166" cy="96" r="3.5" fill="#fff9f0" />
          <circle cx="158" cy="90" r="2.6" fill="#eed6ba" />
          <circle cx="146" cy="82" r="3.2" fill="#f8ebd8" />
          <circle cx="36" cy="170" r="3.6" fill="#fffaf1" />
          <circle cx="42" cy="162" r="2.8" fill="#ebd2b5" />
          <circle cx="30" cy="154" r="3.2" fill="#f9ecdb" />
          <circle cx="72" cy="168" r="3.4" fill="#fffaf1" />
          <circle cx="66" cy="156" r="2.7" fill="#ecd2b4" />
          <circle cx="122" cy="12" r="3.2" fill="#faeee0" />
          <circle cx="136" cy="16" r="2.6" fill="#ebd3b6" />
        </g>

        <!-- 4. Bunga Coklat Tua / Mahogany Dahlia (Sudut Atas) -->
        <g transform="translate(104, 34)" filter="url(#petal-soft-shadow)">
          <!-- Kelopak luar berlapis -->
          <path d="M0 -30 C7 -30, 12 -18, 6 -8 C15 -16, 26 -16, 28 -8 C28 -1, 18 4, 9 2 C20 6, 26 16, 20 22 C14 26, 6 18, 3 9 C6 20, 4 30, -4 30 C-10 30, -10 18, -4 8 C-14 16, -24 20, -28 12 C-30 5, -19 0, -9 0 C-20 -4, -28 -12, -23 -19 C-18 -25, -8 -17, -4 -8 C-9 -18, -7 -30, 0 -30 Z" fill="url(#mahogany-grad)" />
          <!-- Kelopak tengah lebih terang -->
          <path d="M0 -20 C5 -20, 7 -10, 3 -4 C10 -10, 18 -9, 19 -3 C19 2, 11 5, 5 2 C12 6, 15 14, 10 17 C6 19, 1 12, 0 5 C-1 14, -6 19, -11 16 C-15 13, -10 5, -4 2 C-12 4, -19 1, -18 -5 C-17 -10, -9 -9, -3 -4 C-6 -11, -5 -20, 0 -20 Z" fill="#8b553d" opacity="0.88" />
          <!-- Kelopak dalam & putik -->
          <circle cx="0" cy="0" r="8" fill="#542c1d" />
          <circle cx="-2.5" cy="-2" r="1.4" fill="#d8b384" />
          <circle cx="2.5" cy="-1.5" r="1.3" fill="#d8b384" />
          <circle cx="0" cy="2.5" r="1.5" fill="#c79e6d" />
          <circle cx="-1" cy="0" r="1.1" fill="#edd0a8" />
        </g>

        <!-- 5. Bunga Mawar Sekunder Kiri Atas & Kanan Tengah (Blush Cream) -->
        <g transform="translate(38, 52)" filter="url(#petal-soft-shadow)">
          <path d="M0 -22 C10 -22, 20 -14, 21 -3 C22 10, 12 20, 0 21 C-12 22, -21 12, -22 0 C-22 -12, -12 -22, 0 -22 Z" fill="#dfc0a3" />
          <path d="M-12 -10 C-4 -18, 12 -15, 14 -3 C16 8, 5 16, -6 13 C-16 10, -18 -2, -12 -10 Z" fill="#f3dcc4" />
          <path d="M-5 -6 C1 -10, 9 -6, 8 1 C7 8, -2 9, -6 4 C-9 -1, -7 -4, -5 -6 Z" fill="#cfa07b" />
        </g>

        <g transform="translate(132, 74)" filter="url(#petal-soft-shadow)">
          <circle cx="0" cy="0" r="16" fill="#e4c2a2" />
          <path d="M-11 -6 C-5 -14, 9 -12, 12 -2 C14 7, 5 13, -4 11 C-12 9, -15 0, -11 -6 Z" fill="#f6e0c7" />
          <path d="M-4 -4 C1 -7, 7 -4, 6 1 C5 6, -2 6, -5 2 Z" fill="#d8aa83" />
        </g>

        <!-- 6. Bunga Mawar Taman Krem Utama (Hero Bloom Berlapis Romantis) -->
        <g transform="translate(76, 82)" filter="url(#petal-soft-shadow)">
          <!-- Kelopak luar melebar lembut -->
          <path d="M-4 -36 C12 -39, 30 -28, 34 -12 C38 4, 29 22, 14 31 C-2 39, -22 33, -31 18 C-39 3, -34 -18, -20 -30 C-14 -34, -9 -35, -4 -36 Z" fill="url(#rose-cream-grad)" />
          <!-- Kelopak luar berlekuk -->
          <path d="M-24 -22 C-12 -34, 10 -34, 24 -20 C16 -14, 10 -12, 0 -13 C-10 -14, -18 -17, -24 -22 Z" fill="#fffaf3" opacity="0.92" />
          <path d="M26 -16 C35 -3, 33 16, 20 26 C15 18, 14 10, 17 0 C19 -8, 22 -12, 26 -16 Z" fill="#f6dcc0" opacity="0.95" />
          <path d="M-29 12 C-22 28, -4 35, 13 29 C8 20, 2 16, -8 15 C-17 14, -24 13, -29 12 Z" fill="#ecc49d" opacity="0.95" />
          <path d="M-30 -14 C-36 0, -32 18, -20 24 C-16 14, -15 4, -18 -4 C-21 -10, -26 -12, -30 -14 Z" fill="#faead7" opacity="0.92" />

          <!-- Kelopak tengah memeluk pusat -->
          <path d="M0 -22 C14 -22, 23 -11, 22 2 C21 14, 10 22, -2 21 C-14 20, -22 10, -21 -3 C-20 -15, -10 -22, 0 -22 Z" fill="url(#rose-petal-grad)" />
          <path d="M-16 -8 C-8 -20, 12 -19, 17 -6 C10 -2, 2 -1, -6 -2 C-12 -3, -14 -5, -16 -8 Z" fill="#fffcf7" opacity="0.92" />
          <path d="M16 -4 C20 6, 13 17, 2 18 C-2 11, 0 4, 6 -1 C10 -4, 14 -5, 16 -4 Z" fill="#f3cfa9" opacity="0.9" />
          <path d="M-17 4 C-13 15, -2 20, 8 16 C4 9, -2 5, -9 4 C-13 3, -15 3, -17 4 Z" fill="#e9bc92" opacity="0.9" />

          <!-- Pusaran kelopak inti mawar -->
          <path d="M-1 -12 C7 -12, 13 -6, 12 2 C11 9, 4 12, -3 11 C-9 10, -13 3, -11 -4 C-9 -9, -5 -12, -1 -12 Z" fill="#f7dec2" />
          <path d="M-7 -3 C-2 -10, 8 -8, 9 0 C9 6, 2 9, -4 7 C-8 5, -9 0, -7 -3 Z" fill="#e4b186" />
          <path d="M-4 -1 C0 -6, 6 -4, 5 1 C4 5, -1 5, -3 2 C-4 0, -4 -1, -4 -1 Z" fill="#c98b5e" />
          <path d="M-1 0 C1 -2, 3 -1, 2 1 C1 2, -1 2, -1 0 Z" fill="#9c613d" />
        </g>

        <!-- 7. Kuncup Mawar Bawah -->
        <g transform="translate(46, 118)" filter="url(#petal-soft-shadow)">
          <circle cx="0" cy="0" r="13" fill="#f1d3b4" />
          <path d="M-9 -4 C-4 -11, 7 -9, 9 -1 C10 6, 2 10, -5 8 C-10 6, -11 0, -9 -4 Z" fill="#fceee0" />
          <path d="M-3 -2 C1 -5, 5 -2, 4 2 C3 5, -2 4, -3 1 Z" fill="#d39e74" />
        </g>
      </g>
    </defs>
  </svg>

  <!-- =====================================================
       1. COVER UNDANGAN ("Buka") + SALJU TURUN
       ===================================================== -->
  <div id="cover-overlay" class="cover-screen" role="dialog" aria-modal="true" aria-label="Sampul Undangan Pernikahan">
    <canvas id="snow-canvas" class="snow-canvas" aria-hidden="true"></canvas>

    <div class="cover-card">
      <svg class="cover-bouquet cover-bouquet-left" viewBox="0 0 220 220" aria-hidden="true">
        <use href="#dried-bouquet" />
      </svg>
      <svg class="cover-bouquet cover-bouquet-right" viewBox="0 0 220 220" aria-hidden="true">
        <use href="#dried-bouquet" />
      </svg>

      <div class="cover-heart-seal" aria-hidden="true">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
        </svg>
      </div>

      <h1 class="cover-names">
        <span data-bind="p1Short">{{ $p1Short }}</span>
        <span class="cover-amp">&amp;</span>
        <span data-bind="p2Short">{{ $p2Short }}</span>
      </h1>

      <div class="cover-divider" aria-hidden="true">&#10086;</div>

      <p class="cover-date" data-bind="dateLabel">{{ $dateLabel }}</p>
      <p class="cover-invite-text">Dengan Sukacita Mengundang</p>

      <button type="button" id="open-invitation-btn" class="btn-pill cover-open-btn">
        Buka
      </button>
    </div>
  </div>

  <!-- =====================================================
       HALAMAN UNDANGAN UTAMA
       ===================================================== -->
  <main class="invitation-sheet">
    <!-- 2. HERO AMPLOP TERBUKA -->
    <section class="envelope-hero" aria-labelledby="hero-kicker">
      <svg class="castle-watermark" viewBox="0 0 600 420" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
        <path d="M120 420 V210 L175 70 L230 210 V420" />
        <path d="M175 70 V25 M165 40 H185" />
        <path d="M230 420 V175 L300 40 L370 175 V420" />
        <path d="M300 40 V8 M290 22 H310" />
        <path d="M370 420 V225 L430 105 L490 225 V420" />
        <path d="M152 280 C152 250, 198 250, 198 280 V340 H152 Z" />
        <path d="M268 255 C268 210, 332 210, 332 255 V355 H268 Z" />
        <path d="M405 290 C405 262, 455 262, 455 290 V350 H405 Z" />
      </svg>

      <h2 id="hero-kicker" class="section-kicker" style="position:relative;z-index:2;">
        Pernikahan Kami
      </h2>
      <div class="cover-divider" style="margin-top:0.65rem;" aria-hidden="true">&#10086;</div>

      <div class="envelope-stage reveal">
        <div class="envelope-wrapper">
          <div class="envelope-flap" aria-hidden="true"></div>

          <div class="envelope-photo-card">
            <svg class="envelope-ribbon" viewBox="0 0 64 64" fill="none" aria-hidden="true">
              <path d="M30 28 C16 14, 4 20, 12 31 C18 37, 26 32, 30 28 Z" fill="#f2dfc4" stroke="#cfb088" stroke-width="1.2" />
              <path d="M32 28 C44 12, 58 18, 50 30 C44 37, 36 32, 32 28 Z" fill="#f7ead7" stroke="#cfb088" stroke-width="1.2" />
              <path d="M29 30 L18 54 L25 50 L30 33 Z" fill="#ebd2b0" stroke="#cfb088" stroke-width="1" />
              <path d="M33 30 L42 54 L36 51 L31 33 Z" fill="#f3dfc4" stroke="#cfb088" stroke-width="1" />
              <circle cx="31" cy="28" r="4" fill="#e6c49a" stroke="#c39d6e" stroke-width="1" />
            </svg>
            <img id="hero-photo-img" alt="Foto Pra-Nikah Pasangan" hidden />
            <div id="hero-photo-fallback" class="envelope-photo-fallback">
              <span>Foto Pasangan</span>
              <small style="opacity:0.85;margin-top:4px;">Ganti URL foto di WEDDING_CONFIG</small>
            </div>
          </div>

          <div class="envelope-pocket" aria-hidden="true"></div>

          <div class="wax-seal" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
              <path d="M12 20V8M12 14c-3-1-5-3-5-6 3 0 5 2 5 6Zm0-3c3-1 5-3 5-6-3 0-5 2-5 6Z" />
            </svg>
          </div>

          <svg class="envelope-bouquet-left" viewBox="0 0 220 220" aria-hidden="true">
            <use href="#dried-bouquet" />
          </svg>
          <svg class="envelope-bouquet-right" viewBox="0 0 220 220" aria-hidden="true">
            <use href="#dried-bouquet" />
          </svg>
        </div>
      </div>
    </section>

    <!-- 3. INFO UPACARA (Kartu Coklat Tua) -->
    <section class="brown-card-section reveal" aria-labelledby="info-upacara-title">
      <p class="names-preface">
        <strong style="font-weight:400;" data-bind="p1Short">Marlon</strong>
        <span>&amp;</span>
        <strong style="font-weight:400;" data-bind="p2Short">Lastiar</strong>
      </p>

      <div class="dark-card">
        <svg class="card-bouquet card-bouquet-tr" viewBox="0 0 220 220" aria-hidden="true">
          <use href="#dried-bouquet" />
        </svg>
        <svg class="card-bouquet card-bouquet-bl" viewBox="0 0 220 220" aria-hidden="true">
          <use href="#dried-bouquet" />
        </svg>

        <h2 id="info-upacara-title" class="card-heading">Info Upacara</h2>

        <div class="parents-split">
          <div>
            <strong>Bapak &amp; Ibu</strong>
            <span data-bind="p1Parents">Tigor Panjaitan &amp; Nirmala Panjaitan</span>
          </div>
          <div>
            <strong>Bapak &amp; Ibu</strong>
            <span data-bind="p2Parents">Janathan Tampubolon &amp; Tiurma Tampubolon</span>
          </div>
        </div>

        <p class="card-intro-copy">
          Dengan penuh sukacita kami mengundang Bapak/Ibu/Saudara/i untuk hadir di
          hari bahagia kami
        </p>

        <p class="couple-full-names">
          <span data-bind="p1Full">Marlon Panjaitan</span>
          <span class="amp">&amp;</span>
          <span data-bind="p2Full">Lastiar Tampubolon</span>
        </p>

        <div class="ceremony-block">
          <p class="ceremony-label" data-bind="ev1Title">Pemberkatan Pernikahan</p>
          <p class="ceremony-venue" data-bind="ev1Venue">Gereja HKBP Balige</p>
          <div class="date-row-meta">
            <span>Pukul <span data-bind="ev1Time">17:30</span></span>
            <span data-bind="dayName">Sabtu</span>
          </div>
          <div class="date-lockup">
            <span class="date-day-big" data-bind="dayNumber">18</span>
            <div class="date-month-year">
              <div data-bind="monthName">September</div>
              <div data-bind="yearNumber">2027</div>
            </div>
          </div>
        </div>

        <div class="ceremony-block">
          <p class="ceremony-label" data-bind="ev2Title">Pesta Adat</p>
          <p class="ceremony-venue" data-bind="ev2Venue">Gedung Serbaguna Balige</p>
          <div class="date-row-meta">
            <span>Pukul <span data-bind="ev2Time">19:00</span></span>
            <span data-bind="dayName">Sabtu</span>
          </div>
          <div class="date-lockup">
            <span class="date-day-big" data-bind="dayNumber">18</span>
            <div class="date-month-year">
              <div data-bind="monthName">September</div>
              <div data-bind="yearNumber">2027</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. GALERI FOTO (3D Coverflow) -->
    <section class="gallery-section reveal" aria-labelledby="gallery-title">
      <h2 id="gallery-title" class="section-kicker">Galeri Foto</h2>

      <div id="coverflow-stage" class="coverflow-stage">
        <button type="button" id="gal-prev" class="gallery-arrow gallery-prev" aria-label="Foto sebelumnya">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M15 18l-6-6 6-6" />
          </svg>
        </button>

        <div id="coverflow-track" class="coverflow-track"></div>

        <button type="button" id="gal-next" class="gallery-arrow gallery-next" aria-label="Foto berikutnya">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 18l6-6-6-6" />
          </svg>
        </button>
      </div>

      <p id="gallery-counter" class="gallery-counter">1 / 6</p>
    </section>

    <!-- 5. INFO RESEPSI, COUNTDOWN & MINI KALENDER -->
    <section class="brown-card-section reveal" aria-labelledby="info-resepsi-title">
      <div class="dark-card">
        <svg class="card-bouquet card-bouquet-ml" viewBox="0 0 220 220" aria-hidden="true">
          <use href="#dried-bouquet" />
        </svg>
        <svg class="card-bouquet card-bouquet-br" viewBox="0 0 220 220" aria-hidden="true">
          <use href="#dried-bouquet" />
        </svg>

        <h2 id="info-resepsi-title" class="card-heading">Info Resepsi</h2>

        <p class="ceremony-label" style="margin-top:1.75rem;">
          Resepsi Akan Diadakan Pada:
        </p>
        <div class="date-row-meta">
          <span><span data-bind="ev1Time">17:30</span></span>
          <span data-bind="dayName">Sabtu</span>
        </div>
        <div class="date-lockup">
          <span class="date-day-big" data-bind="dayNumber">18</span>
          <div class="date-month-year">
            <div data-bind="monthName">September</div>
            <div data-bind="yearNumber">2027</div>
          </div>
        </div>

        <div class="resepsi-times">
          <div>
            <p class="resepsi-times-label">Penyambutan Tamu</p>
            <p class="resepsi-times-val" data-bind="welcomeTime">16:30</p>
          </div>
          <div>
            <p class="resepsi-times-label">Resepsi</p>
            <p class="resepsi-times-val" data-bind="ev2Time">19:00</p>
          </div>
        </div>

        <div class="countdown-box">
          <p class="countdown-title">Hitung Mundur</p>
          <p id="countdown-inline" class="countdown-line">
            -- hari -- jam -- menit -- detik
          </p>
        </div>

        <div class="mini-calendar" aria-label="Kalender tanggal pernikahan">
          <p id="cal-month-title" class="cal-month">September 2027</p>
          <div class="cal-weekdays">
            <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span>
            <span>Jum</span><span>Sab</span><span>Min</span>
          </div>
          <div id="cal-days-grid" class="cal-days"></div>
        </div>

        <button type="button" id="add-calendar-btn" class="add-calendar-btn">
          Tambahkan ke Kalender
        </button>
      </div>

      <div class="rsvp-jump-wrap">
        <a href="#rsvp" class="btn-pill rsvp-jump-btn">Konfirmasi Kehadiran</a>
      </div>
    </section>

    <!-- 6. LOKASI RESEPSI, MAPS & DRESS CODE -->
    <section class="venue-section reveal" aria-labelledby="venue-heading">
      <h2 id="venue-heading" class="section-kicker">Tempat Resepsi Pernikahan</h2>
      <p class="venue-sub">
        <span data-bind="ev2Venue">Gedung Serbaguna Balige</span><br />
        <span data-bind="city">Balige</span>
      </p>

      <div class="map-frame-wrap">
        <iframe
          id="google-map-iframe"
          title="Peta Lokasi Acara"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
      </div>

      <div class="map-direction-row">
        <a id="google-map-link" target="_blank" rel="noopener noreferrer" class="map-link">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <polygon points="3 11 22 2 13 21 11 13 3 11" />
          </svg>
          <span>Petunjuk arah</span>
        </a>
        <button type="button" id="copy-address-btn" class="copy-addr-btn">
          Salin alamat
        </button>
      </div>

      <div class="dress-code-block">
        <h3 class="section-kicker" style="font-size:0.9rem;">Dress Code</h3>
        <p class="venue-sub" data-bind="dressCodeText">Busana Pesta</p>
        <div class="swatches" aria-label="Palet warna dress code">
          <span class="swatch" style="background-color:var(--brown-deep);" title="Coklat Tua"></span>
          <span class="swatch" style="background-color:var(--brown-mid);" title="Coklat Hangat"></span>
          <span class="swatch" style="background-color:var(--swatch-peach);" title="Krem Hangat"></span>
        </div>
      </div>
    </section>

    <!-- 7. SUSUNAN ACARA -->
    <section class="brown-card-section reveal" aria-labelledby="timeline-heading">
      <div class="dark-card">
        <h2 id="timeline-heading" class="card-heading">Susunan Acara</h2>
        <div id="timeline-list" class="timeline-list"></div>
      </div>
    </section>

    <!-- 8. RSVP & AI WISH FORMATTER + WISHLIST -->
    <section id="rsvp" class="rsvp-section reveal" aria-labelledby="rsvp-heading">
      <div class="rsvp-card">
        <h2 id="rsvp-heading" class="section-kicker">Konfirmasi Kehadiran &amp; Ucapan</h2>
        <p class="rsvp-sub">
          Kirimkan doa terbaik serta konfirmasi kehadiran Anda melalui formulir berikut.
        </p>

        <form id="rsvp-form" class="rsvp-form" novalidate>
          <div>
            <label for="guest-name" class="form-label">Nama Lengkap / Keluarga</label>
            <input
              id="guest-name"
              type="text"
              required
              placeholder="Contoh: Bintang &amp; Keluarga"
              class="form-control"
            />
          </div>

          <div class="form-row-2">
            <div>
              <span class="form-label">Kehadiran</span>
              <div class="att-group" role="group" aria-label="Status kehadiran">
                <button type="button" class="att-btn" data-att="hadir" aria-pressed="true">
                  Hadir
                </button>
                <button type="button" class="att-btn" data-att="berhalangan" aria-pressed="false">
                  Berhalangan
                </button>
              </div>
            </div>

            <div>
              <label for="guest-count" class="form-label">Jumlah Tamu</label>
              <select id="guest-count" class="form-control">
                <option value="1">1 orang</option>
                <option value="2">2 orang</option>
                <option value="3">3 orang</option>
                <option value="4">4 orang</option>
              </select>
            </div>
          </div>

          <div>
            <div style="display:flex;justify-content:space-between;align-items:baseline;">
              <label for="guest-wish" class="form-label">Ucapan &amp; Doa</label>
              <span id="wish-char-count" style="font-size:0.78rem;color:var(--text-muted-cream);">0/500</span>
            </div>
            <textarea
              id="guest-wish"
              rows="4"
              maxlength="500"
              required
              placeholder="Tulis ucapan Anda apa adanya, atau rapikan bahasanya dengan AI Wish Formatter..."
              class="form-control"
              style="min-height:6.5rem;resize:vertical;"
            ></textarea>

            <div class="ai-bar">
              <div class="ai-tones" role="group" aria-label="Pilih gaya bahasa AI">
                <span style="font-size:0.78rem;color:var(--text-muted-cream);">Gaya AI:</span>
                <button type="button" class="ai-tone-btn" data-tone="hangat" aria-pressed="true">Hangat</button>
                <button type="button" class="ai-tone-btn" data-tone="puitis" aria-pressed="false">Puitis</button>
                <button type="button" class="ai-tone-btn" data-tone="ringkas" aria-pressed="false">Ringkas</button>
              </div>

              <button type="button" id="ai-format-btn" class="ai-trigger-btn">
                Rapikan dengan AI
              </button>
            </div>
          </div>

          <p id="ai-error-msg" class="status-msg status-error" role="alert" hidden></p>

          <div id="ai-suggestion-box" class="ai-suggestion-box" hidden>
            <p id="ai-suggestion-label" style="font-size:0.8rem;font-weight:600;color:var(--text-on-cream);">
              Saran AI Wish Formatter
            </p>
            <p id="ai-suggestion-text" class="ai-suggestion-text"></p>
            <div class="ai-suggestion-actions">
              <button type="button" id="ai-apply-btn" class="btn-pill" style="font-size:0.88rem;padding:0.45rem 1.2rem;min-height:2.25rem;">
                Terapkan Ucapan
              </button>
              <button type="button" id="ai-cancel-btn" class="ai-trigger-btn" style="border-color:var(--rule-cream);color:var(--text-muted-cream);">
                Tetap Pakai Asli
              </button>
            </div>
          </div>

          <details class="ai-settings">
            <summary>Pengaturan Gemini API (untuk uji AI Wish Formatter)</summary>
            <div class="ai-settings-fields">
              <p>
                Masukkan Gemini API Key untuk mencoba langsung di browser (disimpan di sesi tab ini), atau isi URL backend proxy Anda untuk penggunaan publik.
              </p>
              <input
                id="gemini-key-input"
                type="password"
                autocomplete="off"
                placeholder="Gemini API Key (AIza...)"
                class="form-control"
              />
              <input
                id="proxy-url-input"
                type="url"
                placeholder="Opsional: URL Backend Proxy (https://.../api/format-wish)"
                class="form-control"
              />
            </div>
          </details>

          <p id="rsvp-feedback" class="status-msg" role="status" aria-live="polite" hidden></p>

          <div style="text-align:center;margin-top:0.4rem;">
            <button type="submit" class="btn-pill" style="min-width:14rem;">
              Kirim Konfirmasi &amp; Doa
            </button>
          </div>
        </form>

        <div class="wishes-block">
          <div class="wishes-top">
            <h3>Ucapan &amp; Doa Tamu</h3>
            <span id="wishes-total" class="wishes-total">2 pesan</span>
          </div>
          <ul id="wishes-feed" class="wishes-feed"></ul>
        </div>
      </div>
    </section>

    <footer class="closing-footer">
      <p>Terima kasih atas doa dan kehadiran Anda</p>
      <h2><span data-bind="p1Short">{{ $p1Short }}</span> &amp; <span data-bind="p2Short">{{ $p2Short }}</span></h2>
      <p style="margin-top:0.5rem;" data-bind="dateLabel">18 September 2027</p>
    </footer>
  </main>

  <button
    type="button"
    id="music-toggle-btn"
    class="music-fab"
    aria-label="Putar atau hentikan musik latar"
    aria-pressed="false"
  >
    <svg id="music-icon-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
      <path d="M9 18V5l12-2v13" />
      <circle cx="6" cy="18" r="3" />
      <circle cx="18" cy="16" r="3" />
      <line x1="2" y1="2" x2="22" y2="22" />
    </svg>
    <svg id="music-icon-on" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" hidden>
      <path d="M9 18V5l12-2v13" />
      <circle cx="6" cy="18" r="3" />
      <circle cx="18" cy="16" r="3" />
    </svg>
  </button>

  <script>
    /* =====================================================
       KONFIGURASI UNDANGAN — CUKUP UBAH BAGIAN INI SAJA
       ===================================================== */
    const WEDDING_CONFIG = {
      p1Short: @json($p1Short),
      p2Short: @json($p2Short),
      p1Full: @json($p1Full),
      p2Full: @json($p2Full),
      p1Parents: @json($p1Parents),
      p2Parents: @json($p2Parents),

      targetIso: @json($targetIso),
      dateLabel: @json($dateLabel),
      city: @json($city),
      dressCodeText: "Busana Pesta",

      ev1Title: "Pemberkatan / Akad",
      ev1Venue: @json($ev1Venue),
      ev1Time: @json($ev1Time),
      welcomeTime: @json($welcomeTime),

      ev2Title: "Resepsi / Pesta Adat",
      ev2Venue: @json($ev2Venue),
      ev2Time: @json($ev2Time),

      fullAddress: @json($fullAddress),
      mapsQuery: @json($mapsQuery),

      heroPhotoUrl: @json($heroPhotoUrl),

      gallery: @json($galleryData),

      timeline: @json($timelineData),

      musicUrl: @json($musicUrl),
    };

    (function () {
      document.documentElement.classList.add("js-ready");

      const STORAGE_WISHES = "undangan_wishes_brown_v1";
      const SESSION_API_KEY = "undangan_gemini_key";
      const SESSION_PROXY = "undangan_gemini_proxy";

      const MONTHS_ID = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember",
      ];
      const DAYS_ID = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];

      const targetDate = new Date(WEDDING_CONFIG.targetIso);

      // 1. Binding data konfigurasi
      const bindValues = {
        ...WEDDING_CONFIG,
        dayName: DAYS_ID[targetDate.getDay()],
        dayNumber: String(targetDate.getDate()),
        monthName: MONTHS_ID[targetDate.getMonth()],
        yearNumber: String(targetDate.getFullYear()),
      };

      document.querySelectorAll("[data-bind]").forEach((el) => {
        const key = el.getAttribute("data-bind");
        if (key && key in bindValues) {
          el.textContent = bindValues[key];
        }
      });

      const heroImg = document.getElementById("hero-photo-img");
      const heroFallback = document.getElementById("hero-photo-fallback");
      if (WEDDING_CONFIG.heroPhotoUrl) {
        heroImg.src = WEDDING_CONFIG.heroPhotoUrl;
        heroImg.hidden = false;
        heroFallback.hidden = true;
      }

      const encodedQuery = encodeURIComponent(WEDDING_CONFIG.mapsQuery);
      document.getElementById("google-map-iframe").src =
        `https://maps.google.com/maps?q=${encodedQuery}&t=&z=15&ie=UTF8&iwloc=&output=embed`;
      document.getElementById("google-map-link").href =
        `https://www.google.com/maps/search/?api=1&query=${encodedQuery}`;

      // 2. Cover, Efek Salju Terang Jatuh & Musik Latar
      const coverEl = document.getElementById("cover-overlay");
      const snowCanvas = document.getElementById("snow-canvas");
      const openBtn = document.getElementById("open-invitation-btn");
      const musicBtn = document.getElementById("music-toggle-btn");
      const iconOff = document.getElementById("music-icon-off");
      const iconOn = document.getElementById("music-icon-on");

      let snowAnimId = null;

      (function initSnowOverlay() {
        if (!snowCanvas) return;
        const ctx = snowCanvas.getContext("2d");
        if (!ctx) return;

        const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        let width = 0;
        let height = 0;
        const flakes = [];
        const FLAKE_COUNT = 52;

        function resizeSnow() {
          const dpr = Math.min(window.devicePixelRatio || 1, 2);
          width = coverEl.clientWidth || window.innerWidth;
          height = coverEl.clientHeight || window.innerHeight;
          snowCanvas.width = Math.floor(width * dpr);
          snowCanvas.height = Math.floor(height * dpr);
          ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        function createFlake(randomY) {
          const isCrystal = Math.random() < 0.42;
          const isWarmTint = Math.random() < 0.35;
          return {
            x: Math.random() * (width || window.innerWidth),
            y: randomY ? Math.random() * (height || window.innerHeight) : -20,
            radius: isCrystal ? 5 + Math.random() * 7 : 1.6 + Math.random() * 2.4,
            speedY: isCrystal ? 0.55 + Math.random() * 0.85 : 0.4 + Math.random() * 0.75,
            swayAmp: 0.35 + Math.random() * 0.75,
            swaySpeed: 0.012 + Math.random() * 0.018,
            phase: Math.random() * Math.PI * 2,
            angle: Math.random() * Math.PI,
            spin: (Math.random() - 0.5) * 0.015,
            alpha: isCrystal ? 0.62 + Math.random() * 0.32 : 0.5 + Math.random() * 0.42,
            isCrystal,
            color: isWarmTint ? "245, 214, 184" : "255, 250, 244",
          };
        }

        function drawCrystal(f) {
          ctx.save();
          ctx.translate(f.x, f.y);
          ctx.rotate(f.angle);
          ctx.strokeStyle = `rgba(${f.color}, ${f.alpha})`;
          ctx.lineWidth = Math.max(1.1, f.radius * 0.14);
          ctx.lineCap = "round";

          for (let i = 0; i < 6; i++) {
            ctx.rotate(Math.PI / 3);
            ctx.beginPath();
            ctx.moveTo(0, 0);
            ctx.lineTo(0, -f.radius);
            const branchPos = -f.radius * 0.58;
            const branchLen = f.radius * 0.32;
            ctx.moveTo(0, branchPos);
            ctx.lineTo(-branchLen * 0.65, branchPos - branchLen * 0.65);
            ctx.moveTo(0, branchPos);
            ctx.lineTo(branchLen * 0.65, branchPos - branchLen * 0.65);
            ctx.stroke();
          }
          ctx.restore();
        }

        function renderSnowFrame(tick) {
          ctx.clearRect(0, 0, width, height);
          for (let i = 0; i < flakes.length; i++) {
            const f = flakes[i];
            if (!prefersReduced) {
              f.y += f.speedY;
              f.x += Math.sin(tick * f.swaySpeed + f.phase) * f.swayAmp;
              f.angle += f.spin;

              if (f.y > height + 24) {
                flakes[i] = createFlake(false);
              }
              if (f.x > width + 20) f.x = -20;
              if (f.x < -20) f.x = width + 20;
            }

            if (f.isCrystal) {
              drawCrystal(f);
            } else {
              ctx.beginPath();
              ctx.arc(f.x, f.y, f.radius, 0, Math.PI * 2);
              ctx.fillStyle = `rgba(${f.color}, ${f.alpha})`;
              ctx.fill();
            }
          }
        }

        resizeSnow();
        for (let i = 0; i < FLAKE_COUNT; i++) {
          flakes.push(createFlake(true));
        }

        if (prefersReduced) {
          renderSnowFrame(0);
        } else {
          let tick = 0;
          const loop = () => {
            if (coverEl.classList.contains("is-opened")) {
              snowAnimId = null;
              return;
            }
            tick += 1;
            renderSnowFrame(tick);
            snowAnimId = window.requestAnimationFrame(loop);
          };
          snowAnimId = window.requestAnimationFrame(loop);
        }

        window.addEventListener("resize", () => {
          if (!coverEl.classList.contains("is-opened")) {
            resizeSnow();
            if (prefersReduced) renderSnowFrame(0);
          }
        });
      })();

      const audioEl = WEDDING_CONFIG.musicUrl ? new Audio(WEDDING_CONFIG.musicUrl) : null;
      if (audioEl) audioEl.loop = true;
      let audioCtx = null;
      let chimeTimer = null;
      let isPlaying = false;

      function playGentleChord() {
        if (!audioCtx) return;
        const notes = [261.63, 329.63, 392.0, 493.88, 523.25];
        notes.forEach((freq, i) => {
          const osc = audioCtx.createOscillator();
          const gain = audioCtx.createGain();
          osc.type = "sine";
          osc.frequency.value = freq;
          const start = audioCtx.currentTime + i * 0.28;
          gain.gain.setValueAtTime(0.0001, start);
          gain.gain.exponentialRampToValueAtTime(0.025, start + 0.08);
          gain.gain.exponentialRampToValueAtTime(0.0001, start + 1.8);
          osc.connect(gain);
          gain.connect(audioCtx.destination);
          osc.start(start);
          osc.stop(start + 1.9);
        });
      }

      function setMusicState(playing) {
        isPlaying = playing;
        musicBtn.setAttribute("aria-pressed", String(playing));
        iconOn.hidden = !playing;
        iconOff.hidden = playing;

        if (audioEl) {
          if (playing) audioEl.play().catch(() => {});
          else audioEl.pause();
          return;
        }

        if (playing) {
          const AudioContextClass = window.AudioContext || window.webkitAudioContext;
          if (!AudioContextClass) return;
          if (!audioCtx) audioCtx = new AudioContextClass();
          if (audioCtx.state === "suspended") audioCtx.resume();
          playGentleChord();
          if (!chimeTimer) {
            chimeTimer = window.setInterval(playGentleChord, 4200);
          }
        } else if (chimeTimer) {
          window.clearInterval(chimeTimer);
          chimeTimer = null;
        }
      }

      openBtn.addEventListener("click", () => {
        coverEl.classList.add("is-opened");
        if (snowAnimId) {
          window.cancelAnimationFrame(snowAnimId);
          snowAnimId = null;
        }
        window.scrollTo({ top: 0, behavior: "instant" });
        if (WEDDING_CONFIG.musicUrl) {
          setMusicState(true);
        }
      });

      musicBtn.addEventListener("click", () => {
        setMusicState(!isPlaying);
      });

      // 3. Scroll Reveal Observer
      const reveals = document.querySelectorAll(".reveal");
      if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                entry.target.classList.add("is-visible");
                observer.unobserve(entry.target);
              }
            });
          },
          { threshold: 0.12 }
        );
        reveals.forEach((el) => observer.observe(el));
      } else {
        reveals.forEach((el) => el.classList.add("is-visible"));
      }

      // 4. Galeri Foto 3D Coverflow + Swipe Touch
      const stage = document.getElementById("coverflow-stage");
      const track = document.getElementById("coverflow-track");
      const counterEl = document.getElementById("gallery-counter");
      let activeIndex = 0;

      const slides = WEDDING_CONFIG.gallery.map((item, idx) => {
        const slide = document.createElement("div");
        slide.className = "coverflow-slide";
        slide.setAttribute("role", "button");
        slide.setAttribute("tabindex", "0");
        slide.setAttribute("aria-label", `Lihat foto ${idx + 1}: ${item.caption}`);

        if (item.url) {
          const img = document.createElement("img");
          img.src = item.url;
          img.alt = item.caption;
          slide.appendChild(img);
        } else {
          const box = document.createElement("div");
          box.className = "slide-placeholder";
          box.style.background = item.tone;
          const title = document.createElement("p");
          title.textContent = item.caption;
          const sub = document.createElement("small");
          sub.style.opacity = "0.75";
          sub.style.marginTop = "0.35rem";
          sub.textContent = `Foto ${idx + 1}`;
          box.append(title, sub);
          slide.appendChild(box);
        }

        slide.addEventListener("click", () => {
          activeIndex = idx;
          renderCoverflow();
        });
        slide.addEventListener("keydown", (e) => {
          if (e.key === "Enter" || e.key === " ") {
            e.preventDefault();
            activeIndex = idx;
            renderCoverflow();
          }
        });

        track.appendChild(slide);
        return slide;
      });

      function renderCoverflow() {
        const total = slides.length;
        const step = Math.min(145, Math.max(92, track.clientWidth * 0.25));
        counterEl.textContent = `${activeIndex + 1} / ${total}`;

        slides.forEach((slide, i) => {
          const offset = i - activeIndex;
          const abs = Math.abs(offset);
          const x = offset * step;
          const z = -abs * 110;
          const rotateY = offset === 0 ? 0 : offset < 0 ? 28 : -28;
          const scale = offset === 0 ? 1 : Math.max(0.72, 0.9 - abs * 0.08);
          const opacity = abs > 3 ? 0 : 1 - abs * 0.22;

          slide.style.zIndex = String(total - abs);
          slide.style.opacity = String(opacity);
          slide.style.pointerEvents = abs > 2 ? "none" : "auto";
          slide.style.transform =
            `translate(-50%, -50%) translate3d(${x}px, 0, ${z}px) rotateY(${rotateY}deg) scale(${scale})`;
        });
      }

      document.getElementById("gal-prev").addEventListener("click", () => {
        activeIndex = (activeIndex - 1 + slides.length) % slides.length;
        renderCoverflow();
      });

      document.getElementById("gal-next").addEventListener("click", () => {
        activeIndex = (activeIndex + 1) % slides.length;
        renderCoverflow();
      });

      let dragStartX = null;
      stage.addEventListener("pointerdown", (e) => {
        dragStartX = e.clientX;
      });
      stage.addEventListener("pointerup", (e) => {
        if (dragStartX === null) return;
        const delta = e.clientX - dragStartX;
        dragStartX = null;
        if (Math.abs(delta) > 40) {
          activeIndex =
            delta < 0
              ? (activeIndex + 1) % slides.length
              : (activeIndex - 1 + slides.length) % slides.length;
          renderCoverflow();
        }
      });

      window.addEventListener("resize", renderCoverflow);
      renderCoverflow();

      // 5. Countdown
      const countdownEl = document.getElementById("countdown-inline");
      function updateCountdown() {
        const diff = targetDate.getTime() - Date.now();
        if (diff <= 0) {
          countdownEl.textContent = "Hari bahagia telah tiba.";
          return;
        }
        const d = Math.floor(diff / 86400000);
        const h = Math.floor((diff / 3600000) % 24);
        const m = Math.floor((diff / 60000) % 60);
        const s = Math.floor((diff / 1000) % 60);
        countdownEl.textContent = `${d} hari ${h} jam ${m} menit ${s} detik`;
      }
      updateCountdown();
      window.setInterval(updateCountdown, 1000);

      // 6. Kalender Mini Dinamis
      (function buildMiniCalendar() {
        const year = targetDate.getFullYear();
        const month = targetDate.getMonth();
        const weddingDay = targetDate.getDate();

        document.getElementById("cal-month-title").textContent =
          `${MONTHS_ID[month]} ${year}`;

        const grid = document.getElementById("cal-days-grid");
        const firstJsDay = new Date(year, month, 1).getDay();
        const offsetMonday = (firstJsDay + 6) % 7;
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < offsetMonday; i++) {
          const empty = document.createElement("span");
          empty.className = "cal-day";
          grid.appendChild(empty);
        }

        for (let d = 1; d <= daysInMonth; d++) {
          const cell = document.createElement("span");
          cell.className = "cal-day";
          if (d === weddingDay) {
            cell.classList.add("is-wedding");
            cell.innerHTML =
              '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>';
            const numSpan = document.createElement("span");
            numSpan.textContent = String(d);
            cell.appendChild(numSpan);
          } else {
            cell.textContent = String(d);
          }
          grid.appendChild(cell);
        }
      })();

      document.getElementById("add-calendar-btn").addEventListener("click", () => {
        const start = targetDate.toISOString().replace(/[-:]/g, "").split(".")[0] + "Z";
        const endDate = new Date(targetDate.getTime() + 4 * 3600000);
        const end = endDate.toISOString().replace(/[-:]/g, "").split(".")[0] + "Z";

        const icsContent = [
          "BEGIN:VCALENDAR",
          "VERSION:2.0",
          "BEGIN:VEVENT",
          `DTSTART:${start}`,
          `DTEND:${end}`,
          `SUMMARY:Pernikahan ${WEDDING_CONFIG.p1Short} & ${WEDDING_CONFIG.p2Short}`,
          `LOCATION:${WEDDING_CONFIG.fullAddress}`,
          "END:VEVENT",
          "END:VCALENDAR",
        ].join("\r\n");

        const blob = new Blob([icsContent], { type: "text/calendar;charset=utf-8" });
        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = url;
        link.download = "undangan-pernikahan.ics";
        link.click();
        URL.revokeObjectURL(url);
      });

      const copyBtn = document.getElementById("copy-address-btn");
      copyBtn.addEventListener("click", async () => {
        try {
          await navigator.clipboard.writeText(WEDDING_CONFIG.fullAddress);
          copyBtn.textContent = "Alamat disalin";
          window.setTimeout(() => {
            copyBtn.textContent = "Salin alamat";
          }, 2200);
        } catch {
          copyBtn.textContent = "Gagal menyalin";
        }
      });

      // 7. Render Susunan Acara
      const timelineContainer = document.getElementById("timeline-list");
      WEDDING_CONFIG.timeline.forEach((item) => {
        const row = document.createElement("div");
        row.className = "timeline-row";

        const timeEl = document.createElement("span");
        timeEl.className = "timeline-time";
        timeEl.textContent = item.time;

        const axisEl = document.createElement("div");
        axisEl.className = "timeline-axis";
        const dotEl = document.createElement("span");
        dotEl.className = "timeline-dot";
        axisEl.appendChild(dotEl);

        const descEl = document.createElement("p");
        descEl.className = "timeline-desc";
        descEl.textContent = item.desc;

        row.append(timeEl, axisEl, descEl);
        timelineContainer.appendChild(row);
      });

      // 8. RSVP, Wishlist & Gemini AI Wish Formatter
      const RSVP_POST_URL = @json($rsvpPostUrl);
      const WISH_POST_URL = @json($wishPostUrl);
      const CSRF_TOKEN = @json(csrf_token());
      const IS_DYNAMIC_INV = @json((bool) $inv);
      const DEFAULT_WISHES = @json($initialWishes);

      let attendance = "hadir";
      let aiTone = "hangat";
      let aiSuggestion = "";
      let wasAiApplied = false;

      const rsvpForm = document.getElementById("rsvp-form");
      const guestNameEl = document.getElementById("guest-name");
      const guestCountEl = document.getElementById("guest-count");
      const wishEl = document.getElementById("guest-wish");
      const wishCharCount = document.getElementById("wish-char-count");
      const aiFormatBtn = document.getElementById("ai-format-btn");
      const aiErrEl = document.getElementById("ai-error-msg");
      const aiBox = document.getElementById("ai-suggestion-box");
      const aiLabel = document.getElementById("ai-suggestion-label");
      const aiText = document.getElementById("ai-suggestion-text");
      const aiApplyBtn = document.getElementById("ai-apply-btn");
      const aiCancelBtn = document.getElementById("ai-cancel-btn");
      const geminiKeyEl = document.getElementById("gemini-key-input");
      const proxyUrlEl = document.getElementById("proxy-url-input");
      const feedbackEl = document.getElementById("rsvp-feedback");
      const wishesFeed = document.getElementById("wishes-feed");
      const wishesTotal = document.getElementById("wishes-total");

      geminiKeyEl.value = sessionStorage.getItem(SESSION_API_KEY) || "";
      proxyUrlEl.value = sessionStorage.getItem(SESSION_PROXY) || "";
      geminiKeyEl.addEventListener("input", () =>
        sessionStorage.setItem(SESSION_API_KEY, geminiKeyEl.value.trim())
      );
      proxyUrlEl.addEventListener("input", () =>
        sessionStorage.setItem(SESSION_PROXY, proxyUrlEl.value.trim())
      );

      document.querySelectorAll("[data-att]").forEach((btn) => {
        btn.addEventListener("click", () => {
          attendance = btn.getAttribute("data-att");
          document.querySelectorAll("[data-att]").forEach((b) =>
            b.setAttribute("aria-pressed", String(b === btn))
          );
          guestCountEl.disabled = attendance === "berhalangan";
        });
      });

      document.querySelectorAll("[data-tone]").forEach((btn) => {
        btn.addEventListener("click", () => {
          aiTone = btn.getAttribute("data-tone");
          document.querySelectorAll("[data-tone]").forEach((b) =>
            b.setAttribute("aria-pressed", String(b === btn))
          );
        });
      });

      wishEl.addEventListener("input", () => {
        wishCharCount.textContent = `${wishEl.value.length}/500`;
        wasAiApplied = false;
      });

      aiFormatBtn.addEventListener("click", async () => {
        aiErrEl.hidden = true;
        aiBox.hidden = true;

        const rawWish = wishEl.value.trim();
        const guestName = guestNameEl.value.trim();

        if (rawWish.length < 8) {
          aiErrEl.textContent = "Tulis ucapan minimal 8 karakter terlebih dahulu.";
          aiErrEl.hidden = false;
          wishEl.focus();
          return;
        }

        const proxyUrl = proxyUrlEl.value.trim();
        const apiKey = geminiKeyEl.value.trim();

        if (!proxyUrl && !apiKey) {
          aiErrEl.textContent =
            "Isi Gemini API Key atau URL Backend Proxy pada Pengaturan Gemini API di bawah.";
          aiErrEl.hidden = false;
          return;
        }

        aiFormatBtn.disabled = true;
        aiFormatBtn.textContent = "Merapikan...";

        const toneGuide = {
          hangat: "Gunakan bahasa Indonesia yang tulus, ramah, sopan, dan akrab.",
          puitis: "Gunakan bahasa Indonesia yang puitis, lembut, namun tetap natural.",
          ringkas: "Buat dalam 1 hingga 2 kalimat pendek yang padat dan berkesan.",
        };

        try {
          let resultText = "";

          if (proxyUrl) {
            const res = await fetch(proxyUrl, {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({ wish: rawWish, guestName, tone: aiTone }),
            });
            const data = await res.json();
            if (!res.ok || !data.formattedWish) {
              throw new Error(data.error || "Proxy gagal memproses ucapan.");
            }
            resultText = data.formattedWish;
          } else {
            const sys = [
              `Anda adalah penyunting ucapan pernikahan untuk ${WEDDING_CONFIG.p1Short} & ${WEDDING_CONFIG.p2Short}.`,
              "Rapikan ejaan dan perindah kalimat ucapan tamu agar hangat dan berkelas.",
              toneGuide[aiTone] || toneGuide.hangat,
              "Pertahankan maksud doa asli, tanpa emoji, tanpa kalimat pengantar, maksimal 60 kata.",
            ].join("\n");

            const prompt = guestName
              ? `Nama tamu: ${guestName}\nUcapan asli: "${rawWish}"`
              : `Ucapan asli: "${rawWish}"`;

            const res = await fetch(
              "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" +
                encodeURIComponent(apiKey),
              {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                  system_instruction: { parts: [{ text: sys }] },
                  contents: [{ parts: [{ text: prompt }] }],
                  generationConfig: { temperature: 0.65, maxOutputTokens: 200 },
                }),
              }
            );
            const data = await res.json();
            if (!res.ok) {
              throw new Error(data?.error?.message || "Gagal menghubungi Gemini API.");
            }
            resultText =
              data?.candidates?.[0]?.content?.parts?.[0]?.text
                ?.trim()
                ?.replace(/^["“]|["”]$/g, "") || "";
          }

          if (!resultText) throw new Error("Respon AI kosong.");
          aiSuggestion = resultText;
          aiLabel.textContent = `Saran AI Wish Formatter (${aiTone})`;
          aiText.textContent = `“${resultText}”`;
          aiBox.hidden = false;
        } catch (err) {
          aiErrEl.textContent =
            err instanceof Error ? err.message : "Gagal memproses dengan AI.";
          aiErrEl.hidden = false;
        } finally {
          aiFormatBtn.disabled = false;
          aiFormatBtn.textContent = "Rapikan dengan AI";
        }
      });

      aiApplyBtn.addEventListener("click", () => {
        if (!aiSuggestion) return;
        wishEl.value = aiSuggestion;
        wishCharCount.textContent = `${wishEl.value.length}/500`;
        wasAiApplied = true;
        aiBox.hidden = true;
      });

      aiCancelBtn.addEventListener("click", () => {
        aiBox.hidden = true;
      });

      function loadWishes() {
        if (IS_DYNAMIC_INV) return [...DEFAULT_WISHES];
        try {
          const raw = localStorage.getItem(STORAGE_WISHES);
          if (raw) {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed) && parsed.length) return parsed;
          }
        } catch {}
        return [...DEFAULT_WISHES];
      }

      function renderWishes(list) {
        wishesFeed.replaceChildren();
        wishesTotal.textContent = `${list.length} pesan`;

        list.forEach((item) => {
          const li = document.createElement("li");
          li.className = "wish-card";

          const head = document.createElement("div");
          head.className = "wish-head";

          const name = document.createElement("span");
          name.className = "wish-name";
          name.textContent = item.guestName;

          const badge = document.createElement("span");
          badge.className = "wish-badge";
          badge.textContent =
            item.attendance === "hadir"
              ? `Hadir (${item.guestCount} tamu)`
              : "Berhalangan";

          head.append(name, badge);

          const body = document.createElement("p");
          body.className = "wish-body";
          body.textContent = item.message;

          li.append(head, body);

          if (item.aiFormatted) {
            const note = document.createElement("p");
            note.className = "wish-ai-note";
            note.textContent = "Dirapikan dengan AI Wish Formatter";
            li.append(note);
          }

          wishesFeed.appendChild(li);
        });
      }

      let wishesState = loadWishes();
      renderWishes(wishesState);

      rsvpForm.addEventListener("submit", (e) => {
        e.preventDefault();
        feedbackEl.hidden = true;

        const guestName = guestNameEl.value.trim();
        const message = wishEl.value.trim();
        const guestCount = attendance === "hadir" ? Number(guestCountEl.value) || 1 : 0;

        if (guestName.length < 2) {
          feedbackEl.textContent = "Mohon isi nama lengkap minimal 2 karakter.";
          feedbackEl.className = "status-msg status-error";
          feedbackEl.hidden = false;
          guestNameEl.focus();
          return;
        }

        if (message.length < 4) {
          feedbackEl.textContent = "Mohon tuliskan ucapan atau doa singkat.";
          feedbackEl.className = "status-msg status-error";
          feedbackEl.hidden = false;
          wishEl.focus();
          return;
        }

        if (IS_DYNAMIC_INV) {
          if (RSVP_POST_URL) {
            fetch(RSVP_POST_URL, {
              method: "POST",
              headers: { "X-CSRF-TOKEN": CSRF_TOKEN, "Accept": "application/json", "Content-Type": "application/json" },
              body: JSON.stringify({ nama_tamu: guestName, kehadiran: attendance === "hadir" ? "Hadir" : "Tidak Hadir", jumlah_tamu: guestCount || 1 })
            }).catch(() => null);
          }
          if (WISH_POST_URL) {
            fetch(WISH_POST_URL, {
              method: "POST",
              headers: { "X-CSRF-TOKEN": CSRF_TOKEN, "Accept": "application/json", "Content-Type": "application/json" },
              body: JSON.stringify({ nama_pengirim: guestName, ucapan: message })
            }).catch(() => null);
          }
        }

        wishesState = [
          { guestName, attendance, guestCount, message, aiFormatted: wasAiApplied },
          ...wishesState,
        ];
        try {
          localStorage.setItem(STORAGE_WISHES, JSON.stringify(wishesState));
        } catch {}

        renderWishes(wishesState);
        rsvpForm.reset();
        wishCharCount.textContent = "0/500";
        wasAiApplied = false;
        aiBox.hidden = true;
        attendance = "hadir";
        guestCountEl.disabled = false;
        document.querySelectorAll("[data-att]").forEach((b) =>
          b.setAttribute("aria-pressed", String(b.getAttribute("data-att") === "hadir"))
        );

        feedbackEl.textContent =
          "Terima kasih, konfirmasi dan ucapan Anda telah tersimpan di daftar tamu browser ini.";
        feedbackEl.className = "status-msg status-ok";
        feedbackEl.hidden = false;
      });
    })();
  </script>
</body>
</html>
