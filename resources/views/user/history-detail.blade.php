@php
    $isAtRisk = $prediction['result'] === 'Berisiko';
    $resultColor = $isAtRisk
        ? 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300'
        : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300';
    $factors = ['Hipertensi', 'Diabetes melitus', 'Dislipidemia', 'Penyakit jantung', 'Riwayat penyakit dahulu', 'Riwayat keluarga'];
@endphp

<dialog id="detail-riwayat" x-data x-init="$el.showModal()" x-on:cancel.prevent="window.location.assign(@js($closeUrl))"
    aria-labelledby="detail-heading" aria-describedby="detail-description"
    class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-4xl overflow-y-auto overscroll-contain rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-900/50 sm:rounded-3xl dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
    <div class="flex flex-col gap-5 p-4 sm:p-6 print:gap-3 print:p-2">
        <header class="flex items-start justify-between gap-3">
            <div>
                <h2 id="detail-heading" class="text-xl font-bold sm:text-2xl">Detail Hasil Prediksi</h2>
                <p id="detail-description" class="mt-1 text-sm text-slate-600 dark:text-slate-300">Data contoh untuk pratinjau hasil pemeriksaan.</p>
            </div>
            <a href="{{ $closeUrl }}" aria-label="Tutup detail" autofocus
                class="grid size-10 shrink-0 place-items-center rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600 dark:bg-slate-800 dark:text-slate-200 print:hidden">
                <x-icon name="x" class="size-5" />
            </a>
        </header>

        <section aria-label="Ringkasan hasil" class="grid items-center gap-5 rounded-2xl border border-blue-100 bg-blue-50 p-4 sm:grid-cols-[10rem_minmax(0,1fr)] sm:p-5 dark:border-blue-900 dark:bg-blue-950/40 print:grid-cols-[8rem_minmax(0,1fr)] print:p-3">
            <div @class([
                'mx-auto flex size-36 flex-col items-center justify-center gap-2 rounded-full border-[6px] bg-white text-center dark:bg-slate-900 print:size-28',
                'border-red-300 text-red-700 dark:border-red-700 dark:text-red-300' => $isAtRisk,
                'border-emerald-300 text-emerald-700 dark:border-emerald-700 dark:text-emerald-300' => ! $isAtRisk,
            ])>
                <x-icon :name="$isAtRisk ? 'triangle-alert' : 'shield-check'" class="size-7" />
                <div>
                    <p class="text-xs font-medium text-slate-600 dark:text-slate-300">Kategori Risiko</p>
                    <strong class="text-base">{{ $prediction['result'] }}</strong>
                </div>
            </div>

            <div class="flex min-w-0 flex-col items-start gap-3 sm:border-l sm:border-blue-200 sm:pl-5 dark:sm:border-blue-900">
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $resultColor }}">{{ $prediction['result'] }}</span>
                <p class="text-sm text-slate-700 dark:text-slate-200">Ringkasan hasil simulasi berdasarkan data pemeriksaan contoh.</p>
                <div class="w-full rounded-xl bg-white px-4 py-3 dark:bg-slate-900">
                    <div class="flex flex-wrap justify-between gap-x-4 gap-y-1 text-sm">
                        <span>Kepercayaan Model (contoh)</span>
                        <strong class="text-blue-700 dark:text-blue-300">{{ number_format($prediction['confidence'], 1, ',', '.') }}%</strong>
                    </div>
                    <progress max="100" value="{{ $prediction['confidence'] }}" aria-label="Kepercayaan model pada data contoh"
                        class="mt-2 block h-2.5 w-full accent-blue-600"></progress>
                </div>
            </div>
        </section>

        <div class="grid gap-4 md:grid-cols-[minmax(0,.85fr)_minmax(0,1.15fr)] print:grid-cols-[minmax(0,.85fr)_minmax(0,1.15fr)]">
            <section aria-labelledby="examination-details-heading" class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700">
                <h3 id="examination-details-heading" class="flex items-center gap-2 bg-blue-50 px-4 py-3 font-semibold dark:bg-blue-950/40">
                    <x-icon name="user-round" class="size-5 text-blue-600 dark:text-blue-300" />
                    Informasi Pemeriksaan
                </h3>
                <dl class="grid grid-cols-[minmax(0,auto)_minmax(0,1fr)] gap-x-4 gap-y-3 p-4 text-sm">
                    <dt class="text-slate-600 dark:text-slate-300">Tanggal prediksi</dt>
                    <dd class="font-medium"><time datetime="{{ $prediction['date']->toIso8601String() }}">{{ $prediction['date']->translatedFormat('d F Y · H:i') }}</time></dd>
                    <dt class="text-slate-600 dark:text-slate-300">Usia</dt>
                    <dd class="font-medium">{{ $prediction['age'] }} tahun</dd>
                    <dt class="text-slate-600 dark:text-slate-300">Jenis kelamin</dt>
                    <dd class="font-medium">{{ $prediction['gender'] }}</dd>
                </dl>
            </section>

            <section aria-labelledby="risk-inputs-heading" class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700">
                <h3 id="risk-inputs-heading" class="flex items-center gap-2 bg-blue-50 px-4 py-3 font-semibold dark:bg-blue-950/40">
                    <x-icon name="heart-pulse" class="size-5 text-blue-600 dark:text-blue-300" />
                    Faktor Risiko yang Dimasukkan
                </h3>
                <dl class="grid gap-2 p-4 md:grid-cols-2">
                    @foreach ($factors as $factor)
                        @php($hasFactor = in_array($factor, $prediction['factors'], true))
                        <div class="flex items-center justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2 text-sm dark:bg-slate-800">
                            <dt>{{ $factor }}</dt>
                            <dd @class([
                                'shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold',
                                'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300' => $hasFactor,
                                'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' => ! $hasFactor,
                            ])>{{ $hasFactor ? 'Ya' : 'Tidak' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </div>

        <section aria-labelledby="recommendations-heading" class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700">
            <h3 id="recommendations-heading" class="flex items-center gap-2 bg-blue-50 px-4 py-3 font-semibold dark:bg-blue-950/40">
                <x-icon name="brain" class="size-5 text-blue-600 dark:text-blue-300" />
                Rekomendasi Umum
            </h3>
            <ul class="grid gap-2 px-4 py-3 text-sm text-slate-700 dark:text-slate-200">
                @if ($isAtRisk)
                    <li class="flex items-start gap-2">
                        <x-icon name="shield-check" class="mt-0.5 size-4 text-blue-600 dark:text-blue-300" />
                        Diskusikan hasil prediksi dengan tenaga kesehatan.
                    </li>
                @endif
                <li class="flex items-start gap-2">
                    <x-icon name="shield-check" class="mt-0.5 size-4 text-blue-600 dark:text-blue-300" />
                    Periksa kesehatan secara berkala.
                </li>
                <li class="flex items-start gap-2">
                    <x-icon name="shield-check" class="mt-0.5 size-4 text-blue-600 dark:text-blue-300" />
                    Jaga pola makan seimbang dan tetap aktif sesuai kondisi Anda.
                </li>
            </ul>
        </section>

        <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-4 dark:border-slate-700">
            <p class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                <x-icon name="history" class="size-4" />
                ID Prediksi: {{ $prediction['id'] }}
            </p>
            <a href="{{ $closeUrl }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800 print:hidden">Tutup</a>
        </footer>
    </div>
</dialog>
