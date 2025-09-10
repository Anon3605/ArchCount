<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DBViewerController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/it-analyst/login', function () {
    return view('auth.login', ['role' => 'it_analyst']);
})->name('it_analyst.login');

Route::get('/manager/login', function () {
    return view('auth.login', ['role' => 'manager']);
})->name('manager.login');

Route::get('/architect/login', function () {
    return view('auth.login', ['role' => 'architect']);
})->name('architect.login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('auth');


Route::get('/manager/announcements/create', [ManagerController::class, 'createAnnouncement'])->name('manager.announcements.create');
Route::post('/manager/announcements', [ManagerController::class, 'storeAnnouncement'])->name('manager.announcements.store');
Route::get('/manager/projects/create', [ManagerController::class, 'createProject'])->name('manager.projects.create');
Route::post('/manager/projects', [ManagerController::class, 'storeProject'])->name('manager.projects.store');
Route::get('/manager/projects', [ManagerController::class, 'viewProjects'])->name('manager.projects');


Route::get('/entries', [EntryController::class, 'index'])->name('architect.entries.index');
Route::get('/entries/create', [EntryController::class, 'create'])->name('entries.create');
Route::post('/entries', [EntryController::class, 'store'])->name('entries.store');
Route::get('/entries/{entry}/edit', [EntryController::class, 'edit'])->name('architect.entries.edit');
Route::put('/entries/{entry}', [EntryController::class, 'update'])->name('entries.update');
Route::delete('/entries/{entry}', [EntryController::class, 'destroy'])->name('entries.destroy');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Dashboard routes with role-specific redirects
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('role:it_analyst');
    Route::get('/manager/dashboard', [DashboardController::class, 'manager'])->name('manager.dashboard')->middleware('role:manager');
    Route::get('/architect/dashboard', [DashboardController::class, 'architect'])->name('architect.dashboard')->middleware('role:architect');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard')->middleware('role:it_analyst');
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    // IT Analyst area
    Route::middleware(['role:it_analyst'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::resource('users', AdminUserController::class); // Manage users (Architects/Managers)
        Route::get('db', [DBViewerController::class, 'index'])->name('db.index');
        Route::get('db/{table}', [DBViewerController::class, 'show'])->name('db.show');
    });

    // Manager area
    Route::middleware(['auth', 'role:manager'])->prefix('manager')->group(function () {
        Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
        Route::get('/manager/announcements/create', [ManagerController::class, 'createAnnouncement'])->name('manager.announcements.create');
        Route::post('/manager/announcements', [ManagerController::class, 'storeAnnouncement'])->name('manager.announcements.store');
        Route::get('/attendance', [ManagerController::class, 'viewAttendance'])->name('manager.attendance');
        // Route::get('/projects/create', [ManagerController::class, 'createProject'])->name('manager.projects.create');
        Route::post('/projects', [ManagerController::class, 'storeProject'])->name('manager.projects.store');
        Route::get('/projects', [ManagerController::class, 'viewProjects'])->name('manager.projects');
        Route::get('/manager/attendance', [ManagerController::class, 'attendanceIndex'])->name('manager.attendance.index');
        Route::get('/manager/projects/create', [ManagerController::class, 'createProject'])->name('manager.projects.create');
    });

    // Architect area
    Route::middleware(['role:architect'])->prefix('architect')->name('architect.')->group(function () {
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/messages', function () {
            return redirect()->route('architect.dashboard');
        })->name('messages.index');
        Route::get('/messages/{user}', function () {
            return redirect()->route('architect.dashboard', ['chat_with' => request()->route('user')]);
        })->name('messages.show');
        Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store');
    });

    // Shared project summaries (accessible by authorized users)
    Route::get('projects/{project}/summary', [ProjectController::class, 'summary'])->name('projects.summary')->middleware('can:view,project');
});