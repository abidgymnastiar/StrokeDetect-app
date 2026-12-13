@extends('layouts.public')

@section('title', 'StrokeDetect — Riwayat')

@section('content')
    @php
        $statistics = [
            ['Total Prediksi', $total, 'clipboard-plus', 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300'],
            ['Berisiko', $atRisk, 'triangle-alert', 'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300'],
            ['Tidak Berisiko', $total - $atRisk, 'shield-check', 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300'],
        ];
    @endphp

    <div class="mx-auto flex max-w-[1320px] flex-col gap-6 px-5 pb-16 pt-6 md:px-8 lg:px-9 lg:pb-24">
        <header class="relative isolate overflow-hidden rounded-3xl border border-blue-100 bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-10 sm:px-9 sm:py-14 lg:px-12 dark:border-blue-900 dark:from-slate-900 dark:to-blue-950">
            <img src="{{ asset('image/global/login.png') }}" alt="" width="1024" height="1024"
                class="absolute -right-4 -top-12 -z-10 hidden w-[min(42%,24rem)] opacity-70 md:block dark:opacity-40">
            <div class="flex max-w-lg flex-col items-start gap-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700 dark:bg-blue-900 dark:text-blue-100">
                    <x-icon name="history" class="size-4" />
                    Riwayat Prediksi
                </span>
                <h1 class="text-3xl font-bold leading-tight sm:text-4xl">Riwayat Data Prediksi</h1>
                <p class="max-w-sm text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-300">
                    Tinjau hasil prediksi dan lihat detail setiap pemeriksaan.
                </p>
            </div>
        </header>

        <dl aria-label="Ringkasan hasil prediksi" class="grid grid-cols-1 gap-3 sm:grid-cols-3 md:gap-5">
            @foreach ($statistics as [$label, $count, $icon, $color])
                <div class="flex items-center gap-3 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm sm:p-5 dark:border-slate-700 dark:bg-slate-900">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full {{ $color }}">
                        <x-icon :name="$icon" class="size-5" />
                    </span>
                    <div>
                        <dt class="text-sm font-semibold">{{ $label }}</dt>
                        <dd class="text-2xl font-bold tabular-nums">{{ $count }}</dd>
                    </div>
                </div>
            @endforeach
        </dl>

        <x-tables.data-table id="daftar-riwayat" class="scroll-mt-4" heading="Daftar Riwayat" description="Data contoh untuk pratinjau riwayat." labelled-by="user-history-heading">
            <x-slot:toolbar>
                <form method="GET" action="{{ route('user.history') }}#daftar-riwayat" class="grid items-end gap-3 px-4 pb-4 sm:grid-cols-[minmax(0,14rem)_minmax(0,1fr)_auto] sm:px-5">
                    <label class="flex flex-col gap-1.5 text-sm font-medium">
                        Rentang waktu
                        <select name="month" class="w-full rounded-lg border-zinc-300 bg-white text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-900">
                            <option value="">Semua waktu</option>
                            @foreach ($months as $value => $label)
                                <option value="{{ $value }}" @selected($month === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="flex min-w-0 flex-col gap-1.5 text-sm font-medium">
                        Cari riwayat
                        <span class="relative">
                            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-zinc-500" />
                            <input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="ID, hasil, atau faktor risiko"
                                class="w-full rounded-lg border-zinc-300 bg-white pl-9 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-900">
                        </span>
                    </label>
                    <div class="flex items-center gap-3">
                        <button type="submit" class="min-h-[38px] rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">Terapkan</button>
                        @if ($filters)
                            <a href="{{ route('user.history') }}#daftar-riwayat" class="text-sm font-medium text-blue-700 hover:underline dark:text-blue-300">Hapus filter</a>
                        @endif
                    </div>
                </form>
            </x-slot:toolbar>

            <table role="table" class="block w-full text-left text-sm lg:table">
                <thead role="rowgroup" class="sr-only lg:not-sr-only lg:table-header-group">
                    <tr role="row" class="bg-blue-50 text-slate-800 dark:bg-blue-950/60 dark:text-slate-200">
                        <th scope="col" class="rounded-l-lg px-4 py-3">Tanggal dan Waktu</th>
                        <th scope="col" class="px-4 py-3">Usia</th>
                        <th scope="col" class="px-4 py-3">Jenis Kelamin</th>
                        <th scope="col" class="px-4 py-3">Faktor Risiko Utama</th>
                        <th scope="col" class="px-4 py-3">Hasil Prediksi</th>
                        <th scope="col" class="rounded-r-lg px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody role="rowgroup" class="grid gap-3 lg:table-row-group lg:divide-y lg:divide-zinc-200 dark:lg:divide-slate-700">
                    @forelse ($predictions as $prediction)
                        @php
                            $isAtRisk = $prediction['result'] === 'Berisiko';
                            $isSelected = $selected && $selected['id'] === $prediction['id'];
                            $detailUrl = route('user.history', [...$filters, 'page' => $predictions->currentPage(), 'detail' => $prediction['id']]).'#detail-riwayat';
                        @endphp
                        <tr role="row" @class([
                            'grid grid-cols-2 items-start gap-3 rounded-xl border border-zinc-200 p-4 lg:table-row lg:border-0 lg:p-0 dark:border-slate-700',
                            'bg-blue-50/80 dark:bg-blue-950/40' => $isSelected,
                        ])>
                            <td role="cell" class="col-span-2 font-medium lg:px-4 lg:py-3">
                                <time datetime="{{ $prediction['date']->toIso8601String() }}">{{ $prediction['date']->translatedFormat('d M Y · H:i') }}</time>
                                <span class="block text-xs font-normal text-zinc-500 dark:text-slate-400">{{ $prediction['id'] }}</span>
                            </td>
                            <td role="cell" class="lg:px-4 lg:py-3">
                                <span class="block text-xs text-slate-500 lg:hidden dark:text-slate-400">Usia</span>
                                {{ $prediction['age'] }} <span class="lg:hidden">tahun</span>
                            </td>
                            <td role="cell" class="lg:px-4 lg:py-3">
                                <span class="block text-xs text-slate-500 lg:hidden dark:text-slate-400">Jenis kelamin</span>
                                {{ $prediction['gender'] }}
                            </td>
                            <td role="cell" class="col-span-2 text-slate-700 lg:px-4 lg:py-3 dark:text-slate-300">
                                <span class="block text-xs text-slate-500 lg:hidden dark:text-slate-400">Faktor risiko utama</span>
                                {{ $prediction['factors'] ? implode(', ', $prediction['factors']) : '—' }}
                            </td>
                            <td role="cell" class="self-center lg:px-4 lg:py-3">
                                <span @class([
                                    'inline-block rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300' => $isAtRisk,
                                    'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' => ! $isAtRisk,
                                ])>{{ $prediction['result'] }}</span>
                            </td>
                            <td role="cell" class="text-right lg:px-4 lg:py-3 lg:text-left">
                                <a href="{{ $detailUrl }}" aria-label="Lihat detail {{ $prediction['id'] }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 px-2.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50 dark:border-blue-800 dark:text-blue-300 dark:hover:bg-blue-950">
                                    <x-icon name="eye" class="size-4" />
                                    Lihat detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr role="row" class="block lg:table-row">
                            <td role="cell" colspan="6" class="block rounded-xl border border-dashed border-zinc-300 p-6 text-center text-slate-600 lg:table-cell dark:border-slate-700 dark:text-slate-300">
                                Tidak ada riwayat yang cocok dengan pencarian atau rentang waktu ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($predictions->total())
                <x-slot:footer>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p>Menampilkan {{ $predictions->firstItem() }}–{{ $predictions->lastItem() }} dari {{ $predictions->total() }} data</p>
                        @if ($predictions->hasPages())
                            <nav aria-label="Halaman riwayat" class="flex items-center gap-1.5">
                                @foreach ($predictions->getUrlRange(1, $predictions->lastPage()) as $number => $url)
                                    <a href="{{ $url }}" aria-label="Halaman {{ $number }}" @if ($number === $predictions->currentPage()) aria-current="page" @endif
                                        @class([
                                            'grid size-9 place-items-center rounded-lg border text-sm font-medium',
                                            'border-blue-700 bg-blue-700 text-white' => $number === $predictions->currentPage(),
                                            'border-zinc-200 hover:bg-blue-50 dark:border-slate-700 dark:hover:bg-blue-950' => $number !== $predictions->currentPage(),
                                        ])>{{ $number }}</a>
                                @endforeach
                            </nav>
                        @endif
                    </div>
                </x-slot:footer>
            @endif
        </x-tables.data-table>

        @if ($selected)
            @php($isAtRisk = $selected['result'] === 'Berisiko')
            <section id="detail-riwayat" aria-labelledby="detail-heading" class="scroll-mt-4 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-700 dark:bg-slate-900">
                <header class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-zinc-200 pb-4 dark:border-slate-700">
                    <h2 id="detail-heading" class="flex items-center gap-2 text-lg font-bold">
                        <x-icon name="activity" class="text-blue-600 dark:text-blue-300" />
                        Detail Hasil Prediksi
                    </h2>
                    <a href="{{ $predictions->url($predictions->currentPage()) }}" class="text-sm font-medium text-blue-700 hover:underline dark:text-blue-300">Tutup detail</a>
                </header>
                <div class="grid gap-5 lg:grid-cols-[minmax(0,.85fr)_minmax(0,1.2fr)_minmax(0,1fr)]">
                    <div @class([
                        'flex flex-col items-center justify-center gap-2 rounded-xl p-5 text-center',
                        'bg-red-50 text-red-800 dark:bg-red-950 dark:text-red-300' => $isAtRisk,
                        'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' => ! $isAtRisk,
                    ])>
                        <x-icon :name="$isAtRisk ? 'triangle-alert' : 'shield-check'" class="size-8" />
                        <span class="text-sm">Hasil Prediksi</span>
                        <strong class="text-xl">{{ $selected['result'] }}</strong>
                        <span class="text-xs">Data contoh · {{ $selected['id'] }}</span>
                    </div>
                    <div class="flex flex-col gap-3 text-sm">
                        <h3 class="font-semibold">Informasi Pemeriksaan</h3>
                        <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-2">
                            <dt class="text-slate-500 dark:text-slate-400">Tanggal</dt>
                            <dd><time datetime="{{ $selected['date']->toIso8601String() }}">{{ $selected['date']->translatedFormat('d F Y · H:i') }}</time></dd>
                            <dt class="text-slate-500 dark:text-slate-400">Usia</dt>
                            <dd>{{ $selected['age'] }} tahun</dd>
                            <dt class="text-slate-500 dark:text-slate-400">Jenis kelamin</dt>
                            <dd>{{ $selected['gender'] }}</dd>
                        </dl>
                        <div class="border-t border-zinc-200 pt-3 dark:border-slate-700">
                            <h3 class="font-semibold">Faktor Risiko Utama</h3>
                            <ul class="mt-2 flex flex-wrap gap-2">
                                @forelse ($selected['factors'] as $factor)
                                    <li class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-800 dark:bg-blue-950 dark:text-blue-200">{{ $factor }}</li>
                                @empty
                                    <li class="text-slate-500 dark:text-slate-400">Tidak ada faktor yang dicatat.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold">Saran Umum</h3>
                        <p class="mt-2 rounded-xl bg-blue-50 p-4 text-sm leading-relaxed text-slate-700 dark:bg-blue-950 dark:text-slate-200">
                            @if ($isAtRisk)
                                Diskusikan hasil prediksi dengan tenaga kesehatan untuk mendapat panduan sesuai kondisi Anda.
                            @else
                                Tetap jaga pola hidup sehat dan periksa kesehatan secara berkala.
                            @endif
                        </p>
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection
