@php
    $inv = $invitation ?? null;

    $resolveMedia = function (?string $path, string $fallback) {
        if (! $path) {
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

    $groomName = $inv->panggilan_pria ?? ($inv->nama_lengkap_pria ?? 'Budi');
    $brideName = $inv->panggilan_wanita ?? ($inv->nama_lengkap_wanita ?? 'Siti');
    $judulUndangan = $inv ? "Undangan Pernikahan | {$groomName} & {$brideName}" : 'Undangan Pernikahan | Budi & Siti';

    $events = $inv?->events ?? collect();
    $resepsiEvent = $events->firstWhere('jenis', 'resepsi') ?? $events->first();
    $akadEvent = $events->firstWhere('jenis', 'akad') ?? $resepsiEvent;

    $rawDate = $resepsiEvent->tanggal ?? ($akadEvent->tanggal ?? ($inv->resepsi_tanggal ?? ($inv->akad_tanggal ?? null)));
    $rawTime = $resepsiEvent->jam ?? ($akadEvent->jam ?? ($inv->resepsi_jam ?? ($inv->akad_jam ?? 'Pukul 10.00 WIB selesai')));

    $rawVenue = trim((string) ($resepsiEvent->alamat ?? ($akadEvent->alamat ?? ($inv->resepsi_alamat ?? ($inv->akad_alamat ?? '')))));
    $venueText = ($rawVenue !== '' && $rawVenue !== '-') ? $rawVenue : 'STMIK Kaputama Binjai';

    // Untuk embed peta & tampilan rapi jika customer menulis 2 baris (Baris 1: Nama Gedung, Baris 2: Alamat Jalan)
    $venueLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $venueText)), fn ($l) => $l !== ''));
    $venueDisplay = implode(', ', $venueLines);
    $mapQueryUrl = 'https://www.google.com/maps?q=' . urlencode($venueDisplay) . '&output=embed';

    try {
        $carbonDate = $rawDate ? \Carbon\Carbon::parse($rawDate) : \Carbon\Carbon::parse('2027-01-15 10:00:00');
    } catch (\Throwable $e) {
        $carbonDate = \Carbon\Carbon::parse('2027-01-15 10:00:00');
    }

    $formattedDate = $rawDate
        ? $carbonDate->locale('id')->translatedFormat('l, d F Y')
        : 'Sabtu, 15 Januari 2027';

    $countdownTargetMs = $carbonDate->getTimestamp() * 1000;

    $defaultHeroBg = 'https://images.unsplash.com/photo-1519741497674-611481863552?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80';
    $thumbPath = (string) ($inv->thumbnail ?? '');
    $isCatalogScreenshot = $thumbPath === ''
        || \Illuminate\Support\Str::contains(strtolower($thumbPath), ['templates/', 'default', 'budi-siti', 'royal-ethnic', 'marlon-lastiar', 'catalog']);
    $heroBgUrl = $isCatalogScreenshot ? $defaultHeroBg : $resolveMedia($thumbPath, $defaultHeroBg);

    $bridePhoto = $resolveMedia($inv->foto_wanita ?? null, 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80');
    $groomPhoto = $resolveMedia($inv->foto_pria ?? null, 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80');

    $musicUrl = !empty($inv?->link_musik) ? $resolveMedia($inv->link_musik, asset('musik.mp3')) : asset('musik.mp3');

    $defaultGallery = [
        'https://images.unsplash.com/photo-1519741497674-611481863552?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1530454677809-a720b2919567?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1527160842312-72f7a59b7e78?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
    ];
    $galleriesCol = $inv?->galleries ?? collect();
    $galleryUrls = $galleriesCol->count() > 0
        ? $galleriesCol->map(fn ($g) => $resolveMedia($g->foto ?? null, $defaultGallery[0]))->values()->all()
        : $defaultGallery;

    $slug = $inv->slug ?? null;
    $rsvpUrl = ($slug && \Illuminate\Support\Facades\Route::has('invitation.rsvp')) ? route('invitation.rsvp', $slug) : '';
    $wishUrl = ($slug && \Illuminate\Support\Facades\Route::has('invitation.wish')) ? route('invitation.wish', $slug) : '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $judulUndangan }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    :root {
      --navy: #1A2332;
      --navy-dark: #0A0F1B;
      --gold: #C5A059;
      --cream: #FAF3E0;
      --cream-dark: #E8DCC4;
      --text: #1A2332;
      --shadow: 0 20px 60px rgba(10, 15, 27, 0.2);
      --gradient: linear-gradient(135deg, #0A0F1B 0%, #1A2332 50%, #162030 100%);
    }
    html { scroll-behavior: smooth; }
    body {
      font-family: "Poppins", sans-serif;
      background: var(--gradient);
      min-height: 100vh;
      overflow-x: hidden;
      color: var(--text);
    }
    h1, h2, h3 { font-family: "Playfair Display", serif; }
    .particles {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      z-index: 0; overflow: hidden; pointer-events: none;
    }
    .floating-heart {
      position: absolute; color: var(--gold);
      font-size: 24px; animation: floatUp linear infinite;
      opacity: 0; pointer-events: none;
    }
    .floating-rose {
      position: absolute; color: var(--navy);
      font-size: 20px; animation: floatRose linear infinite;
      opacity: 0; pointer-events: none;
    }
    @keyframes floatUp {
      0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
      15% { opacity: 0.7; } 85% { opacity: 0.7; }
      100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
    }
    @keyframes floatRose {
      0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
      15% { opacity: 0.6; } 85% { opacity: 0.6; }
      100% { transform: translateY(-100px) rotate(-360deg); opacity: 0; }
    }
    /* Fix agar di zoom 100% hero tidak kepotong di bagian atas/bawah */
    .hero {
      min-height: 100vh;
      display: flex; flex-direction: column;
      justify-content: center; align-items: center; text-align: center;
      padding: 3rem 2rem 5rem;
      position: relative; z-index: 1;
      background: linear-gradient(rgba(10, 15, 27, 0.85), rgba(10, 15, 27, 0.85)),
                  url('{{ $heroBgUrl }}');
      background-size: cover; background-position: center; background-attachment: fixed;
    }
    .hero::before {
      content: ""; position: absolute; top: 0; left: 0;
      width: 100%; height: 100%;
      background: radial-gradient(circle at center, rgba(197, 160, 89, 0.15) 0%, transparent 70%);
      z-index: -1;
    }
    .save-the-date {
      display: inline-block; margin-bottom: 1.25rem;
      padding: 0.75rem 2rem; background: var(--gold);
      color: var(--navy-dark); border-radius: 50px;
      font-size: 0.85rem; font-weight: 700; text-transform: uppercase;
      letter-spacing: 3px; box-shadow: 0 10px 30px rgba(197, 160, 89, 0.4);
      animation: pulse 2.5s infinite; border: 2px solid var(--cream);
    }
    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.05); opacity: 0.85; }
    }
    .hero h1 {
      font-size: clamp(2.8rem, 7.5vw, 5.5rem);
      color: var(--cream); margin-bottom: 0.75rem;
      line-height: 1.1; text-shadow: 0 4px 30px rgba(0,0,0,0.3);
      animation: fadeInDown 1s ease;
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .hero h1 i { font-style: italic; color: var(--gold); }
    .ampersand {
      font-size: 0.65em; color: var(--gold); margin: 0 0.75rem;
      display: inline-block; animation: beat 2s ease-in-out infinite;
    }
    @keyframes beat {
      0%, 100% { transform: scale(1); } 50% { transform: scale(1.3); }
    }
    .hero p {
      font-size: clamp(1rem, 2.2vw, 1.25rem);
      color: var(--cream-dark); margin-bottom: 1.5rem;
      max-width: 660px; line-height: 1.7; font-weight: 300;
      animation: fadeInUp 1s ease 0.3s both;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .date-display {
      font-family: "Playfair Display", serif;
      font-size: clamp(1.5rem, 3.8vw, 2.3rem);
      color: var(--gold); font-weight: 700;
      margin-bottom: 2rem; display: block;
      letter-spacing: 2px;
    }
    .countdown {
      display: flex; gap: 1.75rem; justify-content: center;
      flex-wrap: wrap; margin-bottom: 2rem;
      background: rgba(250, 243, 224, 0.15);
      padding: 1.75rem 2.5rem; border-radius: 36px;
      box-shadow: var(--shadow);
      backdrop-filter: blur(25px);
      border: 1px solid rgba(250, 243, 224, 0.3);
      max-width: 720px;
      animation: fadeInUp 1s ease 0.6s both;
    }
    .countdown-item { text-align: center; min-width: 68px; }
    .countdown-item .number {
      font-family: "Playfair Display", serif;
      font-size: 2.5rem; font-weight: 700; color: var(--gold);
      display: block; line-height: 1;
    }
    .countdown-item .label {
      font-size: 0.8rem; text-transform: uppercase;
      letter-spacing: 2px; color: var(--cream-dark);
      font-weight: 600; margin-top: 0.45rem;
    }
    .scroll-indicator {
      position: absolute; bottom: 1.5rem; left: 50%;
      transform: translateX(-50%); z-index: 1;
      animation: bounce 2s infinite;
    }
    .scroll-indicator span {
      display: block; width: 20px; height: 20px;
      border-bottom: 3px solid var(--gold);
      border-right: 3px solid var(--gold);
      transform: rotate(45deg); margin: -8px;
    }
    .scroll-indicator span:nth-child(2) { animation-delay: -0.2s; }
    .scroll-indicator span:nth-child(3) { animation-delay: -0.4s; }
    @keyframes bounce {
      0%, 100% { transform: translateX(-50%) translateY(0); }
      50% { transform: translateX(-50%) translateY(12px); }
    }
    section { padding: 4rem 5%; position: relative; z-index: 1; }
    .section-title {
      text-align: center; font-size: 2.8rem;
      color: var(--cream); margin-bottom: 3rem;
      position: relative; font-weight: 700;
    }
    .section-title::after {
      content: ""; position: absolute; bottom: -12px; left: 50%;
      transform: translateX(-50%); width: 70px; height: 3px;
      background: var(--gold); border-radius: 2px;
    }
    .story {
      display: grid; grid-template-columns: 1fr auto 1fr;
      gap: 4rem; align-items: center; text-align: center;
      max-width: 900px; margin: 0 auto;
    }
    .story .person { position: relative; }
    .story img {
      width: 200px; height: 200px; border-radius: 50%;
      object-fit: cover; border: 8px solid var(--cream);
      box-shadow: 0 15px 50px rgba(0,0,0,0.3);
      transition: all 0.5s ease;
    }
    .story img:hover {
      transform: scale(1.08) rotate(3deg);
      border-color: var(--gold);
    }
    .story .heart-connector {
      font-size: 2.5rem; color: var(--gold);
      animation: heartbeat 2s ease-in-out infinite;
    }
    @keyframes heartbeat {
      0%, 100% { transform: scale(1); } 50% { transform: scale(1.3); }
    }
    .story-name {
      font-family: "Playfair Display", serif;
      font-size: 1.9rem; font-weight: 700; color: var(--cream);
      margin-top: 1.2rem;
    }
    .story-role {
      font-size: 0.9rem; color: var(--cream-dark);
      text-transform: uppercase; letter-spacing: 2px;
      margin-top: 0.3rem;
    }
    .love-quote {
      text-align: center; margin-top: 4rem;
      max-width: 700px; margin-left: auto; margin-right: auto;
    }
    .love-quote blockquote {
      font-family: "Playfair Display", serif;
      font-size: 1.7rem; font-style: italic;
      color: var(--cream-dark); line-height: 1.8;
      position: relative; padding-left: 2rem;
    }
    .love-quote blockquote::before {
      content: '"'; position: absolute; left: 0; top: -15px;
      font-size: 3.5rem; color: var(--gold); opacity: 0.4;
    }
    .details {
      background: rgba(250, 243, 224, 0.1);
      border-radius: 50px; box-shadow: var(--shadow);
      overflow: hidden; border: 1px solid rgba(197, 160, 89, 0.2);
    }
    .details-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 2rem; padding: 3rem;
    }
    .detail-card {
      display: flex; align-items: center; gap: 1.5rem;
      padding: 2rem; background: rgba(255,255,255,0.05);
      border-radius: 30px; transition: all 0.4s ease;
      border: 1px solid rgba(197, 160, 89, 0.15);
    }
    .detail-card:hover {
      transform: translateY(-8px);
      border-color: var(--gold);
      background: rgba(255,255,255,0.1);
    }
    .detail-icon {
      font-size: 2.5rem; color: var(--gold);
      width: 70px; height: 70px; flex-shrink: 0;
      display: flex; align-items: center; justify-content: center;
      background: rgba(197, 160, 89, 0.15);
      border-radius: 50%; box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .detail-content h3 {
      font-family: "Playfair Display", serif;
      font-size: 1.4rem; color: var(--cream); margin-bottom: 0.4rem;
    }
    .detail-content p { font-size: 0.95rem; color: var(--cream-dark); line-height: 1.6; }
    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1.5rem;
    }
    .gallery-item {
      aspect-ratio: 1; border-radius: 30px;
      overflow: hidden; box-shadow: var(--shadow);
      cursor: pointer; transition: all 0.4s ease;
      position: relative;
    }
    .gallery-item:hover { transform: scale(1.02); }
    .gallery-item::before {
      content: ""; position: absolute; inset: 0;
      background: linear-gradient(to top, rgba(10, 15, 27, 0.6), transparent);
      opacity: 0; transition: opacity 0.3s ease;
    }
    .gallery-item:hover::before { opacity: 1; }
    .gallery-item img {
      width: 100%; height: 100%; object-fit: cover;
      transition: transform 0.5s ease;
    }
    .gallery-item:hover img { transform: scale(1.1); }
    .rsvp {
      background: var(--navy-dark);
      border-radius: 50px; padding: 3rem;
      color: var(--cream); position: relative; overflow: hidden;
    }
    .rsvp::before {
      content: ""; position: absolute; top: -80px; left: -80px;
      width: 250px; height: 250px; background: var(--gold);
      border-radius: 50%; filter: blur(60px); opacity: 0.2;
    }
    .rsvp h2 { text-align: center; font-size: 2.5rem; margin-bottom: 2rem; color: var(--cream); }
    .rsvp-form {
      max-width: 520px; margin: 0 auto;
      display: flex; flex-direction: column; gap: 1.2rem;
    }
    .rsvp-form input,
    .rsvp-form select,
    .rsvp-form textarea {
      width: 100%; padding: 1.2rem;
      border: none; border-radius: 20px;
      font-family: inherit; font-size: 1rem;
      background: rgba(250, 243, 224, 0.15); color: var(--cream);
    }
    .rsvp-form select { cursor: pointer; }
    .rsvp-form select option {
      background-color: var(--navy-dark);
      color: var(--cream);
    }
    .rsvp-form input::placeholder,
    .rsvp-form textarea::placeholder { color: rgba(250, 243, 224, 0.6); }
    .rsvp-form button {
      padding: 1.2rem; background: var(--gold);
      color: var(--navy-dark); border: none;
      border-radius: 20px; font-family: inherit;
      font-size: 1.1rem; font-weight: 700; cursor: pointer;
      transition: all 0.3s ease; text-transform: uppercase;
      letter-spacing: 1px;
    }
    .rsvp-form button:hover {
      background: var(--cream); transform: translateY(-3px);
      box-shadow: 0 15px 30px rgba(197, 160, 89, 0.3);
    }
    .rsvp-success {
      display: none; text-align: center;
      background: var(--cream); color: var(--navy-dark);
      border-radius: 30px; padding: 2.5rem; margin-top: 1rem;
    }
    .rsvp-success h3 { color: var(--navy-dark); margin-bottom: 1rem; }
    .location { text-align: center; }
    .map-container {
      border-radius: 40px; overflow: hidden;
      box-shadow: var(--shadow); margin-top: 2rem;
      border: 6px solid var(--cream);
    }
    footer {
      text-align: center; padding: 3rem;
      color: var(--cream-dark); font-size: 0.9rem;
      background: rgba(10, 15, 27, 0.6);
      backdrop-filter: blur(10px);
    }
    .modal {
      display: none; position: fixed; top: 0; left: 0;
      width: 100%; height: 100%; background: rgba(0,0,0,0.9);
      z-index: 2000; justify-content: center;
      align-items: center; padding: 2rem;
    }
    .modal-content {
      background: var(--cream); border-radius: 40px;
      padding: 2rem; max-width: 600px; width: 100%;
      position: relative; text-align: center;
      animation: modalZoom 0.4s ease;
    }
    @keyframes modalZoom {
      from { transform: scale(0.8); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    .modal-close {
      position: absolute; top: 20px; right: 25px;
      font-size: 2rem; cursor: pointer; color: var(--navy-dark);
      transition: color 0.3s;
    }
    .modal-close:hover { color: var(--gold); }
    .modal img {
      width: 100%; border-radius: 25px;
      margin-bottom: 1.5rem; box-shadow: var(--shadow);
    }
    .reveal {
      opacity: 0; transform: translateY(40px);
      transition: all 0.8s ease;
    }
    .reveal.active {
      opacity: 1; transform: translateY(0);
    }
    @media (max-width: 768px) {
      .hero { padding: 2.5rem 1.25rem 4.5rem; background-attachment: scroll; }
      .story { grid-template-columns: 1fr; gap: 2rem; }
      .story img { width: 150px; height: 150px; }
      .countdown { padding: 1.25rem 1.5rem; gap: 1rem; }
      .countdown-item { min-width: 56px; }
      .countdown-item .number { font-size: 1.9rem; }
      .details-grid { padding: 2rem; }
      .rsvp { padding: 2rem; }
      section { padding: 3rem 5%; }
      .section-title { font-size: 2rem; margin-bottom: 2rem; }
    }
  </style>
</head>
<body>
  <div class="particles" id="particles"></div>
  <section class="hero" id="home">
    <div class="save-the-date">Save the Date</div>
    <h1><span class="names">{{ $groomName }}</span> <span class="ampersand">&</span> <span class="names">{{ $brideName }}</span></h1>
    <p>Bersama ini kami undang dengan penuh rasa syukur dan kebahagiaan hadiri resepsi pernikahan kami</p>
    <span class="date-display" id="eventDate">{{ $formattedDate }}</span>
    <div class="countdown" id="countdown">
      <div class="countdown-item">
        <span class="number" id="days">00</span>
        <span class="label">Hari</span>
      </div>
      <div class="countdown-item">
        <span class="number" id="hours">00</span>
        <span class="label">Jam</span>
      </div>
      <div class="countdown-item">
        <span class="number" id="minutes">00</span>
        <span class="label">Menit</span>
      </div>
      <div class="countdown-item">
        <span class="number" id="seconds">00</span>
        <span class="label">Detik</span>
      </div>
    </div>
    <div class="scroll-indicator">
      <span></span><span></span><span></span>
    </div>
  </section>
  <section id="cerita">
    <h2 class="section-title reveal">Cerita Kita</h2>
    <div class="story reveal">
      <div class="person bride">
        <img src="{{ $bridePhoto }}" alt="{{ $brideName }}" />
        <div class="story-role">Pengantin Puteri</div>
        <div class="story-name">{{ $brideName }}</div>
      </div>
      <div class="heart-connector">❤</div>
      <div class="person groom">
        <img src="{{ $groomPhoto }}" alt="{{ $groomName }}" />
        <div class="story-role">Pengantin Pria</div>
        <div class="story-name">{{ $groomName }}</div>
      </div>
    </div>
    <div class="love-quote reveal">
      <blockquote>
        "Dari pertemuan pertama yang tak sengaja, hingga janji untuk selalu bersama. Kami berterima kasih atas setiap momen yang telah kita lalui bersama. Mari kita mulai babak baru dalam hidup kami bersama-sama dengan kalian."
      </blockquote>
    </div>
  </section>
  <section id="acara">
    <h2 class="section-title reveal">Rincian Acara</h2>
    <div class="details reveal">
      <div class="details-grid">
        <div class="detail-card">
          <div class="detail-icon">📅</div>
          <div class="detail-content">
            <h3>Tanggal</h3>
            <p>{{ $formattedDate }}</p>
          </div>
        </div>
        <div class="detail-card">
          <div class="detail-icon">⏰</div>
          <div class="detail-content">
            <h3>Waktu</h3>
            <p>{{ $rawTime }}</p>
          </div>
        </div>
        <div class="detail-card">
          <div class="detail-icon">📍</div>
          <div class="detail-content">
            <h3>Tempat</h3>
            <p>{{ $venueDisplay }}</p>
          </div>
        </div>
        <div class="detail-card">
          <div class="detail-icon">👗</div>
          <div class="detail-content">
            <h3>Dress Code</h3>
            <p>Formal / Batik</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section id="galeri">
    <h2 class="section-title reveal">Galeri Foto</h2>
    <div class="gallery reveal">
      @foreach($galleryUrls as $i => $gUrl)
        <div class="gallery-item" onclick="openModal(this)">
          <img src="{{ $gUrl }}" alt="Gallery {{ $i + 1 }}" />
        </div>
      @endforeach
    </div>
  </section>
  <section id="rsvp">
    <h2 class="section-title reveal" style="color: var(--cream);">Konfirmasi Kehadiran</h2>
    <div class="rsvp reveal">
      <form class="rsvp-form" id="rsvpForm">
        @csrf
        <input type="text" name="nama_tamu" id="rsvpNama" placeholder="Nama Lengkap" required />
        <input type="email" name="email" placeholder="Email (Opsional)" />
        <select name="kehadiran" id="rsvpKehadiran" required>
          <option value="">Pilih Kehadiran</option>
          <option value="hadir">Hadir</option>
          <option value="tidak-hadir">Tidak Hadir</option>
        </select>
        <textarea name="ucapan" id="rsvpUcapan" rows="3" placeholder="Pesan untuk {{ $groomName }} & {{ $brideName }}"></textarea>
        <button type="submit">Kirim Konfirmasi</button>
      </form>
      <div class="rsvp-success" id="rsvpSuccess">
        <h3>Terima Kasih!</h3>
        <p>Konfirmasi kehadiran Anda telah kami terima.</p>
      </div>
    </div>
  </section>
  <section id="lokasi">
    <h2 class="section-title reveal">Lokasi Acara</h2>
    <div class="location reveal">
      <div class="map-container">
        <iframe
          src="{{ $mapQueryUrl }}"
          width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </section>
  <footer>
    <p>© {{ $carbonDate->year }} {{ $groomName }} & {{ $brideName }}. Dibuat dengan ❤️ untuk kalian semua.</p>
  </footer>
  <div class="modal" id="imageModal">
    <div class="modal-content">
      <span class="modal-close" onclick="closeModal()">×</span>
      <img id="modalImage" src="" alt="Gallery" />
      <p style="font-style: italic; color: var(--navy-dark); margin-top: 1rem;">Moment bernilai dari {{ $groomName }} & {{ $brideName }}</p>
    </div>
  </div>
  <audio id="bgMusic" loop autoplay>
    <source src="{{ $musicUrl }}" type="audio/mpeg" />
    Browser Anda tidak mendukung elemen audio.
  </audio>
  <script>
    const TARGET_EVENT_MS = {{ $countdownTargetMs }};
    const RSVP_URL = @json($rsvpUrl);
    const WISH_URL = @json($wishUrl);

    function updateCountdown() {
      const now = new Date().getTime();
      const distance = TARGET_EVENT_MS - now;
      if (distance < 0) {
        document.getElementById("countdown").innerHTML = "<div style='text-align:center; font-size:2rem; color:var(--gold);'>Acara telah berlangsung!</div>";
        return;
      }
      const days = Math.floor(distance / (1000 * 60 * 60 * 24));
      const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);
      document.getElementById("days").innerText = days.toString().padStart(2, "0");
      document.getElementById("hours").innerText = hours.toString().padStart(2, "0");
      document.getElementById("minutes").innerText = minutes.toString().padStart(2, "0");
      document.getElementById("seconds").innerText = seconds.toString().padStart(2, "0");
    }
    setInterval(updateCountdown, 1000);
    updateCountdown();

    function createHeart() {
      const heart = document.createElement("div");
      heart.classList.add("floating-heart");
      heart.innerHTML = Math.random() > 0.5 ? "❤" : "💖";
      heart.style.left = Math.random() * 100 + "vw";
      heart.style.fontSize = Math.random() * 30 + 10 + "px";
      heart.style.animationDuration = Math.random() * 3 + 2 + "s";
      document.getElementById("particles").appendChild(heart);
      setTimeout(() => { heart.remove(); }, 5000);
    }
    setInterval(createHeart, 300);

    function createRose() {
      const rose = document.createElement("div");
      rose.classList.add("floating-rose");
      rose.innerHTML = "🌹";
      rose.style.left = Math.random() * 100 + "vw";
      rose.style.fontSize = Math.random() * 20 + 12 + "px";
      rose.style.animationDuration = Math.random() * 4 + 3 + "s";
      document.getElementById("particles").appendChild(rose);
      setTimeout(() => { rose.remove(); }, 6000);
    }
    setInterval(createRose, 500);

    const observerOptions = { threshold: 0.1, rootMargin: "0px 0px -50px 0px" };
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("active");
        }
      });
    }, observerOptions);
    document.querySelectorAll(".reveal").forEach(el => { observer.observe(el); });

    const rsvpForm = document.getElementById("rsvpForm");
    const rsvpSuccess = document.getElementById("rsvpSuccess");
    rsvpForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const nama = document.getElementById("rsvpNama").value.trim();
      const kehadiran = document.getElementById("rsvpKehadiran").value;
      const ucapan = document.getElementById("rsvpUcapan").value.trim();
      const csrf = rsvpForm.querySelector('input[name="_token"]')?.value || '';

      const reqs = [];
      if (RSVP_URL && nama) {
        reqs.push(fetch(RSVP_URL, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
          body: JSON.stringify({ nama_tamu: nama, kehadiran: kehadiran, jumlah_tamu: 1 })
        }).catch(() => null));
      }
      if (WISH_URL && nama && ucapan) {
        reqs.push(fetch(WISH_URL, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
          body: JSON.stringify({ nama_pengirim: nama, ucapan: ucapan })
        }).catch(() => null));
      }

      Promise.all(reqs).then(() => {
        rsvpForm.style.display = "none";
        rsvpSuccess.style.display = "block";
        setTimeout(() => {
          rsvpForm.style.display = "flex";
          rsvpSuccess.style.display = "none";
          rsvpForm.reset();
        }, 5000);
      });
    });

    const modal = document.getElementById("imageModal");
    const modalImage = document.getElementById("modalImage");
    function openModal(element) {
      const img = element.querySelector("img");
      modalImage.src = img.src;
      modal.style.display = "flex";
    }
    function closeModal() {
      modal.style.display = "none";
    }
    window.addEventListener("click", (e) => {
      if (e.target === modal) { closeModal(); }
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) { target.scrollIntoView({ behavior: "smooth" }); }
      });
    });
  </script>
</body>
</html>
