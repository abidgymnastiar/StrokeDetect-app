<x-app-layout>
    <x-slot:title>Laporan</x-slot:title>

    <x-slot name="header">
        <h1 class="text-lg font-bold">Laporan</h1>
        <nav aria-label="Jejak navigasi" class="hidden items-center gap-3 text-sm font-medium text-zinc-600 sm:flex dark:text-zinc-400">
            <span>StrokeDetect</span>
            <x-icon name="chevron-right" class="size-4" />
            <a href="{{ route('admin.dashboard') }}" class="hover:underline">Admin</a>
            <x-icon name="chevron-right" class="size-4" />
            <span aria-current="page">Laporan</span>
        </nav>
    </x-slot>

    <x-tables.data-table heading="Daftar Laporan" description="Ringkasan laporan sistem StrokeDetect." :summary="count($reports).' laporan'" labelled-by="reports-heading" :footer="'Menampilkan '.count($reports).' dari 3 data contoh.'">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.reports.index') }}" role="search"
                class="flex flex-wrap items-center gap-2 border-y border-zinc-200 px-4 py-3 sm:px-5 dark:border-zinc-800">
                <x-input-label for="report-search" value="Cari laporan" class="sr-only" />
                <div class="relative w-full sm:w-48">
                    <button type="submit" aria-label="Cari laporan" title="Cari laporan"
                        class="absolute inset-y-0 start-0 grid w-9 place-items-center rounded-s text-zinc-500 hover:text-blue-600 dark:text-zinc-400">
                        <x-icon name="search" class="size-4" />
                    </button>
                    <input id="report-search" type="search" name="q" value="{{ $search }}" placeholder="Cari ID / nama laporan" maxlength="255"
                        class="h-8 w-full rounded border-zinc-200 bg-transparent ps-9 text-[13px] placeholder:text-zinc-400 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-700">
                </div>
                @if ($search !== '')
                    <a href="{{ route('admin.reports.index') }}" class="px-2 text-sm text-zinc-600 hover:underline dark:text-zinc-300">Hapus pencarian</a>
                @endif
            </form>
        </x-slot:toolbar>

        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead class="border-b border-zinc-200 font-semibold text-zinc-500 dark:border-zinc-800 dark:text-zinc-300">
                <tr>
                    <th scope="col" class="px-3.5 py-3">ID Laporan</th>
                    <th scope="col" class="px-3.5 py-3">Nama Laporan</th>
                    <th scope="col" class="px-4 py-3">Periode</th>
                    <th scope="col" class="px-4 py-3">Dibuat</th>
                    <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($reports as $report)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                        <th scope="row" class="whitespace-nowrap px-3.5 py-3 font-medium">{{ $report['id'] }}</th>
                        <td class="px-3.5 py-3">{{ $report['title'] }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $report['period'] }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ \Illuminate\Support\Carbon::parse($report['created_at'])->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <x-buttons.icon-link :href="route('admin.reports.show', $report['id'])" icon="eye" :label="'Detail '.$report['title']" />
                                <button type="button" aria-label="Unduh PDF {{ $report['title'] }}" title="Unduh PDF (belum tersedia)" disabled class="grid size-8 cursor-not-allowed place-items-center rounded bg-zinc-100 text-zinc-400 dark:bg-zinc-800 dark:text-zinc-500">
                                    <x-icon name="download" class="size-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-zinc-600 dark:text-zinc-300">Tidak ada laporan yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-tables.data-table>
</x-app-layout>
