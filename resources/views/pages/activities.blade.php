@extends('layouts.app')

@section('title', 'Aktivitas Fisik')
@section('page-title', 'Rekomendasi Aktivitas Fisik')

@section('content')
    <div class="mx-auto grid max-w-5xl gap-6">
        <section class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm text-muted">{{ now()->format('d/m/Y') }}</p>
                <h2 class="mt-1 text-2xl font-bold">Pilih aktivitas fisik ke kalender</h2>
                <p class="mt-1 text-sm text-muted">Centang satu atau beberapa aktivitas untuk dijadwalkan sekaligus, atau pilih langsung per kartu.</p>
            </div>
            <a href="#kalender-aktivitas" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-brand bg-white px-4 text-sm font-bold text-brand transition hover:bg-brand-soft">
                Lihat kalender
                <span aria-hidden="true">&darr;</span>
            </a>
        </section>

        @if (session('status'))
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-success-soft p-3.5 text-sm text-success" role="status">
                <span>{{ session('status') }}</span>
                <a href="{{ route('tugas.index') }}" class="font-bold underline">Buka halaman tugas &rarr;</a>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-[#f5d6d5] p-3.5 text-sm text-brand-dark" role="alert">
                <p class="font-bold">Gagal menjadwalkan aktivitas:</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line bg-white p-4 shadow-[0_10px_30px_rgba(101,39,43,0.05)]" aria-label="Filter rekomendasi aktivitas">
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter durasi aktivitas">
                <button type="button" data-activity-filter="all" aria-pressed="true" class="rounded-full border border-line bg-brand px-4 py-2 text-sm font-semibold text-white">Semua</button>
                <button type="button" data-activity-filter="short" aria-pressed="false" class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-ink transition hover:bg-brand-soft">Singkat (&le; 10 mnt)</button>
                <button type="button" data-activity-filter="medium" aria-pressed="false" class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-ink transition hover:bg-brand-soft">Sedang (15&ndash;20 mnt)</button>
                <button type="button" data-activity-filter="long" aria-pressed="false" class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-ink transition hover:bg-brand-soft">Panjang (&ge; 25 mnt)</button>
            </div>
            <div class="w-full sm:w-56">
                <label class="sr-only" for="activity-search">Cari aktivitas fisik</label>
                <input id="activity-search" type="search" placeholder="Cari aktivitas fisik..." class="min-h-10 w-full rounded-xl border border-line px-3 text-sm outline-none transition focus:border-brand">
            </div>
        </section>

        <form method="POST" action="{{ route('aktivitas.kalender') }}" data-batch-activity-form class="grid gap-5">
            @csrf

            <div data-batch-schedule-panel class="rounded-2xl border border-line bg-white p-4 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-5">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-brand">Jadwalkan Pilihan</p>
                        <p class="mt-1 text-sm font-semibold text-ink"><span data-selected-activity-count>0</span> aktivitas dipilih untuk kalender</p>
                    </div>
                    <div class="grid flex-1 gap-3 sm:grid-cols-3 lg:max-w-xl">
                        <label class="grid gap-1 text-xs font-semibold text-muted">
                            Tanggal
                            <input type="date" name="deadline" value="{{ old('deadline', now()->format('Y-m-d')) }}" required class="min-h-10 rounded-xl border border-line bg-shell px-3 text-sm font-normal text-ink outline-none transition focus:border-brand">
                        </label>
                        <label class="grid gap-1 text-xs font-semibold text-muted">
                            Waktu (opsional)
                            <input type="time" name="waktu" value="{{ old('waktu') }}" class="min-h-10 rounded-xl border border-line bg-shell px-3 text-sm font-normal text-ink outline-none transition focus:border-brand">
                        </label>
                        <div class="flex items-end">
                            <button type="submit" data-batch-submit-btn disabled class="min-h-10 w-full rounded-xl bg-brand px-4 text-sm font-bold text-white transition hover:bg-brand-dark disabled:cursor-not-allowed disabled:opacity-45">
                                Tambah ke kalender
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div data-activity-grid class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($recommendations as $recommendation)
                    @php
                        $scheduledCount = $scheduledRecommendationCounts->get($recommendation->id, 0);
                    @endphp
                    <article
                        data-activity-card
                        data-duration="{{ $recommendation->durasi_menit }}"
                        data-title="{{ mb_strtolower($recommendation->judul.' '.$recommendation->deskripsi) }}"
                        class="flex flex-col justify-between rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.05)] transition hover:border-brand/40"
                    >
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-brand-soft text-xl" aria-hidden="true">{{ $recommendation->ikon }}</span>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded-full bg-brand-soft px-2.5 py-1 text-xs font-bold text-brand-dark">{{ $recommendation->durasi_menit }} menit</span>
                                        @if ($scheduledCount > 0)
                                            <span class="rounded-full bg-success-soft px-2.5 py-1 text-xs font-semibold text-success">Terjadwal ({{ $scheduledCount }})</span>
                                        @endif
                                    </div>
                                </div>
                                <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg p-1 text-xs font-semibold text-muted hover:text-brand">
                                    <input
                                        type="checkbox"
                                        name="rekomendasi_ids[]"
                                        value="{{ $recommendation->id }}"
                                        data-activity-checkbox
                                        aria-label="Pilih {{ $recommendation->judul }}"
                                        class="size-4 accent-brand"
                                    >
                                    <span>Pilih</span>
                                </label>
                            </div>

                            <h3 class="mt-4 text-base font-bold text-ink">{{ $recommendation->judul }}</h3>
                            <p class="mt-1.5 text-sm leading-6 text-muted">{{ $recommendation->deskripsi }}</p>
                        </div>

                        <div class="mt-5 border-t border-line pt-4">
                            <button
                                type="button"
                                data-schedule-single
                                data-recommendation-id="{{ $recommendation->id }}"
                                data-recommendation-title="{{ $recommendation->judul }}"
                                data-recommendation-duration="{{ max(5, $recommendation->durasi_menit) }}"
                                data-recommendation-description="{{ $recommendation->deskripsi }}"
                                class="flex min-h-10 w-full items-center justify-center gap-2 rounded-xl border border-brand bg-white px-4 text-sm font-bold text-brand transition hover:bg-brand hover:text-white"
                            >
                                <span aria-hidden="true">+</span>
                                <span>Tambah ke kalender</span>
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-line bg-white p-8 text-center sm:col-span-2 lg:col-span-3">
                        <p class="font-bold">Belum ada rekomendasi aktivitas fisik</p>
                        <p class="mt-1 text-sm text-muted">Jalankan seeder rekomendasi untuk mengisi daftar aktivitas fisik.</p>
                    </div>
                @endforelse
            </div>

            <p data-activity-empty-filter class="hidden rounded-2xl border border-line bg-white p-6 text-center text-sm text-muted">
                Tidak ada aktivitas fisik yang sesuai dengan pencarian atau filter durasi ini.
            </p>
        </form>

        <section id="kalender-aktivitas" class="grid gap-3">
            @include('components.task-calendar')
        </section>
    </div>

    <dialog data-activity-dialog aria-labelledby="activity-dialog-title" class="m-auto max-h-[85dvh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl border border-line bg-white p-0 shadow-[0_24px_70px_rgba(51,40,42,0.24)] backdrop:bg-ink/40">
        <form method="POST" action="{{ route('aktivitas.kalender') }}" class="grid gap-4 p-5 sm:p-6">
            @csrf
            <input type="hidden" name="rekomendasi_ids[]" data-dialog-recommendation-id value="">

            <div class="flex items-start justify-between gap-4 border-b border-line pb-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-brand">Jadwalkan ke Kalender</p>
                    <h2 id="activity-dialog-title" data-dialog-recommendation-title class="mt-1 text-lg font-bold">Aktivitas Fisik</h2>
                </div>
                <button type="button" data-activity-dialog-close aria-label="Tutup form jadwal" class="grid size-9 shrink-0 place-items-center rounded-lg text-muted transition hover:bg-brand-soft hover:text-brand">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="grid gap-1.5 text-sm font-semibold">
                    Tanggal
                    <input type="date" name="deadline" value="{{ now()->format('Y-m-d') }}" required class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand">
                </label>
                <label class="grid gap-1.5 text-sm font-semibold">
                    Waktu mulai (opsional)
                    <input type="time" name="waktu" class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand">
                </label>
                <label class="grid gap-1.5 text-sm font-semibold">
                    Durasi (menit)
                    <input type="number" name="estimasi_menit" data-dialog-recommendation-duration min="5" max="600" value="15" required class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand">
                </label>
                <label class="grid gap-1.5 text-sm font-semibold">
                    Prioritas
                    <select name="prioritas" class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand">
                        <option value="Sedang" selected>Sedang</option>
                        <option value="Tinggi">Tinggi</option>
                        <option value="Rendah">Rendah</option>
                    </select>
                </label>
            </div>

            <label class="grid gap-1.5 text-sm font-semibold">
                Catatan (opsional)
                <textarea name="deskripsi" data-dialog-recommendation-description rows="3" maxlength="5000" class="rounded-xl border border-line bg-shell px-3 py-2 font-normal outline-none transition focus:border-brand"></textarea>
            </label>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <button type="button" data-activity-dialog-close class="min-h-11 rounded-xl px-4 text-sm font-semibold text-muted transition hover:bg-brand-soft">Batal</button>
                <button type="submit" class="min-h-11 rounded-xl bg-brand px-5 text-sm font-bold text-white transition hover:bg-brand-dark">Tambahkan ke kalender</button>
            </div>
        </form>
    </dialog>
@endsection
