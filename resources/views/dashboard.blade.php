@extends('layouts.app')

@section('title', 'Dashboard Rekomendasi — SEMPAT UPNVJ')

@section('content')
@php
    $status = $recommendation['status'] ?? 'missing_profile';
    $hariMap = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];
    $bulanMap = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    $formatTanggalId = function (string $dateStr) use ($hariMap, $bulanMap): string {
        $c = \Carbon\Carbon::parse($dateStr);
        return ($hariMap[$c->dayOfWeekIso] ?? '') . ', ' . $c->day . ' ' . ($bulanMap[$c->month] ?? '') . ' ' . $c->year;
    };

    $formatTimeShort = function (?string $timeStr): ?string {
        if (! $timeStr) {
            return null;
        }
        return \Carbon\Carbon::parse($timeStr)->format('H:i');
    };

    $activeDateLabel = $formatTanggalId($activeDate);
@endphp

<div class="max-w-6xl w-full mx-auto px-4 md:px-6 py-8 flex flex-col gap-8">

    {{-- Page Header & Date Switcher --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sand border border-sand-border text-forest mb-2">
                <span class="material-symbols-outlined text-terracotta text-base" aria-hidden="true">explore</span>
                <span class="text-xs font-bold tracking-wider">Decision Support Kampus Pondok Labu</span>
            </span>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-forest">
                Dashboard Berangkat
            </h1>
            <p class="text-sm md:text-base text-ink/80 mt-1">
                Halo, <span class="font-bold text-forest">{{ auth()->user()->name }}</span>. Cek jam berangkat ideal dan rekomendasi parkir sebelum menuju kampus.
            </p>
        </div>

        {{-- Filter Tanggal Rekomendasi --}}
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-2.5 bg-sand border-2 border-sand-border rounded-xl p-3">
            <label class="flex flex-col gap-1">
                <span class="text-[11px] font-bold tracking-wide text-forest">Pilih Tanggal Kuliah</span>
                <input type="date"
                       name="date"
                       value="{{ $selectedDate ?? $activeDate }}"
                       class="px-3 py-2 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm font-mono tabular-nums">
            </label>
            <button type="submit"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-forest text-cream border-2 border-forest border-b-4 hover:translate-y-0.5 transition-transform text-xs font-bold cursor-pointer">
                <span class="material-symbols-outlined text-base" aria-hidden="true">search</span>
                <span>Cek Tanggal</span>
            </button>
            @if ($selectedDate)
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-1 px-3 py-2 rounded-md bg-cream text-ink border-2 border-sand-border hover:border-forest text-xs font-bold">
                    <span>Reset</span>
                </a>
            @endif
        </form>
    </div>

    {{-- Quick Upcoming Date Pills --}}
    @if ($upcomingDates->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2 -mt-4">
            <span class="text-xs font-bold text-ink/70 mr-1">Jadwal terdekat:</span>
            @foreach ($upcomingDates as $dateOption)
                @php
                    $isCurrent = $activeDate === $dateOption;
                @endphp
                <a href="{{ route('dashboard', ['date' => $dateOption]) }}"
                   class="px-3 py-1 rounded-full text-xs font-bold border-2 transition {{ $isCurrent ? 'bg-forest text-cream border-forest' : 'bg-sand text-forest border-sand-border hover:border-forest' }}">
                    {{ $formatTanggalId($dateOption) }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- STATE 1: MISSING TRAVEL PROFILE --}}
    @if ($status === 'missing_profile')
        <section class="bg-sand border-2 border-forest border-b-4 rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex items-start gap-4">
                <div class="w-14 h-14 rounded-xl bg-forest text-gold border-2 border-forest flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-3xl" aria-hidden="true">two_wheeler</span>
                </div>
                <div class="flex flex-col gap-1.5">
                    <span class="text-xs font-bold tracking-wider text-terracotta uppercase">Langkah Pertama Diperlukan</span>
                    <h2 class="font-display text-2xl font-bold text-forest">
                        Atur Profil Perjalananmu Terlebih Dahulu
                    </h2>
                    <p class="text-sm md:text-base text-ink/85 max-w-2xl">
                        SEMPAT membutuhkan daerah asal, jenis kendaraan (motor atau mobil), dan margin waktu aman untuk menghitung jam berangkat ideal serta memfilter area parkir yang sesuai.
                    </p>
                </div>
            </div>
            <a href="{{ route('travel-profile.edit') }}"
               class="shrink-0 inline-flex items-center gap-2 px-6 py-3 rounded-md bg-terracotta text-white border-2 border-forest border-b-4 hover:translate-y-0.5 active:translate-y-1 transition-transform text-sm font-bold">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">tune</span>
                <span>Isi Profil Perjalanan</span>
            </a>
        </section>

    {{-- STATE 2: NO UPCOMING OR SELECTED SCHEDULE --}}
    @elseif ($status === 'no_schedule')
        <section class="bg-sand border-2 border-forest border-b-4 rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex items-start gap-4">
                <div class="w-14 h-14 rounded-xl bg-terracotta text-white border-2 border-forest flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-3xl" aria-hidden="true">event_busy</span>
                </div>
                <div class="flex flex-col gap-1.5">
                    <span class="text-xs font-bold tracking-wider text-forest uppercase">
                        {{ $selectedDate ? 'Tidak Ada Kelas pada ' . $activeDateLabel : 'Belum Ada Jadwal Kuliah Mendatang' }}
                    </span>
                    <h2 class="font-display text-2xl font-bold text-forest">
                        Tambahkan Jadwal Kuliah untuk Melihat Rekomendasi
                    </h2>
                    <p class="text-sm md:text-base text-ink/85 max-w-2xl">
                        Profil perjalananmu sudah siap ({{ $profile?->originArea?->name }} · {{ $profile?->vehicle_mode === 'mobil' ? 'Mobil' : 'Motor' }}). Masukkan minimal satu jadwal kuliah agar SEMPAT bisa menghitung jam berangkat dan parkiran terbaik.
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('schedules.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-md bg-terracotta text-white border-2 border-forest border-b-4 hover:translate-y-0.5 active:translate-y-1 transition-transform text-sm font-bold">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">add_task</span>
                    <span>Tambah Jadwal Kuliah</span>
                </a>
                @if ($selectedDate)
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 rounded-md bg-cream text-forest border-2 border-sand-border hover:border-forest text-sm font-bold">
                        <span>Lihat Jadwal Terdekat</span>
                    </a>
                @endif
            </div>
        </section>

    {{-- STATE 3: RECOMMENDATION READY (FITUR 3 & 6) --}}
    @else
        @php
            $firstSchedule = $recommendation['first_schedule'];
            $origin = $recommendation['origin_area'];
            $vehicleMode = $recommendation['vehicle_mode'];
            $vehicleLabel = $vehicleMode === 'mobil' ? 'Mobil' : 'Motor';
            $congestion = $recommendation['congestion_level'] ?? 'padat';
            $congestionMeta = match ($congestion) {
                'lancar' => [
                    'label' => 'Lancar',
                    'bg' => 'bg-forest text-cream border-forest',
                    'icon' => 'check_circle',
                ],
                'macet' => [
                    'label' => 'Macet',
                    'bg' => 'bg-terracotta text-white border-forest',
                    'icon' => 'warning',
                ],
                default => [
                    'label' => 'Padat',
                    'bg' => 'bg-gold text-ink border-forest',
                    'icon' => 'traffic',
                ],
            };
            $parkingAdvice = $recommendation['parking_advice'];
            $parkingArea = $parkingAdvice['parking_area'] ?? null;
            $arriveBefore = $formatTimeShort($parkingAdvice['arrive_before_time'] ?? null);
            $alternatives = $parkingAdvice['alternatives'] ?? [];
        @endphp

        {{-- HERO RECOMMENDATION CARD (FITUR 3 + FITUR 6) --}}
        <section aria-label="Kartu Rekomendasi Jam Berangkat dan Parkir" class="bg-forest text-cream border-2 border-forest border-b-4 rounded-2xl p-5 md:p-7">
            {{-- Top Quest Strip --}}
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-forest-soft">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-gold" aria-hidden="true">route</span>
                    <span class="text-xs font-bold tracking-wider text-gold uppercase">
                        Rekomendasi Berangkat · {{ $formatTanggalId($recommendation['schedule_date']) }}
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-gold text-ink font-mono text-xs font-bold tabular-nums">
                        {{ $firstSchedule->building->code }} · {{ $recommendation['class_start_time'] }} WIB
                    </span>
                    <span class="px-3 py-1 rounded-full bg-forest-soft text-cream border border-cream/20 text-xs font-bold inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm text-gold" aria-hidden="true">
                            {{ $vehicleMode === 'mobil' ? 'directions_car' : 'two_wheeler' }}
                        </span>
                        <span>{{ $vehicleLabel }}</span>
                    </span>
                </div>
            </div>

            {{-- Inner Parchment Card --}}
            <div class="mt-5 bg-sand text-ink border-2 border-sand-border rounded-xl p-5 md:p-6 flex flex-col gap-6">

                {{-- Primary Departure Time + Congestion Status (Fitur 3) --}}
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-forest uppercase">Jam Berangkat Ideal</p>
                        <div class="flex items-baseline gap-2.5 mt-1">
                            <p class="font-display text-4xl sm:text-5xl font-bold text-forest tabular-nums">
                                {{ $recommendation['recommended_departure_time'] }}
                            </p>
                            <span class="font-display text-xl sm:text-2xl font-bold text-forest/80">WIB</span>
                        </div>
                        <p class="text-sm text-ink/80 mt-1.5">
                            Untuk kelas pertama:
                            <span class="font-bold text-forest">{{ $firstSchedule->course_name ?: 'Kuliah Terjadwal' }}</span>
                            di {{ $firstSchedule->building->name }}.
                        </p>
                    </div>

                    <div class="flex flex-col sm:items-end gap-2">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border-2 {{ $congestionMeta['bg'] }} text-sm font-bold self-start sm:self-end">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">{{ $congestionMeta['icon'] }}</span>
                            <span>Lalu Lintas {{ $congestionMeta['label'] }} · {{ $recommendation['estimated_travel_minutes'] }} mnt</span>
                        </div>
                        <p class="text-xs text-ink/70">
                            Target tiba di parkiran pukul <span class="font-mono font-bold text-forest tabular-nums">{{ $recommendation['target_arrival_time'] }} WIB</span>
                        </p>
                    </div>
                </div>

                {{-- 4-Step Time Calculation Breakdown --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-4 border-t border-sand-border">
                    <div class="bg-cream rounded-lg p-3.5 border border-sand-border flex items-start gap-3">
                        <span class="w-9 h-9 rounded-md bg-sand text-forest flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">location_on</span>
                        </span>
                        <div>
                            <p class="text-[11px] font-bold tracking-wide text-ink/65 uppercase">Dari {{ $origin->name }}</p>
                            <p class="text-sm font-bold text-forest tabular-nums mt-0.5">
                                {{ $recommendation['estimated_travel_minutes'] }} menit ({{ $vehicleLabel }})
                            </p>
                            <p class="text-[11px] text-ink/70">Jarak {{ number_format((float) $origin->distance_km, 1) }} km</p>
                        </div>
                    </div>

                    <div class="bg-cream rounded-lg p-3.5 border border-sand-border flex items-start gap-3">
                        <span class="w-9 h-9 rounded-md bg-sand text-forest flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">schedule</span>
                        </span>
                        <div>
                            <p class="text-[11px] font-bold tracking-wide text-ink/65 uppercase">Target Tiba Parkir</p>
                            <p class="text-sm font-bold text-forest font-mono tabular-nums mt-0.5">
                                {{ $recommendation['target_arrival_time'] }} WIB
                            </p>
                            <p class="text-[11px] text-ink/70">Estimasi sampai gerbang</p>
                        </div>
                    </div>

                    <div class="bg-cream rounded-lg p-3.5 border border-sand-border flex items-start gap-3">
                        <span class="w-9 h-9 rounded-md bg-sand text-forest flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">directions_walk</span>
                        </span>
                        <div>
                            <p class="text-[11px] font-bold tracking-wide text-ink/65 uppercase">Jalan Kaki</p>
                            <p class="text-sm font-bold text-forest tabular-nums mt-0.5">
                                {{ $recommendation['walking_minutes'] }} mnt ke {{ $firstSchedule->building->code }}
                            </p>
                            <p class="text-[11px] text-ink/70 tabular-nums">Jarak ±{{ $parkingAdvice['distance_meters'] ?? 0 }} meter</p>
                        </div>
                    </div>

                    <div class="bg-cream rounded-lg p-3.5 border border-sand-border flex items-start gap-3">
                        <span class="w-9 h-9 rounded-md bg-sand text-forest flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">timer</span>
                        </span>
                        <div>
                            <p class="text-[11px] font-bold tracking-wide text-ink/65 uppercase">Margin Aman</p>
                            <p class="text-sm font-bold text-forest tabular-nums mt-0.5">
                                {{ $recommendation['buffer_minutes'] }} menit awal
                            </p>
                            <p class="text-[11px] text-ink/70 tabular-nums">Kelas mulai {{ $recommendation['class_start_time'] }} WIB</p>
                        </div>
                    </div>
                </div>

                {{-- SARAN WAKTU PARKIR CARD (FITUR 6) --}}
                <div class="bg-sand-high border-2 border-forest rounded-xl p-4 md:p-5 flex flex-col gap-4">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                        <div class="flex flex-col sm:flex-row items-start gap-3.5">
                            @if ($parkingArea?->imageUrl())
                                <img src="{{ $parkingArea->imageUrl() }}"
                                     alt="{{ $parkingArea->name }}"
                                     loading="lazy"
                                     class="w-full sm:w-44 h-40 sm:h-32 rounded-lg object-cover border-2 border-forest/25 bg-cream shrink-0">
                            @else
                                <span class="w-11 h-11 rounded-lg bg-forest text-gold flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">local_parking</span>
                                </span>
                            @endif
                            <div class="flex flex-col gap-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-bold tracking-wider text-terracotta uppercase">Saran Parkir Utama</span>
                                    @if ($parkingAdvice['is_likely_full'] ?? false)
                                        <span class="px-2.5 py-0.5 rounded-full bg-terracotta text-white text-[11px] font-bold">
                                            Rawan Penuh
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-forest text-cream text-[11px] font-bold">
                                            Peluang Slot Aman
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2 class="font-display text-xl font-bold text-forest">
                                        {{ $parkingArea ? $parkingArea->name : 'Parkiran Belum Tersedia' }}
                                    </h2>
                                    @if ($parkingArea)
                                        <span class="px-2.5 py-0.5 rounded-full bg-gold text-ink text-xs font-bold font-mono tabular-nums">
                                            Rp {{ number_format($parkingArea->tariffFor($vehicleMode), 0, ',', '.') }}
                                        </span>
                                    @endif
                                    @if ($arriveBefore)
                                        <span class="px-2.5 py-0.5 rounded-full bg-cream border border-forest text-forest text-xs font-bold font-mono tabular-nums">
                                            Datang &lt; {{ $arriveBefore }} WIB
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm text-ink/90 leading-relaxed">
                                    {{ $parkingAdvice['advice_text'] }}
                                </p>

                                @if ($parkingArea)
                                    <p class="text-xs text-ink/75">
                                        {{ $parkingArea->location_desc }} · Buka {{ $formatTimeShort($parkingArea->open_time) }}–{{ $formatTimeShort($parkingArea->close_time) }} WIB
                                    </p>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('parking.index', ['building' => $firstSchedule->building_id, 'vehicle' => $vehicleMode]) }}"
                           class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-cream text-forest border-2 border-forest hover:bg-forest hover:text-cream transition-colors text-xs font-bold self-start">
                            <span>Info Parkir</span>
                            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>

                    {{-- Alternatif Parkir --}}
                    @if (! empty($alternatives))
                        <div class="pt-3 border-t border-sand-border flex flex-col gap-2">
                            <p class="text-xs font-bold text-forest tracking-wide uppercase">Opsi Parkir Alternatif:</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach ($alternatives as $alt)
                                    @php $altArea = $alt['parking_area']; @endphp
                                    <div class="bg-cream border border-sand-border rounded-lg px-3.5 py-2.5 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            @if ($altArea->imageUrl())
                                                <img src="{{ $altArea->imageUrl() }}"
                                                     alt="{{ $altArea->name }}"
                                                     loading="lazy"
                                                     class="w-12 h-12 rounded-md object-cover border border-sand-border shrink-0">
                                            @endif
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-forest truncate">{{ $altArea->name }}</p>
                                                <p class="text-xs text-ink/75 tabular-nums">
                                                    {{ $alt['walking_minutes'] }} mnt jalan ({{ $alt['distance_meters'] }} m) · Rp {{ number_format($altArea->tariffFor($vehicleMode), 0, ',', '.') }}
                                                </p>
                                            </div>
                                        </div>
                                        @if ($alt['is_likely_full'])
                                            <span class="shrink-0 px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[11px] font-bold">Penuh</span>
                                        @else
                                            <span class="shrink-0 px-2 py-0.5 rounded-full bg-sand text-forest border border-sand-border text-[11px] font-bold">Tersedia</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </section>
    @endif

    {{-- BOTTOM SECTION: JADWAL HARI INI + PROFIL & PINTASAN CEPAT --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Left Column: Daftar Kelas di Tanggal Aktif --}}
        <section class="lg:col-span-7 bg-sand border-2 border-sand-border border-b-4 rounded-xl p-5 md:p-6 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-md bg-terracotta text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">calendar_month</span>
                    </span>
                    <div>
                        <h2 class="font-display text-xl font-bold text-forest">Jadwal Kuliah ({{ $activeDateLabel }})</h2>
                        <p class="text-xs text-ink/75">Rekomendasi berangkat dihitung dari jam kelas paling awal.</p>
                    </div>
                </div>
                <a href="{{ route('schedules.index') }}"
                   class="inline-flex items-center gap-1 text-xs font-bold text-terracotta hover:underline">
                    <span>Kelola Jadwal</span>
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if ($daySchedules->isEmpty())
                <div class="bg-cream border border-sand-border rounded-lg p-5 text-center flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-3xl text-forest/50" aria-hidden="true">event_note</span>
                    <p class="text-sm font-semibold text-ink/80">Belum ada kelas tercatat untuk {{ $activeDateLabel }}.</p>
                    <a href="{{ route('schedules.index') }}"
                       class="mt-1 inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-forest text-cream text-xs font-bold">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
                        <span>Tambah Jadwal</span>
                    </a>
                </div>
            @else
                <div class="flex flex-col gap-2.5">
                    @foreach ($daySchedules as $index => $schedule)
                        <div class="bg-cream border-2 {{ $index === 0 ? 'border-forest' : 'border-sand-border' }} rounded-lg p-3.5 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-1.5 rounded-md {{ $index === 0 ? 'bg-forest text-gold' : 'bg-sand text-forest' }} font-mono text-sm font-bold tabular-nums">
                                    {{ $formatTimeShort($schedule->start_time) }}
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-forest">
                                        {{ $schedule->course_name ?: 'Mata Kuliah Terjadwal' }}
                                    </p>
                                    <p class="text-xs text-ink/75">
                                        {{ $schedule->building->code }} — {{ $schedule->building->name }}
                                    </p>
                                </div>
                            </div>
                            @if ($index === 0)
                                <span class="px-2.5 py-0.5 rounded-full bg-gold text-ink text-[11px] font-bold">
                                    Acuan Berangkat
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Right Column: Ringkasan Profil & Pintasan Fitur 4 & 5 --}}
        <aside class="lg:col-span-5 flex flex-col gap-4">
            {{-- Ringkasan Profil Perjalanan --}}
            <div class="bg-sand border-2 border-sand-border border-b-4 rounded-xl p-5 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-md bg-forest text-gold flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">tune</span>
                        </span>
                        <h2 class="font-display text-lg font-bold text-forest">Profil Perjalananmu</h2>
                    </div>
                    <a href="{{ route('travel-profile.edit') }}" class="text-xs font-bold text-terracotta hover:underline">
                        Ubah
                    </a>
                </div>

                @if ($profile && $profile->originArea)
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div class="bg-cream border border-sand-border rounded-lg p-2.5">
                            <p class="text-[11px] font-bold text-ink/65">ASAL</p>
                            <p class="text-xs font-bold text-forest mt-0.5 truncate">{{ $profile->originArea->name }}</p>
                        </div>
                        <div class="bg-cream border border-sand-border rounded-lg p-2.5">
                            <p class="text-[11px] font-bold text-ink/65">MODA</p>
                            <p class="text-xs font-bold text-forest mt-0.5 capitalize">{{ $profile->vehicle_mode }}</p>
                        </div>
                        <div class="bg-cream border border-sand-border rounded-lg p-2.5">
                            <p class="text-[11px] font-bold text-ink/65">MARGIN</p>
                            <p class="text-xs font-bold text-forest mt-0.5 tabular-nums">{{ $profile->buffer_minutes }} mnt</p>
                        </div>
                    </div>
                @else
                    <p class="text-xs text-ink/80">Belum ada profil perjalanan yang tersimpan.</p>
                @endif
            </div>

            {{-- Pintasan ke Grafik Macet & Katalog Parkir --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3">
                <a href="{{ route('traffic.index') }}"
                   class="group bg-cream border-2 border-sand-border hover:border-forest rounded-xl p-4 flex items-center justify-between gap-3 transition-colors">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-lg bg-sand text-forest group-hover:bg-forest group-hover:text-gold transition-colors flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined" aria-hidden="true">bar_chart</span>
                        </span>
                        <div>
                            <p class="font-display text-base font-bold text-forest">Grafik Tren Macet</p>
                            <p class="text-xs text-ink/75">Bandingkan waktu tempuh jam 06.00–19.00</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-forest" aria-hidden="true">arrow_forward</span>
                </a>

                <a href="{{ route('parking.index') }}"
                   class="group bg-cream border-2 border-sand-border hover:border-forest rounded-xl p-4 flex items-center justify-between gap-3 transition-colors">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-lg bg-sand text-forest group-hover:bg-forest group-hover:text-gold transition-colors flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined" aria-hidden="true">local_parking</span>
                        </span>
                        <div>
                            <p class="font-display text-base font-bold text-forest">Katalog Area Parkir</p>
                            <p class="text-xs text-ink/75">Cek tarif, jam penuh, &amp; jarak ke gedung</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-forest" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </aside>

    </div>

</div>
@endsection
