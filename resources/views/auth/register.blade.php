@extends('layouts.app')
@section('title', 'Daftar Akun — ENAI')

@section('content')
@php
    $terjemahkanError = function (string $pesan): string {
        $pesan = str_replace(
            ['no whatsapp', 'password confirmation', 'password', 'email', 'name', 'whatsapp'],
            ['Nomor WhatsApp', 'Konfirmasi Password', 'Password', 'Email', 'Nama Lengkap', 'Nomor WhatsApp'],
            $pesan
        );

        $pola = [
            '/^The (.+?) field is required\.?$/i' => ':attribute wajib diisi.',
            '/^The (.+?) field must be a valid email address\.?$/i' => 'Format :attribute tidak valid.',
            '/^The (.+?) has already been taken\.?$/i' => ':attribute sudah terdaftar.',
            '/^The (.+?) field must be at least (\d+) characters\.?$/i' => ':attribute minimal :min karakter.',
            '/^The (.+?) field confirmation does not match\.?$/i' => 'Konfirmasi Password tidak cocok.',
        ];

        foreach ($pola as $regex => $hasil) {
            if (preg_match($regex, $pesan, $cocok)) {
                $terjemahan = str_replace(':attribute', $cocok[1] ?? '', $hasil);
                if (isset($cocok[2])) {
                    $terjemahan = str_replace(':min', $cocok[2], $terjemahan);
                }
                return $terjemahan;
            }
        }

        return $pesan;
    };
@endphp

<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="max-w-md w-full bg-white border border-stone-200 p-8 md:p-10">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="font-serif text-3xl tracking-widest">ENAI</a>
            <p class="text-xs uppercase tracking-widest text-stone-400 mt-3">Buat Akun Customer</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $terjemahkanError($err) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-stone-900">
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-stone-900">
            </div>

            <div>
                <label for="no_whatsapp" class="block text-xs uppercase tracking-widest text-stone-500 mb-2">
                    Nomor WhatsApp (Awali +62)
                </label>
                <input type="text" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}" required
                       placeholder="+62××××××××××××"
                       class="w-full border border-stone-300 px-4 py-3 text-sm focus:outline-none focus:border-stone-900">
            </div>

            <div>
                <label for="password" class="block text-xs uppercase tracking-wider text-stone-600 mb-1">Password (Min. 8 Karakter)</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                        class="w-full border border-stone-300 pl-3.5 pr-10 py-2.5 text-sm focus:outline-none focus:border-stone-900">
                    <button type="button" onclick="toggleSandi('password', this)" aria-label="Lihat atau sembunyikan password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-stone-500 hover:text-stone-900 cursor-pointer">
                        <svg data-mata-buka class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg data-mata-tutup class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58A2 2 0 0012 14a2 2 0 001.42-.58M9.88 4.24A10.43 10.43 0 0112 4.5c6 0 9.75 7.5 9.75 7.5a17.6 17.6 0 01-4.19 5.31M6.61 6.61A17.7 17.7 0 002.25 12s3.75 7.5 9.75 7.5a9.7 9.7 0 005.16-1.48" />
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs uppercase tracking-wider text-stone-600 mb-1">Konfirmasi Password</label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full border border-stone-300 pl-3.5 pr-10 py-2.5 text-sm focus:outline-none focus:border-stone-900">
                    <button type="button" onclick="toggleSandi('password_confirmation', this)" aria-label="Lihat atau sembunyikan konfirmasi password"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-stone-500 hover:text-stone-900 cursor-pointer">
                        <svg data-mata-buka class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg data-mata-tutup class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58A2 2 0 0012 14a2 2 0 001.42-.58M9.88 4.24A10.43 10.43 0 0112 4.5c6 0 9.75 7.5 9.75 7.5a17.6 17.6 0 01-4.19 5.31M6.61 6.61A17.7 17.7 0 002.25 12s3.75 7.5 9.75 7.5a9.7 9.7 0 005.16-1.48" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-stone-900 text-white py-3 text-xs uppercase tracking-widest hover:bg-stone-800 transition">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-stone-500 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-stone-900 font-semibold underline">Masuk di sini</a>
        </p>
    </div>
</div>

<script>
function toggleSandi(inputId, tombol) {
    const input = document.getElementById(inputId);
    if (!input) return;

    const sedangTerlihat = input.type === 'text';
    input.type = sedangTerlihat ? 'password' : 'text';

    const buka = tombol.querySelector('[data-mata-buka]');
    const tutup = tombol.querySelector('[data-mata-tutup]');
    if (buka && tutup) {
        buka.classList.toggle('hidden', !sedangTerlihat);
        tutup.classList.toggle('hidden', sedangTerlihat);
    }
}
</script>
@endsection