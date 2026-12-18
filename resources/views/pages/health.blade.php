@extends('layouts.app')

@section('title', 'Kesehatan')
@section('page-title', 'Kesehatan')

@section('content')
    @php
        $waterPercent = min(100, round(($waterGlasses / max(1, $waterTarget)) * 100, 1));
        $activityPercent = min(100, round(($activityMinutes / max(1, $activityTarget)) * 100, 1));
        $standEnabled = (bool) old('pengingat_berdiri_aktif', $user->pengingat_berdiri_aktif ?? true);
        $standInterval = (int) old('interval_berdiri_menit', $user->interval_berdiri_menit ?? 60);
        $waterEnabled = (bool) old('pengingat_air_aktif', $user->pengingat_air_aktif ?? true);
        $waterInterval = (int) old('interval_air_menit', $user->interval_air_menit ?? 45);
        $intervalOptions = [15, 30, 45, 60, 90, 120];
    @endphp

    <div
        class="mx-auto grid max-w-4xl gap-5"
        data-health-tracker
        data-water-current="{{ $waterGlasses }}"
        data-water-target="{{ $waterTarget }}"
        data-water-endpoint="{{ route('kesehatan.air') }}"
        data-activity-current="{{ $activityMinutes }}"
        data-activity-target="{{ $activityTarget }}"
        data-activity-endpoint="{{ route('kesehatan.aktivitas') }}"
    >
        <section class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-sm text-muted">{{ now()->format('d/m/Y') }}</p>
                <h2 class="mt-1 text-2xl font-bold">Rawat dirimu hari ini</h2>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('aktivitas.index') }}" class="text-sm font-semibold text-brand hover:text-brand-dark">Rekomendasi aktivitas</a>
                <a href="{{ route('profil.show') }}" class="text-sm font-semibold text-muted hover:text-brand-dark">Atur target</a>
            </div>
        </section>

        @if (session('status'))
            <p class="rounded-xl bg-success-soft p-3 text-sm text-success" role="status">{{ session('status') }}</p>
        @endif

        <section id="pengaturan-pengingat" class="rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-6" aria-labelledby="reminder-settings-title">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-brand">Notifikasi Pengingat</p>
                    <h2 id="reminder-settings-title" class="mt-1 text-lg font-bold">Pengingat berdiri &amp; minum air</h2>
                    <p class="mt-1 text-sm text-muted">Atur jeda pengingat otomatis agar kamu tidak duduk terlalu lama dan tetap terhidrasi.</p>
                </div>
                <button type="button" data-browser-notif-btn class="min-h-10 rounded-xl border border-brand px-3 text-xs font-bold text-brand transition hover:bg-brand-soft">Aktifkan notifikasi browser</button>
            </div>

            <form method="POST" action="{{ route('kesehatan.pengingat') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PATCH')

                <div class="grid gap-3 rounded-2xl border border-line bg-shell p-4">
                    <div class="flex items-center justify-between gap-3">
                        <label for="pengingat_berdiri_aktif" class="flex items-center gap-2.5 text-sm font-bold text-ink">
                            <input type="hidden" name="pengingat_berdiri_aktif" value="0">
                            <input id="pengingat_berdiri_aktif" name="pengingat_berdiri_aktif" type="checkbox" value="1" @checked($standEnabled) class="size-4 accent-brand">
                            <span>Pengingat berdiri</span>
                        </label>
                        <button type="button" data-reminder-test="stand" class="rounded-lg bg-brand-soft px-2.5 py-1 text-xs font-bold text-brand-dark transition hover:bg-brand hover:text-white">Tes notifikasi</button>
                    </div>
                    <div class="grid gap-1.5">
                        <label for="interval_berdiri_menit" class="text-xs font-semibold text-muted">Ingatkan setiap (menit)</label>
                        <select id="interval_berdiri_menit" name="interval_berdiri_menit" class="min-h-10 rounded-xl border border-line bg-white px-3 text-sm outline-none transition focus:border-brand">
                            @foreach ($intervalOptions as $minutes)
                                <option value="{{ $minutes }}" @selected($standInterval === $minutes)>Setiap {{ $minutes }} menit</option>
                            @endforeach
                            @if (! in_array($standInterval, $intervalOptions, true))
                                <option value="{{ $standInterval }}" selected>Setiap {{ $standInterval }} menit</option>
                            @endif
                        </select>
                        @error('interval_berdiri_menit')
                            <p class="text-xs text-brand" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <p data-reminder-countdown="stand" class="text-xs text-muted">Menunggu jadwal...</p>
                </div>

                <div class="grid gap-3 rounded-2xl border border-line bg-shell p-4">
                    <div class="flex items-center justify-between gap-3">
                        <label for="pengingat_air_aktif" class="flex items-center gap-2.5 text-sm font-bold text-ink">
                            <input type="hidden" name="pengingat_air_aktif" value="0">
                            <input id="pengingat_air_aktif" name="pengingat_air_aktif" type="checkbox" value="1" @checked($waterEnabled) class="size-4 accent-brand">
                            <span>Pengingat minum air</span>
                        </label>
                        <button type="button" data-reminder-test="water" class="rounded-lg bg-brand-soft px-2.5 py-1 text-xs font-bold text-brand-dark transition hover:bg-brand hover:text-white">Tes notifikasi</button>
                    </div>
                    <div class="grid gap-1.5">
                        <label for="interval_air_menit" class="text-xs font-semibold text-muted">Ingatkan setiap (menit)</label>
                        <select id="interval_air_menit" name="interval_air_menit" class="min-h-10 rounded-xl border border-line bg-white px-3 text-sm outline-none transition focus:border-brand">
                            @foreach ($intervalOptions as $minutes)
                                <option value="{{ $minutes }}" @selected($waterInterval === $minutes)>Setiap {{ $minutes }} menit</option>
                            @endforeach
                            @if (! in_array($waterInterval, $intervalOptions, true))
                                <option value="{{ $waterInterval }}" selected>Setiap {{ $waterInterval }} menit</option>
                            @endif
                        </select>
                        @error('interval_air_menit')
                            <p class="text-xs text-brand" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <p data-reminder-countdown="water" class="text-xs text-muted">Menunggu jadwal...</p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 sm:col-span-2">
                    <p class="text-xs text-muted">Notifikasi muncul di aplikasi dan juga lewat notifikasi browser jika diizinkan.</p>
                    <button type="submit" class="min-h-11 rounded-xl bg-brand px-5 text-sm font-bold text-white transition hover:bg-brand-dark">Simpan pengaturan pengingat</button>
                </div>
            </form>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-6" aria-labelledby="water-title">
            <div class="flex items-center justify-between gap-4">
                <h2 id="water-title" class="flex items-center gap-2 font-bold">
                    <svg viewBox="0 0 24 24" class="size-5 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3.5S5.5 11 5.5 15.5a6.5 6.5 0 0 0 13 0C18.5 11 12 3.5 12 3.5Z"/></svg>
                    Minum air
                </h2>
                <p class="font-bold text-brand"><span data-water-count>{{ $waterGlasses }}</span> / {{ $waterTarget }} gelas</p>
            </div>
            <div data-water-drops class="mt-5 flex flex-wrap gap-2" aria-label="{{ $waterGlasses }} dari {{ $waterTarget }} gelas tercatat">
                @foreach (range(1, $waterTarget) as $glass)
                    <svg data-water-drop="{{ $glass }}" viewBox="0 0 24 24" class="size-6 {{ $glass <= $waterGlasses ? 'text-brand' : 'text-line' }}" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3.5S5.5 11 5.5 15.5a6.5 6.5 0 0 0 13 0C18.5 11 12 3.5 12 3.5Z"/></svg>
                @endforeach
            </div>
            <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-brand-soft" role="meter" aria-label="Target air minum" aria-valuemin="0" aria-valuemax="{{ $waterTarget }}" aria-valuenow="{{ $waterGlasses }}">
                <div data-water-progress class="h-full rounded-full bg-brand transition-all duration-300" style="width: {{ $waterPercent }}%"></div>
            </div>
            <div class="mt-5 grid grid-cols-[48px_minmax(0,1fr)] gap-3">
                <button type="button" data-water-change="-1" class="grid size-12 place-items-center rounded-full border border-brand text-xl text-brand transition hover:bg-brand-soft" aria-label="Kurangi satu gelas">&minus;</button>
                <button type="button" data-water-change="1" class="flex min-h-12 items-center justify-center gap-2 rounded-full bg-brand px-4 font-bold text-white transition hover:bg-brand-dark"><span aria-hidden="true" class="text-xl leading-none">+</span>Tambah 1 gelas</button>
            </div>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-6" aria-labelledby="activity-title">
            <div class="flex items-center justify-between gap-4">
                <h2 id="activity-title" class="flex items-center gap-2 font-bold">
                    <svg viewBox="0 0 24 24" class="size-5 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 12h4l2-6 4 12 2-6h6"/></svg>
                    Aktivitas
                </h2>
                <p class="font-bold text-brand"><span data-activity-count>{{ $activityMinutes }}</span> / {{ $activityTarget }} menit</p>
            </div>
            <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-brand-soft" role="meter" aria-label="Target aktivitas" aria-valuemin="0" aria-valuemax="{{ $activityTarget }}" aria-valuenow="{{ $activityMinutes }}">
                <div data-activity-progress class="h-full rounded-full bg-brand transition-all duration-300" style="width: {{ $activityPercent }}%"></div>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ([5, 10, 15] as $minutes)
                    <button type="button" data-activity-add="{{ $minutes }}" class="min-h-10 rounded-full border border-brand px-4 text-sm font-semibold text-brand transition hover:bg-brand hover:text-white">+{{ $minutes }} menit</button>
                @endforeach
            </div>
            <form data-activity-form class="mt-3 flex flex-wrap gap-2">
                <label for="other-minutes" class="sr-only">Menit aktivitas lainnya</label>
                <input id="other-minutes" name="minutes" type="number" min="1" max="180" class="min-h-11 min-w-0 flex-1 rounded-xl border border-line px-3 outline-none transition focus:border-brand" placeholder="Menit lainnya">
                <button type="submit" class="min-h-11 rounded-xl bg-brand px-5 text-sm font-bold text-white transition hover:bg-brand-dark">Catat</button>
            </form>
            <p class="mt-2 text-xs text-muted" aria-live="polite">Ingin menjadwalkan latihan ke kalender? <a href="{{ route('aktivitas.index') }}" class="font-semibold text-brand hover:underline">Pilih dari rekomendasi aktivitas fisik</a>.</p>
        </section>

        <section class="rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-6" aria-labelledby="weekly-title">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Ringkasan</p>
                    <h2 id="weekly-title" class="mt-1 font-bold">7 hari terakhir</h2>
                </div>
                <span class="rounded-full bg-brand-soft px-3 py-1 text-xs font-semibold text-brand-dark">Air dan aktivitas</span>
            </div>
            <div class="mt-6 grid grid-cols-7 gap-3">
                @foreach ($weeklyDays as $day)
                    <div class="flex min-w-0 flex-col items-center gap-2">
                        <span class="text-xs font-semibold text-muted">{{ $day['water'] }}</span>
                        <div class="flex h-24 w-full items-end justify-center gap-1">
                            <span class="w-2/5 rounded-t-md bg-[#edc3c4]" style="height: {{ max(12, min(96, $day['water'] * 10)) }}px" title="{{ $day['water'] }} gelas air"></span>
                            <span class="w-2/5 rounded-t-md {{ $day['is_today'] ? 'bg-brand' : 'bg-[#d9878b]' }}" style="height: {{ max(12, min(96, $day['activity'] * 2)) }}px" title="{{ $day['activity'] }} menit aktivitas"></span>
                        </div>
                        <span class="text-[10px] text-muted">{{ $day['day'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-5 flex flex-wrap gap-4 text-xs text-muted">
                <span class="flex items-center gap-2"><span class="size-2.5 rounded-sm bg-[#edc3c4]"></span>Gelas air</span>
                <span class="flex items-center gap-2"><span class="size-2.5 rounded-sm bg-brand"></span>Menit aktivitas</span>
            </div>
        </section>

        <section class="rounded-2xl border border-line bg-brand-soft p-5">
            <h2 class="font-bold text-brand-dark">Istirahatkan mata &amp; postur</h2>
            <p class="mt-1 text-sm leading-6 text-ink">Setiap jam, berdiri dari kursi selama 1–2 menit, regangkan bahu, dan alihkan pandangan dari layar ke objek yang jauh.</p>
        </section>
    </div>
@endsection
