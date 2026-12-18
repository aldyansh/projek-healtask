<?php

namespace App\Http\Controllers;

use App\Models\HealthLog;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HealthController extends Controller
{
    /**
     * Show the daily health tracker, 7-day summary, and reminder settings.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $today = CarbonImmutable::today();
        $startDate = $today->subDays(6);

        $logsByDate = $user->healthLogs()
            ->whereBetween('tanggal', [$startDate->toDateString(), $today->toDateString()])
            ->get()
            ->keyBy(fn (HealthLog $log): string => $log->tanggal->format('Y-m-d'));

        $todayLog = $logsByDate->get($today->toDateString());
        $waterGlasses = $todayLog?->gelas_air ?? 0;
        $activityMinutes = $todayLog?->menit_aktivitas ?? 0;
        $waterTarget = max(1, (int) ($user->target_air ?? 8));
        $activityTarget = max(1, (int) ($user->target_aktivitas ?? 30));

        $dayLabels = [
            0 => 'Min',
            1 => 'Sen',
            2 => 'Sel',
            3 => 'Rab',
            4 => 'Kam',
            5 => 'Jum',
            6 => 'Sab',
        ];

        $weeklyDays = collect(range(6, 0))->map(function (int $daysAgo) use ($today, $logsByDate, $dayLabels): array {
            $date = $today->subDays($daysAgo);
            $log = $logsByDate->get($date->toDateString());

            return [
                'day' => $dayLabels[$date->dayOfWeek],
                'water' => $log?->gelas_air ?? 0,
                'activity' => $log?->menit_aktivitas ?? 0,
                'is_today' => $daysAgo === 0,
            ];
        });

        return view('pages.health', compact(
            'user',
            'waterGlasses',
            'activityMinutes',
            'waterTarget',
            'activityTarget',
            'weeklyDays',
        ));
    }

    /**
     * Save the user's stand and water reminder notification preferences.
     */
    public function updateReminders(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pengingat_berdiri_aktif' => ['required', 'boolean'],
            'interval_berdiri_menit' => ['required', 'integer', 'between:5,240'],
            'pengingat_air_aktif' => ['required', 'boolean'],
            'interval_air_menit' => ['required', 'integer', 'between:5,240'],
        ]);

        $request->user()->update([
            'pengingat_berdiri_aktif' => $request->boolean('pengingat_berdiri_aktif'),
            'interval_berdiri_menit' => (int) $validated['interval_berdiri_menit'],
            'pengingat_air_aktif' => $request->boolean('pengingat_air_aktif'),
            'interval_air_menit' => (int) $validated['interval_air_menit'],
        ]);

        return redirect()
            ->route('kesehatan.index')
            ->with('status', 'Pengaturan pengingat berdiri dan minum air berhasil disimpan.');
    }

    /**
     * Adjust today's water intake count in log_kesehatan.
     */
    public function updateWater(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'delta' => ['required', 'integer', 'between:-1,1'],
        ]);

        $user = $request->user();
        $today = now()->toDateString();

        $log = HealthLog::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'tanggal' => $today,
            ],
            [
                'gelas_air' => 0,
                'menit_aktivitas' => 0,
            ]
        );

        $nextGlasses = max(0, min(20, $log->gelas_air + (int) $validated['delta']));
        $log->update(['gelas_air' => $nextGlasses]);

        if ($request->expectsJson()) {
            return response()->json([
                'gelas_air' => $nextGlasses,
                'target_air' => max(1, (int) ($user->target_air ?? 8)),
            ]);
        }

        return back()->with('status', 'Catatan minum air berhasil diperbarui.');
    }

    /**
     * Add minutes to today's physical activity log in log_kesehatan.
     */
    public function updateActivity(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'menit' => ['required', 'integer', 'between:1,180'],
        ]);

        $user = $request->user();
        $today = now()->toDateString();

        $log = HealthLog::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'tanggal' => $today,
            ],
            [
                'gelas_air' => 0,
                'menit_aktivitas' => 0,
            ]
        );

        $nextMinutes = min(600, $log->menit_aktivitas + (int) $validated['menit']);
        $log->update(['menit_aktivitas' => $nextMinutes]);

        if ($request->expectsJson()) {
            return response()->json([
                'menit_aktivitas' => $nextMinutes,
                'target_aktivitas' => max(1, (int) ($user->target_aktivitas ?? 30)),
            ]);
        }

        return back()->with('status', 'Catatan aktivitas berhasil ditambahkan.');
    }
}
