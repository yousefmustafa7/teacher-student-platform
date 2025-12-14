<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SolutionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Temporary route to check user role
Route::get('/check-role', function () {
    $user = Auth::user();
    if (!$user) {
        return 'Not logged in';
    }
    
    return [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'role' => $user->role,
        'is_teacher' => $user->isTeacher(),
        'is_student' => $user->isStudent(),
        'enrolled_subjects' => $user->enrolledSubjects->pluck('id'),
    ];
})->middleware(['auth']);

Route::middleware(['auth'])->group(function () {
    // Dashboard route
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->isTeacher()) {
            return redirect()->route('subjects.index');
        }
        return redirect()->route('subjects.index');
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Subject routes
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
    
    // Student-specific subject routes
    Route::get('/subjects/available', [SubjectController::class, 'available'])->name('subjects.available');
    Route::post('/subjects/{subject}/enroll', [SubjectController::class, 'enroll'])->name('subjects.enroll');
    Route::post('/subjects/{subject}/leave', [SubjectController::class, 'leave'])->name('subjects.leave');

    // Other subject routes
    Route::get('/subjects/{subject}', [SubjectController::class, 'show'])->name('subjects.show');
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

    // Task routes
    Route::get('/subjects/{subject}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/subjects/{subject}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Solution routes
    Route::get('/tasks/{task}/solutions/create', [SolutionController::class, 'create'])->name('solutions.create');
    Route::post('/tasks/{task}/solutions', [SolutionController::class, 'store'])->name('solutions.store');
    Route::get('/solutions/{solution}/evaluate', [SolutionController::class, 'evaluate'])->name('solutions.evaluate');
    Route::put('/solutions/{solution}/evaluate', [SolutionController::class, 'updateEvaluation'])->name('solutions.update-evaluation');
});

require __DIR__.'/auth.php';
