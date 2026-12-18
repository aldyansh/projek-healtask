<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Show the current user's tasks and optionally preload one for editing.
     */
    public function index(Request $request): View
    {
        $tasks = $request->user()->tasks()
            ->with('recommendation')
            ->orderBy('deadline')
            ->orderBy('waktu')
            ->get();
        $editingTask = null;

        if ($request->filled('edit')) {
            $validated = $request->validate([
                'edit' => ['required', 'integer', 'min:1'],
            ]);

            $editingTask = $request->user()->tasks()->findOrFail($validated['edit']);
        }

        return view('pages.tasks', compact('tasks', 'editingTask'));
    }

    /**
     * Create a task owned by the authenticated user.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->user()->tasks()->create($request->validate($this->taskRules()));

        return redirect()->route('tugas.index')->with('status', 'Tugas berhasil ditambahkan.');
    }

    /**
     * Update a task only when it belongs to the authenticated user.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $ownedTask = $request->user()->tasks()->whereKey($task->getKey())->firstOrFail();
        $ownedTask->update($request->validate($this->taskRules()));

        return redirect()->route('tugas.index')->with('status', 'Tugas berhasil diperbarui.');
    }

    /**
     * Update the completion status of an owned task.
     */
    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $ownedTask = $request->user()->tasks()->whereKey($task->getKey())->firstOrFail();
        $validated = $request->validate([
            'selesai' => ['required', 'boolean'],
        ]);
        $isCompleted = $request->boolean('selesai');

        $ownedTask->update([
            'selesai' => $validated['selesai'],
            'selesai_pada' => $isCompleted ? now() : null,
        ]);

        return back()->with('status', 'Status tugas berhasil diperbarui.');
    }

    /**
     * Delete a task only when it belongs to the authenticated user.
     */
    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $request->user()->tasks()->whereKey($task->getKey())->firstOrFail()->delete();

        return redirect()->route('tugas.index')->with('status', 'Tugas berhasil dihapus.');
    }

    /**
     * Return the rules shared by task creation and updates.
     *
     * @return array<string, array<int, string>>
     */
    private function taskRules(): array
    {
        return [
            'nama_tugas' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'deadline' => ['required', 'date'],
            'waktu' => ['nullable', 'date_format:H:i'],
            'estimasi_menit' => ['required', 'integer', 'between:5,600'],
            'prioritas' => ['required', 'in:Tinggi,Sedang,Rendah'],
        ];
    }
}
