<x-app-layout>
    <x-slot:title>Riwayat Prediksi</x-slot:title>

    <x-slot name="header">
        <h1 class="text-lg font-bold">Riwayat Prediksi</h1>
        <nav aria-label="Jejak navigasi" class="hidden items-center gap-3 text-sm font-medium text-zinc-600 sm:flex dark:text-zinc-400">
            <span>StrokeDetect</span>
            <x-icon name="chevron-right" class="size-4" />
            <a href="{{ route('admin.dashboard') }}" class="hover:underline">Admin</a>
            <x-icon name="chevron-right" class="size-4" />
            <span aria-current="page">Riwayat Prediksi</span>
        </nav>
    </x-slot>

    <x-tables.data-table heading="Daftar Riwayat Prediksi" description="Daftar hasil prediksi stroke yang telah dilakukan." :summary="count($predictions).' prediksi'" labelled-by="predictions-heading" :footer="'Menampilkan '.count($predictions).' dari 3 data contoh.'">
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.predictions.index') }}" role="search"
                class="flex flex-wrap items-center gap-2 border-y border-zinc-200 px-4 py-3 sm:px-5 dark:border-zinc-800">
                <x-input-label for="prediction-search" value="Cari riwayat prediksi" class="sr-only" />
                <div class="relative w-full sm:w-48">
                    <button type="submit" aria-label="Cari riwayat prediksi" title="Cari riwayat prediksi"
                        class="absolute inset-y-0 start-0 grid w-9 place-items-center rounded-s text-zinc-500 hover:text-blue-600 dark:text-zinc-400">
                        <x-icon name="search" class="size-4" />
                    </button>
                    <input id="prediction-search" type="search" name="q" value="{{ $search }}" placeholder="Cari ID / nama pasien" maxlength="255"
                        class="h-8 w-full rounded border-zinc-200 bg-transparent ps-9 text-[13px] placeholder:text-zinc-400 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-700">
                </div>
                @if ($search !== '')
                    <a href="{{ route('admin.predictions.index') }}" class="px-2 text-sm text-zinc-600 hover:underline dark:text-zinc-300">Hapus pencarian</a>
                @endif
            </form>
        </x-slot:toolbar>

            <table class="w-full min-w-[42rem] text-left text-sm">
                <thead class="border-b border-zinc-200 font-semibold text-zinc-500 dark:border-zinc-800 dark:text-zinc-300">
                    <tr>
                        <th scope="col" class="px-3.5 py-3">ID Prediksi</th>
                        <th scope="col" class="px-3.5 py-3">Nama Pasien</th>
                        <th scope="col" class="px-4 py-3">Hasil Prediksi</th>
                        <th scope="col" class="px-4 py-3">Keyakinan</th>
                        <th scope="col" class="px-4 py-3">Waktu Prediksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse ($predictions as $prediction)
                        @php
                            $resultColor = match ($prediction['result']) {
                                'Risiko Rendah' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300',
                                'Risiko Sedang' => 'bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300',
                                default => 'bg-red-50 text-red-700 dark:bg-red-950 dark:text-red-300',
                            };
                        @endphp
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <th scope="row" class="whitespace-nowrap px-3.5 py-3 font-medium">{{ $prediction['id'] }}</th>
                            <td class="px-3.5 py-3">{{ $prediction['patient'] }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $resultColor }}">{{ $prediction['result'] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $prediction['confidence'] }}%</td>
                            <td class="whitespace-nowrap px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ \Illuminate\Support\Carbon::parse($prediction['created_at'])->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-zinc-600 dark:text-zinc-300">Belum ada riwayat prediksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
    </x-tables.data-table>
</x-app-layout>
