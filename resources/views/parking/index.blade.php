@extends('layouts.app')

@section('title', 'Info & Katalog Parkir — SEMPAT UPNVJ')

@section('content')
<div x-data="parkingCatalogApp()" x-cloak class="max-w-6xl w-full mx-auto px-4 md:px-6 py-8 flex flex-col gap-7">

    {{-- Page Heading --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sand border border-sand-border text-forest mb-2">
                <span class="material-symbols-outlined text-terracotta text-base" aria-hidden="true">local_parking</span>
                <span class="text-xs font-bold tracking-wider">Katalog Parkir Sekitar Kampus Pondok Labu</span>
            </span>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-forest">
                Info Area Parkir
            </h1>
            <p class="text-sm md:text-base text-ink/80 mt-1">
                Bandingkan lokasi, tarif, jam operasional, jam rawan penuh, dan jarak jalan kaki ke setiap gedung fakultas UPNVJ.
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="self-start md:self-auto inline-flex items-center gap-1.5 px-4 py-2.5 rounded-md bg-sand text-forest border-2 border-sand-border hover:border-forest text-xs font-bold transition-colors">
            <span class="material-symbols-outlined text-base" aria-hidden="true">dashboard</span>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    {{-- Filter Bar --}}
    <section class="bg-sand border-2 border-sand-border border-b-4 rounded-xl p-5 md:p-6 flex flex-col gap-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">

            {{-- Filter Kendaraan --}}
            <div class="md:col-span-4 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest uppercase">Filter Kendaraan</span>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button"
                            @click="vehicleFilter = 'all'"
                            :class="vehicleFilter === 'all'
                                ? 'bg-forest text-cream border-forest'
                                : 'bg-cream text-ink border-sand-border hover:border-forest'"
                            class="px-2.5 py-2.5 rounded-md border-2 text-xs font-bold transition-colors cursor-pointer text-center">
                        Semua
                    </button>
                    <button type="button"
                            @click="vehicleFilter = 'motor'"
                            :class="vehicleFilter === 'motor'
                                ? 'bg-forest text-cream border-forest'
                                : 'bg-cream text-ink border-sand-border hover:border-forest'"
                            class="inline-flex items-center justify-center gap-1 px-2.5 py-2.5 rounded-md border-2 text-xs font-bold transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">two_wheeler</span>
                        <span>Motor</span>
                    </button>
                    <button type="button"
                            @click="vehicleFilter = 'mobil'"
                            :class="vehicleFilter === 'mobil'
                                ? 'bg-forest text-cream border-forest'
                                : 'bg-cream text-ink border-sand-border hover:border-forest'"
                            class="inline-flex items-center justify-center gap-1 px-2.5 py-2.5 rounded-md border-2 text-xs font-bold transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">directions_car</span>
                        <span>Mobil</span>
                    </button>
                </div>
            </div>

            {{-- Filter Gedung Tujuan --}}
            <label class="md:col-span-4 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest uppercase">Urutkan Terdekat ke Gedung</span>
                <select x-model="selectedBuildingId"
                        class="w-full px-3.5 py-2.5 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm font-semibold">
                    <option value="">Semua Gedung (Urut Tarif)</option>
                    @foreach ($buildings as $building)
                        <option value="{{ $building->id }}">
                            {{ $building->code }} — {{ $building->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            {{-- Search Input --}}
            <label class="md:col-span-4 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest uppercase">Cari Nama / Lokasi</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-forest/60 text-lg pointer-events-none" aria-hidden="true">search</span>
                    <input type="text"
                           x-model.trim="searchQuery"
                           placeholder="Contoh: FIK, Kantin, Anggrek..."
                           class="w-full pl-9 pr-3.5 py-2.5 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm placeholder:text-ink/45">
                </div>
            </label>

        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-sand-border text-xs">
            <p class="font-semibold text-forest">
                Menampilkan <span class="font-mono font-bold" x-text="filteredAreas.length"></span> dari
                <span class="font-mono font-bold" x-text="areas.length"></span> area parkir
                <template x-if="selectedBuildingLabel">
                    <span> · Diurutkan terdekat ke <strong x-text="selectedBuildingLabel"></strong></span>
                </template>
            </p>
            <button type="button"
                    x-show="vehicleFilter !== 'all' || selectedBuildingId !== '' || searchQuery !== ''"
                    @click="vehicleFilter = 'all'; selectedBuildingId = ''; searchQuery = ''"
                    class="font-bold text-terracotta hover:underline cursor-pointer">
                Reset Filter
            </button>
        </div>
    </section>

    {{-- Empty Filter Result --}}
    <div x-show="filteredAreas.length === 0"
         class="bg-sand border-2 border-sand-border rounded-xl p-8 text-center flex flex-col items-center gap-3">
        <span class="material-symbols-outlined text-4xl text-forest/50" aria-hidden="true">search_off</span>
        <h2 class="font-display text-xl font-bold text-forest">Tidak Ada Area Parkir yang Cocok</h2>
        <p class="text-sm text-ink/75 max-w-md">
            Coba ubah filter jenis kendaraan atau hapus kata kunci pencarian untuk melihat semua area parkir UPNVJ.
        </p>
    </div>

    {{-- Parking Area Cards Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <template x-for="(area, idx) in filteredAreas" :key="area.id">
            <article class="bg-sand border-2 border-b-4 rounded-2xl p-5 md:p-6 flex flex-col justify-between gap-5 transition-colors"
                     :class="(selectedBuildingId !== '' && idx === 0) ? 'border-forest' : 'border-sand-border'">

                <div class="flex flex-col gap-4">
                    {{-- Parking Spot Image --}}
                    <template x-if="area.image_url">
                        <div class="overflow-hidden rounded-xl border-2 border-sand-border bg-cream">
                            <img :src="area.image_url"
                                 :alt="area.name"
                                 loading="lazy"
                                 class="w-full h-48 object-cover">
                        </div>
                    </template>

                    {{-- Header Row --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex flex-col gap-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <template x-if="selectedBuildingId !== '' && idx === 0">
                                    <span class="px-2.5 py-0.5 rounded-full bg-forest text-gold text-[11px] font-bold tracking-wide uppercase">
                                        Terdekat
                                    </span>
                                </template>
                                <span x-show="area.supports_motor"
                                      class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-cream border border-sand-border text-forest text-[11px] font-bold">
                                    <span class="material-symbols-outlined text-xs" aria-hidden="true">two_wheeler</span>
                                    <span>Motor</span>
                                </span>
                                <span x-show="area.supports_car"
                                      class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-cream border border-sand-border text-forest text-[11px] font-bold">
                                    <span class="material-symbols-outlined text-xs" aria-hidden="true">directions_car</span>
                                    <span>Mobil</span>
                                </span>
                            </div>
                            <h2 class="font-display text-2xl font-bold text-forest" x-text="area.name"></h2>
                        </div>

                        <div class="shrink-0 text-right flex flex-col items-end">
                            <template x-if="hasDualTariff(area)">
                                <div class="flex flex-col items-end gap-1">
                                    <span class="inline-block px-2.5 py-0.5 rounded-lg bg-gold text-ink font-mono text-xs font-bold tabular-nums border border-forest"
                                          x-text="'Motor: ' + formatRupiah(area.tariff_idr)"></span>
                                    <span class="inline-block px-2.5 py-0.5 rounded-lg bg-forest text-gold font-mono text-xs font-bold tabular-nums border border-forest"
                                          x-text="'Mobil: ' + formatRupiah(area.car_tariff_idr)"></span>
                                </div>
                            </template>
                            <template x-if="!hasDualTariff(area)">
                                <span class="inline-block px-3 py-1 rounded-lg bg-gold text-ink font-mono text-sm font-bold tabular-nums border border-forest"
                                      x-text="formatRupiah(area.tariff_idr)"></span>
                            </template>
                            <p class="text-[11px] text-ink/70 mt-1">per kunjungan</p>
                        </div>
                    </div>

                    {{-- Location Description --}}
                    <p class="text-sm text-ink/85 leading-relaxed" x-text="area.location_desc"></p>

                    {{-- Operational Info Pills --}}
                    <div class="grid grid-cols-3 gap-2.5">
                        <div class="bg-cream border border-sand-border rounded-lg p-2.5">
                            <p class="text-[10px] font-bold text-ink/65 uppercase">Jam Buka</p>
                            <p class="text-xs sm:text-sm font-mono font-bold text-forest tabular-nums mt-0.5"
                               x-text="area.open_time + '–' + area.close_time"></p>
                        </div>
                        <div class="bg-cream border border-sand-border rounded-lg p-2.5">
                            <p class="text-[10px] font-bold text-ink/65 uppercase">Biasa Penuh</p>
                            <p class="text-xs sm:text-sm font-mono font-bold text-terracotta tabular-nums mt-0.5"
                               x-text="area.typical_full_time ? area.typical_full_time + ' WIB' : 'Fleksibel'"></p>
                        </div>
                        <div class="bg-cream border border-sand-border rounded-lg p-2.5">
                            <p class="text-[10px] font-bold text-ink/65 uppercase">Kapasitas</p>
                            <p class="text-xs sm:text-sm font-bold text-forest tabular-nums mt-0.5"
                               x-text="area.capacity_estimate ? '±' + area.capacity_estimate + ' slot' : '-'"></p>
                        </div>
                    </div>

                    {{-- Highlighted Walking Distance to Selected Building --}}
                    <template x-if="selectedBuildingId !== '' && area.distances[selectedBuildingId]">
                        <div class="bg-forest text-cream rounded-xl p-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-gold" aria-hidden="true">directions_walk</span>
                                <div>
                                    <p class="text-xs text-cream/80">
                                        Jarak jalan kaki ke <strong x-text="area.distances[selectedBuildingId].building_code"></strong>
                                    </p>
                                    <p class="font-display text-lg font-bold text-gold tabular-nums"
                                       x-text="area.distances[selectedBuildingId].walking_minutes + ' menit (' + area.distances[selectedBuildingId].distance_meters + ' meter)'"></p>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Relevant Rule Tip --}}
                    <template x-if="bestRuleFor(area)">
                        <div class="bg-sand-high border border-forest/30 rounded-lg px-3.5 py-2.5 flex items-start gap-2.5 text-xs text-ink/90">
                            <span class="material-symbols-outlined text-terracotta text-base shrink-0 mt-0.5" aria-hidden="true">tips_and_updates</span>
                            <p x-text="bestRuleFor(area).recommendation_text"></p>
                        </div>
                    </template>
                </div>

                {{-- Walking Distance Breakdown for All 6 Buildings --}}
                <div class="pt-3 border-t border-sand-border flex flex-col gap-2">
                    <p class="text-[11px] font-bold tracking-wide text-forest uppercase">Estimasi Jalan Kaki ke Gedung:</p>
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-1.5">
                        @foreach ($buildings as $building)
                            <div class="rounded-md px-2 py-1.5 border text-center transition-colors"
                                 :class="selectedBuildingId === '{{ $building->id }}'
                                    ? 'bg-gold text-ink border-forest font-bold'
                                    : 'bg-cream text-ink border-sand-border'">
                                <p class="text-[10px] font-bold tracking-wide">{{ $building->code }}</p>
                                <p class="text-xs font-mono font-bold tabular-nums mt-0.5"
                                   x-text="area.distances['{{ $building->id }}'] ? area.distances['{{ $building->id }}'].walking_minutes + ' mnt' : '-'"></p>
                            </div>
                        @endforeach
                    </div>
                </div>

            </article>
        </template>
    </div>

    {{-- Comparison Matrix Table --}}
    <section class="bg-sand border-2 border-sand-border border-b-4 rounded-xl p-5 md:p-6 flex flex-col gap-4">
        <div class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-md bg-forest text-gold flex items-center justify-center">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">table_chart</span>
            </span>
            <div>
                <h2 class="font-display text-xl font-bold text-forest">Matriks Perbandingan Jarak &amp; Tarif Parkir</h2>
                <p class="text-xs text-ink/75">Waktu jalan kaki (menit) dan jarak (meter) dari masing-masing parkiran ke setiap gedung fakultas.</p>
            </div>
        </div>

        <div class="overflow-x-auto bg-cream border border-sand-border rounded-xl">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="bg-sand-high text-forest border-b-2 border-sand-border text-xs uppercase tracking-wider">
                        <th class="px-4 py-3 font-bold">Area Parkir</th>
                        <th class="px-4 py-3 font-bold">Tarif</th>
                        <th class="px-4 py-3 font-bold">Biasa Penuh</th>
                        @foreach ($buildings as $building)
                            <th class="px-3 py-3 font-bold text-center">{{ $building->code }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand-border">
                    <template x-for="area in filteredAreas" :key="'matrix-' + area.id">
                        <tr class="hover:bg-sand-low transition-colors">
                            <td class="px-4 py-3">
                                <p class="font-bold text-forest" x-text="area.name"></p>
                                <p class="text-[11px] text-ink/70">
                                    <span x-text="area.supports_motor && area.supports_car ? 'Motor & Mobil' : (area.supports_motor ? 'Khusus Motor' : 'Khusus Mobil')"></span>
                                </p>
                            </td>
                            <td class="px-4 py-3 font-mono font-bold text-ink tabular-nums">
                                <template x-if="hasDualTariff(area)">
                                    <div class="flex flex-col gap-0.5 text-xs whitespace-nowrap">
                                        <span x-text="'Motor: ' + formatRupiah(area.tariff_idr)"></span>
                                        <span x-text="'Mobil: ' + formatRupiah(area.car_tariff_idr)"></span>
                                    </div>
                                </template>
                                <template x-if="!hasDualTariff(area)">
                                    <span x-text="formatRupiah(area.tariff_idr)"></span>
                                </template>
                            </td>
                            <td class="px-4 py-3 font-mono font-bold text-terracotta tabular-nums"
                                x-text="area.typical_full_time ? area.typical_full_time + ' WIB' : '-'"></td>
                            @foreach ($buildings as $building)
                                <td class="px-3 py-3 text-center tabular-nums"
                                    :class="selectedBuildingId === '{{ $building->id }}' ? 'bg-gold/25 font-bold text-forest' : ''">
                                    <span class="font-bold text-forest"
                                          x-text="area.distances['{{ $building->id }}'] ? area.distances['{{ $building->id }}'].walking_minutes + ' mnt' : '-'"></span>
                                    <span class="block text-[10px] text-ink/65"
                                          x-text="area.distances['{{ $building->id }}'] ? area.distances['{{ $building->id }}'].distance_meters + ' m' : ''"></span>
                                </td>
                            @endforeach
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        const initialAreas = @json($parkingAreasJson);
        const buildingsList = @json($buildings);

        window.Alpine.data('parkingCatalogApp', () => ({
            areas: initialAreas,
            vehicleFilter: @json($defaultVehicle),
            selectedBuildingId: @json($defaultBuildingId),
            searchQuery: '',

            get selectedBuildingLabel() {
                if (!this.selectedBuildingId) return '';
                const found = buildingsList.find((b) => String(b.id) === String(this.selectedBuildingId));
                return found ? `${found.code} (${found.name})` : '';
            },

            get filteredAreas() {
                const q = this.searchQuery.toLowerCase();

                let list = this.areas.filter((area) => {
                    if (this.vehicleFilter === 'motor' && !area.supports_motor) {
                        return false;
                    }
                    if (this.vehicleFilter === 'mobil' && !area.supports_car) {
                        return false;
                    }
                    if (q !== '') {
                        const haystack = `${area.name} ${area.location_desc}`.toLowerCase();
                        if (!haystack.includes(q)) {
                            return false;
                        }
                    }
                    return true;
                });

                if (this.selectedBuildingId !== '') {
                    const bId = String(this.selectedBuildingId);
                    list = [...list].sort((a, b) => {
                        const distA = a.distances[bId] ? a.distances[bId].walking_minutes : 999;
                        const distB = b.distances[bId] ? b.distances[bId].walking_minutes : 999;
                        if (distA !== distB) return distA - distB;
                        return this.effectiveTariff(a) - this.effectiveTariff(b);
                    });
                } else {
                    list = [...list].sort((a, b) => {
                        const diff = this.effectiveTariff(a) - this.effectiveTariff(b);
                        if (diff !== 0) return diff;
                        return a.name.localeCompare(b.name);
                    });
                }

                return list;
            },

            hasDualTariff(area) {
                return Boolean(
                    area.supports_motor
                    && area.supports_car
                    && area.car_tariff_idr !== null
                    && area.car_tariff_idr !== area.tariff_idr
                );
            },

            effectiveTariff(area) {
                if (this.vehicleFilter === 'mobil' && area.car_tariff_idr !== null) {
                    return area.car_tariff_idr;
                }
                return area.tariff_idr;
            },

            formatRupiah(amount) {
                return 'Rp ' + Number(amount).toLocaleString('id-ID');
            },

            bestRuleFor(area) {
                if (!area.rules || area.rules.length === 0) return null;

                let candidates = area.rules;

                if (this.vehicleFilter === 'motor' || this.vehicleFilter === 'mobil') {
                    const modeMatches = candidates.filter((r) => r.vehicle_mode === this.vehicleFilter);
                    if (modeMatches.length > 0) {
                        candidates = modeMatches;
                    }
                }

                if (this.selectedBuildingId !== '') {
                    const bMatch = candidates.find((r) => String(r.building_id) === String(this.selectedBuildingId));
                    if (bMatch) return bMatch;
                }

                return candidates[0] || null;
            },
        }));
    });
</script>
@endpush
