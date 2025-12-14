<?php

namespace App\Policies;

use App\Models\Solution;
use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SolutionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can create a solution for the given task.
     */
    public function create(User $user, Task $task)
    {
        // Check if user is a student and enrolled in the subject
        return $user->isStudent() && $user->enrolledSubjects()->where('subject_id', $task->subject->id)->exists();
    }

    /**
     * Determine if the user can evaluate the solution.
     */
    public function evaluate(User $user, Solution $solution)
    {
        return $user->isTeacher() && $user->id === $solution->task->subject->teacher_id;
    }
} 