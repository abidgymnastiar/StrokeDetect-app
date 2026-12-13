@extends('layouts.public')

@section('title', 'StrokeDetect — Riwayat')

@section('content')
    @php
        $statistics = [
            ['Total Prediksi', $total, 'clipboard-plus', 'bg-blue-100 text-blue-600 dark:bg-blue-950 dark:text-blue-300', 'text-blue-600 dark:text-blue-400', 'bg-blue-100 dark:bg-blue-950'],
            ['Berisiko', $atRisk, 'heart-pulse', 'bg-red-100 text-red-600 dark:bg-red-950 dark:text-red-300', 'text-red-600 dark:text-red-400', 'bg-red-100 dark:bg-red-950'],
            ['Tidak Berisiko', $total - $atRisk, 'shield-check', 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300', 'text-emerald-700 dark:text-emerald-400', 'bg-emerald-100 dark:bg-emerald-950'],
        ];
    @endphp

    <div id="riwayat-pemeriksaan" class="mx-auto flex max-w-[1320px] flex-col gap-6 px-5 pb-16 pt-6 md:px-8 lg:px-9 lg:pb-24">
        <x-prediction-page-heading label="Riwayat Prediksi" heading="Riwayat Data Prediksi" icon="history">
            Tinjau hasil prediksi dan lihat detail setiap pemeriksaan.
        </x-prediction-page-heading>

        <dl aria-label="Ringkasan hasil prediksi" class="grid grid-cols-1 gap-3 md:grid-cols-3 md:gap-4">
            @foreach ($statistics as [$label, $count, $icon, $iconColor, $accentColor, $trackColor])
                @php
                    $isTotal = $loop->first;
                    $share = round(100 * $count / max(1, $total), 1);
                    $categoryUrl = route('user.history', $isTotal ? [] : ['q' => $label]).'#daftar-riwayat';
                @endphp
                <div class="relative flex min-w-0 flex-col gap-3 overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 pb-5 shadow-sm transition-shadow hover:shadow-md lg:p-6 lg:pb-7 dark:border-slate-700 dark:bg-slate-900">
                    <dt class="flex items-center gap-3 text-sm font-semibold text-slate-600 lg:text-lg dark:text-slate-300">
                        <a href="{{ $categoryUrl }}" aria-label="Tampilkan riwayat {{ $isTotal ? 'semua prediksi' : $label }}"
                            class="absolute inset-0 rounded-2xl focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-600"></a>
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl {{ $iconColor }}">
                            <x-icon :name="$icon" class="size-6" />
                        </span>
                        {{ $label }}
                    </dt>
                    <dd class="flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-3xl font-bold tabular-nums text-slate-900 lg:text-4xl dark:text-white">{{ $count }}</span>
                            <span class="mt-1 block text-xs lg:text-base {{ $accentColor }}">
                                {{ $isTotal ? 'Pemeriksaan' : number_format($share, 1, ',', '.').'% dari total' }}
                            </span>
                        </div>
                        @if ($isTotal)
                            <span aria-hidden="true" class="grid size-20 shrink-0 place-items-center rounded-full bg-blue-50 lg:size-24 dark:bg-blue-950/50 {{ $accentColor }}">
                                <x-icon name="clipboard-pulse" class="size-14 lg:size-16" />
                            </span>
                        @else
                            <svg aria-hidden="true" viewBox="0 0 100 100" fill="none" class="size-20 shrink-0 lg:size-24 {{ $accentColor }}">
                                <circle cx="50" cy="50" r="50" fill="currentColor" opacity="0.07" />
                                <circle cx="50" cy="50" r="37" stroke="currentColor" stroke-width="9" opacity="0.12" />
                                @if ($count)
                                    <circle cx="50" cy="50" r="37" stroke="currentColor" stroke-width="9" stroke-linecap="round"
                                        pathLength="100" stroke-dasharray="{{ $share }} 100" transform="rotate(-90 50 50)" />
                                @endif
                                <text x="50" y="50" text-anchor="middle" dominant-baseline="central" fill="currentColor" class="text-xl font-bold tabular-nums">{{ number_format($share, 0, ',', '.') }}%</text>
                            </svg>
                        @endif
                    </dd>
                    <dd aria-hidden="true" class="absolute inset-x-0 bottom-0 h-1.5 {{ $trackColor }} {{ $accentColor }}">
                        <span class="block h-full rounded-r-full bg-current" style="width: {{ $isTotal ? 100 : $share }}%"></span>
                    </dd>
                </div>
            @endforeach
        </dl>

        <x-tables.data-table id="daftar-riwayat" class="scroll-mt-4" heading="Daftar Riwayat" description="Data contoh untuk pratinjau riwayat." labelled-by="user-history-heading">
            <x-slot:toolbar>
                <form method="GET" action="{{ route('user.history') }}#daftar-riwayat" x-data class="flex flex-col gap-3 px-4 pb-4 sm:flex-row sm:items-end sm:px-5">
                    <label class="flex flex-col gap-1.5 text-sm font-medium sm:w-56 sm:shrink-0">
                        Rentang waktu
                        <select name="month" x-on:change="$el.form.requestSubmit()" class="w-full rounded-lg border-zinc-300 bg-white text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-900">
                            <option value="">Semua waktu</option>
                            @foreach ($months as $value => $label)
                                <option value="{{ $value }}" @selected($month === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="flex min-w-0 flex-col gap-1.5 text-sm font-medium sm:flex-1">
                        Cari riwayat
                        <span class="relative">
                            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-zinc-500" />
                            <input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="ID, hasil, atau faktor risiko"
                                x-on:keydown.enter="if (!$event.isComposing) { $event.preventDefault(); $el.form.requestSubmit(); }"
                                class="w-full rounded-lg border-zinc-300 bg-white pl-9 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-900">
                        </span>
                    </label>
                    @if ($filters)
                        <a href="{{ route('user.history') }}#daftar-riwayat" class="inline-flex min-h-[38px] shrink-0 items-center text-sm font-medium text-blue-700 hover:underline dark:text-blue-300">Hapus filter</a>
                    @endif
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

    </div>

    @if ($selected)
        @include('user.history-detail', ['prediction' => $selected, 'closeUrl' => $predictions->url($predictions->currentPage())])
    @endif
@endsection
