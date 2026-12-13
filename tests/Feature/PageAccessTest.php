<?php

use App\Models\Role;
use App\Models\User;

test('visitors can see the public homepage', function () {
    $this->get(route('public.home'))
        ->assertOk()
        ->assertViewIs('public.home')
        ->assertSee(route('user.prediction'))
        ->assertSee(route('user.history'));
});

test('visitors must log in to open a dashboard route', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('signed in users see their account menu on the public homepage', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('public.home'))
        ->assertOk()
        ->assertSeeText($user->name)
        ->assertDontSeeText('Dasbor');
});

test('signed in users can open the protected menus', function (string $routeName, string $heading) {
    $this->actingAs(User::factory()->create());

    $this->get(route($routeName))
        ->assertOk()
        ->assertSeeText($heading);
})->with([
    'prediction' => ['user.prediction', 'Cek Risiko Stroke Anda Sekarang'],
    'history' => ['user.history', 'Riwayat Prediksi'],
]);

test('history displays labelled sample predictions without database queries', function () {
    $this->actingAs(User::factory()->create());

    $this->expectsDatabaseQueryCount(0);

    $this->get(route('user.history'))
        ->assertOk()
        ->assertSeeText('Data contoh untuk pratinjau riwayat.')
        ->assertSeeText('33,3% dari total')
        ->assertSeeText('66,7% dari total')
        ->assertSeeText('Menampilkan 1–5 dari 12 data')
        ->assertSeeTextInOrder(['CON-003', 'Tidak Berisiko', 'CON-002', 'Berisiko', 'CON-001', 'Tidak Berisiko']);
});

test('history filters samples by month and exact risk category', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('user.history', ['month' => '2026-05', 'q' => 'Berisiko']))
        ->assertOk()
        ->assertSeeTextInOrder(['CON-007', 'CON-010'])
        ->assertDontSeeText(['CON-002', 'CON-006']);

    $this->get(route('user.history', ['q' => 'tidak ditemukan']))
        ->assertOk()
        ->assertSeeText('Tidak ada riwayat yang cocok');
});

test('history opens the selected detail on its page', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('user.history', ['page' => 2, 'detail' => 'CON-007']))
        ->assertOk()
        ->assertSeeText('Menampilkan 6–10 dari 12 data')
        ->assertSee('<dialog id="detail-riwayat"', false)
        ->assertSee('style="--confidence: 86.3%"', false)
        ->assertSeeTextInOrder(['Detail Hasil Prediksi', 'Berisiko', '86,3%', '67 tahun', 'Penyakit jantung', 'Ya', 'CON-007'])
        ->assertDontSeeText(['CON-003', 'Cetak Hasil', 'Terapkan']);
});

test('the prediction form follows the spreadsheet column order', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('user.prediction'))
        ->assertOk()
        ->assertSeeTextInOrder([
            'Usia',
            'Jenis kelamin',
            'Hipertensi',
            'Diabetes melitus',
            'Dislipidemia',
            'Riwayat penyakit dahulu',
            'Penyakit jantung',
            'Riwayat keluarga',
            'Pusing',
            'Kelumpuhan',
            'Lemas',
            'Gangguan bicara',
            'Penurunan kesadaran',
        ])
        ->assertSee('name="dyslipidemia" value="Ya"', false)
        ->assertSee('name="dyslipidemia" value="Tidak"', false);
});

test('the prediction page shows the two risk categories', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('user.prediction'))
        ->assertOk()
        ->assertSeeTextInOrder(['Kategori Risiko', 'Berisiko', 'Tidak Berisiko'])
        ->assertDontSeeText(['Risiko Rendah', 'Risiko Sedang', 'Risiko Tinggi']);
});

test('users are directed to the homepage and are denied access to the admin dashboard', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('dashboard'))->assertRedirect(route('public.home'));
    $this->get(route('admin.dashboard'))->assertForbidden();
});

test('admins are directed to their dashboard', function () {
    $admin = User::factory()->for(Role::where('name', 'admin')->sole())->create();

    $this->actingAs($admin);

    $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    $this->get(route('admin.dashboard'))->assertOk()->assertViewIs('admin.overview.dashboard');
});

test('admins can filter prediction history by the exact risk category', function (string $category, string $matchingPatient, string $otherPatient) {
    $admin = User::factory()->for(Role::where('name', 'admin')->sole())->create();

    $this->actingAs($admin)->get(route('admin.predictions.index', ['q' => $category]))
        ->assertOk()
        ->assertSeeText($matchingPatient)
        ->assertDontSeeText($otherPatient);
})->with([
    'at risk' => ['Berisiko', 'Siti Rahmawati', 'Andi Pratama'],
    'not at risk' => ['Tidak Berisiko', 'Andi Pratama', 'Siti Rahmawati'],
]);
