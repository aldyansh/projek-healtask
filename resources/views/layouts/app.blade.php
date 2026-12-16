<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#a32d34">
        <title>@yield('title', 'Beranda') - Healtask</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-page font-sans text-ink antialiased overflow-y-auto *:scrollbar-thin *:scrollbar-track-shell *:scrollbar-thumb-brand/50 *:scrollbar-thumb-rounded-lg">
        <div class="min-h-screen md:flex md:items-center md:justify-center md:p-6">
            <div class="mx-auto min-h-screen w-full bg-shell md:min-h-[calc(100vh-3rem)] md:max-w-[1240px] md:overflow-hidden md:rounded-3xl md:shadow-[0_24px_70px_rgba(101,39,43,0.16)]">
                <div class="grid min-h-screen md:min-h-[calc(100vh-3rem)] md:grid-cols-[248px_minmax(0,1fr)]">
                    <aside class="hidden border-r border-line bg-white/80 p-6 md:flex md:flex-col">
                        <a href="{{ route('beranda') }}" class="flex items-center gap-3 text-brand" aria-label="Healtask, kembali ke beranda">
                            <span class="grid size-11 place-items-center rounded-2xl bg-brand text-white">
                                <svg viewBox="0 0 24 24" class="size-6" fill="none" aria-hidden="true"><path d="M20.8 8.7c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M5.5 12h4l1.5-3 2.2 6 1.5-3h3.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span class="text-xl font-bold">Healtask</span>
                        </a>
                        @include('components.navigation', ['variant' => 'desktop'])
                        <div class="mt-auto rounded-2xl bg-brand-soft p-4">
                            <p class="text-xs font-bold uppercase tracking-wide text-brand">Jeda sejenak</p>
                            <p class="mt-2 text-sm leading-6 text-ink">Minum air, lalu regangkan bahu sebelum lanjut belajar.</p>
                            <a href="{{ route('kesehatan.index') }}" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-brand-dark">Catat kesehatan <span aria-hidden="true">&rarr;</span></a>
                        </div>
                    </aside>
                    <div class="flex min-h-screen min-w-0 flex-col md:min-h-[calc(100vh-3rem)]">
                        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-3 bg-brand px-5 text-white md:px-8">
                            @if (request()->routeIs('beranda'))
                                <a href="{{ route('beranda') }}" class="flex items-center gap-2 text-lg font-bold md:hidden">
                                    <svg viewBox="0 0 24 24" class="size-6" fill="none" aria-hidden="true"><path d="M20.8 8.7c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M5.5 12h4l1.5-3 2.2 6 1.5-3h3.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    Healtask
                                </a>
                                <h1 class="hidden text-lg font-bold md:block">@yield('page-title', 'Beranda')</h1>
                            @else
                                <h1 class="text-lg font-bold">@yield('page-title')</h1>
                            @endif
                            <div class="flex shrink-0 items-center gap-2">
                                <span class="hidden max-w-36 truncate text-sm font-semibold sm:block">{{ auth()->user()->nama }}</span>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="min-h-10 rounded-xl px-3 text-sm font-semibold transition hover:bg-white/10">Keluar</button>
                                </form>
                                <a href="{{ route('kesehatan.index') }}" class="grid size-10 place-items-center rounded-full transition hover:bg-white/10" aria-label="Buka halaman kesehatan">
                                    <svg viewBox="0 0 24 24" class="size-5" fill="none" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="19" cy="5" r="2" fill="#f7c6c7"/></svg>
                                </a>
                            </div>
                        </header>
                        <main id="main-content" class="mx-auto w-full max-w-[1080px] flex-1 px-4 py-5 pb-28 sm:px-7 md:px-8 md:py-8 md:pb-10">
                            @yield('content')
                        </main>
                        @include('components.navigation', ['variant' => 'mobile'])
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
