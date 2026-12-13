@php
    $isAtRisk = $prediction['result'] === 'Berisiko';
    $resultColor = $isAtRisk
        ? 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300'
        : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300';
    $factors = ['Hipertensi', 'Diabetes melitus', 'Dislipidemia', 'Penyakit jantung', 'Riwayat penyakit dahulu', 'Riwayat keluarga'];
@endphp

<dialog id="detail-riwayat" x-data x-init="$el.showModal()" x-on:cancel.prevent="window.location.assign(@js($closeUrl))"
    aria-labelledby="detail-heading" aria-describedby="detail-description"
    class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-5xl overflow-y-auto overscroll-contain rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-900/45 sm:rounded-[2rem] dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
    <div class="flex flex-col gap-5 p-4 sm:p-6 print:gap-3 print:p-2">
        <header class="sticky top-0 z-10 -mx-4 -mt-4 flex items-start justify-between gap-3 border-b border-slate-100 bg-white px-4 pb-3 pt-4 sm:-mx-6 sm:-mt-6 sm:px-6 sm:pt-6 dark:border-slate-800 dark:bg-slate-900 print:static print:m-0 print:border-0 print:p-0">
            <div>
                <h2 id="detail-heading" class="text-xl font-bold tracking-tight sm:text-3xl">Detail Hasil Prediksi</h2>
                <p id="detail-description" class="mt-1 text-sm text-slate-600 dark:text-slate-300">Data contoh untuk pratinjau hasil pemeriksaan.</p>
            </div>
            <a href="{{ $closeUrl }}" aria-label="Tutup detail" autofocus
                class="grid size-10 shrink-0 place-items-center rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600 dark:bg-slate-800 dark:text-slate-200 print:hidden">
                <x-icon name="x" class="size-5" />
            </a>
        </header>

        <section aria-label="Ringkasan hasil" class="grid items-center gap-5 rounded-2xl border border-blue-100 bg-blue-50 p-4 sm:grid-cols-[minmax(10rem,1fr)_minmax(0,2fr)] sm:p-5 dark:border-blue-900 dark:bg-blue-950/40 print:grid-cols-[8rem_minmax(0,1fr)] print:p-3">
            <div style="--confidence: {{ $prediction['confidence'] }}%" @class([
                'mx-auto grid size-36 rounded-full p-1.5 text-center sm:size-40 print:size-28',
                'bg-[conic-gradient(#ef4444_var(--confidence),#fecaca_0)] text-red-700 dark:bg-[conic-gradient(#f87171_var(--confidence),#7f1d1d_0)] dark:text-red-300' => $isAtRisk,
                'bg-[conic-gradient(#10b981_var(--confidence),#a7f3d0_0)] text-emerald-700 dark:bg-[conic-gradient(#34d399_var(--confidence),#064e3b_0)] dark:text-emerald-300' => ! $isAtRisk,
            ])>
                <div class="flex flex-col items-center justify-center gap-1.5 rounded-full bg-white px-1 dark:bg-slate-900">
                    <x-icon :name="$isAtRisk ? 'triangle-alert' : 'shield-check'" class="size-8 print:size-6" />
                    <span class="text-xs font-medium text-slate-600 dark:text-slate-300">Kategori Risiko</span>
                    <strong class="text-base sm:text-lg print:text-sm">{{ $prediction['result'] }}</strong>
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
                        class="mt-2 block h-2.5 w-full appearance-none overflow-hidden rounded-full bg-blue-100 dark:bg-blue-950 [&::-moz-progress-bar]:bg-blue-600 [&::-webkit-progress-bar]:bg-blue-100 [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-blue-600 dark:[&::-webkit-progress-bar]:bg-blue-950"></progress>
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
                    <dt class="text-slate-600 dark:text-slate-300">Riwayat penyakit dahulu</dt>
                    <dd class="font-medium">{{ in_array('Riwayat penyakit dahulu', $prediction['factors'], true) ? 'Ada' : 'Tidak ada' }}</dd>
                    <dt class="text-slate-600 dark:text-slate-300">Riwayat keluarga</dt>
                    <dd class="font-medium">{{ in_array('Riwayat keluarga', $prediction['factors'], true) ? 'Ada' : 'Tidak ada' }}</dd>
                </dl>
            </section>

            <section aria-labelledby="risk-inputs-heading" class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700">
                <h3 id="risk-inputs-heading" class="flex items-center gap-2 bg-blue-50 px-4 py-3 font-semibold dark:bg-blue-950/40">
                    <x-icon name="heart-pulse" class="size-5 text-blue-600 dark:text-blue-300" />
                    Faktor Risiko yang Dimasukkan
                </h3>
                <dl class="grid gap-2 p-4 sm:grid-cols-2 md:grid-cols-1 lg:grid-cols-2">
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

        <footer class="sticky bottom-0 z-10 -mx-4 -mb-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 bg-white px-4 py-3 sm:-mx-6 sm:-mb-6 sm:px-6 dark:border-slate-700 dark:bg-slate-900 print:static print:m-0 print:px-0">
            <p class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                <x-icon name="history" class="size-4" />
                ID Prediksi: {{ $prediction['id'] }}
            </p>
            <a href="{{ $closeUrl }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800 print:hidden">Tutup</a>
        </footer>
    </div>
</dialog>
