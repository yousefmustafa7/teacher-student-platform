<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;

    public function create(Subject $subject)
    {
        $this->authorize('create', [Task::class, $subject]);
        return view('tasks.create', compact('subject'));
    }

    public function store(Request $request, Subject $subject)
    {
        $this->authorize('create', [Task::class, $subject]);

        $validated = $request->validate([
            'name' => 'required|min:5',
            'description' => 'required',
            'points' => 'required|integer|min:1',
        ]);

        $task = $subject->tasks()->create($validated);

        return redirect()->route('subjects.show', $subject)
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'name' => 'required|min:5',
            'description' => 'required',
            'points' => 'required|integer|min:1',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('subjects.show', $task->subject)
            ->with('success', 'Task deleted successfully.');
    }
} 