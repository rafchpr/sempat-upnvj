@extends('layouts.app')

@section('title', 'Masuk — SEMPAT UPNVJ')

@section('content')
{{-- Top Header Minimalis (Hanya Brand Logo di Kiri) --}}
<header class="sticky top-0 z-40 bg-cream border-b-2 border-sand-border">
    <div class="max-w-6xl mx-auto px-4 md:px-6 py-3.5 flex items-center justify-between">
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
    </div>
</header>

{{-- Body Area --}}
<div class="min-h-[calc(100vh-9rem)] bg-cream px-4 md:px-6 py-8 md:py-10 flex flex-col">
    {{-- Tombol Kembali di Body Sebelah Kiri (Di Luar Card Form) --}}
    <div class="max-w-6xl w-full mx-auto mb-6">
        <a href="{{ route('login') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-sand text-forest border-2 border-sand-border hover:border-forest transition-colors text-sm font-bold">
            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    {{-- Centered Login Card --}}
    <div class="flex-1 flex items-center justify-center pb-6">
        <div class="w-full max-w-md bg-sand border-2 border-forest border-b-4 rounded-2xl p-6 md:p-8 flex flex-col gap-6">
            <div class="flex flex-col gap-1.5 text-center">
                <h1 class="font-display text-2xl md:text-3xl font-bold text-forest">Masuk ke SEMPAT</h1>
                <p class="text-sm text-ink/75">Pilih metode masuk dengan akun UPNVJ atau email terdaftar.</p>
            </div>

            <form action="{{ route('login.attempt') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-bold tracking-wide text-forest">Email Terdaftar</span>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="demo@upnvj.ac.id"
                           required
                           autofocus
                           class="w-full px-3.5 py-2.5 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm">
                    @error('email')
                        <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                    @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-bold tracking-wide text-forest">Kata Sandi</span>
                    <input type="password"
                           name="password"
                           placeholder="••••••••"
                           required
                           class="w-full px-3.5 py-2.5 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm">
                    @error('password')
                        <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                    @enderror
                </label>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-md bg-terracotta text-white border-2 border-forest border-b-4 hover:translate-y-0.5 active:translate-y-1 transition-transform cursor-pointer mt-1">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">login</span>
                    <span class="text-sm font-bold tracking-wide">Masuk dengan Email</span>
                </button>
            </form>

            <div class="relative flex items-center">
                <div class="grow border-t border-sand-border"></div>
                <span class="shrink mx-3 text-xs font-semibold text-ink/60">atau</span>
                <div class="grow border-t border-sand-border"></div>
            </div>

            <a href="{{ route('auth.google.redirect') }}"
               class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-2.5 rounded-md bg-forest text-cream border-2 border-forest border-b-4 hover:translate-y-0.5 active:translate-y-1 transition-transform text-sm font-bold">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M21.35 11.1h-9.17v2.73h6.51c-.33 3.81-3.5 5.44-6.5 5.44C8.36 19.27 5 16.25 5 12c0-4.1 3.2-7.27 7.2-7.27c3.09 0 4.9 1.97 4.9 1.97L19 4.72S16.56 2 12.1 2C6.42 2 2.03 6.8 2.03 12c0 5.05 4.13 10 10.22 10c5.35 0 9.25-3.67 9.25-9.09c0-1.15-.15-1.81-.15-1.81Z"></path>
                </svg>
                <span>Login dengan Google UPNVJ</span>
            </a>
        </div>
    </div>
</div>
@endsection