@extends('layouts.app')

@section('title', 'Kesehatan')
@section('page-title', 'Kesehatan')

@section('content')
    <div class="mx-auto grid max-w-4xl gap-5">
        <section class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm text-muted">Jumat, 11 Desember 2026</p><h2 class="mt-1 text-2xl font-bold">Rawat dirimu hari ini</h2></div><a href="{{ route('profil.show') }}" class="text-sm font-semibold text-brand hover:text-brand-dark">Atur target</a></section>

        <section class="rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-6" aria-labelledby="water-title">
            <div class="flex items-center justify-between gap-4"><h2 id="water-title" class="flex items-center gap-2 font-bold"><svg viewBox="0 0 24 24" class="size-5 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3.5S5.5 11 5.5 15.5a6.5 6.5 0 0 0 13 0C18.5 11 12 3.5 12 3.5Z"/></svg>Minum air</h2><p class="font-bold text-brand"><span data-water-count>5</span> / 8 gelas</p></div>
            <div data-water-drops class="mt-5 flex gap-2" aria-label="5 dari 8 gelas tercatat">@foreach (range(1, 8) as $glass)<svg data-water-drop="{{ $glass }}" viewBox="0 0 24 24" class="size-6 {{ $glass <= 5 ? 'text-brand' : 'text-line' }}" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3.5S5.5 11 5.5 15.5a6.5 6.5 0 0 0 13 0C18.5 11 12 3.5 12 3.5Z"/></svg>@endforeach</div>
            <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-brand-soft" role="meter" aria-label="Target air minum" aria-valuemin="0" aria-valuemax="8" aria-valuenow="5"><div data-water-progress class="h-full rounded-full bg-brand transition-all duration-300" style="width: 62.5%"></div></div>
            <div class="mt-5 grid grid-cols-[48px_minmax(0,1fr)] gap-3"><button type="button" data-water-change="-1" class="grid size-12 place-items-center rounded-full border border-brand text-xl text-brand transition hover:bg-brand-soft" aria-label="Kurangi satu gelas">&minus;</button><button type="button" data-water-change="1" class="flex min-h-12 items-center justify-center gap-2 rounded-full bg-brand px-4 font-bold text-white transition hover:bg-brand-dark"><span aria-hidden="true" class="text-xl leading-none">+</span>Tambah 1 gelas</button></div>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-6" aria-labelledby="activity-title">
            <div class="flex items-center justify-between gap-4"><h2 id="activity-title" class="flex items-center gap-2 font-bold"><svg viewBox="0 0 24 24" class="size-5 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 12h4l2-6 4 12 2-6h6"/></svg>Aktivitas</h2><p class="font-bold text-brand"><span data-activity-count>20</span> / 30 menit</p></div>
            <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-brand-soft" role="meter" aria-label="Target aktivitas" aria-valuemin="0" aria-valuemax="30" aria-valuenow="20"><div data-activity-progress class="h-full rounded-full bg-brand transition-all duration-300" style="width: 66.7%"></div></div>
            <div class="mt-4 flex flex-wrap gap-2">@foreach ([5, 10, 15] as $minutes)<button type="button" data-activity-add="{{ $minutes }}" class="min-h-10 rounded-full border border-brand px-4 text-sm font-semibold text-brand transition hover:bg-brand hover:text-white">+{{ $minutes }} menit</button>@endforeach</div>
            <form data-activity-form class="mt-3 flex flex-wrap gap-2"><label for="other-minutes" class="sr-only">Menit aktivitas lainnya</label><input id="other-minutes" name="minutes" type="number" min="1" max="30" class="min-h-11 min-w-0 flex-1 rounded-xl border border-line px-3 outline-none transition focus:border-brand" placeholder="Menit lainnya"><button type="submit" class="min-h-11 rounded-xl bg-brand px-5 text-sm font-bold text-white transition hover:bg-brand-dark">Catat</button></form>
            <p class="mt-2 text-xs text-muted" aria-live="polite">Catatan aktivitas ini hanya tersimpan sementara di halaman.</p>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-6" aria-labelledby="weekly-title">
            <div class="flex flex-wrap items-center justify-between gap-2"><div><p class="text-xs font-semibold uppercase tracking-wide text-muted">Ringkasan</p><h2 id="weekly-title" class="mt-1 font-bold">7 hari terakhir</h2></div><span class="rounded-full bg-brand-soft px-3 py-1 text-xs font-semibold text-brand-dark">Air dan aktivitas</span></div>
            <div class="mt-6 grid grid-cols-7 gap-3">
                @foreach ([['day' => 'Sab', 'water' => 5, 'activity' => 15], ['day' => 'Min', 'water' => 7, 'activity' => 30], ['day' => 'Sen', 'water' => 8, 'activity' => 25], ['day' => 'Sel', 'water' => 4, 'activity' => 10], ['day' => 'Rab', 'water' => 8, 'activity' => 35], ['day' => 'Kam', 'water' => 6, 'activity' => 20], ['day' => 'Jum', 'water' => 5, 'activity' => 20]] as $day)
                    <div class="flex min-w-0 flex-col items-center gap-2"><span class="text-xs font-semibold text-muted">{{ $day['water'] }}</span><div class="flex h-24 w-full items-end justify-center gap-1"><span class="w-2/5 rounded-t-md bg-[#edc3c4]" style="height: {{ max(12, $day['water'] * 10) }}px" title="{{ $day['water'] }} gelas air"></span><span class="w-2/5 rounded-t-md {{ $loop->last ? 'bg-brand' : 'bg-[#d9878b]' }}" style="height: {{ max(12, $day['activity'] * 2) }}px" title="{{ $day['activity'] }} menit aktivitas"></span></div><span class="text-[10px] text-muted">{{ $day['day'] }}</span></div>
                @endforeach
            </div>
            <div class="mt-5 flex flex-wrap gap-4 text-xs text-muted"><span class="flex items-center gap-2"><span class="size-2.5 rounded-sm bg-[#edc3c4]"></span>Gelas air</span><span class="flex items-center gap-2"><span class="size-2.5 rounded-sm bg-brand"></span>Menit aktivitas</span></div>
        </section>
        <section class="rounded-2xl border border-line bg-brand-soft p-5"><h2 class="font-bold text-brand-dark">Istirahatkan mata</h2><p class="mt-1 text-sm leading-6 text-ink">Alihkan pandangan dari layar sejenak dan fokus pada objek yang jauh.</p></section>
    </div>
@endsection
