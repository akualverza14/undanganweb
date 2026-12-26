<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa Tayang Berakhir — CHARA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500&family=Plus+Jakarta+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FAF8F5] text-[#161614] font-['Plus_Jakarta_Sans'] min-h-screen flex items-center justify-center p-6 text-center">
    <div class="max-w-md border border-[#E5E0D8] p-10 bg-white">
        <p class="text-[10px] uppercase tracking-[0.25em] text-[#9E5B40] mb-3">CHARA Digital Invitation</p>
        <h1 class="font-['Cormorant_Garamond'] text-3xl mb-3">Masa Tayang Undangan Telah Berakhir</h1>
        <p class="text-xs text-[#7C756C] leading-relaxed mb-6">
            Undangan digital untuk <strong>{{ $invitation->nama_pria }} & {{ $invitation->nama_wanita }}</strong> telah melewati masa tayang aktif selama 4 bulan.
        </p>
        <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-[#161614] text-[#FAF8F5] text-[10px] uppercase tracking-[0.22em]">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>