<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\Team;

class OrganizationController extends Controller
{
    /**
     * Show organization overview page.
     *
     * Route example: Route::get('/organization', [OrganizationController::class, 'overview'])->name('organization.overview');
     */
    public function overview()
    {
        // Collect lightweight stats if tables exist
        $totalUsers = Schema::hasTable('users') ? User::count() : 0;
        $totalRoles = Schema::hasTable('roles') ? Role::count() : 0;
        $totalDepartments = Schema::hasTable('departments') ? Department::count() : 0;
        $totalTeams = Schema::hasTable('teams') ? Team::count() : 0;

        // Example recent items (only if models/tables exist)
        $recentUsers = Schema::hasTable('users') ? User::orderBy('created_at', 'desc')->limit(5)->get() : collect();
        $recentRoles = Schema::hasTable('roles') ? Role::orderBy('created_at', 'desc')->limit(5)->get() : collect();

        return view('organization.overview', compact(
            'totalUsers',
            'totalRoles',
            'totalDepartments',
            'totalTeams',
            'recentUsers',
            'recentRoles'
        ));
    }

    /**
     * Departments index (list).
     *
     * Route example: Route::get('/organization/departments', [OrganizationController::class, 'departments'])->name('departments.index');
     */
    public function departments(Request $request)
    {
        if (! Schema::hasTable('departments')) {
            // return a simple view that explains the table is missing, or redirect back
            return view('departments.index', ['departments' => collect()]);
        }

        $departments = Department::with(['teams'])->orderBy('name')->paginate(20);

        return view('departments.index', compact('departments'));
    }

    /**
     * Teams index (list).
     *
     * Route example: Route::get('/organization/teams', [OrganizationController::class, 'teams'])->name('teams.index');
     */
    public function teams(Request $request)
    {
        if (! Schema::hasTable('teams')) {
            return view('teams.index', ['teams' => collect()]);
        }

        $teams = Team::with(['department', 'users'])->orderBy('name')->paginate(20);

        return view('teams.index', compact('teams'));
    }

    /**
     * Roles index (list).
     *
     * Route example: Route::get('/organization/roles', [OrganizationController::class, 'roles'])->name('roles.index');
     */
    public function roles(Request $request)
    {
        if (! Schema::hasTable('roles')) {
            return view('roles.index', ['roles' => collect()]);
        }

        $roles = Role::withCount('users')->orderBy('name')->paginate(20);

        return view('roles.index', compact('roles'));
    }
}
