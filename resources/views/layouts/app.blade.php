<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SEMPAT UPNVJ')</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
        [x-cloak] { display: none !important; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans antialiased min-h-screen flex flex-col">

    @auth
    {{-- Top Brand & Account Bar (Hanya saat sudah Login) --}}
    <header class="sticky top-0 z-30 bg-forest text-cream border-b-2 border-forest">
        <div class="max-w-6xl mx-auto px-4 md:px-6 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                <svg class="w-10 h-10 text-cream shrink-0" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                    <path d="M25 8H39M32 8V16" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                    <path d="M19 21L15 17" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M11 21A7 7 0 0 1 21 11Z" fill="#D4A338" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round"/>
                    <path d="M45 21L49 17" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M43 11A7 7 0 0 1 53 21Z" fill="#E8704A" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round"/>
                    <path d="M47.6 25A18 18 0 0 0 14 34H50A18 18 0 0 1 16.4 43" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="32" cy="34" r="3.2" fill="currentColor"/>
                    <path d="M32 20V24M32 44V48" stroke="#E8704A" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M22 24L24.5 26.5M42 24L39.5 26.5M22 44L24.5 41.5M42 44L39.5 41.5" stroke="#D4A338" stroke-width="3.5" stroke-linecap="round"/>
                </svg>
                <span class="flex flex-col">
                    <span class="font-display text-lg font-bold leading-none">SEMPAT</span>
                    <span class="text-[11px] font-bold tracking-wider text-gold">UPNVJ PONDOK LABU</span>
                </span>
            </a>

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="flex items-center gap-2 px-2.5 py-1 rounded-full bg-forest-soft border border-cream/20">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-7 h-7 rounded-full object-cover">
                    @else
                        <span class="w-7 h-7 rounded-full bg-gold text-ink text-xs font-bold flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </span>
                    @endif
                    <span class="hidden sm:inline text-xs font-bold">{{ auth()->user()->name }}</span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="Logout" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-md bg-terracotta text-white border border-cream/20 text-xs font-bold hover:opacity-95 transition">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">logout</span>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </header>
    @endauth

    {{-- Flash Message Area --}}
    @if (session('status') || $errors->any())
    <div class="max-w-6xl w-full mx-auto px-4 md:px-6 pt-5 space-y-3">
        @if (session('status'))
            <div x-data="{ show: true }" x-show="show" role="status" class="bg-sand border-2 border-forest rounded-lg px-4 py-3 flex items-center justify-between gap-3 text-sm font-medium text-forest">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-forest" aria-hidden="true">check_circle</span>
                    <p>{{ session('status') }}</p>
                </div>
                <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="text-forest/70 hover:text-forest">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">close</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="bg-red-50 border-2 border-red-700 rounded-lg px-4 py-3 text-sm text-red-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    @endif

    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>

    @auth
    {{-- Floating Bottom Mobile-First Navbar --}}
    <div class="fixed bottom-4 inset-x-0 z-40 px-4 pointer-events-none">
        <nav aria-label="Navigasi utama" class="max-w-lg mx-auto pointer-events-auto bg-forest text-cream border-2 border-gold border-b-4 rounded-xl p-1.5 grid grid-cols-5 gap-1 shadow-lg">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ request()->routeIs('dashboard') ? 'bg-gold text-ink' : 'text-cream/85 hover:bg-forest-soft' }}">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('schedules.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ request()->routeIs('schedules.*') ? 'bg-gold text-ink' : 'text-cream/85 hover:bg-forest-soft' }}">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">calendar_month</span>
                <span>Jadwal</span>
            </a>
            <a href="{{ route('travel-profile.edit') }}" class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ request()->routeIs('travel-profile.*') ? 'bg-gold text-ink' : 'text-cream/85 hover:bg-forest-soft' }}">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">tune</span>
                <span>Profil</span>
            </a>
            <a href="{{ route('traffic.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ request()->routeIs('traffic.*') ? 'bg-gold text-ink' : 'text-cream/85 hover:bg-forest-soft' }}">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">traffic</span>
                <span>Macet</span>
            </a>
            <a href="{{ route('parking.index') }}" class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ request()->routeIs('parking.*') ? 'bg-gold text-ink' : 'text-cream/85 hover:bg-forest-soft' }}">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">local_parking</span>
                <span>Parkir</span>
            </a>
        </nav>
    </div>
    @endauth

    <footer class="bg-forest text-cream border-t-2 border-forest py-8 @auth pb-24 @endauth mt-auto">
        <div class="max-w-6xl mx-auto px-4 md:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <svg class="w-10 h-10 text-cream shrink-0" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                    <path d="M25 8H39M32 8V16" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                    <path d="M19 21L15 17" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M11 21A7 7 0 0 1 21 11Z" fill="#D4A338" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round"/>
                    <path d="M45 21L49 17" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M43 11A7 7 0 0 1 53 21Z" fill="#E8704A" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round"/>
                    <path d="M47.6 25A18 18 0 0 0 14 34H50A18 18 0 0 1 16.4 43" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="32" cy="34" r="3.2" fill="currentColor"/>
                    <path d="M32 20V24M32 44V48" stroke="#E8704A" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M22 24L24.5 26.5M42 24L39.5 26.5M22 44L24.5 41.5M42 44L39.5 41.5" stroke="#D4A338" stroke-width="3.5" stroke-linecap="round"/>
                </svg>
                <div>
                    <p class="font-display text-lg font-bold">SEMPAT (UPNVJ)</p>
                    <p class="text-sm text-cream/75">Sistem Estimasi Berangkat &amp; Parkir Kampus Pondok Labu</p>
                </div>
            </div>
            <p class="text-xs text-cream/75">Khusus akun Google @mahasiswa.upnvj.ac.id &amp; @upnvj.ac.id</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>