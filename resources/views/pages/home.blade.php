@extends('layouts.app')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@section('content')
    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.35fr)_minmax(280px,0.85fr)]">
        <div class="grid content-start gap-6">
            <section class="flex min-h-36 items-center justify-between gap-5" aria-labelledby="greeting-title">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-brand">{{ now()->format('d/m/Y') }}</p>
                    <h2 id="greeting-title" class="mt-2 text-2xl font-bold sm:text-3xl">Halo, {{ auth()->user()->nama }}!</h2>
                    <p class="mt-1 text-sm text-muted">Semoga harimu berjalan lancar.</p>
                </div>
                <div class="relative grid size-24 shrink-0 place-items-center rounded-full bg-[#f7d8d8] sm:size-28" aria-label="Avatar {{ auth()->user()->nama }}">
                    <span class="grid size-17 place-items-center rounded-full bg-brand text-2xl font-bold text-white shadow-sm sm:size-20">{{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}</span>
                    <span class="absolute bottom-1 right-1 size-4 rounded-full border-2 border-shell bg-success" aria-hidden="true"></span>
                </div>
            </section>

            <section class="rounded-2xl border border-line bg-white p-4 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-5" aria-labelledby="summary-title">
                <div class="mb-4 flex items-center justify-between gap-3"><h2 id="summary-title" class="font-bold">Ringkasan hari ini</h2><a href="{{ route('kesehatan.index') }}" class="text-sm font-semibold text-brand hover:text-brand-dark">Lihat kesehatan <span aria-hidden="true">&rarr;</span></a></div>
                <div class="grid grid-cols-3 gap-2 sm:gap-3">
                    <div class="rounded-xl bg-brand-soft px-2 py-4 text-center"><svg viewBox="0 0 24 24" class="mx-auto size-6 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg><p class="mt-2 font-bold">{{ $completedTaskCount }} / {{ $totalTaskCount }}</p><p class="text-xs text-muted">Tugas hari ini</p></div>
                    <div class="rounded-xl bg-brand-soft px-2 py-4 text-center"><svg viewBox="0 0 24 24" class="mx-auto size-6 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3.5S5.5 11 5.5 15.5a6.5 6.5 0 0 0 13 0C18.5 11 12 3.5 12 3.5Z"/></svg><p class="mt-2 font-bold"><span data-home-water-count>{{ $waterGlasses }}</span> / {{ $waterTarget }}</p><p class="text-xs text-muted">Gelas air</p></div>
                    <div class="rounded-xl bg-brand-soft px-2 py-4 text-center"><svg viewBox="0 0 24 24" class="mx-auto size-6 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 12h4l2-6 4 12 2-6h6"/></svg><p class="mt-2 font-bold">{{ $activityMinutes }} / {{ $activityTarget }}</p><p class="text-xs text-muted">Menit aktif</p></div>
                </div>
            </section>

            @include('components.task-calendar')

            <section class="rounded-2xl border border-line bg-white p-4 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-5" aria-labelledby="upcoming-title">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h2 id="upcoming-title" class="flex items-center gap-2 font-bold"><svg viewBox="0 0 24 24" class="size-5 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>Tugas mendatang</h2>
                    <a href="{{ route('tugas.index') }}" class="text-sm font-semibold text-brand hover:text-brand-dark">Lihat semua <span aria-hidden="true">&rarr;</span></a>
                </div>
                <ul class="divide-y divide-line">
                    @forelse ($upcomingTasks as $task)
                        <li data-task data-task-id="{{ $task->id }}" data-deadline-date="{{ $task->deadline->format('Y-m-d') }}" data-completed="false" class="flex items-center gap-3 py-3">
                            <form method="POST" action="{{ route('tugas.status', $task) }}" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="selesai" value="1">
                                <button type="submit" aria-label="Tandai {{ $task->nama_tugas }} selesai" class="grid size-7 place-items-center rounded-lg border border-line text-brand transition hover:bg-brand-soft"></button>
                            </form>
                            <div class="min-w-0 flex-1">
                                <p data-task-title class="truncate text-sm font-semibold">{{ $task->nama_tugas }}</p>
                                <p class="text-xs text-muted">
                                    {{ $task->deadline->format('d/m/Y') }}
                                    @if ($task->waktu)
                                        · pukul {{ substr($task->waktu, 0, 5) }}
                                    @endif
                                    · {{ $task->estimasi_menit }} menit
                                </p>
                            </div>
                            <span @class(['rounded-full px-3 py-1 text-xs font-semibold', 'bg-[#f5d6d5] text-brand-dark' => $task->prioritas === 'Tinggi', 'bg-warning-soft text-warning' => $task->prioritas === 'Sedang', 'bg-success-soft text-success' => $task->prioritas === 'Rendah'])>{{ $task->prioritas }}</span>
                        </li>
                    @empty
                        <li class="py-5 text-center text-sm text-muted">Belum ada tugas mendatang.</li>
                    @endforelse
                </ul>
                <a href="{{ route('tugas.index') }}#tambah-tugas" class="mt-2 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-dashed border-[#dcbabb] text-sm font-semibold text-brand transition hover:bg-brand-soft"><span aria-hidden="true" class="text-lg leading-none">+</span>Tambah tugas</a>
            </section>
        </div>

        <aside class="grid content-start gap-6">
            <section class="rounded-2xl bg-brand p-5 text-white shadow-[0_14px_32px_rgba(128,36,42,0.18)]" aria-labelledby="health-prompt-title">
                <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-semibold uppercase tracking-wide text-white/75">Jaga ritmemu</p><h2 id="health-prompt-title" class="mt-2 text-xl font-bold">Sudah istirahat sejenak?</h2></div><span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-white/15"><svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 12h4l2-6 4 12 2-6h6"/></svg></span></div>
                <p class="mt-2 text-sm leading-6 text-white/80">Catat air minum dan aktivitas ringan hari ini.</p>
                <a href="{{ route('kesehatan.index') }}" class="mt-4 inline-flex min-h-11 items-center rounded-xl bg-white px-4 text-sm font-bold text-brand transition hover:bg-brand-soft">Buka kesehatan</a>
            </section>
            <section class="rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.06)]" aria-labelledby="week-title">
                <div class="flex items-start justify-between gap-3"><div><p class="text-xs font-semibold uppercase tracking-wide text-muted">Konsistensi</p><h2 id="week-title" class="mt-1 font-bold">Minggu ini</h2></div><span class="rounded-full bg-success-soft px-3 py-1 text-xs font-bold text-success">7 hari aktif</span></div>
                <div class="mt-6 grid grid-cols-7 items-end gap-2" role="img" aria-label="Aktivitas tujuh hari terakhir: 15, 30, 25, 10, 35, 20, dan 20 menit">
                    @foreach ([15, 30, 25, 10, 35, 20, 20] as $minutes)
                        <div class="flex flex-col items-center gap-2"><span class="w-full rounded-t-md bg-[#eebfc1] {{ $loop->last ? 'bg-brand' : '' }}" style="height: {{ max(14, $minutes * 2) }}px"></span><span class="text-[10px] text-muted">{{ ['S', 'S', 'R', 'K', 'J', 'S', 'M'][$loop->index] }}</span></div>
                    @endforeach
                </div>
                <p class="mt-4 text-sm text-muted">Aktivitas ringan tetap berarti.</p><a href="{{ route('kesehatan.index') }}" class="mt-3 inline-flex text-sm font-bold text-brand hover:text-brand-dark">Buka ringkasan <span class="ml-1" aria-hidden="true">&rarr;</span></a>
            </section>
            <section class="flex items-center justify-between gap-4 rounded-2xl border border-line bg-white p-5"><div><p class="font-bold">Target harian</p><p class="mt-1 text-sm text-muted">Air <span data-home-water-count>{{ $waterGlasses }}</span> dari {{ $waterTarget }} gelas</p></div><a href="{{ route('kesehatan.index') }}#pengaturan-pengingat" class="rounded-xl bg-brand-soft px-3 py-2 text-sm font-semibold text-brand-dark">Pengingat</a></section>
        </aside>
    </div>
@endsection
