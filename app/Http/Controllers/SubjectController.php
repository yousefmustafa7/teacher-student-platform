<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class SubjectController extends Controller
{
    use ValidatesRequests;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'teacher') {
            $subjects = Subject::where('teacher_id', $user->id)->get();
            return view('subjects.teacher-index', compact('subjects'));
        } else {
            $subjects = $user->enrolledSubjects()->get();
            return view('subjects.student-index', compact('subjects'));
        }
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'description' => 'nullable',
            'code' => 'required|regex:/^IK-[A-Z]{3}\d{3}$/|unique:subjects',
            'credit_value' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $validated['teacher_id'] = $user->id;
        
        $subject = Subject::create($validated);

        return redirect()->route('subjects.show', $subject)
            ->with('success', 'Subject created successfully.');
    }

    public function show(Subject $subject)
    {
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'description' => 'nullable',
            'code' => 'required|regex:/^IK-[A-Z]{3}\d{3}$/|unique:subjects,code,' . $subject->id,
            'credit_value' => 'required|integer|min:1',
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.show', $subject)
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }

    public function available()
    {
        $user = Auth::user();
        $enrolledSubjectIds = DB::table('subject_user')
            ->where('user_id', $user->id)
            ->pluck('subject_id')
            ->toArray();
            
        $availableSubjects = Subject::whereNotIn('id', $enrolledSubjectIds)->get();

        return view('subjects.available', compact('availableSubjects'));
    }

    public function enroll(Subject $subject)
    {
        try {
            $user = Auth::user();
            
            // Check if already enrolled using the relationship
            if ($user->enrolledSubjects()->where('subject_id', $subject->id)->exists()) {
                return redirect()->back()->with('error', 'You are already enrolled in this subject.');
            }
            
            // Enroll the user using the relationship
            $user->enrolledSubjects()->attach($subject->id);
            
            return redirect()->route('subjects.index')
                ->with('success', 'Successfully enrolled in subject: ' . $subject->name);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Enrollment error', [
                'user_id' => Auth::id(),
                'subject_id' => $subject->id,
                'error' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString(),
            ]);
            
            return redirect()->back()->with('error', 'An error occurred while enrolling in the subject. Please try again.');
        }
    }

    public function leave(Subject $subject)
    {
        $user = Auth::user();
        DB::table('subject_user')
            ->where('user_id', $user->id)
            ->where('subject_id', $subject->id)
            ->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Successfully left subject.');
    }
} 