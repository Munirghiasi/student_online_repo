<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AnalyticsController;
use Illuminate\Support\Facades\Route;

// ==========================
// Public Routes
// ==========================
Route::get('/', function () {
    return view('welcome');
})->name('home');

require __DIR__.'/auth.php';

// ==========================
// Authenticated User Routes
// ==========================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================
    // Projects - Custom routes FIRST
    // ==========================
    Route::middleware('teacher')->group(function () {
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    });

    // Resource routes AFTER custom routes
    Route::resource('projects', ProjectController::class)->except(['create', 'store']);

    // ==========================
    // Submissions - Custom routes FIRST
    // ==========================
    
    // FIX FOR DEMO 4: Restrict submission create and store to students only
    Route::middleware('student')->group(function () {
        Route::get('/projects/{project}/submit', [SubmissionController::class, 'create'])
            ->name('submissions.create');
        Route::post('/projects/{project}/submit', [SubmissionController::class, 'store'])
            ->name('submissions.store');
    });

    // Download route remains outside so teachers can download files
    Route::get('/submissions/{submission}/download', [SubmissionController::class, 'download'])
        ->name('submissions.download');
        
    Route::post('/projects/{project}/messages', [MessageController::class, 'store'])
        ->name('projects.messages.store');

    // Resource routes AFTER custom routes
    Route::resource('submissions', SubmissionController::class)->except(['create', 'store']);

    // ==========================
    // Student Routes
    // ==========================
    Route::middleware('student')->prefix('student')->name('student.')->group(function () {
        Route::get('/grades', [\App\Http\Controllers\StudentController::class, 'grades'])->name('grades');
    });

    // ==========================
    // Teacher Routes
    // ==========================
    Route::middleware('teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::resource('announcements', AnnouncementController::class)->except(['show']);
        Route::get('/analytics', [AnalyticsController::class, 'teacher'])->name('analytics');
    });

    // ==========================
    // Admin Routes
    // ==========================
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');

        // Users
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        // Projects & Submissions
        Route::get('/projects', [AdminController::class, 'projects'])->name('projects');
        Route::get('/submissions', [AdminController::class, 'submissions'])->name('submissions');
        
        // System Settings
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

        // Reports
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        // Analytics
        Route::get('/analytics', [AnalyticsController::class, 'admin'])->name('analytics');
    });
});