<x-app-layout>
    <x-slot:title>Detail Laporan</x-slot:title>

    <x-slot name="header">
        <h1 class="text-lg font-bold">Detail Laporan</h1>
        <a href="{{ route('admin.reports.index') }}" class="text-sm font-semibold text-blue-700 hover:underline dark:text-blue-400">Kembali ke Laporan</a>
    </x-slot>

    <section class="max-w-3xl overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-zinc-200/60 dark:bg-zinc-900 dark:ring-zinc-800" aria-labelledby="report-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-200 px-5 py-4 dark:border-zinc-800">
            <div>
                <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $report['id'] }}</p>
                <h2 id="report-heading" class="mt-1 text-lg font-bold">{{ $report['title'] }}</h2>
            </div>
            <button type="button" disabled class="rounded bg-zinc-200 px-4 py-2 text-sm font-semibold text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">Unduh PDF (belum tersedia)</button>
        </div>
        <dl class="grid gap-4 p-5 text-sm sm:grid-cols-[9rem_minmax(0,1fr)]">
            <dt class="font-semibold">Periode</dt>
            <dd>{{ $report['period'] }}</dd>
            <dt class="font-semibold">Tanggal dibuat</dt>
            <dd>{{ \Illuminate\Support\Carbon::parse($report['created_at'])->locale('id')->translatedFormat('d M Y') }}</dd>
            <dt class="font-semibold">Ringkasan</dt>
            <dd>{{ $report['summary'] }}</dd>
        </dl>
    </section>
</x-app-layout>
