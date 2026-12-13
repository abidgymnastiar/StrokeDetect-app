@extends('layouts.public')

@section('title', 'StrokeDetect — Riwayat')

@section('content')
    <div class="mx-auto flex max-w-[1320px] flex-col gap-8 px-5 pb-16 pt-12 md:px-8 lg:px-9 lg:pb-24 lg:pt-[82px]">
        <h1 class="text-center text-3xl font-bold leading-tight sm:text-4xl sm:leading-tight">Riwayat Prediksi</h1>

        <section aria-label="Riwayat pemeriksaan" class="grid justify-items-center gap-3 rounded-2xl border border-zinc-200 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <span class="grid size-10 place-items-center rounded-xl bg-[#e8f0ff] text-blue-600 dark:bg-blue-950 dark:text-blue-300">
                <x-icon name="history" class="size-5" />
            </span>
            <h2 class="font-semibold">Belum ada riwayat prediksi</h2>
            <p class="text-sm text-zinc-500 dark:text-slate-300">Riwayat pemeriksaan akan tampil di sini setelah fitur analisis tersedia.</p>
        </section>
    </div>
@endsection
