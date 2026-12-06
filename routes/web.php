<?php

use App\Http\Controllers\AdminUserController;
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

    return view('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'can:access-admin'])->group(function () {
    Route::view('/dashboard', 'admin.overview.dashboard')->name('dashboard');
    Route::get('/predictions', function (Request $request) {
        $predictions = collect([
            ['id' => 'PRD-2026-001', 'patient' => 'Andi Pratama', 'result' => 'Risiko Rendah', 'confidence' => 92, 'created_at' => '2026-06-18 09:15'],
            ['id' => 'PRD-2026-002', 'patient' => 'Siti Rahmawati', 'result' => 'Risiko Sedang', 'confidence' => 78, 'created_at' => '2026-06-18 10:42'],
            ['id' => 'PRD-2026-003', 'patient' => 'Budi Santoso', 'result' => 'Risiko Tinggi', 'confidence' => 86, 'created_at' => '2026-06-18 13:08'],
        ]);
        $search = $request->string('q', strict: true)->trim()->limit(255, '')->toString();

        if ($search !== '') {
            $predictions = $predictions->filter(fn (array $prediction): bool => str_contains(strtolower(implode(' ', [$prediction['id'], $prediction['patient'], $prediction['result']])), strtolower($search)))->values();
        }

        return view('admin.app.prediction-history.index', compact('predictions', 'search'));
    })->name('predictions.index');
    Route::resource('users', AdminUserController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
