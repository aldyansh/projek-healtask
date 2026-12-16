<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#a32d34">
        <title>@yield('title') - Healtask</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="grid min-h-screen place-items-center bg-page px-4 py-8 font-sans text-ink antialiased">
        <main class="w-full max-w-md rounded-3xl border border-line bg-white p-6 shadow-[0_24px_70px_rgba(101,39,43,0.16)] sm:p-8">
            <a href="{{ route('login') }}" class="mb-6 inline-flex items-center gap-3 text-brand" aria-label="Healtask">
                <span class="grid size-11 place-items-center rounded-2xl bg-brand text-white" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="size-6" fill="none"><path d="M20.8 8.7c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M5.5 12h4l1.5-3 2.2 6 1.5-3h3.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span class="text-xl font-bold">Healtask</span>
            </a>

            @yield('content')
        </main>
    </body>
</html>
