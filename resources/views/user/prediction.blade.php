@extends('layouts.public')

@section('title', 'StrokeDetect — Prediksi')

@section('content')
    @php
        $riskFactors = [
            ['age', 'Usia (Tahun)', 'calendar-days', 'number', '45', null, 'Masukkan usia Anda dalam tahun'],
            ['gender', 'Jenis Kelamin', 'user-round', 'select'],
            ['systolic-pressure', 'Hipertensi', 'heart-pulse', 'number', '120', 'mmHg', 'Masukkan tekanan darah sistolik Anda (mmHg)'],
            ['fasting-blood-sugar', 'Diabetes Melitus', 'droplet', 'number', '110', 'mg/dL', 'Masukkan kadar gula darah puasa Anda (mg/dL)'],
            ['heart-disease', 'Penyakit Jantung', 'heart', 'radio'],
            ['total-cholesterol', 'Kolesterol Tinggi', 'gauge', 'number', '200', 'mg/dL', 'Masukkan kadar kolesterol total Anda (mg/dL)'],
            ['smoking', 'Merokok', 'cigarette', 'radio'],
            ['obesity', 'Obesitas', 'scale', 'radio'],
            ['family-history', 'Riwayat Stroke Keluarga', 'users-round', 'radio'],
        ];

        $symptoms = [
            'Tidak ada gejala',
            'Wajah mencong mendadak',
            'Lemah pada satu sisi tubuh',
            'Bicara pelo mendadak',
            'Kebas pada satu sisi tubuh',
            'Penglihatan kabur mendadak',
            'Sakit kepala hebat mendadak',
            'Gangguan keseimbangan',
        ];

        $riskCategories = [
            ['Risiko Rendah', 'Kemungkinan stroke rendah. Tetap jaga pola hidup sehat.', 'bg-green-500', 'text-green-700 dark:text-green-400'],
            ['Risiko Sedang', 'Perlu waspada. Perbaiki pola hidup dan lakukan pemeriksaan rutin.', 'bg-amber-500', 'text-amber-700 dark:text-amber-400'],
            ['Risiko Tinggi', 'Segera konsultasikan kondisi Anda ke tenaga medis.', 'bg-orange-500', 'text-orange-700 dark:text-orange-400'],
        ];

        $card = 'rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900';
        $iconTile = 'inline-grid shrink-0 place-items-center bg-[#e8f0ff] text-blue-600 dark:bg-blue-950 dark:text-blue-300';
        $control = 'block h-[38px] w-full rounded border-zinc-200 bg-white py-0 text-base placeholder:text-zinc-500 focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-400';
    @endphp

    <div class="mx-auto max-w-[1320px] px-5 pb-16 pt-12 md:px-8 lg:px-9 lg:pb-24 lg:pt-[82px]">
        <header class="mx-auto flex max-w-[42rem] flex-col items-center gap-5 text-center">
            <span class="rounded-full bg-[#dbe9ff] px-3 py-1 text-xs font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">Prediksi</span>
            <h1 class="text-3xl font-bold leading-tight sm:text-4xl sm:leading-tight">Cek Risiko Stroke Anda Sekarang</h1>
            <p class="text-base leading-7 text-zinc-500 sm:text-lg dark:text-slate-300">
                Isi data kesehatan dan gejala yang Anda alami untuk mencoba formulir pemeriksaan risiko stroke.
            </p>
        </header>

        <div class="mt-9 grid items-start gap-6 lg:mt-[50px] lg:grid-cols-[minmax(0,2.06fr)_minmax(0,1fr)]">
            <section aria-labelledby="risk-factors-title" class="{{ $card }}">
                <header class="flex items-center gap-3 border-b border-zinc-200 px-4 py-5 sm:px-6 dark:border-slate-700">
                    <span class="{{ $iconTile }} size-10 rounded-xl">
                        <x-icon name="gauge" class="size-5" />
                    </span>
                    <div>
                        <h2 id="risk-factors-title" class="font-semibold leading-5">Faktor Risiko</h2>
                        <p class="text-sm text-zinc-500 dark:text-slate-300">Lengkapi data berikut sesuai dengan kondisi Anda saat ini.</p>
                    </div>
                </header>

                <div class="px-4 pb-6 sm:px-6">
                    <div class="divide-y divide-zinc-200 dark:divide-slate-700">
                        @foreach ($riskFactors as $factor)
                            @php([$id, $label, $icon, $type] = $factor)

                            <div class="grid items-center gap-2 py-4 text-sm sm:grid-cols-[minmax(0,38fr)_minmax(0,62fr)] sm:gap-3">
                                <div class="flex items-center gap-3 font-medium">
                                    <span class="{{ $iconTile }} size-9 rounded-lg">
                                        <x-icon :name="$icon" class="size-[18px]" />
                                    </span>
                                    @if ($type === 'radio')
                                        <span id="{{ $id }}-label">{{ $label }}</span>
                                    @else
                                        <label for="{{ $id }}">{{ $label }}</label>
                                    @endif
                                </div>

                                @switch($type)
                                    @case('number')
                                        @php([, , , , $example, $unit, $hint] = $factor)
                                        <div class="flex flex-col gap-1">
                                            <div class="relative">
                                                <input id="{{ $id }}" type="number" inputmode="{{ $unit ? 'decimal' : 'numeric' }}" min="0" step="{{ $unit ? 'any' : '1' }}"
                                                    placeholder="Contoh: {{ $example }}" aria-describedby="{{ $id }}-hint"
                                                    class="{{ $control }} {{ $unit ? 'pr-16' : '' }}">
                                                @if ($unit)
                                                    <span aria-hidden="true" class="pointer-events-none absolute inset-y-px right-px grid w-[3.75rem] place-items-center rounded-r border-l border-zinc-200 bg-white text-xs text-zinc-600 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300">
                                                        {{ $unit }}
                                                    </span>
                                                @endif
                                            </div>
                                            <p id="{{ $id }}-hint" class="text-xs leading-[18px] text-zinc-500 dark:text-slate-400">{{ $hint }}</p>
                                        </div>
                                        @break
                                    @case('select')
                                        <select id="{{ $id }}" class="{{ $control }}">
                                            <option value="" selected>Pilih jenis kelamin</option>
                                            <option value="male">Laki-laki</option>
                                            <option value="female">Perempuan</option>
                                        </select>
                                        @break
                                    @case('radio')
                                        <div role="radiogroup" aria-labelledby="{{ $id }}-label" class="flex items-center gap-6 text-zinc-700 dark:text-slate-200">
                                            @foreach (['yes' => 'Ya', 'no' => 'Tidak'] as $value => $option)
                                                <label class="inline-flex min-h-9 cursor-pointer items-center gap-2">
                                                    <input type="radio" name="{{ $id }}" value="{{ $value }}"
                                                        class="size-[18px] border-zinc-300 text-blue-600 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-950 dark:checked:bg-blue-600 dark:focus:ring-offset-slate-900">
                                                    {{ $option }}
                                                </label>
                                            @endforeach
                                        </div>
                                        @break
                                @endswitch
                            </div>
                        @endforeach
                    </div>

                    <section aria-labelledby="symptoms-title" class="mt-6 flex flex-col gap-4 rounded-xl border border-zinc-200 bg-zinc-50 p-4 sm:p-5 dark:border-slate-700 dark:bg-slate-800">
                        <header class="flex items-center gap-2.5">
                            <span class="{{ $iconTile }} size-8 rounded-lg">
                                <x-icon name="activity" class="size-4" />
                            </span>
                            <div>
                                <h3 id="symptoms-title" class="text-sm font-semibold">Gejala yang Anda Rasakan Saat Ini</h3>
                                <p class="text-xs text-zinc-500 dark:text-slate-300">Pilih gejala yang Anda alami dalam beberapa waktu terakhir.</p>
                            </div>
                        </header>

                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach (['symptom-1' => 'Gejala 1', 'symptom-2' => 'Gejala 2'] as $id => $label)
                                <div class="flex flex-col gap-1.5">
                                    <label for="{{ $id }}" class="text-sm font-medium">{{ $label }}</label>
                                    <select id="{{ $id }}" class="{{ $control }}">
                                        <option value="" selected>Pilih gejala</option>
                                        @foreach ($symptoms as $symptom)
                                            <option>{{ $symptom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <div x-data="{ previewMessage: '' }" class="mt-6 text-center">
                        <button type="button" x-on:click="previewMessage = 'Anda sedang mencoba halaman prediksi. Analisis risiko akan tersedia setelah fitur prediksi terhubung.'"
                            class="inline-flex min-h-[46px] w-full items-center justify-center gap-2 rounded bg-[#216fe4] px-4 py-2.5 font-medium text-white hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                            <x-icon name="scan-line" class="size-5" />
                            Analisis Risiko Stroke
                        </button>
                        <p role="status" x-text="previewMessage" class="text-sm text-blue-700 [&:not(:empty)]:mt-3 dark:text-blue-300"></p>
                        <p class="mt-3 flex items-center justify-center gap-2 text-xs text-zinc-500 dark:text-slate-400">
                            <x-icon name="shield-check" class="size-3.5" />
                            Isian bersifat sementara dan hanya tersedia di halaman ini.
                        </p>
                    </div>
                </div>
            </section>

            <aside aria-label="Informasi prediksi stroke" class="grid gap-6 md:grid-cols-2 lg:grid-cols-1">
                <section aria-labelledby="about-prediction-title" class="{{ $card }} flex flex-col gap-3 p-5">
                    <header class="flex items-center gap-2.5">
                        <span class="{{ $iconTile }} size-8 rounded-lg">
                            <x-icon name="info" class="size-4" />
                        </span>
                        <h2 id="about-prediction-title" class="text-sm font-semibold">Tentang Deteksi Stroke</h2>
                    </header>
                    <p class="text-sm leading-relaxed text-zinc-500 dark:text-slate-300">
                        StrokeDetect dirancang untuk menganalisis faktor risiko dan gejala yang Anda masukkan dengan metode penambangan data
                        <span class="font-medium text-blue-600 dark:text-blue-300">C4.5</span> untuk memperkirakan kemungkinan terjadinya stroke.
                    </p>
                </section>

                <section aria-labelledby="risk-categories-title" class="{{ $card }} flex flex-col gap-3 p-5">
                    <header class="flex items-center gap-2.5">
                        <span class="{{ $iconTile }} size-8 rounded-lg">
                            <x-icon name="shield-check" class="size-4" />
                        </span>
                        <h2 id="risk-categories-title" class="text-sm font-semibold">Kategori Risiko</h2>
                    </header>
                    <ul class="flex flex-col gap-3">
                        @foreach ($riskCategories as [$label, $description, $dotColor, $textColor])
                            <li class="flex gap-3">
                                <span aria-hidden="true" class="mt-1.5 size-2.5 shrink-0 rounded-full {{ $dotColor }}"></span>
                                <div>
                                    <h3 class="text-sm font-semibold {{ $textColor }}">{{ $label }}</h3>
                                    <p class="text-xs text-zinc-500 dark:text-slate-300">{{ $description }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <section aria-labelledby="prediction-warning-title" class="flex flex-col gap-3 rounded-2xl border border-orange-200 bg-orange-500/5 p-5 md:col-span-2 lg:col-span-1 dark:border-orange-900 dark:bg-orange-950/30">
                    <header class="flex items-center gap-2.5 text-orange-700 dark:text-orange-300">
                        <span class="inline-grid size-8 shrink-0 place-items-center rounded-lg bg-orange-500/10">
                            <x-icon name="triangle-alert" class="size-4" />
                        </span>
                        <h2 id="prediction-warning-title" class="text-sm font-semibold">Penting!</h2>
                    </header>
                    <p class="text-sm leading-relaxed text-zinc-600 dark:text-slate-300">
                        Segera ke rumah sakit jika wajah mendadak mencong, bicara pelo, satu sisi tubuh melemah, atau muncul sakit kepala hebat.
                        <a href="https://ayosehat.kemkes.go.id/begini-cara-mengenali-gejala-stroke" class="whitespace-nowrap font-medium text-orange-800 underline underline-offset-2 dark:text-orange-300">Panduan Kemenkes</a>
                    </p>
                </section>
            </aside>
        </div>

        <section aria-labelledby="prediction-privacy-title" class="mt-6 flex items-start gap-3 rounded-2xl border border-blue-200 bg-[#e4eefc] px-5 py-4 dark:border-blue-900 dark:bg-blue-950/40">
            <span class="inline-grid size-9 shrink-0 place-items-center rounded-lg bg-[#d4e5ff] text-blue-600 dark:bg-blue-950 dark:text-blue-300">
                <x-icon name="brain" class="size-5" />
            </span>
            <div>
                <h2 id="prediction-privacy-title" class="text-sm font-semibold text-blue-700 dark:text-blue-300">Privasi Data</h2>
                <p class="text-sm text-zinc-500 dark:text-slate-300">Gunakan data contoh saat mencoba formulir prediksi.</p>
            </div>
        </section>
    </div>
@endsection
