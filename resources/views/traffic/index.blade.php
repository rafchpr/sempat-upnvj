@extends('layouts.app')

@section('title', 'Grafik Tren Macet — SEMPAT UPNVJ')

@section('content')
<div x-data="trafficTrendApp()" x-cloak class="max-w-6xl w-full mx-auto px-4 md:px-6 py-8 flex flex-col gap-7">

    {{-- Page Heading --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sand border border-sand-border text-forest mb-2">
                <span class="material-symbols-outlined text-terracotta text-base" aria-hidden="true">traffic</span>
                <span class="text-xs font-bold tracking-wider">Pola Kemacetan Harian (06:00–19:00 WIB)</span>
            </span>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-forest">
                Grafik Tren Macet
            </h1>
            <p class="text-sm md:text-base text-ink/80 mt-1">
                Pantau estimasi waktu tempuh per jam menuju Kampus UPNVJ Pondok Labu berdasarkan kawasan asal, kendaraan, dan hari.
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="self-start md:self-auto inline-flex items-center gap-1.5 px-4 py-2.5 rounded-md bg-sand text-forest border-2 border-sand-border hover:border-forest text-xs font-bold transition-colors">
            <span class="material-symbols-outlined text-base" aria-hidden="true">dashboard</span>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    {{-- Interactive Filter Panel --}}
    <section class="bg-sand border-2 border-sand-border border-b-4 rounded-xl p-5 md:p-6 flex flex-col gap-5">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">

            {{-- Kawasan Asal --}}
            <label class="md:col-span-5 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest uppercase">Kawasan Asal</span>
                <select x-model.number="originId"
                        @change="updateChart()"
                        class="w-full px-3.5 py-2.5 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm font-semibold">
                    @foreach ($originAreas as $area)
                        <option value="{{ $area->id }}">
                            {{ $area->name }} ({{ number_format((float) $area->distance_km, 1) }} km)
                        </option>
                    @endforeach
                </select>
            </label>

            {{-- Moda Kendaraan --}}
            <div class="md:col-span-4 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest uppercase">Moda Kendaraan</span>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button"
                            @click="vehicleMode = 'motor'; updateChart()"
                            :class="vehicleMode === 'motor'
                                ? 'bg-forest text-cream border-forest'
                                : 'bg-cream text-ink border-sand-border hover:border-forest'"
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-md border-2 text-xs font-bold transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">two_wheeler</span>
                        <span>Motor</span>
                    </button>
                    <button type="button"
                            @click="vehicleMode = 'mobil'; updateChart()"
                            :class="vehicleMode === 'mobil'
                                ? 'bg-forest text-cream border-forest'
                                : 'bg-cream text-ink border-sand-border hover:border-forest'"
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-md border-2 text-xs font-bold transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">directions_car</span>
                        <span>Mobil</span>
                    </button>
                </div>
            </div>

            {{-- Jenis Grafik --}}
            <div class="md:col-span-3 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest uppercase">Jenis Grafik</span>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button"
                            @click="chartType = 'bar'; updateChart()"
                            :class="chartType === 'bar'
                                ? 'bg-terracotta text-white border-forest'
                                : 'bg-cream text-ink border-sand-border hover:border-forest'"
                            class="inline-flex items-center justify-center gap-1 px-3 py-2.5 rounded-md border-2 text-xs font-bold transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">bar_chart</span>
                        <span>Batang</span>
                    </button>
                    <button type="button"
                            @click="chartType = 'line'; updateChart()"
                            :class="chartType === 'line'
                                ? 'bg-terracotta text-white border-forest'
                                : 'bg-cream text-ink border-sand-border hover:border-forest'"
                            class="inline-flex items-center justify-center gap-1 px-3 py-2.5 rounded-md border-2 text-xs font-bold transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">show_chart</span>
                        <span>Garis</span>
                    </button>
                </div>
            </div>

        </div>

        {{-- Day Selector Pills (Senin - Sabtu) --}}
        <div class="flex flex-col gap-2 pt-3 border-t border-sand-border">
            <span class="text-xs font-bold tracking-wide text-forest uppercase">Pilih Hari Kuliah</span>
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                <template x-for="day in days" :key="day.value">
                    <button type="button"
                            @click="dayOfWeek = day.value; updateChart()"
                            :class="dayOfWeek === day.value
                                ? 'bg-forest text-gold border-forest border-b-4'
                                : 'bg-cream text-forest border-sand-border hover:border-forest'"
                            class="px-3 py-2 rounded-lg border-2 text-xs sm:text-sm font-bold transition-colors cursor-pointer text-center"
                            x-text="day.label">
                    </button>
                </template>
            </div>
        </div>
    </section>

    {{-- 3 Summary Highlight Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-cream border-2 border-sand-border rounded-xl p-4 flex items-center gap-3.5">
            <span class="w-11 h-11 rounded-lg bg-terracotta text-white flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">warning</span>
            </span>
            <div>
                <p class="text-[11px] font-bold tracking-wider text-ink/65 uppercase">Puncak Terpadat</p>
                <p class="font-display text-xl font-bold text-forest tabular-nums" x-text="summary.peakLabel"></p>
                <p class="text-xs text-ink/75 tabular-nums" x-text="summary.peakDetail"></p>
            </div>
        </div>

        <div class="bg-cream border-2 border-sand-border rounded-xl p-4 flex items-center gap-3.5">
            <span class="w-11 h-11 rounded-lg bg-forest text-gold flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
            </span>
            <div>
                <p class="text-[11px] font-bold tracking-wider text-ink/65 uppercase">Jam Paling Lancar</p>
                <p class="font-display text-xl font-bold text-forest tabular-nums" x-text="summary.bestLabel"></p>
                <p class="text-xs text-ink/75 tabular-nums" x-text="summary.bestDetail"></p>
            </div>
        </div>

        <div class="bg-cream border-2 border-sand-border rounded-xl p-4 flex items-center gap-3.5">
            <span class="w-11 h-11 rounded-lg bg-gold text-ink flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" aria-hidden="true">avg_time</span>
            </span>
            <div>
                <p class="text-[11px] font-bold tracking-wider text-ink/65 uppercase">Rata-rata Harian</p>
                <p class="font-display text-xl font-bold text-forest tabular-nums" x-text="summary.avgLabel"></p>
                <p class="text-xs text-ink/75" x-text="summary.contextDetail"></p>
            </div>
        </div>
    </div>

    {{-- Chart Card --}}
    <section class="bg-sand border-2 border-forest border-b-4 rounded-2xl p-5 md:p-6 flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-xl md:text-2xl font-bold text-forest">
                    Estimasi Durasi Perjalanan per Jam
                </h2>
                <p class="text-xs md:text-sm text-ink/75" x-text="chartSubtitle"></p>
            </div>

            {{-- Congestion Legend --}}
            <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-sm bg-forest inline-block"></span>
                    <span>Lancar</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-sm bg-gold inline-block"></span>
                    <span>Padat</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded-sm bg-terracotta inline-block"></span>
                    <span>Macet</span>
                </span>
            </div>
        </div>

        <div class="bg-cream border-2 border-sand-border rounded-xl p-3 md:p-5">
            <div class="relative h-[320px] md:h-[380px] w-full">
                <canvas x-ref="trafficCanvas" aria-label="Grafik prediksi kemacetan per jam"></canvas>
            </div>
        </div>
    </section>

    {{-- Hourly Breakdown Table --}}
    <section class="bg-sand border-2 border-sand-border border-b-4 rounded-xl p-5 md:p-6 flex flex-col gap-4">
        <div class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-md bg-forest text-gold flex items-center justify-center">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">schedule</span>
            </span>
            <div>
                <h2 class="font-display text-xl font-bold text-forest">Rincian Waktu Tempuh Per Jam</h2>
                <p class="text-xs text-ink/75">Gunakan data ini untuk memilih jam berangkat yang menghindari puncak kemacetan.</p>
            </div>
        </div>

        <div class="overflow-x-auto bg-cream border border-sand-border rounded-xl">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-sand-high text-forest border-b-2 border-sand-border text-xs uppercase tracking-wider">
                        <th class="px-4 py-3 font-bold">Jam Berangkat</th>
                        <th class="px-4 py-3 font-bold">Estimasi Tempuh</th>
                        <th class="px-4 py-3 font-bold">Status Jalan</th>
                        <th class="px-4 py-3 font-bold">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand-border">
                    <template x-for="row in filteredRows" :key="row.hour_of_day">
                        <tr class="hover:bg-sand-low transition-colors">
                            <td class="px-4 py-3 font-mono font-bold text-forest tabular-nums"
                                x-text="formatHour(row.hour_of_day)"></td>
                            <td class="px-4 py-3 font-bold text-ink tabular-nums"
                                x-text="row.avg_travel_minutes + ' menit'"></td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold capitalize"
                                      :class="badgeClass(row.congestion_level)"
                                      x-text="row.congestion_level"></span>
                            </td>
                            <td class="px-4 py-3 text-xs text-ink/80"
                                x-text="rowNote(row.congestion_level)"></td>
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
        let chartInstance = null;

        const allPatterns = @json($patterns);
        const originAreas = @json($originAreas);

        window.Alpine.data('trafficTrendApp', () => ({
            originId: {{ (int) $defaultOriginId }},
            vehicleMode: @json($defaultVehicle),
            dayOfWeek: {{ (int) $defaultDay }},
            chartType: 'bar',
            days: [
                { value: 1, label: 'Senin' },
                { value: 2, label: 'Selasa' },
                { value: 3, label: 'Rabu' },
                { value: 4, label: 'Kamis' },
                { value: 5, label: 'Jumat' },
                { value: 6, label: 'Sabtu' },
            ],
            filteredRows: [],
            summary: {
                peakLabel: '-',
                peakDetail: '-',
                bestLabel: '-',
                bestDetail: '-',
                avgLabel: '-',
                contextDetail: '-',
            },
            chartSubtitle: '',

            init() {
                this.$nextTick(() => {
                    this.updateChart();
                });
            },

            formatHour(hour) {
                return String(hour).padStart(2, '0') + ':00 WIB';
            },

            badgeClass(level) {
                if (level === 'macet') return 'bg-terracotta text-white';
                if (level === 'padat') return 'bg-gold text-ink';
                return 'bg-forest text-cream';
            },

            rowNote(level) {
                if (level === 'macet') return 'Jam sibuk — disarankan berangkat lebih awal.';
                if (level === 'padat') return 'Lalu lintas ramai lancar — siapkan margin aman.';
                return 'Kondisi relatif lancar untuk menuju kampus.';
            },

            colorForLevel(level) {
                if (level === 'macet') return '#b85032';
                if (level === 'padat') return '#d4a338';
                return '#133c2b';
            },

            updateChart() {
                this.filteredRows = allPatterns
                    .filter((item) =>
                        Number(item.origin_area_id) === Number(this.originId) &&
                        item.vehicle_mode === this.vehicleMode &&
                        Number(item.day_of_week) === Number(this.dayOfWeek)
                    )
                    .sort((a, b) => a.hour_of_day - b.hour_of_day);

                const selectedArea = originAreas.find((a) => Number(a.id) === Number(this.originId));
                const selectedDay = this.days.find((d) => Number(d.value) === Number(this.dayOfWeek));
                const modeLabel = this.vehicleMode === 'mobil' ? 'Mobil' : 'Motor';

                this.chartSubtitle = `${selectedArea ? selectedArea.name : 'Kawasan'} · ${modeLabel} · Hari ${selectedDay ? selectedDay.label : ''}`;

                if (this.filteredRows.length > 0) {
                    const peak = this.filteredRows.reduce((max, row) =>
                        row.avg_travel_minutes > max.avg_travel_minutes ? row : max, this.filteredRows[0]);
                    const best = this.filteredRows.reduce((min, row) =>
                        row.avg_travel_minutes < min.avg_travel_minutes ? row : min, this.filteredRows[0]);
                    const avg = Math.round(
                        this.filteredRows.reduce((sum, row) => sum + Number(row.avg_travel_minutes), 0) / this.filteredRows.length
                    );

                    this.summary = {
                        peakLabel: this.formatHour(peak.hour_of_day),
                        peakDetail: `${peak.avg_travel_minutes} menit (${peak.congestion_level})`,
                        bestLabel: this.formatHour(best.hour_of_day),
                        bestDetail: `${best.avg_travel_minutes} menit (${best.congestion_level})`,
                        avgLabel: `${avg} menit`,
                        contextDetail: `${selectedArea ? selectedArea.name : ''} · ${modeLabel}`,
                    };
                } else {
                    this.summary = {
                        peakLabel: '-',
                        peakDetail: 'Data tidak tersedia',
                        bestLabel: '-',
                        bestDetail: 'Data tidak tersedia',
                        avgLabel: '-',
                        contextDetail: '-',
                    };
                }

                this.renderCanvas();
            },

            renderCanvas() {
                if (typeof window.Chart === 'undefined' || !this.$refs.trafficCanvas) {
                    return;
                }

                if (chartInstance) {
                    chartInstance.destroy();
                    chartInstance = null;
                }

                const labels = this.filteredRows.map((row) => String(row.hour_of_day).padStart(2, '0') + ':00');
                const values = this.filteredRows.map((row) => row.avg_travel_minutes);
                const pointColors = this.filteredRows.map((row) => this.colorForLevel(row.congestion_level));
                const rowsSnapshot = this.filteredRows;

                const isLine = this.chartType === 'line';

                chartInstance = new window.Chart(this.$refs.trafficCanvas, {
                    type: this.chartType,
                    data: {
                        labels,
                        datasets: [{
                            label: 'Estimasi Waktu Tempuh (menit)',
                            data: values,
                            backgroundColor: isLine ? 'rgba(19, 60, 43, 0.14)' : pointColors,
                            borderColor: isLine ? '#133c2b' : pointColors,
                            borderWidth: isLine ? 3 : 2,
                            borderRadius: isLine ? 0 : 6,
                            fill: isLine,
                            tension: 0.3,
                            pointBackgroundColor: pointColors,
                            pointBorderColor: '#faf8f5',
                            pointBorderWidth: 2,
                            pointRadius: isLine ? 6 : 0,
                            pointHoverRadius: isLine ? 8 : 0,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false,
                            },
                            tooltip: {
                                backgroundColor: '#133c2b',
                                titleColor: '#d4a338',
                                bodyColor: '#faf8f5',
                                padding: 12,
                                cornerRadius: 8,
                                callbacks: {
                                    title: (items) => {
                                        if (!items.length) return '';
                                        return 'Pukul ' + items[0].label + ' WIB';
                                    },
                                    label: (ctx) => {
                                        const row = rowsSnapshot[ctx.dataIndex];
                                        const level = row ? row.congestion_level.toUpperCase() : '';
                                        return ` ${ctx.parsed.y} menit · Status: ${level}`;
                                    },
                                },
                            },
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false,
                                },
                                ticks: {
                                    color: '#1e2923',
                                    font: {
                                        weight: '600',
                                    },
                                },
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: '#d8ccb8',
                                },
                                title: {
                                    display: true,
                                    text: 'Waktu Tempuh (Menit)',
                                    color: '#133c2b',
                                    font: {
                                        weight: '700',
                                    },
                                },
                                ticks: {
                                    color: '#1e2923',
                                },
                            },
                        },
                    },
                });
            },
        }));
    });
</script>
@endpush
