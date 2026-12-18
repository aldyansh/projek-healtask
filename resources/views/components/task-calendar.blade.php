<section class="rounded-2xl border border-line bg-white p-4 shadow-[0_10px_30px_rgba(101,39,43,0.05)] sm:p-5" aria-labelledby="calendar-title">
    <div class="flex items-center justify-between gap-3">
        <div><p class="text-xs font-bold uppercase tracking-wide text-muted">Jadwal</p><h2 id="calendar-title" class="mt-1 text-lg font-bold">Kalender tugas</h2></div>
        <div class="flex items-center gap-2">
            <button type="button" data-calendar-shift="-1" aria-label="Bulan sebelumnya" class="grid size-10 place-items-center rounded-lg border border-line text-ink transition hover:bg-brand-soft"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></button>
            <p data-calendar-month class="min-w-32 text-center text-sm font-bold capitalize" aria-live="polite"></p>
            <button type="button" data-calendar-shift="1" aria-label="Bulan berikutnya" class="grid size-10 place-items-center rounded-lg border border-line text-ink transition hover:bg-brand-soft"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button>
        </div>
    </div>
    <div class="mt-5 grid grid-cols-7 gap-1.5 text-center sm:gap-2">
        @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
            <span class="py-1 text-xs font-semibold text-muted">{{ $weekday }}</span>
        @endforeach
    </div>
    <div data-calendar-grid class="mt-2 grid grid-cols-7 gap-1.5 sm:gap-2" aria-label="Tanggal bulan ini"></div>
    <div class="mt-5 flex flex-wrap gap-x-5 gap-y-2 border-t border-line pt-4 text-xs text-muted" aria-label="Legenda kalender">
        <span class="inline-flex items-center gap-2"><span class="size-3 rounded-full bg-success-soft ring-1 ring-success/25" aria-hidden="true"></span>Hari ini</span>
        <span class="inline-flex items-center gap-2"><span class="size-3 rounded-full bg-brand-soft" aria-hidden="true"></span>Tenggat tugas</span>
        <span class="inline-flex items-center gap-2"><span class="size-3 rounded-full bg-brand" aria-hidden="true"></span>Tenggat terdekat</span>
    </div>
</section>

<div hidden aria-hidden="true">
    @foreach ($tasks as $task)
        <div
            data-calendar-task-row
            data-deadline-date="{{ $task->deadline->format('Y-m-d') }}"
            data-completed="{{ $task->selesai ? 'true' : 'false' }}"
            data-is-activity="{{ $task->rekomendasi_id ? 'true' : 'false' }}"
            data-activity-icon="{{ $task->recommendation?->ikon ?? '' }}"
        >
            <span data-task-title>{{ $task->nama_tugas }}</span>
            <span data-task-time>{{ $task->waktu ? substr($task->waktu, 0, 5) : '' }}</span>
            <span data-task-estimate>{{ $task->estimasi_menit }} menit</span>
        </div>
    @endforeach
</div>

<dialog data-calendar-dialog aria-labelledby="calendar-dialog-title" class="m-auto max-h-[85dvh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl border border-line bg-white p-0 shadow-[0_24px_70px_rgba(51,40,42,0.24)] backdrop:bg-ink/40">
    <div class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4 border-b border-line pb-4">
            <div><p class="text-xs font-bold uppercase tracking-wide text-brand">Agenda harian</p><h2 id="calendar-dialog-title" data-calendar-dialog-title class="mt-1 text-lg font-bold">Tugas pada tanggal</h2></div>
            <button type="button" data-calendar-close aria-label="Tutup agenda" class="grid size-9 shrink-0 place-items-center rounded-lg text-muted transition hover:bg-brand-soft hover:text-brand"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg></button>
        </div>
        <ul data-calendar-task-list class="divide-y divide-line"></ul>
        <p data-calendar-empty class="hidden py-8 text-center text-sm text-muted">Tidak ada tugas pada tanggal ini.</p>
    </div>
</dialog>
