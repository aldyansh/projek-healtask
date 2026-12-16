@extends('layouts.app')

@section('title', 'Profil')
@section('page-title', 'Profil')

@section('content')
    <div class="mx-auto grid max-w-3xl gap-5">
        <section class="flex items-center gap-4 py-1"><span class="grid size-16 shrink-0 place-items-center rounded-full bg-[#f3d4d5] text-2xl font-bold text-brand">{{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}</span><div class="min-w-0"><h2 class="text-xl font-bold">{{ auth()->user()->nama }}</h2><p class="truncate text-sm text-muted">{{ auth()->user()->email }}</p></div></section>
        <section class="grid grid-cols-3 gap-2 rounded-2xl border border-line bg-white p-3 shadow-[0_10px_30px_rgba(101,39,43,0.05)] sm:gap-3 sm:p-4" aria-label="Ringkasan aktivitas profil"><div class="rounded-xl bg-brand-soft px-2 py-4 text-center"><p class="text-xl font-bold">4</p><p class="mt-1 text-xs text-muted">Tugas selesai</p></div><div class="rounded-xl bg-brand-soft px-2 py-4 text-center"><p class="text-xl font-bold">8</p><p class="mt-1 text-xs text-muted">Total tugas</p></div><div class="rounded-xl bg-brand-soft px-2 py-4 text-center"><p class="text-xl font-bold">7</p><p class="mt-1 text-xs text-muted">Hari aktif</p></div></section>
        <form data-profile-form class="grid gap-5 rounded-2xl border border-line bg-white p-5 shadow-[0_10px_30px_rgba(101,39,43,0.06)] sm:p-6">
            <div><h2 class="font-bold">Data diri dan target harian</h2><p class="mt-1 text-sm text-muted">Informasi contoh untuk tampilan awal.</p></div>
            <label class="grid gap-2 text-sm font-semibold">Nama<input name="name" value="{{ auth()->user()->nama }}" autocomplete="name" class="min-h-12 rounded-xl border border-line px-4 font-normal outline-none transition focus:border-brand"></label>
            <label class="grid gap-2 text-sm font-semibold">Email<input name="email" type="email" value="{{ auth()->user()->email }}" autocomplete="email" class="min-h-12 rounded-xl border border-line px-4 font-normal outline-none transition focus:border-brand"></label>
            <div class="grid grid-cols-2 gap-3">
                <label class="grid gap-2 text-sm font-semibold">Target air (gelas)<input name="water_target" type="number" min="1" max="20" value="8" class="min-h-12 min-w-0 rounded-xl border border-line px-4 font-normal outline-none transition focus:border-brand"></label>
                <label class="grid gap-2 text-sm font-semibold">Target aktivitas (menit)<input name="activity_target" type="number" min="1" max="240" value="30" class="min-h-12 min-w-0 rounded-xl border border-line px-4 font-normal outline-none transition focus:border-brand"></label>
            </div>
            <div><button type="submit" class="min-h-12 w-full rounded-xl bg-brand px-5 font-bold text-white transition hover:bg-brand-dark">Simpan perubahan</button><p data-profile-status class="mt-3 min-h-5 text-center text-sm text-muted" aria-live="polite">Formulir demo; perubahan belum dikirim ke database.</p></div>
        </form>
        <a href="{{ route('beranda') }}" class="flex min-h-12 items-center justify-between rounded-2xl border border-line bg-white px-5 text-sm font-semibold transition hover:bg-brand-soft">Kembali ke beranda<span class="text-brand" aria-hidden="true">&rarr;</span></a>
    </div>
@endsection
