<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — ENAI Invitation')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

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
                        obsidian: '#161614',
                        taupe: '#7C756C',
                        terracotta: '#9E5B40',
                        hairline: '#E5E0D8',
                    }
                }
            }
        }
    </script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#FAF8F5] text-[#161614] font-sans antialiased overflow-x-hidden">
    @php
        $user = auth()->user();
        $isAdmin = $user && (($user->role ?? null) === 'admin');
        $dashboardUrl = \Illuminate\Support\Facades\Route::has('customer.dashboard')
            ? route('customer.dashboard')
            : (\Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : url('/dashboard'));

        $navItems = $isAdmin
            ? [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
                ['label' => 'User & Kuota', 'url' => \Illuminate\Support\Facades\Route::has('admin.users.index') ? route('admin.users.index') : url('/admin/users'), 'active' => request()->routeIs('admin.users.*')],
                ['label' => 'Template', 'url' => \Illuminate\Support\Facades\Route::has('admin.templates.index') ? route('admin.templates.index') : url('/admin/templates'), 'active' => request()->routeIs('admin.templates.*')],
                ['label' => 'Katalog', 'url' => route('admin.catalogs.index'), 'active' => request()->routeIs('admin.catalogs.*')],
                ['label' => 'ACC Pembayaran', 'url' => route('admin.invitations.index'), 'active' => request()->routeIs('admin.invitations.*')],
                ['label' => 'Pengaturan WA', 'url' => route('admin.settings.index'), 'active' => request()->routeIs('admin.settings.*')],
                ['label' => 'Log Aktivitas', 'url' => \Illuminate\Support\Facades\Route::has('admin.logs.index') ? route('admin.logs.index') : url('/admin/logs'), 'active' => request()->routeIs('admin.logs.*')],
            ]
            : [
                [
                    'label' => 'Dashboard',
                    'url' => $dashboardUrl,
                    'active' => request()->routeIs('dashboard') || request()->routeIs('customer.dashboard'),
                ],
                [
                    'label' => 'Buat Undangan',
                    'url' => \Illuminate\Support\Facades\Route::has('customer.invitations.create') ? route('customer.invitations.create') : url('/invitations/create'),
                    'active' => request()->routeIs('customer.invitations.*'),
                ],
                [
                    'label' => 'Katalog Tema',
                    'url' => url('/#katalog'),
                    'active' => false,
                ],
            ];
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Header & Menu Item Mobile -->
        <header class="lg:hidden sticky top-0 z-40 bg-white border-b border-[#E5E0D8]">
            <div class="px-4 pt-4 pb-2 flex items-center justify-between gap-3">
                <a href="{{ url('/') }}" class="leading-none shrink-0">
                    <span class="font-serif text-xl tracking-[0.28em] uppercase text-[#161614] block">ENAI</span>
                    <span class="text-[8px] tracking-[0.32em] uppercase text-[#7C756C] block mt-0.5">Invitation</span>
                </a>

                @if($user)
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="text-[11px] uppercase tracking-widest text-[#9E5B40] hover:underline px-2 py-1">
                            Keluar
                        </button>
                    </form>
                @endif
            </div>

            <div class="px-4 pb-3">
                <p class="text-[10px] uppercase tracking-[0.22em] text-[#7C756C] mb-2">
                    {{ $isAdmin ? 'Menu Admin' : 'Menu Customer' }}
                </p>
                <nav class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                    @foreach($navItems as $item)
                        <a
                            href="{{ $item['url'] }}"
                            class="shrink-0 inline-flex items-center gap-2.5 px-4 py-2.5 rounded-full text-sm transition {{ $item['active'] ? 'bg-[#161614] text-[#FAF8F5] font-medium shadow-sm' : 'bg-[#FAF8F5] text-[#161614]/80 border border-[#E5E0D8] hover:bg-stone-100' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            @if($item['active'])
                                <span class="w-2 h-2 rounded-full bg-[#E5B84B]"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>
        </header>

        <!-- Sidebar Desktop -->
        <aside class="hidden lg:flex lg:w-64 lg:shrink-0 bg-white border-r border-[#E5E0D8] flex-col justify-between">
            <div class="p-6">
                <a href="{{ url('/') }}" class="leading-none block">
                    <span class="font-serif text-2xl tracking-[0.3em] uppercase text-[#161614] block">ENAI</span>
                    <span class="text-[9px] tracking-[0.35em] uppercase text-[#7C756C] block mt-1">Invitation</span>
                </a>

                <p class="text-[10px] uppercase tracking-[0.22em] text-[#7C756C] mt-8 mb-3">
                    {{ $isAdmin ? 'Menu Admin' : 'Menu Customer' }}
                </p>

                <nav class="space-y-1.5">
                    @foreach($navItems as $item)
                        <a
                            href="{{ $item['url'] }}"
                            class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition {{ $item['active'] ? 'bg-[#161614] text-[#FAF8F5] font-medium' : 'text-[#161614]/80 hover:bg-[#FAF8F5]' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            @if($item['active'])
                                <span class="w-2 h-2 rounded-full bg-[#E5B84B]"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            @if($user)
                <div class="p-6 border-t border-[#E5E0D8]">
                    <p class="text-xs text-[#7C756C] truncate mb-3">{{ $user->email }}</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left text-xs uppercase tracking-widest text-[#9E5B40] hover:underline">
                            Keluar
                        </button>
                    </form>
                </div>
            @endif
        </aside>

        <!-- Konten Utama -->
        <main class="flex-1 min-w-0 w-full px-4 py-6 sm:px-6 lg:px-10 lg:py-10">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm rounded-lg">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>