@extends('layouts.app')

@section('title', 'Tugas')
@section('page-title', 'Tugas Saya')

@section('content')
    <div class="mx-auto grid max-w-4xl gap-5">
        <section class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm text-muted">{{ now()->format('d/m/Y') }}</p>
                <h2 class="mt-1 text-2xl font-bold">Rencanakan harimu</h2>
            </div>
            <a href="#tambah-tugas" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-brand px-4 text-sm font-bold text-white shadow-sm transition hover:bg-brand-dark">
                <span aria-hidden="true" class="text-lg leading-none">+</span>Tugas baru
            </a>
        </section>

        @if (session('status'))
            <p class="rounded-xl bg-success-soft p-3 text-sm text-success" role="status">{{ session('status') }}</p>
        @endif

        @include('components.task-calendar')

        <details id="tambah-tugas" class="rounded-2xl border border-line bg-white p-4 shadow-[0_10px_30px_rgba(101,39,43,0.05)] sm:p-5" @if ($editingTask) open @endif>
            <summary class="cursor-pointer list-none font-bold text-brand">
                {{ $editingTask ? 'Edit tugas' : 'Tambah tugas' }}
            </summary>
            <form method="POST" action="{{ $editingTask ? route('tugas.update', $editingTask) : route('tugas.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                @csrf
                @if ($editingTask)
                    @method('PUT')
                @endif

                <div class="grid gap-1.5 sm:col-span-2">
                    <label for="nama_tugas" class="text-sm font-semibold">Nama tugas</label>
                    <input id="nama_tugas" name="nama_tugas" value="{{ old('nama_tugas', $editingTask?->nama_tugas) }}" required maxlength="150" class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand">
                    @error('nama_tugas')
                        <p class="text-sm text-brand" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-1.5 sm:col-span-2">
                    <label for="deskripsi" class="text-sm font-semibold">Catatan</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="5000" class="rounded-xl border border-line bg-shell px-3 py-2 font-normal outline-none transition focus:border-brand">{{ old('deskripsi', $editingTask?->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-sm text-brand" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-1.5">
                    <label for="deadline" class="text-sm font-semibold">Tanggal</label>
                    <input id="deadline" name="deadline" type="date" value="{{ old('deadline', $editingTask?->deadline?->format('Y-m-d')) }}" required class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand">
                    @error('deadline')
                        <p class="text-sm text-brand" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-1.5">
                    <label for="waktu" class="text-sm font-semibold">Waktu mulai (opsional)</label>
                    <input id="waktu" name="waktu" type="time" value="{{ old('waktu', $editingTask?->waktu ? substr($editingTask->waktu, 0, 5) : '') }}" class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand">
                    @error('waktu')
                        <p class="text-sm text-brand" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-1.5">
                    <label for="estimasi_menit" class="text-sm font-semibold">Estimasi waktu (menit)</label>
                    <input id="estimasi_menit" name="estimasi_menit" type="number" min="5" max="600" value="{{ old('estimasi_menit', $editingTask?->estimasi_menit ?? 30) }}" required class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand">
                    @error('estimasi_menit')
                        <p class="text-sm text-brand" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-1.5">
                    <label for="prioritas" class="text-sm font-semibold">Prioritas</label>
                    <select id="prioritas" name="prioritas" class="min-h-11 rounded-xl border border-line bg-shell px-3 font-normal outline-none transition focus:border-brand">
                        @foreach (['Sedang', 'Tinggi', 'Rendah'] as $priority)
                            <option value="{{ $priority }}" @selected(old('prioritas', $editingTask?->prioritas ?? 'Sedang') === $priority)>{{ $priority }}</option>
                        @endforeach
                    </select>
                    @error('prioritas')
                        <p class="text-sm text-brand" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
                    <button type="submit" class="min-h-11 rounded-xl bg-brand px-5 text-sm font-bold text-white transition hover:bg-brand-dark">
                        {{ $editingTask ? 'Simpan perubahan' : 'Tambah tugas' }}
                    </button>
                    @if ($editingTask)
                        <a href="{{ route('tugas.index') }}" class="min-h-11 rounded-xl px-4 py-3 text-sm font-semibold text-muted transition hover:bg-brand-soft">Batal</a>
                    @endif
                </div>
            </form>
        </details>

        <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-[0_10px_30px_rgba(101,39,43,0.06)]" aria-label="Daftar tugas">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-4 sm:p-5">
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter tugas">
                    <button type="button" data-task-filter="all" aria-pressed="true" class="rounded-full border border-line bg-brand px-4 py-2 text-sm font-semibold text-white">
                        Semua <span data-count="all">{{ $tasks->count() }}</span>
                    </button>
                    <button type="button" data-task-filter="open" aria-pressed="false" class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-ink transition hover:bg-brand-soft">
                        Belum selesai <span data-count="open">{{ $tasks->where('selesai', false)->count() }}</span>
                    </button>
                    <button type="button" data-task-filter="completed" aria-pressed="false" class="rounded-full border border-line px-4 py-2 text-sm font-semibold text-ink transition hover:bg-brand-soft">
                        Selesai <span data-count="completed">{{ $tasks->where('selesai', true)->count() }}</span>
                    </button>
                </div>
                <label class="sr-only" for="task-search">Cari tugas</label>
                <input id="task-search" type="search" placeholder="Cari tugas" class="min-h-10 w-full rounded-xl border border-line px-3 text-sm sm:w-48">
            </div>

            <ul data-task-list class="divide-y divide-line px-4 sm:px-5">
                @forelse ($tasks as $task)
                    <li data-task data-task-id="{{ $task->id }}" data-deadline-date="{{ $task->deadline->format('Y-m-d') }}" data-completed="{{ $task->selesai ? 'true' : 'false' }}" @class(['flex items-start gap-3 py-4', 'opacity-55' => $task->selesai])>
                        <form method="POST" action="{{ route('tugas.status', $task) }}" class="mt-1 shrink-0">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="selesai" value="{{ $task->selesai ? '0' : '1' }}">
                            <button type="submit" aria-label="{{ $task->selesai ? 'Tandai '.$task->nama_tugas.' belum selesai' : 'Tandai '.$task->nama_tugas.' selesai' }}" class="grid size-7 place-items-center rounded-lg border border-line text-brand transition hover:bg-brand-soft">
                                @if ($task->selesai)
                                    <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                                @endif
                            </button>
                        </form>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p data-task-title @class(['font-bold', 'line-through' => $task->selesai])>{{ $task->nama_tugas }}</p>
                                @if ($task->rekomendasi_id)
                                    <span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-[11px] font-semibold text-brand-dark">
                                        {{ $task->recommendation?->ikon ?? '🏃' }} Aktivitas fisik
                                    </span>
                                @endif
                            </div>
                            @if ($task->deskripsi)
                                <p class="mt-0.5 text-sm text-muted">{{ $task->deskripsi }}</p>
                            @endif
                            <p class="mt-1 text-sm text-muted">
                                {{ $task->deadline->format('d/m/Y') }}
                                @if ($task->waktu)
                                    · {{ substr($task->waktu, 0, 5) }}
                                @endif
                                · {{ $task->estimasi_menit }} menit
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-col items-end gap-2">
                            <span @class(['rounded-full px-3 py-1 text-xs font-semibold', 'bg-[#f5d6d5] text-brand-dark' => $task->prioritas === 'Tinggi', 'bg-warning-soft text-warning' => $task->prioritas === 'Sedang', 'bg-success-soft text-success' => $task->prioritas === 'Rendah'])>{{ $task->prioritas }}</span>
                            <div class="flex gap-1">
                                <a href="{{ route('tugas.index', ['edit' => $task->id]) }}#tambah-tugas" class="grid min-h-9 place-items-center rounded-lg px-2 text-xs font-semibold text-brand transition hover:bg-brand-soft">Edit</a>
                                <form method="POST" action="{{ route('tugas.destroy', $task) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="grid min-h-9 place-items-center rounded-lg px-2 text-xs font-semibold text-muted transition hover:bg-brand-soft hover:text-brand">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="py-10 text-center">
                        <p class="font-semibold">Belum ada tugas</p>
                        <p class="mt-1 text-sm text-muted">Tambahkan tugas agar jadwalmu muncul di kalender.</p>
                    </li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
