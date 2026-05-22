<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class UserController extends Controller
{
    /**
     * Display a paginated list of users with top metrics.
     */
    public function index(Request $request)
    {
        // Total users
        $totalUsers = User::count();

        // Determine active users using available columns
        if (Schema::hasColumn('users', 'is_active')) {
            $activeUsers = User::where('is_active', 1)->count();
        } elseif (Schema::hasColumn('users', 'status')) {
            $activeUsers = User::where('status', 'active')->count();
        } elseif (Schema::hasColumn('users', 'deleted_at')) {
            $activeUsers = User::whereNull('deleted_at')->count();
        } else {
            $activeUsers = $totalUsers;
        }

        $inactiveUsers = max(0, $totalUsers - $activeUsers);

        // Administrators: support role string or role relation
        if (Schema::hasColumn('users', 'role')) {
            $administrators = User::where('role', 'admin')->count();
        } elseif (Schema::hasColumn('users', 'role_id')) {
            $administrators = User::whereHas('role', function ($q) {
                $q->where('name', 'admin');
            })->count();
        } else {
            $administrators = 0;
        }

        // Eager load relations if they exist
        $with = [];
        if (method_exists(User::class, 'role')) {
            $with[] = 'role';
        }
        if (method_exists(User::class, 'team')) {
            $with[] = 'team';
        }

        $users = User::with($with)->orderBy('name')->paginate(20);

        $metrics = [
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'inactiveUsers' => $inactiveUsers,
            'administrators' => $administrators,
        ];

        return view('users.index', compact('metrics', 'users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        // Provide roles for the role dropdown if Role model/table exists
        $roles = Schema::hasTable('roles') ? Role::orderBy('name')->get() : collect();

        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        // Basic validation rules
        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'gender' => 'nullable|in:male,female',
            'office_id' => 'nullable|integer|exists:offices,id',
        ];

        // If roles table exists and role_id is provided, validate it
        if (Schema::hasTable('roles')) {
            $rules['role_id'] = 'nullable|exists:roles,id';
        } else {
            // fallback to role string if column exists
            if (Schema::hasColumn('users', 'role')) {
                $rules['role'] = 'nullable|string|max:100';
            }
        }

        $data = $request->validate($rules);

        DB::beginTransaction();
        try {
            $userData = [
                'name' => $data['name'],
                'username' => $data['username'] ?? null,
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'gender' => $data['gender'] ?? null,
                'office_id' => $data['office_id'] ?? null,
            ];

            // If users table has role_id column, set it
            if (Schema::hasColumn('users', 'role_id') && isset($data['role_id'])) {
                $userData['role_id'] = $data['role_id'];
            }

            // If users table stores role as string
            if (Schema::hasColumn('users', 'role') && isset($data['role'])) {
                $userData['role'] = $data['role'];
            }

            // If is_active column exists, default to true unless provided
            if (Schema::hasColumn('users', 'is_active')) {
                $userData['is_active'] = $request->has('is_active') ? (bool) $request->input('is_active') : true;
            }

            $user = User::create($userData);

            // If roles/permissions are managed via pivot (role->permissions), optionally sync permissions
            // Example: $request->input('permissions') => array of permission ids
            if ($request->filled('permissions') && Schema::hasTable('permission_role') && method_exists(Role::class, 'permissions')) {
                // If role_id exists, sync role permissions (rare to set per-user)
                // More common: assign role to user and manage permissions via role
            }

            DB::commit();

            return redirect()->route('users.index')->with('success', 'User created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Failed to create user: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $roles = Schema::hasTable('roles') ? Role::orderBy('name')->get() : collect();
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'gender' => 'nullable|in:male,female',
            'office_id' => 'nullable|integer|exists:offices,id',
        ];

        if (Schema::hasTable('roles')) {
            $rules['role_id'] = 'nullable|exists:roles,id';
        } else {
            if (Schema::hasColumn('users', 'role')) {
                $rules['role'] = 'nullable|string|max:100';
            }
        }

        if (Schema::hasColumn('users', 'is_active')) {
            $rules['is_active'] = 'nullable|boolean';
        }

        $data = $request->validate($rules);

        DB::beginTransaction();
        try {
            $user->name = $data['name'];
            $user->username = $data['username'] ?? $user->username;
            $user->email = $data['email'];
            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            if (array_key_exists('gender', $data)) {
                $user->gender = $data['gender'];
            }
            if (array_key_exists('office_id', $data)) {
                $user->office_id = $data['office_id'];
            }

            if (Schema::hasColumn('users', 'role_id') && isset($data['role_id'])) {
                $user->role_id = $data['role_id'];
            }

            if (Schema::hasColumn('users', 'role') && isset($data['role'])) {
                $user->role = $data['role'];
            }

            if (Schema::hasColumn('users', 'is_active') && $request->has('is_active')) {
                $user->is_active = (bool) $request->input('is_active');
            }

            $user->save();

            DB::commit();

            return redirect()->route('users.index')->with('success', 'User updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Failed to update user: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->route('users.index')->with('success', 'User deleted.');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Failed to delete user: ' . $e->getMessage()]);
        }
    }
}
