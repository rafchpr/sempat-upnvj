@extends('layouts.app')

@section('title', 'SEMPAT UPNVJ — Login & Beranda')

@section('content')
{{-- Top Landing Navbar --}}
<header x-data="{ open: false }" class="sticky top-0 z-40 bg-cream border-b-2 border-sand-border">
    <div class="max-w-6xl mx-auto px-4 md:px-6 py-3.5 flex items-center justify-between gap-4">
        <a href="{{ route('login') }}" class="flex items-center gap-2.5 shrink-0">
            <svg class="w-10 h-10 text-forest shrink-0" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                <path d="M25 8H39M32 8V16" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                <path d="M19 21L15 17" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                <path d="M11 21A7 7 0 0 1 21 11Z" fill="#D4A338" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round"/>
                <path d="M45 21L49 17" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                <path d="M43 11A7 7 0 0 1 53 21Z" fill="#B85032" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round"/>
                <path d="M47.6 25A18 18 0 0 0 14 34H50A18 18 0 0 1 16.4 43" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="32" cy="34" r="3.2" fill="currentColor"/>
                <path d="M32 20V24M32 44V48" stroke="#B85032" stroke-width="3.5" stroke-linecap="round"/>
                <path d="M22 24L24.5 26.5M42 24L39.5 26.5M22 44L24.5 41.5M42 44L39.5 41.5" stroke="#D4A338" stroke-width="3.5" stroke-linecap="round"/>
            </svg>
            <span class="flex flex-col">
                <span class="font-display text-lg font-bold text-forest leading-none">SEMPAT</span>
                <span class="text-[11px] font-bold tracking-wider text-terracotta">UPNVJ PONDOK LABU</span>
            </span>
        </a>

        <nav class="hidden md:flex items-center gap-6" aria-label="Navigasi landing">
            <a href="#alur-kerja" class="text-sm font-bold text-ink hover:text-terracotta transition">Cara Kerja</a>
            <a href="#simulasi" class="text-sm font-bold text-ink hover:text-terracotta transition">Simulasi Rute</a>
            <a href="#area-kampus" class="text-sm font-bold text-ink hover:text-terracotta transition">Area Parkir</a>
        </nav>

        <div class="hidden md:flex items-center gap-3">
            <a href="{{ route('auth.google.redirect') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-terracotta text-white border-2 border-forest border-b-4 hover:translate-y-0.5 active:translate-y-1 transition-transform text-sm font-bold">
                <span class="material-symbols-outlined" aria-hidden="true">login</span>
                <span>Login Google UPNVJ</span>
            </a>
        </div>

        <button type="button" @click="open = !open" aria-label="Buka menu navigasi" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-md bg-sand border-2 border-sand-border text-forest">
            <span class="material-symbols-outlined" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
        </button>
    </div>

    {{-- Mobile Drawer --}}
    <div x-show="open" x-cloak x-transition class="md:hidden border-t-2 border-sand-border bg-sand-low px-4 py-4 flex flex-col gap-3">
        <a href="#alur-kerja" class="text-sm font-bold text-ink py-1">Cara Kerja</a>
        <a href="#simulasi" class="text-sm font-bold text-ink py-1">Simulasi Rute</a>
        <a href="#area-kampus" class="text-sm font-bold text-ink py-1">Area Parkir</a>
        <a href="{{ route('auth.google.redirect') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-md bg-terracotta text-white border-2 border-forest border-b-4 text-sm font-bold">
            <span class="material-symbols-outlined" aria-hidden="true">login</span>
            <span>Login dengan Google UPNVJ</span>
        </a>
    </div>
</header>

{{-- Hero Section (2 Columns) --}}
<section id="simulasi" class="bg-cream py-12 md:py-16">
    <div class="max-w-6xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
        {{-- Left Column --}}
        <div class="lg:col-span-6 flex flex-col items-start gap-5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sand border-2 border-sand-border text-forest text-xs font-bold">
                <span class="material-symbols-outlined text-terracotta text-base" aria-hidden="true">verified_user</span>
                <span>Khusus Sivitas Akademika UPNVJ</span>
            </span>

            <h1 class="font-display text-3xl md:text-5xl font-bold text-forest leading-tight text-balance">
                Berangkat Kuliah Tepat Waktu, Parkir Tanpa Drama.
            </h1>

            <p class="text-base md:text-lg text-ink/85 max-w-prose">
                SEMPAT menghitung jam berangkat ideal ke Kampus Pondok Labu dan merekomendasikan area parkir terdekat sesuai jadwal kelas, daerah asal, dan pola macet harian.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto pt-1">
                <a href="{{ route('auth.google.redirect') }}" class="inline-flex items-center justify-center gap-3 px-6 py-3.5 rounded-md bg-terracotta text-white border-2 border-forest border-b-4 hover:translate-y-0.5 active:translate-y-1 transition-transform text-sm font-bold">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="currentColor" d="M21.35 11.1h-9.17v2.73h6.51c-.33 3.81-3.5 5.44-6.5 5.44C8.36 19.27 5 16.25 5 12c0-4.1 3.2-7.27 7.2-7.27c3.09 0 4.9 1.97 4.9 1.97L19 4.72S16.56 2 12.1 2C6.42 2 2.03 6.8 2.03 12c0 5.05 4.13 10 10.22 10c5.35 0 9.25-3.67 9.25-9.09c0-1.15-.15-1.81-.15-1.81Z"></path>
                    </svg>
                    <span>Login dengan Google UPNVJ</span>
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-ink/75 text-sm">
                <span class="inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-forest text-base" aria-hidden="true">alternate_email</span>
                    <span>Akun @mahasiswa.upnvj.ac.id &amp; @upnvj.ac.id</span>
                </span>
            </div>
        </div>

        {{-- Right Column: Framed Quest-Board Simulation Preview --}}
        <div class="lg:col-span-6">
            <div class="bg-forest text-cream border-2 border-forest border-b-4 rounded-2xl p-5 md:p-6">
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-forest-soft">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-gold" aria-hidden="true">route</span>
                        <span class="text-xs font-bold tracking-wider text-gold">SIMULASI MISI PAGI · SENIN</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-gold text-ink font-mono text-xs font-bold tabular-nums">
                        FIK · 08:00 WIB
                    </span>
                </div>

                <div class="mt-4 bg-sand text-ink border-2 border-sand-border rounded-xl p-4 md:p-5 flex flex-col gap-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-forest">JAM BERANGKAT IDEAL</p>
                            <p class="font-display text-3xl md:text-4xl font-bold text-forest tabular-nums">07:21 WIB</p>
                        </div>
                        <div class="px-3 py-1.5 rounded-md bg-terracotta text-white border border-forest flex items-center gap-1.5 text-xs font-bold">
                            <span class="material-symbols-outlined text-base" aria-hidden="true">traffic</span>
                            <span>Padat · 22 mnt</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-3 border-t border-sand-border">
                        <div class="bg-cream rounded-md p-2.5 border border-sand-border">
                            <p class="text-[11px] font-bold text-ink/70">DARI CINERE</p>
                            <p class="text-xs sm:text-sm font-bold text-forest tabular-nums">22 mnt (Motor)</p>
                        </div>
                        <div class="bg-cream rounded-md p-2.5 border border-sand-border">
                            <p class="text-[11px] font-bold text-ink/70">JALAN KAKI</p>
                            <p class="text-xs sm:text-sm font-bold text-forest tabular-nums">2 mnt ke FIK</p>
                        </div>
                        <div class="bg-cream rounded-md p-2.5 border border-sand-border">
                            <p class="text-[11px] font-bold text-ink/70">MARGIN AMAN</p>
                            <p class="text-xs sm:text-sm font-bold text-forest tabular-nums">15 mnt awal</p>
                        </div>
                    </div>

                    <div class="bg-sand-high border-2 border-forest rounded-md p-3.5 flex items-start gap-3">
                        <span class="w-9 h-9 rounded-md bg-forest text-gold flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined" aria-hidden="true">local_parking</span>
                        </span>
                        <div class="flex flex-col gap-0.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-display text-base font-bold text-forest">Parkir Sebelah FIK</span>
                                <span class="px-2 py-0.5 rounded-full bg-gold text-ink text-xs font-bold tabular-nums">Rp 2.000</span>
                            </div>
                            <p class="text-xs sm:text-sm text-ink/85">
                                Datang sebelum 07:30 WIB agar kebagian slot motor (90 m ke Gedung Ki Hajar Dewantara).
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Dark Forest Green Stats & Highlights Strip --}}
<section id="area-kampus" class="bg-forest text-cream py-8 border-y-2 border-forest">
    <div class="max-w-6xl mx-auto px-4 md:px-6 grid grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="flex items-center gap-3.5">
            <span class="w-11 h-11 rounded-md bg-forest-soft border border-gold/40 text-gold flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
            </span>
            <div>
                <p class="font-display text-xl font-bold tabular-nums">8 Kawasan</p>
                <p class="text-xs text-cream/80">Asal Rute Pondok Labu</p>
            </div>
        </div>
        <div class="flex items-center gap-3.5">
            <span class="w-11 h-11 rounded-md bg-forest-soft border border-gold/40 text-gold flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">apartment</span>
            </span>
            <div>
                <p class="font-display text-xl font-bold tabular-nums">6 Gedung</p>
                <p class="text-xs text-cream/80">FIK, FEB, FH, FISIP, FK, Rektorat</p>
            </div>
        </div>
        <div class="flex items-center gap-3.5">
            <span class="w-11 h-11 rounded-md bg-forest-soft border border-gold/40 text-gold flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">local_parking</span>
            </span>
            <div>
                <p class="font-display text-xl font-bold tabular-nums">5 Area Parkir</p>
                <p class="text-xs text-cream/80">Data Motor &amp; Mobil Akurat</p>
            </div>
        </div>
        <div class="flex items-center gap-3.5">
            <span class="w-11 h-11 rounded-md bg-forest-soft border border-gold/40 text-gold flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
            </span>
            <div>
                <p class="font-display text-xl font-bold tabular-nums">06:00–19:00</p>
                <p class="text-xs text-cream/80">Pola Macet Senin–Sabtu</p>
            </div>
        </div>
    </div>
</section>

{{-- 3 Parchment Quest Cards: Alur Kerja SEMPAT --}}
<section id="alur-kerja" class="bg-sand-low py-14">
    <div class="max-w-6xl mx-auto px-4 md:px-6">
        <div class="max-w-2xl mb-10">
            <h2 class="font-display text-2xl md:text-4xl font-bold text-forest mb-2">Tiga Langkah Sebelum Berangkat</h2>
            <p class="text-base text-ink/80">Dirancang ringkas agar mahasiswa dan dosen UPNVJ langsung tahu kapan harus jalan dan di mana parkir terbaik.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            <article class="h-full bg-sand border-2 border-sand-border border-b-4 rounded-2xl p-6 flex flex-col justify-between gap-5">
                <div class="flex flex-col gap-3">
                    <div class="w-12 h-12 rounded-lg bg-forest text-gold border-2 border-forest flex items-center justify-center">
                        <span class="material-symbols-outlined" aria-hidden="true">two_wheeler</span>
                    </div>
                    <h3 class="font-display text-xl font-bold text-forest">Atur Profil Perjalanan</h3>
                    <p class="text-sm text-ink/85">Pilih daerah asal (seperti Cinere, Fatmawati, atau Ciputat), kendaraan motor atau mobil, serta margin waktu aman sebelum kelas.</p>
                </div>
                <div class="pt-3 border-t border-sand-border flex items-center justify-between text-xs font-bold text-forest">
                    <span>LANGKAH PERTAMA</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </div>
            </article>

            <article class="h-full bg-sand border-2 border-sand-border border-b-4 rounded-2xl p-6 flex flex-col justify-between gap-5">
                <div class="flex flex-col gap-3">
                    <div class="w-12 h-12 rounded-lg bg-terracotta text-white border-2 border-forest flex items-center justify-center">
                        <span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>
                    </div>
                    <h3 class="font-display text-xl font-bold text-forest">Input Jadwal Kuliah</h3>
                    <p class="text-sm text-ink/85">Catat tanggal, jam mulai kelas, gedung fakultas tujuan di Pondok Labu, dan nama mata kuliah untuk pengingat harian.</p>
                </div>
                <div class="pt-3 border-t border-sand-border flex items-center justify-between text-xs font-bold text-forest">
                    <span>LANGKAH KEDUA</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </div>
            </article>

            <article class="h-full bg-sand border-2 border-sand-border border-b-4 rounded-2xl p-6 flex flex-col justify-between gap-5">
                <div class="flex flex-col gap-3">
                    <div class="w-12 h-12 rounded-lg bg-gold text-ink border-2 border-forest flex items-center justify-center">
                        <span class="material-symbols-outlined" aria-hidden="true">flag</span>
                    </div>
                    <h3 class="font-display text-xl font-bold text-forest">Cek Rekomendasi</h3>
                    <p class="text-sm text-ink/85">Dapatkan jam berangkat ideal lintas jam sibuk plus saran parkiran paling dekat beserta estimasi jalan kaki ke gedung kelas.</p>
                </div>
                <div class="pt-3 border-t border-sand-border flex items-center justify-between text-xs font-bold text-forest">
                    <span>LANGKAH KETIGA</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection