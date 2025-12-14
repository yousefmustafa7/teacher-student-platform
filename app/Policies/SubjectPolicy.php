<?php

namespace App\Policies;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SubjectPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Subject $subject)
    {
        // Teachers can view their own subjects
        if ($user->role === 'teacher' && $user->id === $subject->teacher_id) {
            return true;
        }
        
        // Students can view subjects they're enrolled in
        if ($user->role === 'student') {
            $isEnrolled = DB::table('subject_user')
                ->where('user_id', $user->id)
                ->where('subject_id', $subject->id)
                ->exists();
                
            return $isEnrolled;
        }
        
        return false;
    }

    public function create(User $user)
    {
        return $user->isTeacher();
    }

    public function update(User $user, Subject $subject)
    {
        return $user->isTeacher() && $user->id === $subject->teacher_id;
    }

    public function delete(User $user, Subject $subject)
    {
        return $user->isTeacher() && $user->id === $subject->teacher_id;
    }
    
    public function enroll(User $user, Subject $subject)
    {
        // Allow enrollment for any logged-in user who isn't already enrolled
        $isAlreadyEnrolled = DB::table('subject_user')
            ->where('user_id', $user->id)
            ->where('subject_id', $subject->id)
            ->exists();
            
        return !$isAlreadyEnrolled;
    }
    
    public function leave(User $user, Subject $subject)
    {
        // Only students can leave subjects
        if ($user->role !== 'student') {
            return false;
        }
        
        // Check if the student is enrolled in the subject
        $isEnrolled = DB::table('subject_user')
            ->where('user_id', $user->id)
            ->where('subject_id', $subject->id)
            ->exists();
            
        return $isEnrolled;
    }
} 