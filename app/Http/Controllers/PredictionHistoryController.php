<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PredictionHistoryController extends Controller
{
    public function __invoke(Request $request): View
    {
        $history = collect([
            ['CON-003', '2026-06-18 14:20', 47, 'Perempuan', ['Dislipidemia'], 'Tidak Berisiko', 92.1],
            ['CON-002', '2026-06-15 09:40', 62, 'Laki-laki', ['Hipertensi', 'Dislipidemia'], 'Berisiko', 87.6],
            ['CON-001', '2026-06-10 10:15', 54, 'Perempuan', ['Diabetes melitus'], 'Tidak Berisiko', 82.4],
            ['CON-004', '2026-06-08 11:05', 59, 'Laki-laki', ['Hipertensi', 'Diabetes melitus'], 'Berisiko', 89.5],
            ['CON-005', '2026-06-05 13:22', 50, 'Perempuan', [], 'Tidak Berisiko', 91.2],
            ['CON-006', '2026-05-29 08:15', 46, 'Laki-laki', ['Riwayat keluarga'], 'Tidak Berisiko', 84.8],
            ['CON-007', '2026-05-25 16:20', 67, 'Perempuan', ['Penyakit jantung'], 'Berisiko', 86.3],
            ['CON-008', '2026-05-20 09:00', 42, 'Laki-laki', [], 'Tidak Berisiko', 88.6],
            ['CON-009', '2026-05-16 10:45', 48, 'Perempuan', ['Dislipidemia'], 'Tidak Berisiko', 85.1],
            ['CON-010', '2026-05-11 14:00', 70, 'Laki-laki', ['Hipertensi', 'Penyakit jantung'], 'Berisiko', 90.4],
            ['CON-011', '2026-05-07 10:30', 39, 'Perempuan', [], 'Tidak Berisiko', 93.2],
            ['CON-012', '2026-05-03 13:10', 45, 'Laki-laki', ['Riwayat keluarga'], 'Tidak Berisiko', 83.9],
        ])->map(function (array $record): array {
            [$id, $date, $age, $gender, $factors, $result, $confidence] = $record;

            return [
                'id' => $id,
                'date' => Carbon::parse($date)->locale('id'),
                'age' => $age,
                'gender' => $gender,
                'factors' => $factors,
                'result' => $result,
                'confidence' => $confidence,
            ];
        });

        $months = $history->mapWithKeys(fn (array $record): array => [
            $record['date']->format('Y-m') => $record['date']->translatedFormat('F Y'),
        ]);
        $total = $history->count();
        $atRisk = $history->where('result', 'Berisiko')->count();
        $search = $request->string('q', strict: true)->trim()->limit(100, '')->toString();
        $month = $request->string('month', strict: true)->toString();
        $month = $months->has($month) ? $month : '';
        $filters = array_filter(['q' => $search, 'month' => $month], fn (string $value): bool => $value !== '');

        if ($month !== '') {
            $history = $history->filter(fn (array $record): bool => $record['date']->format('Y-m') === $month);
        }

        if ($search !== '') {
            $term = strtolower($search);
            $isCategory = in_array($term, ['berisiko', 'tidak berisiko'], true);
            $history = $history->filter(function (array $record) use ($term, $isCategory): bool {
                $result = strtolower($record['result']);
                if ($isCategory) {
                    return $result === $term;
                }

                $searchable = [$record['id'], $record['date']->translatedFormat('d F Y'), (string) $record['age'], $record['gender'], $result, ...$record['factors']];

                return str_contains(strtolower(implode(' ', $searchable)), $term);
            });
        }

        $perPage = 5;
        $page = min(LengthAwarePaginator::resolveCurrentPage(), max(1, (int) ceil($history->count() / $perPage)));
        $predictions = new LengthAwarePaginator($history->forPage($page, $perPage)->values(), $history->count(), $perPage, $page, [
            'path' => route('user.history'),
            'query' => $filters,
            'fragment' => 'daftar-riwayat',
        ]);
        $selected = $predictions->getCollection()->firstWhere('id', $request->string('detail', strict: true)->toString());

        return view('user.history', compact('predictions', 'months', 'month', 'search', 'filters', 'total', 'atRisk', 'selected'));
    }
}
