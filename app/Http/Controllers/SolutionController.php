<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Solution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SolutionController extends Controller
{
    use AuthorizesRequests;

    public function create(Task $task)
    {
        $this->authorize('create', [Solution::class, $task]);
        return view('solutions.create', compact('task'));
    }

    public function store(Request $request, Task $task)
    {
        $this->authorize('create', [Solution::class, $task]);

        $validated = $request->validate([
            'content' => 'required',
        ]);

        $solution = $task->solutions()->create([
            'content' => $validated['content'],
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Solution submitted successfully.');
    }

    public function evaluate(Solution $solution)
    {
        $this->authorize('evaluate', $solution);
        return view('solutions.evaluate', compact('solution'));
    }

    public function updateEvaluation(Request $request, Solution $solution)
    {
        $this->authorize('evaluate', $solution);

        $validated = $request->validate([
            'points' => 'required|integer|min:0|max:' . $solution->task->points,
        ]);

        $solution->update([
            'points' => $validated['points'],
            'evaluated_at' => now(),
        ]);

        return redirect()->route('tasks.show', $solution->task)
            ->with('success', 'Solution evaluated successfully.');
    }
} 