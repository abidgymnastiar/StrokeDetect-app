<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('image/logo/strokedetect-icon.png') }}">
    <title>@yield('title', 'StrokeDetect')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#eef5ff] font-sans text-[#252629] antialiased dark:bg-slate-950 dark:text-slate-100">
    <header class="border-b border-slate-200 border-t-[3px] border-t-blue-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">
        <div class="mx-auto grid max-w-7xl grid-cols-[1fr_auto] items-center gap-y-2 px-5 py-3 md:min-h-[70px] md:grid-cols-[1fr_auto_1fr] md:px-8">
            <a href="{{ route('public.home') }}" class="w-fit rounded focus-visible:outline-blue-600">
                <img src="{{ asset('image/logo/logo.png') }}" alt="StrokeDetect" width="116" height="45" class="w-[116px] rounded dark:bg-white">
            </a>

            <nav aria-label="Navigasi utama" class="col-span-2 row-start-2 flex flex-wrap items-center justify-center gap-1 text-sm font-semibold text-slate-600 md:col-span-1 md:row-auto md:gap-2 dark:text-slate-300">
                <a href="{{ route('public.home') }}" @if (request()->routeIs('public.home')) aria-current="page" @endif @class([
                    'relative inline-flex items-center gap-2 rounded-xl px-3 py-2.5 md:px-4',
                    'bg-blue-50 text-blue-700 md:after:absolute md:after:inset-x-3 md:after:-bottom-3.5 md:after:h-0.5 md:after:rounded-full md:after:bg-blue-500 dark:bg-blue-950 dark:text-blue-300' => request()->routeIs('public.home'),
                    'hover:bg-blue-50 hover:text-blue-700 dark:hover:bg-blue-950 dark:hover:text-blue-300' => ! request()->routeIs('public.home'),
                ])>
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M9 21v-8h6v8"/></svg>
                    Beranda
                </a>
                <a href="{{ route('public.home') }}#prediksi" class="inline-flex items-center gap-2 rounded-xl px-3 py-2.5 hover:bg-blue-50 hover:text-blue-700 md:px-4 dark:hover:bg-blue-950 dark:hover:text-blue-300">
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M8 4H5a1 1 0 0 0-1 1v15a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1h-3m-4 6v7m-3-3.5h6"/></svg>
                    Prediction
                </a>
                <a href="{{ route('public.home') }}#riwayat" class="inline-flex items-center gap-2 rounded-xl px-3 py-2.5 hover:bg-blue-50 hover:text-blue-700 md:px-4 dark:hover:bg-blue-950 dark:hover:text-blue-300">
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v5h5m-5 4a9 9 0 1 0 2-5m7 0v5l3 2"/></svg>
                    History
                </a>
            </nav>

            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-flex items-center gap-2 justify-self-end rounded bg-[#2169e8] px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                {{ auth()->check() ? 'Dashboard' : 'Sign In' }}
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h5a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-5m-4-12 4 4-4 4m4-4H3"/></svg>
            </a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-blue-100 bg-[#edf2fa] px-5 py-6 text-center text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300">
        <p>© {{ now()->year }} StrokeDetect. All rights reserved.</p>
    </footer>
</body>
</html>
