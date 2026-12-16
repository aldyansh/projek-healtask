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
        $tasks = $request->user()->tasks()
            ->orderBy('deadline')
            ->orderBy('waktu')
            ->get();
        $todayTasks = $tasks->filter(fn (Task $task): bool => $task->deadline->isToday());
        $completedTaskCount = $todayTasks->where('selesai', true)->count();
        $totalTaskCount = $todayTasks->count();
        $upcomingTasks = $tasks->where('selesai', false)->take(3);

        return view('pages.home', compact(
            'tasks',
            'upcomingTasks',
            'completedTaskCount',
            'totalTaskCount',
        ));
    }
}
