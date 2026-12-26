@extends('layouts.dashboard')

@section('title', 'Pengaturan Akun')
@section('header', 'Pengaturan Akun')

@section('content')
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Form Data Diri -->
        <div class="bg-ivory border border-hairline p-6 sm:p-8">
            <h2 class="font-serif text-2xl mb-1">Informasi Profil</h2>
            <p class="text-xs text-taupe mb-6">Perbarui nama, email, atau nomor WhatsApp Anda.</p>

            <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 bg-alabaster/60 border border-hairline text-sm">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 bg-alabaster/60 border border-hairline text-sm">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1.5">Nomor WhatsApp</label>
                    <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $user->no_whatsapp) }}" required class="w-full px-4 py-2.5 bg-alabaster/60 border border-hairline text-sm">
                </div>
                <button type="submit" class="px-6 py-3 bg-obsidian text-ivory text-[10px] uppercase tracking-[0.22em] hover:bg-terracotta transition-colors">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- Form Ubah Password (Wajib Validasi Password Lama sesuai FR-AUTH-04 BRD) -->
        <div class="bg-ivory border border-hairline p-6 sm:p-8">
            <h2 class="font-serif text-2xl mb-1">Ubah Password</h2>
            <p class="text-xs text-taupe mb-6">Masukkan password lama Anda untuk keamanan perubahan.</p>

            <form action="{{ route('customer.password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1.5">Password Lama</label>
                    <input type="password" name="current_password" required class="w-full px-4 py-2.5 bg-alabaster/60 border border-hairline text-sm">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1.5">Password Baru (Min. 8 Karakter)</label>
                    <input type="password" name="password" required class="w-full px-4 py-2.5 bg-alabaster/60 border border-hairline text-sm">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-taupe mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 bg-alabaster/60 border border-hairline text-sm">
                </div>
                <button type="submit" class="px-6 py-3 bg-obsidian text-ivory text-[10px] uppercase tracking-[0.22em] hover:bg-terracotta transition-colors">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>
@endsection