<!DOCTYPE html>
@php
    $isUserPage = request()->routeIs('user.prediction', 'user.history');
    $navigationItems = [
        ['Beranda', 'house', route('public.home'), request()->routeIs('public.home')],
        ['Prediction', 'clipboard-plus', route('user.prediction'), request()->routeIs('user.prediction')],
        ['History', 'history', route('user.history'), request()->routeIs('user.history')],
    ];
@endphp
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('image/logo/strokedetect-icon.png') }}">
    <title>@yield('title', 'StrokeDetect')</title>
    @if ($isUserPage)
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="stylesheet" href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap">
    @endif
    @vite(auth()->check() ? ['resources/css/app.css', 'resources/js/app.js'] : ['resources/css/app.css'])
</head>
<body @class([
    'flex min-h-screen flex-col bg-[#eef5ff] text-[#252629] antialiased dark:bg-slate-950 dark:text-slate-100',
    '[font-family:DM_Sans,Figtree,system-ui,sans-serif]' => $isUserPage,
    'font-sans' => ! $isUserPage,
])>
    <header @class([
        'border-b border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900',
        'border-t-[3px] border-t-blue-200' => ! $isUserPage,
    ])>
        <div @class([
            'mx-auto grid grid-cols-[minmax(0,1fr)_auto] items-center gap-y-2 px-5 py-3 md:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] md:px-8',
            'max-w-[1320px] md:min-h-[72px] lg:px-9' => $isUserPage,
            'max-w-7xl md:min-h-[70px]' => ! $isUserPage,
        ])>
            <a href="{{ route('public.home') }}" class="w-fit rounded focus-visible:outline-blue-600">
                <img src="{{ asset('image/logo/logo.png') }}" alt="StrokeDetect" width="116" height="45" class="w-[116px] rounded dark:bg-white">
            </a>

            <nav aria-label="Navigasi utama" @class([
                'col-span-2 row-start-2 flex flex-wrap items-center justify-center gap-1 text-sm font-semibold md:col-span-1 md:row-auto md:gap-2 dark:text-slate-300',
                'text-zinc-500' => $isUserPage,
                'text-slate-600' => ! $isUserPage,
            ])>
                @foreach ($navigationItems as [$label, $icon, $href, $isCurrent])
                    <a href="{{ $href }}" @if ($isCurrent) aria-current="page" @endif @class([
                        'relative inline-flex items-center gap-1 rounded-xl px-1 focus-visible:outline-blue-600 sm:gap-2 sm:px-3 md:px-4',
                        'py-3' => $isUserPage,
                        'py-2.5' => ! $isUserPage,
                        'md:after:absolute md:after:inset-x-3 md:after:h-0.5 md:after:rounded-full md:after:bg-blue-500 dark:bg-blue-950 dark:text-blue-300' => $isCurrent,
                        'bg-[#e8f0ff] text-blue-600 md:after:-bottom-3' => $isCurrent && $isUserPage,
                        'bg-blue-50 text-blue-700 md:after:-bottom-3.5' => $isCurrent && ! $isUserPage,
                        'hover:bg-blue-50 hover:text-blue-700 dark:hover:bg-blue-950 dark:hover:text-blue-300' => ! $isCurrent,
                    ])>
                        <x-icon :name="$icon" class="size-[18px]" />
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            @auth
                <div class="justify-self-end">
                    <x-dropdown align="right" content-classes="bg-white py-1 dark:bg-slate-800">
                        <x-slot name="trigger">
                            <button type="button" aria-expanded="false" x-bind:aria-expanded="open.toString()" class="inline-flex max-w-[10rem] items-center gap-2 rounded-xl pr-2 text-sm font-semibold hover:text-blue-600 focus-visible:outline-blue-600">
                                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#e8f0ff] text-blue-600 dark:bg-blue-950 dark:text-blue-300">
                                    <x-icon name="user-round" />
                                </span>
                                <span class="truncate">{{ auth()->user()->name }}</span>
                                <x-icon name="chevron-down" class="size-3.5" />
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @can('access-admin')
                                <x-dropdown-link :href="route('admin.dashboard')">Dashboard Admin</x-dropdown-link>
                            @endcan
                            <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-900 dark:focus:bg-gray-900">
                                    Keluar
                                </button>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 justify-self-end rounded bg-[#2169e8] px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Sign In
                    <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h5a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-5m-4-12 4 4-4 4m4-4H3"/></svg>
                </a>
            @endauth
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-blue-100 bg-[#edf2fa] px-5 py-6 text-center text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300">
        <p>© {{ now()->year }} StrokeDetect. All rights reserved.</p>
    </footer>
</body>
</html>
