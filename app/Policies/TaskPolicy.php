<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Task $task)
    {
        return $user->isTeacher() && $user->id === $task->subject->teacher_id ||
               $user->isStudent() && $user->enrolledSubjects()->where('subject_id', $task->subject->id)->exists();
    }

    public function create(User $user, Subject $subject)
    {
        return $user->isTeacher() && $user->id === $subject->teacher_id;
    }

    public function update(User $user, Task $task)
    {
        return $user->isTeacher() && $user->id === $task->subject->teacher_id;
    }

    public function delete(User $user, Task $task)
    {
        return $user->isTeacher() && $user->id === $task->subject->teacher_id;
    }
} 