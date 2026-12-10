@extends('layouts.app')

@section('title', 'Tugas')
@section('page-title', 'Tugas Saya')

@section('content')
    @php
        $tasks = [
            ['title' => 'Rapat kelompok proyek', 'description' => 'Bahas pembagian tugas minggu ini.', 'deadline' => 'Terlambat, hari ini pukul 16.00', 'priority' => 'Tinggi', 'completed' => false],
            ['title' => 'Kirim revisi proposal', 'description' => 'Periksa catatan dosen sebelum dikirim.', 'deadline' => 'Hari ini, pukul 21.00', 'priority' => 'Tinggi', 'completed' => false],
            ['title' => 'Mata Kuliah Basis Data', 'description' => 'Persiapan kuis ERD dan normalisasi.', 'deadline' => 'Besok, pukul 10.00', 'priority' => 'Tinggi', 'completed' => false],
            ['title' => 'Laporan Desain UI', 'description' => 'Susun hasil wireframe dan usability test.', 'deadline' => 'Senin, pukul 12.00', 'priority' => 'Sedang', 'completed' => false],
            ['title' => 'Merapikan catatan kuliah', 'description' => 'Rapikan ringkasan minggu ini.', 'deadline' => 'Selesai kemarin', 'priority' => 'Rendah', 'completed' => true],
            ['title' => 'Baca jurnal HCI', 'description' => 'Ringkas dua jurnal untuk diskusi.', 'deadline' => 'Selesai hari ini, pukul 09.00', 'priority' => 'Sedang', 'completed' => true],
            ['title' => 'Latihan SQL Join', 'description' => 'Kerjakan soal latihan bab lima.', 'deadline' => 'Selesai hari ini, pukul 11.00', 'priority' => 'Sedang', 'completed' => true],
            ['title' => 'Membaca materi HCI', 'description' => 'Selesaikan bacaan sebelum kelas.', 'deadline' => 'Selesai kemarin', 'priority' => 'Rendah', 'completed' => true],
        ];
    @endphp

    <div class="mx-auto grid max-w-4xl gap-5">
        <section class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm text-muted">Jumat, 11 Desember 2026</p><h2 class="mt-1 text-2xl font-bold">Rencanakan harimu</h2></div><a href="#tambah-tugas" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-brand px-4 text-sm font-bold text-white shadow-sm transition hover:bg-brand-dark"><span aria-hidden="true" class="text-lg leading-none">+</span>Tugas baru</a></section>

        <details id="tambah-tugas" class="rounded-2xl border border-line bg-white p-4 shadow-[0_10px_30px_rgba(101,39,43,0.05)] sm:p-5">
            <summary class="cursor-pointer list-none font-bold text-brand">Tambah tugas sementara</summary>
            <form data-task-form class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="grid gap-1.5 text-sm font-semibold sm:col-span-2">Nama tugas<input name="title" required maxlength="150" class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand" placeholder="Contoh: Baca materi kuliah"></label>
                <label class="grid gap-1.5 text-sm font-semibold sm:col-span-2">Catatan<input name="description" maxlength="255" class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand" placeholder="Catatan singkat (opsional)"></label>
                <label class="grid gap-1.5 text-sm font-semibold">Tenggat<input name="deadline" type="date" class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand"></label>
                <label class="grid gap-1.5 text-sm font-semibold">Prioritas<select name="priority" class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand"><option>Sedang</option><option>Tinggi</option><option>Rendah</option></select></label>
                <div class="flex flex-wrap items-center gap-3 sm:col-span-2"><button class="min-h-11 rounded-xl bg-brand px-5 text-sm font-bold text-white transition hover:bg-brand-dark" type="submit">Tambah ke daftar</button><p data-task-status class="text-sm text-muted" aria-live="polite">Tugas demo hanya tersimpan selama halaman ini terbuka.</p></div>
            </form>
        </details>

        <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-[0_10px_30px_rgba(101,39,43,0.06)]" aria-label="Daftar tugas">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-4 sm:p-5">
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter tugas">
                    <button type="button" data-task-filter="all" aria-pressed="true" class="rounded-full border border-line bg-brand px-4 py-2 text-sm font-semibold text-white">Semua <span data-count="all">8</span></button>
                    <button type="button" data-task-filter="open" aria-pressed="false" class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-ink transition hover:bg-brand-soft">Belum selesai <span data-count="open">4</span></button>
                    <button type="button" data-task-filter="completed" aria-pressed="false" class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-ink transition hover:bg-brand-soft">Selesai <span data-count="completed">4</span></button>
                </div>
                <label class="sr-only" for="task-search">Cari tugas</label><input id="task-search" type="search" placeholder="Cari tugas" class="min-h-10 w-full rounded-xl border border-line px-3 text-sm sm:w-48">
            </div>
            <ul data-task-list class="divide-y divide-line px-4 sm:px-5">
                @foreach ($tasks as $task)
                    <li data-task data-completed="{{ $task['completed'] ? 'true' : 'false' }}" @class(['flex items-start gap-3 py-4', 'opacity-55' => $task['completed']])>
                        <label class="mt-1 flex shrink-0 items-center"><input data-task-complete type="checkbox" @checked($task['completed']) aria-label="Tandai {{ $task['title'] }} {{ $task['completed'] ? 'belum ' : '' }}selesai" class="size-5 accent-brand"></label>
                        <div class="min-w-0 flex-1"><p data-task-title @class(['font-bold', 'line-through' => $task['completed']])>{{ $task['title'] }}</p><p class="mt-0.5 text-sm text-muted">{{ $task['description'] }}</p><p class="mt-1 text-sm {{ str_starts_with($task['deadline'], 'Terlambat') ? 'font-semibold text-brand' : 'text-muted' }}">{{ $task['deadline'] }}</p></div>
                        <div class="flex shrink-0 flex-col items-end gap-2"><span @class(['rounded-full px-3 py-1 text-xs font-semibold', 'bg-[#f5d6d5] text-brand-dark' => $task['priority'] === 'Tinggi', 'bg-warning-soft text-warning' => $task['priority'] === 'Sedang', 'bg-success-soft text-success' => $task['priority'] === 'Rendah'])>{{ $task['priority'] }}</span><button type="button" data-task-delete aria-label="Hapus {{ $task['title'] }}" class="grid size-9 place-items-center rounded-lg text-muted transition hover:bg-brand-soft hover:text-brand"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg></button></div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
