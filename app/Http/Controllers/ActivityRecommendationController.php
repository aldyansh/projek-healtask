<?php

namespace App\Http\Controllers;

use App\Models\Recommendation;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ActivityRecommendationController extends Controller
{
    /**
     * Show selectable physical activity recommendations and the user's calendar.
     */
    public function index(Request $request): View
    {
        $recommendations = Recommendation::query()
            ->where('jenis', 'aktivitas')
            ->orderBy('durasi_menit')
            ->orderBy('judul')
            ->get();

        $tasks = $request->user()->tasks()
            ->with('recommendation')
            ->orderBy('deadline')
            ->orderBy('waktu')
            ->get();

        $scheduledRecommendationCounts = $tasks
            ->whereNotNull('rekomendasi_id')
            ->where('selesai', false)
            ->groupBy('rekomendasi_id')
            ->map(fn ($group): int => $group->count());

        return view('pages.activities', compact(
            'recommendations',
            'tasks',
            'scheduledRecommendationCounts',
        ));
    }

    /**
     * Add one or more selected physical activity recommendations to the calendar.
     */
    public function schedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rekomendasi_ids' => ['required', 'array', 'min:1'],
            'rekomendasi_ids.*' => ['required', 'integer', 'distinct'],
            'deadline' => ['required', 'date'],
            'waktu' => ['nullable', 'date_format:H:i'],
            'estimasi_menit' => ['nullable', 'integer', 'between:5,600'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'prioritas' => ['nullable', 'in:Tinggi,Sedang,Rendah'],
        ]);

        $selectedIds = array_values(array_map('intval', $validated['rekomendasi_ids']));
        $recommendations = Recommendation::query()
            ->where('jenis', 'aktivitas')
            ->whereIn('id', $selectedIds)
            ->get()
            ->keyBy('id');

        if ($recommendations->count() !== count($selectedIds)) {
            throw ValidationException::withMessages([
                'rekomendasi_ids' => 'Pilih rekomendasi aktivitas fisik yang valid.',
            ]);
        }

        $isSingleSelection = count($selectedIds) === 1;
        $customNote = isset($validated['deskripsi']) && trim($validated['deskripsi']) !== ''
            ? trim($validated['deskripsi'])
            : null;
        $priority = $validated['prioritas'] ?? 'Sedang';
        $startTime = $validated['waktu'] ?? null;

        DB::transaction(function () use (
            $request,
            $selectedIds,
            $recommendations,
            $validated,
            $isSingleSelection,
            $customNote,
            $priority,
            $startTime
        ): void {
            foreach ($selectedIds as $recommendationId) {
                /** @var Recommendation $recommendation */
                $recommendation = $recommendations->get($recommendationId);
                $duration = $isSingleSelection && isset($validated['estimasi_menit'])
                    ? (int) $validated['estimasi_menit']
                    : max(5, (int) $recommendation->durasi_menit);

                Task::query()->create([
                    'user_id' => $request->user()->id,
                    'rekomendasi_id' => $recommendation->id,
                    'nama_tugas' => $recommendation->judul,
                    'deskripsi' => $customNote ?? $recommendation->deskripsi,
                    'deadline' => $validated['deadline'],
                    'waktu' => $startTime,
                    'estimasi_menit' => $duration,
                    'prioritas' => $priority,
                ]);
            }
        });

        $count = count($selectedIds);
        $message = $count === 1
            ? 'Aktivitas fisik berhasil ditambahkan ke kalender.'
            : "{$count} aktivitas fisik berhasil ditambahkan ke kalender.";

        return redirect()
            ->route('aktivitas.index')
            ->with('status', $message);
    }
}
