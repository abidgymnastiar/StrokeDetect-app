@php
    $isRegisterPage = request()->routeIs('register');
    $authIllustration = $isRegisterPage ? 'image/global/register.png' : 'image/global/login.png';
    $authHeading = match (request()->route()?->getName()) {
        'register' => 'Buat Akun',
        'password.request' => 'Lupa Kata Sandi',
        'password.reset' => 'Atur Ulang Kata Sandi',
        'password.confirm' => 'Konfirmasi Kata Sandi',
        'verification.notice' => 'Verifikasi Surel',
        default => 'Masuk',
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="{{ asset('image/logo/strokedetect-icon.png') }}">

        <title>{{ $authHeading }} · StrokeDetect</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#eaf3ff] font-sans text-slate-900 antialiased">
        @if (request()->routeIs('login') && session()->has('login_notice'))
            <div x-data="{ showNotice: false }" x-init="$nextTick(() => showNotice = true)" x-show="showNotice"
                x-transition:enter="motion-safe:transition motion-safe:duration-200 ease-out"
                x-transition:enter-start="motion-safe:translate-x-4 motion-safe:opacity-0"
                x-transition:enter-end="motion-safe:translate-x-0 motion-safe:opacity-100"
                style="display: none;"
                class="fixed inset-x-4 top-4 z-50 flex items-center gap-3 rounded-xl border border-blue-200 bg-white p-3 shadow-lg sm:left-auto sm:right-6 sm:top-6 sm:w-96">
                <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-700">
                    <x-icon name="info" />
                </span>
                <p role="alert" class="min-w-0 flex-1 text-sm font-medium text-slate-800">{{ session('login_notice') }}</p>
                <button type="button" x-on:click="showNotice = false" aria-label="Tutup notifikasi"
                    class="grid size-9 shrink-0 place-items-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">
                    <x-icon name="x" class="size-4" />
                </button>
            </div>
        @endif

        <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-6 sm:px-6 lg:py-10">
            <div aria-hidden="true" class="pointer-events-none absolute -left-32 -top-36 size-[28rem] rounded-full bg-blue-200/40 blur-3xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-48 -right-24 size-[32rem] rounded-full bg-sky-200/50 blur-3xl"></div>

            <div class="relative grid w-full max-w-6xl overflow-hidden rounded-3xl border border-white/80 bg-white/70 shadow-2xl backdrop-blur lg:min-h-[42rem] lg:grid-cols-2">
                <section class="relative hidden items-center justify-center overflow-hidden bg-gradient-to-br from-[#e5f1ff] via-[#f3f8ff] to-[#dcecff] p-8 lg:flex" aria-label="Ilustrasi StrokeDetect">
                    <div aria-hidden="true" class="absolute -left-20 -top-24 size-72 rounded-full border-[50px] border-white/30"></div>
                    <div aria-hidden="true" class="absolute -bottom-36 -left-20 size-80 rounded-full border-[55px] border-blue-200/20"></div>
                    <img src="{{ asset($authIllustration) }}" alt="" width="1024" height="1024" class="relative z-10 max-h-[590px] w-full max-w-[560px] object-contain drop-shadow-[0_24px_35px_rgba(37,99,235,0.14)]">
                </section>

                <section class="flex items-center justify-center bg-white px-6 py-9 sm:px-10 sm:py-12 lg:px-12 xl:px-16" aria-labelledby="auth-heading">
                    <div class="w-full max-w-md">
                        <a href="{{ route('public.home') }}" class="mb-8 flex justify-center rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600">
                            <img src="{{ asset('image/logo/logo.png') }}" alt="StrokeDetect" width="420" height="162" class="h-auto w-52 sm:w-60">
                        </a>
                        <div class="mb-7 text-center">
                            <h1 id="auth-heading" class="text-3xl font-bold tracking-tight text-slate-900">{{ $authHeading }}</h1>
                            @if (request()->routeIs('register', 'login'))
                                <p class="mt-2 text-sm text-slate-500">
                                    {{ $isRegisterPage ? 'Buat akun untuk mulai menggunakan StrokeDetect.' : 'Masuk untuk melanjutkan ke StrokeDetect.' }}
                                </p>
                            @endif
                        </div>
                        {{ $slot }}
                        <p class="mt-7 text-center text-sm text-slate-500">
                            {{ $isRegisterPage ? 'Sudah punya akun?' : 'Belum punya akun?' }}
                            @if ($isRegisterPage)
                                <a href="{{ route('login') }}" class="ms-1 font-semibold text-blue-700 hover:text-blue-800 hover:underline">Masuk</a>
                            @else
                                <a href="{{ route('register') }}" class="ms-1 font-semibold text-blue-700 hover:text-blue-800 hover:underline">Daftar</a>
                            @endif
                        </p>
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
