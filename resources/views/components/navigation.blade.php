@php
    $links = [
        ['label' => 'Beranda', 'route' => 'beranda', 'icon' => 'home'],
        ['label' => 'Tugas', 'route' => 'tugas.index', 'icon' => 'calendar'],
        ['label' => 'Aktivitas', 'route' => 'aktivitas.index', 'icon' => 'activity'],
        ['label' => 'Kesehatan', 'route' => 'kesehatan.index', 'icon' => 'heart'],
        ['label' => 'Profil', 'route' => 'profil.show', 'icon' => 'user'],
    ];
@endphp

@if ($variant === 'desktop')
    <nav class="mt-10 flex flex-col gap-2" aria-label="Navigasi utama">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" @class(['flex min-h-12 items-center gap-3 rounded-xl px-4 text-sm font-semibold transition', 'bg-brand text-white shadow-sm' => request()->routeIs($link['route']), 'text-muted hover:bg-brand-soft hover:text-brand-dark' => ! request()->routeIs($link['route'])]) @if (request()->routeIs($link['route'])) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    @if ($link['icon'] === 'home')
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/>
                    @elseif ($link['icon'] === 'calendar')
                        <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
                    @elseif ($link['icon'] === 'activity')
                        <path d="M13 4a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" transform="translate(0 2)"/><path d="m7 20 3-5 3 2 2 3M6 12l4-2 3 2 4-2"/>
                    @elseif ($link['icon'] === 'heart')
                        <path d="M20.8 8.7c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.5Z"/><path d="M6 12h4l1.5-3 2.2 6 1.5-3H18"/>
                    @else
                        <circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/>
                    @endif
                </svg>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </nav>
@else
    <nav class="fixed inset-x-0 bottom-0 z-30 mx-auto grid w-full max-w-[520px] grid-cols-5 border-t border-line bg-white/95 px-2 pb-[env(safe-area-inset-bottom)] pt-2 shadow-[0_-8px_24px_rgba(101,39,43,0.06)] backdrop-blur md:hidden" aria-label="Navigasi utama">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" @class(['flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[11px] font-semibold transition', 'text-brand' => request()->routeIs($link['route']), 'text-muted hover:text-brand-dark' => ! request()->routeIs($link['route'])]) @if (request()->routeIs($link['route'])) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    @if ($link['icon'] === 'home')
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/>
                    @elseif ($link['icon'] === 'calendar')
                        <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
                    @elseif ($link['icon'] === 'activity')
                        <path d="M13 4a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" transform="translate(0 2)"/><path d="m7 20 3-5 3 2 2 3M6 12l4-2 3 2 4-2"/>
                    @elseif ($link['icon'] === 'heart')
                        <path d="M20.8 8.7c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.5Z"/><path d="M6 12h4l1.5-3 2.2 6 1.5-3H18"/>
                    @else
                        <circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/>
                    @endif
                </svg>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </nav>
@endif
