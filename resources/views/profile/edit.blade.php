@extends('layouts.app')

@section('title', 'Profil Perjalanan — SEMPAT UPNVJ')

@section('content')
<div x-data="{
        vehicleMode: '{{ old('vehicle_mode', $profile?->vehicle_mode ?? 'motor') }}',
        bufferMinutes: {{ (int) old('buffer_minutes', $profile?->buffer_minutes ?? 15) }}
    }"
    class="max-w-3xl w-full mx-auto px-4 md:px-6 py-10 flex flex-col gap-6">

    {{-- Page Heading --}}
    <div class="text-center flex flex-col items-center gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sand border border-sand-border text-forest">
            <span class="material-symbols-outlined text-terracotta text-base" aria-hidden="true">tune</span>
            <span class="text-xs font-bold tracking-wider">Pengaturan Rute Harian</span>
        </span>
        <h1 class="font-display text-3xl md:text-4xl font-bold text-forest">
            Profil Perjalanan
        </h1>
        <p class="text-sm md:text-base text-ink/80 max-w-lg">
            Sesuaikan titik berangkat, kendaraan yang dipakai ke kampus, dan margin waktu tiba agar perhitungan selalu akurat.
        </p>
    </div>

    {{-- Centered Main Parchment Card --}}
    <section class="bg-sand border-2 border-forest border-b-4 rounded-xl p-6 md:p-8">

        {{-- Global Validation Error Alert --}}
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg bg-red-700/10 border-2 border-red-700/40 text-red-800 text-sm">
                <p class="font-bold mb-1">Gagal menyimpan profil perjalanan. Periksa kembali isian berikut:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('travel-profile.update') }}" method="POST" class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            {{-- Origin Area Dropdown --}}
            <label class="flex flex-col gap-2">
                <span class="text-sm font-bold tracking-wide text-forest">Daerah Asal Keberangkatan</span>
                <select name="origin_area_id"
                        required
                        class="w-full px-4 py-3 rounded-lg bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-base">
                    <option value="" disabled {{ old('origin_area_id', $profile?->origin_area_id) ? '' : 'selected' }}>
                        Pilih Daerah Asal...
                    </option>
                    @foreach ($originAreas as $area)
                        <option value="{{ $area->id }}"
                            {{ (string) old('origin_area_id', $profile?->origin_area_id) === (string) $area->id ? 'selected' : '' }}>
                            {{ $area->name }} ({{ number_format((float) $area->distance_km, 1) }} km ke Pondok Labu)
                        </option>
                    @endforeach
                </select>
                @error('origin_area_id')
                    <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                @enderror
                <span class="text-xs md:text-sm text-ink/75">
                    Menentukan estimasi durasi tempuh berdasarkan pola kemacetan kawasan asalmu.
                </span>
            </label>

            {{-- Interactive Vehicle Mode Radio Cards --}}
            <div class="flex flex-col gap-2.5">
                <span class="text-sm font-bold tracking-wide text-forest">Jenis Kendaraan</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    {{-- Motor Radio Card --}}
                    <label @click="vehicleMode = 'motor'"
                           :class="vehicleMode === 'motor'
                               ? 'bg-forest text-cream border-forest border-b-4'
                               : 'bg-cream text-ink border-sand-border hover:border-forest'"
                           class="cursor-pointer rounded-xl border-2 p-5 flex flex-col gap-3 transition-colors">
                        <input type="radio"
                               name="vehicle_mode"
                               value="motor"
                               class="sr-only"
                               :checked="vehicleMode === 'motor'">
                        <div class="flex items-center justify-between">
                            <span :class="vehicleMode === 'motor' ? 'bg-gold text-ink' : 'bg-sand text-forest'"
                                  class="w-11 h-11 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-2xl" aria-hidden="true">two_wheeler</span>
                            </span>
                            <span x-show="vehicleMode === 'motor'"
                                  class="px-2.5 py-0.5 rounded-full bg-gold text-ink text-[11px] font-bold tracking-wider">
                                Dipilih
                            </span>
                        </div>
                        <div>
                            <p class="font-display text-lg font-bold">Sepeda Motor</p>
                            <p :class="vehicleMode === 'motor' ? 'text-cream/85' : 'text-ink/75'"
                               class="text-xs md:text-sm mt-1">
                                Akses ke Parkir Sebelah FIK, Kantin, APU, Anggrek, dan Lapangan.
                            </p>
                        </div>
                    </label>

                    {{-- Mobil Radio Card --}}
                    <label @click="vehicleMode = 'mobil'"
                           :class="vehicleMode === 'mobil'
                               ? 'bg-forest text-cream border-forest border-b-4'
                               : 'bg-cream text-ink border-sand-border hover:border-forest'"
                           class="cursor-pointer rounded-xl border-2 p-5 flex flex-col gap-3 transition-colors">
                        <input type="radio"
                               name="vehicle_mode"
                               value="mobil"
                               class="sr-only"
                               :checked="vehicleMode === 'mobil'">
                        <div class="flex items-center justify-between">
                            <span :class="vehicleMode === 'mobil' ? 'bg-gold text-ink' : 'bg-sand text-forest'"
                                  class="w-11 h-11 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-2xl" aria-hidden="true">directions_car</span>
                            </span>
                            <span x-show="vehicleMode === 'mobil'"
                                  class="px-2.5 py-0.5 rounded-full bg-gold text-ink text-[11px] font-bold tracking-wider">
                                Dipilih
                            </span>
                        </div>
                        <div>
                            <p class="font-display text-lg font-bold">Mobil</p>
                            <p :class="vehicleMode === 'mobil' ? 'text-cream/85' : 'text-ink/75'"
                               class="text-xs md:text-sm mt-1">
                                Filter otomatis ke Parkir APU, Parkir Anggrek, dan Parkir Utama.
                            </p>
                        </div>
                    </label>

                </div>
                @error('vehicle_mode')
                    <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                @enderror
            </div>

            {{-- Margin Waktu (Buffer Minutes) --}}
            <label class="flex flex-col gap-2">
                <span class="text-sm font-bold tracking-wide text-forest">Margin Waktu Tiba Sebelum Kelas (Menit)</span>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative flex items-center w-40 shrink-0">
                        <span class="material-symbols-outlined absolute left-3.5 text-forest/70 text-lg pointer-events-none" aria-hidden="true">timer</span>
                        <input type="number"
                               name="buffer_minutes"
                               min="5"
                               max="60"
                               required
                               x-model.number="bufferMinutes"
                               class="w-full pl-10 pr-4 py-3 rounded-lg bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none font-mono text-sm font-bold tabular-nums">
                    </div>
                    <span class="text-xs md:text-sm text-ink/80">
                        menit sebelum kuliah dimulai (rentang 5–60 menit)
                    </span>
                </div>
                @error('buffer_minutes')
                    <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                @enderror
            </label>

            {{-- Submit Button --}}
            <div class="pt-3 border-t border-sand-border flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <p class="text-xs md:text-sm text-ink/75">
                    Perubahan langsung memperbarui rekomendasi di Dashboard.
                </p>
                <button type="submit"
                        class="shrink-0 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-terracotta text-white border-2 border-forest border-b-4 hover:translate-y-0.5 active:translate-y-1 transition-transform cursor-pointer">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">check</span>
                    <span class="text-sm font-bold tracking-wide">Simpan Profil</span>
                </button>
            </div>
        </form>
    </section>

</div>
@endsection