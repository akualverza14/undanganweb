@extends('layouts.app')
@section('title', 'Masuk — ENAI Invitation')

@section('content')
@php
    $terjemahkanErrorLogin = function (string $pesan): string {
        $pesan = str_replace(
            ['password', 'email'],
            ['Password', 'Email'],
            $pesan
        );

        $pola = [
            '/^These credentials do not match our records\.?$/i' => 'Email atau password tidak sesuai.',
            '/^The (.+?) field is required\.?$/i' => ':attribute wajib diisi.',
            '/^The (.+?) field must be a valid email address\.?$/i' => 'Format :attribute tidak valid.',
        ];

        foreach ($pola as $regex => $hasil) {
            if (preg_match($regex, $pesan, $cocok)) {
                return str_replace(':attribute', $cocok[1] ?? '', $hasil);
            }
        }

        return $pesan;
    };
@endphp

<div class="min-h-screen flex flex-col">
    <header class="w-full bg-white border-b border-stone-200 relative z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-serif text-2xl tracking-widest text-stone-900">
                ENAI
            </a>

            <nav class="flex items-center gap-4 sm:gap-6 text-xs uppercase tracking-wider text-stone-600">
                <a href="{{ route('home') }}" class="hover:text-stone-900 transition">Beranda</a>
                <a href="{{ route('home') }}#katalog" class="hover:text-stone-900 transition">Katalog</a>
                <a href="{{ route('register') }}" class="bg-stone-900 text-white px-4 py-2 hover:bg-stone-800 transition">
                    Daftar
                </a>
            </nav>
        </div>
    </header>

    <div class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="max-w-md w-full bg-white border border-stone-200 p-8 md:p-10">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-center text-center leading-none">
                    <span class="font-serif text-3xl tracking-[0.32em] pl-[0.32em] uppercase font-normal text-stone-900">
                        ENAI
                    </span>
                    <span class="text-[10px] uppercase tracking-[0.35em] text-stone-400 mt-1">
                        INVITATION
                    </span>
                </a>
                <p class="text-xs uppercase tracking-widest text-stone-400 mt-3">Masuk ke Dashboard</p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $terjemahkanErrorLogin($errors->first()) }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs uppercase tracking-wider text-stone-600 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full border border-stone-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-stone-900">
                </div>

                <div>
                    <label for="password" class="block text-xs uppercase tracking-wider text-stone-600 mb-1.5">Password</label>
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

                <button type="submit" class="w-full bg-stone-900 text-white py-3 text-xs uppercase tracking-widest hover:bg-stone-800 transition">
                    Masuk
                </button>
            </form>

            <p class="text-center text-sm text-stone-500 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-stone-900 font-semibold underline">Daftar Gratis</a>
            </p>
        </div>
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