@extends('layouts.app')

@section('title', 'Jadwal Kuliah — SEMPAT UPNVJ')

@section('content')
<div x-data="{
        editModalOpen: false,
        deleteConfirmId: null,
        deleteConfirmTitle: '',
        editItem: { id: null, schedule_date: '', start_time: '', building_id: '', course_name: '' },
        openEdit(item) {
            this.editItem = { ...item };
            this.editModalOpen = true;
        },
        openDelete(id, title) {
            this.deleteConfirmId = id;
            this.deleteConfirmTitle = title || 'Jadwal Kuliah';
        }
    }"
    class="max-w-6xl w-full mx-auto px-4 md:px-6 py-8 flex flex-col gap-8">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-forest">
                Jadwal Kuliah
            </h1>
            <p class="text-sm md:text-base text-ink/80 mt-1">
                Kelola jadwal kelas di Kampus Pondok Labu untuk menghitung waktu berangkat paling tepat.
            </p>
        </div>
    </div>

    {{-- Top Section: Add Schedule Parchment Form Card --}}
    <section class="bg-sand border-2 border-sand-border border-b-4 rounded-xl p-6">
        @if ($errors->any())
            <div class="mb-5 p-4 rounded-lg bg-red-700/10 border-2 border-red-700/40 text-red-800 text-sm">
                <p class="font-bold mb-1">Gagal menyimpan jadwal. Periksa kembali isian berikut:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="flex items-center gap-2.5 mb-5">
            <span class="w-8 h-8 rounded-md bg-forest text-gold flex items-center justify-center">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add_task</span>
            </span>
            <h2 class="font-display text-xl font-bold text-forest">Tambah Jadwal Baru</h2>
        </div>

        <form action="{{ route('schedules.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
            @csrf

            {{-- Tanggal Kuliah --}}
            <label class="lg:col-span-3 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest">Tanggal Kuliah</span>
                <input type="date"
                       name="schedule_date"
                       value="{{ old('schedule_date', now()->format('Y-m-d')) }}"
                       required
                       class="w-full px-3.5 py-2.5 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm tabular-nums">
                @error('schedule_date')
                    <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                @enderror
            </label>

            {{-- Jam Mulai --}}
            <label class="lg:col-span-2 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest">Jam Mulai</span>
                <input type="time"
                       name="start_time"
                       value="{{ old('start_time', '08:00') }}"
                       required
                       class="w-full px-3.5 py-2.5 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm tabular-nums">
                @error('start_time')
                    <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                @enderror
            </label>

            {{-- Gedung Tujuan --}}
            <label class="lg:col-span-3 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest">Gedung Tujuan</span>
                <select name="building_id"
                        required
                        class="w-full px-3.5 py-2.5 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm">
                    <option value="" disabled {{ old('building_id') ? '' : 'selected' }}>Pilih Gedung...</option>
                    @foreach ($buildings as $building)
                        <option value="{{ $building->id }}" {{ (string) old('building_id') === (string) $building->id ? 'selected' : '' }}>
                            {{ $building->code }} — {{ $building->name }}
                        </option>
                    @endforeach
                </select>
                @error('building_id')
                    <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                @enderror
            </label>

            {{-- Mata Kuliah (Opsional) --}}
            <label class="lg:col-span-2 flex flex-col gap-1.5">
                <span class="text-xs font-bold tracking-wide text-forest">Mata Kuliah (Opsional)</span>
                <input type="text"
                       name="course_name"
                       value="{{ old('course_name') }}"
                       placeholder="Contoh: Basis Data"
                       class="w-full px-3.5 py-2.5 rounded-md bg-cream text-ink border-2 border-sand-border focus:border-forest focus:outline-none text-sm placeholder:text-ink/45">
                @error('course_name')
                    <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                @enderror
            </label>

            {{-- Submit Button --}}
            <div class="sm:col-span-2 lg:col-span-2">
                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md bg-terracotta text-white border-2 border-forest border-b-4 hover:translate-y-0.5 active:translate-y-1 transition-transform cursor-pointer">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">save</span>
                    <span class="text-sm font-bold tracking-wide">Simpan</span>
                </button>
            </div>
        </form>
    </section>

    {{-- Bottom Section: Schedule List atau Empty State --}}
    @if ($schedules->isNotEmpty())
        <section class="flex flex-col gap-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-xl font-bold text-forest">Daftar Jadwal Terdekat</h2>
                <span class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sand border border-sand-border text-forest text-xs font-bold tabular-nums">
                    {{ $schedules->count() }} Jadwal
                </span>
            </div>

            <div class="grid grid-cols-1 gap-3.5">
                @foreach ($schedules as $schedule)
                    @php
                        $formattedTime = \Illuminate\Support\Str::substr($schedule->start_time, 0, 5);
                        $formattedDate = \Carbon\Carbon::parse($schedule->schedule_date)->locale('id')->translatedFormat('l, d F Y');
                    @endphp
                    <article class="bg-[#F5F2EB] border-2 border-sand-border rounded-xl p-4 md:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start sm:items-center gap-4">
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-gold text-ink border-2 border-forest font-mono text-sm font-bold tabular-nums shrink-0">
                                {{ $formattedTime }}
                            </span>
                            <div class="flex flex-col gap-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-display text-lg font-bold text-forest">
                                        {{ $schedule->course_name ?: 'Jadwal Kuliah' }}
                                    </h3>
                                    @if ($schedule->building)
                                        <span class="px-2.5 py-0.5 rounded-sm bg-forest text-cream text-[11px] font-bold tracking-wider">
                                            {{ $schedule->building->code }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-ink/75">
                                    {{ $formattedDate }}
                                    @if ($schedule->building)
                                        · {{ $schedule->building->name }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-3 md:pt-0 border-t md:border-t-0 border-sand-border">
                            <button type="button"
                                    @click="openEdit({
                                        id: {{ $schedule->id }},
                                        schedule_date: '{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('Y-m-d') }}',
                                        start_time: '{{ $formattedTime }}',
                                        building_id: '{{ $schedule->building_id }}',
                                        course_name: @js($schedule->course_name ?? '')
                                    })"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-sand text-forest border-2 border-sand-border hover:border-forest transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-base" aria-hidden="true">edit</span>
                                <span class="text-xs font-bold tracking-wide">Edit</span>
                            </button>

                            <button type="button"
                                    @click="openDelete({{ $schedule->id }}, @js($schedule->course_name ?: 'Jadwal Kuliah'))"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-red-700/10 text-red-700 border-2 border-red-700/30 hover:bg-red-700 hover:text-white transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-base" aria-hidden="true">delete</span>
                                <span class="text-xs font-bold tracking-wide">Hapus</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @else
        {{-- Quest-Card Empty State --}}
        <section class="bg-sand border-2 border-dashed border-forest rounded-xl p-8 md:p-12 text-center flex flex-col items-center gap-4">
            <span class="w-14 h-14 rounded-xl bg-forest text-gold border-2 border-forest flex items-center justify-center">
                <span class="material-symbols-outlined text-3xl" aria-hidden="true">assignment_add</span>
            </span>
            <div class="max-w-md flex flex-col gap-1.5">
                <h2 class="font-display text-2xl font-bold text-forest">
                    Papan Jadwal Masih Kosong
                </h2>
                <p class="text-sm md:text-base text-ink/80">
                    Tambahkan jadwal kuliah pertamamu pada formulir di atas agar SEMPAT bisa menghitung jam berangkat dan rekomendasi parkir terbaik.
                </p>
            </div>
        </section>
    @endif

    {{-- Alpine.js Edit Schedule Modal --}}
    <div x-show="editModalOpen"
         x-cloak
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/60"
         role="dialog"
         aria-modal="true"
         aria-labelledby="edit-modal-title">
        <div @click.outside="editModalOpen = false"
             class="bg-cream text-ink border-2 border-forest border-b-4 rounded-xl p-6 max-w-lg w-full flex flex-col gap-5">
            <header class="flex items-start justify-between gap-4 pb-3 border-b border-sand-border">
                <div>
                    <h2 id="edit-modal-title" class="font-display text-xl font-bold text-forest">Edit Jadwal Kuliah</h2>
                    <p class="text-sm text-ink/75">Perbarui tanggal, jam mulai, atau gedung tujuan.</p>
                </div>
                <button type="button"
                        @click="editModalOpen = false"
                        aria-label="Tutup dialog"
                        class="w-9 h-9 rounded-md bg-sand border border-sand-border flex items-center justify-center text-forest cursor-pointer">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">close</span>
                </button>
            </header>

            <form :action="'/schedules/' + editItem.id" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="text-xs font-bold tracking-wide text-forest">Tanggal</span>
                        <input type="date"
                               name="schedule_date"
                               x-model="editItem.schedule_date"
                               required
                               class="w-full px-3.5 py-2.5 rounded-md bg-cream border-2 border-sand-border focus:border-forest focus:outline-none text-sm tabular-nums">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="text-xs font-bold tracking-wide text-forest">Jam Mulai</span>
                        <input type="time"
                               name="start_time"
                               x-model="editItem.start_time"
                               required
                               class="w-full px-3.5 py-2.5 rounded-md bg-cream border-2 border-sand-border focus:border-forest focus:outline-none text-sm tabular-nums">
                    </label>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-bold tracking-wide text-forest">Gedung Tujuan</span>
                    <select name="building_id"
                            x-model="editItem.building_id"
                            required
                            class="w-full px-3.5 py-2.5 rounded-md bg-cream border-2 border-sand-border focus:border-forest focus:outline-none text-sm">
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}">
                                {{ $building->code }} — {{ $building->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="text-xs font-bold tracking-wide text-forest">Mata Kuliah (Opsional)</span>
                    <input type="text"
                           name="course_name"
                           x-model="editItem.course_name"
                           placeholder="Contoh: Basis Data"
                           class="w-full px-3.5 py-2.5 rounded-md bg-cream border-2 border-sand-border focus:border-forest focus:outline-none text-sm">
                </label>

                <footer class="flex items-center justify-end gap-3 pt-4 border-t border-sand-border">
                    <button type="button"
                            @click="editModalOpen = false"
                            class="px-5 py-2.5 rounded-md bg-sand text-ink border-2 border-forest text-sm font-bold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-md bg-terracotta text-white border-2 border-forest border-b-4 text-sm font-bold hover:translate-y-0.5 transition-transform cursor-pointer">
                        Simpan Perubahan
                    </button>
                </footer>
            </form>
        </div>
    </div>

    {{-- Alpine.js Delete Confirmation Modal --}}
    <div x-show="deleteConfirmId !== null"
         x-cloak
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/60"
         role="alertdialog"
         aria-modal="true"
         aria-labelledby="delete-modal-title">
        <div @click.outside="deleteConfirmId = null"
             class="bg-cream text-ink border-2 border-forest border-b-4 rounded-xl p-6 max-w-md w-full flex flex-col gap-4">
            <h2 id="delete-modal-title" class="font-display text-xl font-bold text-forest">
                Hapus "<span x-text="deleteConfirmTitle"></span>"?
            </h2>
            <p class="text-sm md:text-base text-ink/85">
                Jadwal yang dihapus tidak lagi dihitung pada rekomendasi jam berangkat harianmu.
            </p>
            <footer class="flex items-center justify-end gap-3 pt-3 border-t border-sand-border">
                <button type="button"
                        @click="deleteConfirmId = null"
                        class="px-4 py-2 rounded-md bg-sand border-2 border-sand-border text-sm font-bold cursor-pointer">
                    Batal
                </button>
                <form :action="'/schedules/' + deleteConfirmId" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 rounded-md bg-red-700 text-white border-2 border-forest text-sm font-bold cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            </footer>
        </div>
    </div>

</div>
@endsection