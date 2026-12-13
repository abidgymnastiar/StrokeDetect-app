<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\PredictionHistoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::name('public.')->group(function () {
    Route::view('/', 'public.home')->name('home');
});

Route::get('/dashboard', function () {
    if (Gate::allows('access-admin')) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('public.home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->name('user.')->group(function () {
    Route::view('/prediction', 'user.prediction')->name('prediction');
    Route::get('/history', PredictionHistoryController::class)->name('history');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'can:access-admin'])->group(function () {
    $reports = [
        'RPT-2026-001' => ['id' => 'RPT-2026-001', 'title' => 'Ringkasan Prediksi Stroke', 'period' => 'Juni 2026', 'summary' => 'Dari 12 prediksi, 7 masuk kategori Berisiko dan 5 masuk kategori Tidak Berisiko.', 'created_at' => '2026-06-30'],
        'RPT-2026-002' => ['id' => 'RPT-2026-002', 'title' => 'Distribusi Tingkat Risiko', 'period' => 'Mei 2026', 'summary' => 'Dari 18 prediksi, 10 masuk kategori Berisiko dan 8 masuk kategori Tidak Berisiko.', 'created_at' => '2026-06-01'],
        'RPT-2026-003' => ['id' => 'RPT-2026-003', 'title' => 'Evaluasi Model C4.5', 'period' => 'Kuartal II 2026', 'summary' => 'Akurasi model pada data evaluasi contoh adalah 87,5 persen.', 'created_at' => '2026-06-30'],
    ];

    Route::view('/dashboard', 'admin.overview.dashboard')->name('dashboard');
    Route::get('/predictions', function (Request $request) {
        $predictions = collect([
            ['id' => 'PRD-2026-001', 'patient' => 'Andi Pratama', 'result' => 'Tidak Berisiko', 'confidence' => 92, 'created_at' => '2026-06-18 09:15'],
            ['id' => 'PRD-2026-002', 'patient' => 'Siti Rahmawati', 'result' => 'Berisiko', 'confidence' => 78, 'created_at' => '2026-06-18 10:42'],
            ['id' => 'PRD-2026-003', 'patient' => 'Budi Santoso', 'result' => 'Berisiko', 'confidence' => 86, 'created_at' => '2026-06-18 13:08'],
        ]);
        $search = $request->string('q', strict: true)->trim()->limit(255, '')->toString();

        if ($search !== '') {
            $searchTerm = strtolower($search);
            $isCategorySearch = in_array($searchTerm, ['berisiko', 'tidak berisiko'], true);

            $predictions = $predictions->filter(fn (array $prediction): bool => $isCategorySearch
                ? strtolower($prediction['result']) === $searchTerm
                : str_contains(strtolower(implode(' ', [$prediction['id'], $prediction['patient'], $prediction['result']])), $searchTerm)
            )->values();
        }

        return view('admin.app.prediction-history.index', compact('predictions', 'search'));
    })->name('predictions.index');
    Route::get('/reports', function (Request $request) use ($reports) {
        $search = $request->string('q', strict: true)->trim()->limit(255, '')->toString();
        $filteredReports = collect($reports);

        if ($search !== '') {
            $filteredReports = $filteredReports->filter(fn (array $report): bool => str_contains(strtolower(implode(' ', [$report['id'], $report['title'], $report['period']])), strtolower($search)))->values();
        }

        return view('admin.app.reports.index', ['reports' => $filteredReports, 'search' => $search]);
    })->name('reports.index');
    Route::get('/reports/{report}', function (string $report) use ($reports) {
        abort_unless(isset($reports[$report]), 404);

        return view('admin.app.reports.show', ['report' => $reports[$report]]);
    })->name('reports.show');
    Route::resource('users', AdminUserController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
