@extends('layouts.public')

@section('title', 'StrokeDetect — Beranda')

@section('content')
    <div class="mx-auto max-w-7xl px-5 md:px-8">
        <section aria-labelledby="hero-title" class="grid items-center gap-10 py-14 md:grid-cols-2 md:gap-10 lg:gap-14 lg:py-24">
            <div class="flex flex-col items-start gap-5 lg:gap-6">
                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">Sistem Deteksi Dini Stroke</span>
                <h1 id="hero-title" class="text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-[2.375rem] lg:leading-snug">
                    Kenali Risiko <span class="text-[#2271ef] dark:text-blue-400">Stroke</span> Lebih Awal dengan Mudah
                </h1>
                <p class="max-w-[38rem] text-base leading-relaxed text-slate-600 lg:text-lg dark:text-slate-300">
                    StrokeDetect membantu Anda mengenali faktor risiko stroke melalui data kesehatan dan gejala yang Anda masukkan.
                </p>
                <a href="#prediksi" class="mt-2 inline-flex items-center gap-2 rounded bg-[#2169e8] px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    <span aria-hidden="true" class="text-lg leading-none">→</span>
                    Mulai Sekarang
                </a>
            </div>

            <img src="{{ asset('image/landing-page/home.png') }}" alt="Ilustrasi tenaga medis dengan gambar otak" width="595" height="419" class="mx-auto h-auto w-full max-w-[595px]">
        </section>

        <section aria-labelledby="about-title" class="pb-16 pt-7 text-center lg:pb-24 lg:pt-8">
            <span class="inline-block rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">Mengapa StrokeDetect?</span>
            <h2 id="about-title" class="mx-auto mt-5 max-w-[38rem] text-3xl font-bold leading-tight tracking-tight lg:text-4xl lg:leading-snug">
                Solusi Cerdas untuk Deteksi Dini Stroke
            </h2>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-slate-600 lg:text-lg dark:text-slate-300">
                StrokeDetect dirancang untuk membantu Anda mengenali faktor risiko stroke dan mengambil langkah lebih awal untuk menjaga kesehatan otak.
            </p>
            <div class="mt-10 grid gap-5 text-left sm:grid-cols-2 lg:mt-12 lg:grid-cols-4">
                <article class="rounded-md bg-white p-5 shadow dark:bg-slate-900">
                    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-600 dark:bg-blue-950 dark:text-blue-300">
                        <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5-2 8-5 8-9V5l-8-3-8 3v8c0 4 3 7 8 9Z"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold">Prediksi Terstruktur</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">Data kesehatan dan gejala menjadi dasar untuk menilai faktor risiko stroke.</p>
                </article>
                <article class="rounded-md bg-white p-5 shadow dark:bg-slate-900">
                    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-purple-50 text-purple-600 dark:bg-purple-950 dark:text-purple-300">
                        <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2h4l.6 3 1.3.8 2.9-1 2 3.4-2.3 2v1.6l2.3 2-2 3.4-2.9-1-1.3.8-.6 3h-4l-.6-3-1.3-.8-2.9 1-2-3.4 2.3-2v-1.6l-2.3-2 2-3.4 2.9 1L9.4 5Z"/><circle cx="12" cy="11" r="3"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold">Mudah Digunakan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">Tampilan sederhana dan alur yang jelas membantu pengguna memahami setiap langkah.</p>
                </article>
                <article class="rounded-md bg-white p-5 shadow dark:bg-slate-900">
                    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-green-50 text-green-600 dark:bg-green-950 dark:text-green-300">
                        <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold">Cek Kapan Saja</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">Akses StrokeDetect dari browser di ponsel atau komputer, kapan saja.</p>
                </article>
                <article class="rounded-md bg-white p-5 shadow dark:bg-slate-900">
                    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-rose-50 text-rose-600 dark:bg-rose-950 dark:text-rose-300">
                        <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.4 5.4 0 0 0-7.6 0L12 5.8l-1.2-1.2a5.4 5.4 0 0 0-7.6 7.6L12 21l8.8-8.8a5.4 5.4 0 0 0 0-7.6Z"/><path d="M3 12h5l2-3 2 6 2-3h7"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold">Fokus pada Pencegahan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">Kenali faktor risiko lebih awal untuk membantu Anda menjaga kesehatan sehari-hari.</p>
                </article>
            </div>
            <p id="prediksi" class="mt-5 hidden scroll-mt-6 text-sm text-slate-600 target:block dark:text-slate-300">Fitur prediksi risiko sedang disiapkan.</p>
            <p id="riwayat" class="mt-5 hidden scroll-mt-6 text-sm text-slate-600 target:block dark:text-slate-300">Fitur riwayat pemeriksaan sedang disiapkan.</p>
        </section>
    </div>

    <div class="bg-[#f7f7f7] dark:bg-slate-900">
        <div class="mx-auto max-w-7xl px-5 py-12 md:px-8 lg:py-16">
            <section id="cara-kerja" aria-labelledby="cara-kerja-title" class="scroll-mt-8 text-center">
                <span class="inline-block rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">Cara Kerja</span>
                <h2 id="cara-kerja-title" class="mt-5 text-3xl font-bold tracking-tight lg:text-4xl">Mudah Digunakan, Mudah Dipahami</h2>
                <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-600 lg:text-lg dark:text-slate-300">
                    Kenali alur yang sedang disiapkan, mulai dari mengisi data kesehatan hingga melihat riwayat pemeriksaan.
                </p>

                @php
                    $steps = [
                        ['Isi Data Kesehatan', 'Masukkan informasi kesehatan dan gejala yang Anda alami.', 'bg-blue-600', 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300', 'M9 4H6a2 2 0 0 0-2 2v6m11-8h3a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2h-5M9 2h6v4H9zM4 21l1-4 6-6 3 3-6 6z'],
                        ['Proses Analisis Otomatis', 'Sistem menganalisis data kesehatan yang Anda masukkan.', 'bg-purple-600', 'bg-purple-100 text-purple-700 dark:bg-purple-950 dark:text-purple-300', 'M3 12h4l3-7 4 14 3-7h4'],
                        ['Lihat Hasil Deteksi', 'Lihat ringkasan hasil penilaian risiko stroke.', 'bg-green-700', 'bg-green-100 text-green-700 dark:bg-green-950 dark:text-green-300', 'M9 4H6a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-3M9 2h6v4H9zm0 11 2 2 4-4'],
                        ['Pantau Riwayat Pemeriksaan', 'Lihat kembali riwayat pemeriksaan yang pernah Anda lakukan.', 'bg-rose-600', 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300', 'M12 7v5l3 2m7-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z'],
                    ];
                @endphp

                <ol class="mt-9 grid gap-5 text-left sm:grid-cols-2 lg:mt-12 lg:grid-cols-4">
                    @foreach ($steps as [$title, $description, $numberColor, $iconColor, $iconPath])
                        <li class="rounded-md bg-white p-5 shadow dark:bg-slate-800">
                            <div aria-hidden="true" class="mb-4 flex items-center gap-3">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full text-sm font-semibold text-white {{ $numberColor }}">{{ $loop->iteration }}</span>
                                <span class="flex h-11 w-11 items-center justify-center rounded-lg {{ $iconColor }}">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $iconPath }}"/></svg>
                                </span>
                            </div>
                            <h3 class="text-lg font-semibold leading-snug">{{ $title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $description }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section aria-labelledby="tentang-title" class="mt-14 grid items-center gap-7 rounded-2xl bg-[#edf2fa] p-6 md:grid-cols-2 md:gap-10 lg:mt-24 lg:px-12 lg:py-10 dark:bg-slate-800">
                <img src="{{ asset('image/landing-page/about-1.png') }}" alt="" width="1442" height="1091" loading="lazy" class="mx-auto h-auto w-full max-w-sm">
                <div class="flex flex-col items-start gap-5">
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">Tentang StrokeDetect</span>
                    <h2 id="tentang-title" class="text-3xl font-bold tracking-tight lg:text-4xl">Deteksi Dini, Cegah Stroke</h2>
                    <p class="leading-relaxed text-slate-600 lg:text-lg dark:text-slate-300">StrokeDetect dirancang untuk membantu Anda mengenali faktor risiko stroke lebih awal berdasarkan informasi kesehatan dan gejala yang Anda masukkan.</p>
                    <a href="#cara-kerja" class="inline-flex items-center gap-2 rounded bg-[#2169e8] px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        <span aria-hidden="true">→</span>
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </section>

            <section aria-labelledby="hidup-sehat-title" class="mt-14 grid items-center gap-8 md:grid-cols-2 lg:mt-24 lg:gap-12 lg:px-12">
                <div class="flex flex-col items-start gap-5">
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">Untuk Hidup Lebih Sehat</span>
                    <h2 id="hidup-sehat-title" class="text-3xl font-bold leading-snug tracking-tight lg:text-4xl">Langkah Sederhana untuk Menjaga Kesehatan</h2>
                    <p class="leading-relaxed text-slate-600 lg:text-lg dark:text-slate-300">Menjaga kesehatan dapat dimulai dari kebiasaan sederhana dalam kehidupan sehari-hari. Perhatikan pola makan, lakukan aktivitas fisik secara rutin, istirahat yang cukup, dan pantau kondisi kesehatan secara berkala.</p>
                    <a href="#mulai-deteksi" class="inline-flex items-center gap-2 rounded bg-[#2169e8] px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        <span aria-hidden="true">→</span>
                        Mulai Sekarang
                    </a>
                </div>
                <img src="{{ asset('image/landing-page/about-2.png') }}" alt="" width="1571" height="1001" loading="lazy" class="mx-auto h-auto w-full max-w-lg">
            </section>

            <section id="mulai-deteksi" aria-labelledby="mulai-deteksi-title" class="mt-14 grid scroll-mt-8 items-center gap-8 rounded-2xl bg-gradient-to-r from-[#1f6de9] to-[#163cdb] px-6 py-9 text-white md:grid-cols-2 md:px-10 lg:mt-24 lg:gap-12 lg:px-12 lg:py-11">
                <div class="flex flex-col items-start gap-5 lg:gap-6">
                    <h2 id="mulai-deteksi-title" class="text-3xl font-bold leading-snug tracking-tight lg:text-4xl">Mulai Periksa Kesehatan Otak Anda Sekarang Juga</h2>
                    <p class="max-w-xl leading-relaxed text-blue-50 lg:text-lg">Kenali faktor risiko stroke lebih dini bersama StrokeDetect.</p>
                    <a href="#prediksi" class="inline-flex items-center gap-2 rounded bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                        <span aria-hidden="true">→</span>
                        Mulai Deteksi Sekarang
                    </a>
                </div>
                <img src="{{ asset('image/landing-page/about-3.png') }}" alt="Ilustrasi StrokeDetect pada layar ponsel" width="1268" height="1240" loading="lazy" class="mx-auto h-auto w-full max-w-sm md:order-first">
            </section>
        </div>
    </div>
@endsection
