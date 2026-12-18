<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the dashboard with the authenticated user's schedule.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $tasks = $user->tasks()
            ->with('recommendation')
            ->orderBy('deadline')
            ->orderBy('waktu')
            ->get();
        $todayTasks = $tasks->filter(fn (Task $task): bool => $task->deadline->isToday());
        $completedTaskCount = $todayTasks->where('selesai', true)->count();
        $totalTaskCount = $todayTasks->count();
        $upcomingTasks = $tasks->where('selesai', false)->take(3);

        $todayHealthLog = $user->healthLogs()
            ->where('tanggal', now()->toDateString())
            ->first();
        $waterGlasses = $todayHealthLog?->gelas_air ?? 0;
        $waterTarget = max(1, (int) ($user->target_air ?? 8));
        $activityMinutes = $todayHealthLog?->menit_aktivitas ?? 0;
        $activityTarget = max(1, (int) ($user->target_aktivitas ?? 30));

        return view('pages.home', compact(
            'tasks',
            'upcomingTasks',
            'completedTaskCount',
            'totalTaskCount',
            'waterGlasses',
            'waterTarget',
            'activityMinutes',
            'activityTarget',
        ));
    }
}
