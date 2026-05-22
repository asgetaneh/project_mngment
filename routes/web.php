<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhaseController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\OfficeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Public routes are limited to auth pages and a simple About page so the
| layout's About link does not break. All application pages are protected
| by the auth middleware.
|
*/

// Public auth routes (login / register / logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public informational pages used by the layout
Route::view('/about', 'about')->name('about');

// Root: redirect guests to login, authenticated users to dashboard
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

// Protected routes (only accessible when authenticated)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Organization overview (single page)
    Route::get('/organization', [OrganizationController::class, 'overview'])->name('organization.overview');

    // Organization resources
    Route::resource('departments', DepartmentController::class);
    Route::resource('teams', TeamController::class);
    Route::resource('roles', RoleController::class);

    // Offices (parent/child hierarchy)
   Route::resource('offices', OfficeController::class);
    // Users, Roles, Permissions as top-level resources
    Route::resource('users', UserController::class);
    Route::resource('permissions', PermissionController::class);

    // Projects
    Route::resource('projects', ProjectController::class);

    // Admin-prefixed resources (optional separate admin area)
    Route::name('admin.')->prefix('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('projects', ProjectController::class);
    });

    // Teams extra routes
    Route::get('/teams/all', [TeamController::class, 'index'])->name('teams.all');
    Route::post('teams/{team}/members', [TeamController::class, 'addMember'])->name('teams.addMember');
    Route::patch('teams/{team}/members/{member}', [TeamController::class, 'updateMember'])->name('teams.updateMember');
    Route::delete('teams/{team}/members/{member}', [TeamController::class, 'removeMember'])->name('teams.removeMember');
    Route::patch('teams/{team}/assign-leader', [TeamController::class, 'assignLeader'])->name('teams.assignLeader');

    // Nested project resources and progress
    Route::resource('projects.tasks', TaskController::class);
    Route::get('/projects/{project}/progress', [ProjectController::class, 'progress'])->name('projects.progress');

    // Phases
    Route::resource('phases', PhaseController::class)->only(['index','store','update','destroy']);

    // Task comments
    Route::post('/tasks/{task}/comments', [TaskCommentController::class, 'store'])->name('task-comments.store');
    Route::put('/comments/{comment}', [TaskCommentController::class, 'update'])->name('task-comments.update');
    Route::delete('/comments/{comment}', [TaskCommentController::class, 'destroy'])->name('task-comments.destroy');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/chart-data', [ReportController::class, 'chartData'])->name('reports.chart-data');
    Route::get('/reports/project/{id}', [ReportController::class, 'projectProgressReport'])->name('reports.project');
    Route::get('/reports/team/{id}', [ReportController::class, 'teamPerformanceReport'])->name('reports.team');
});
