<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of users with filters and search.
     */
    public function index(Request $request)
    {

        

        $query = User::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->role($request->input('role'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Sorting
        $sortField = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortField, $sortOrder);

        $users = $query->paginate(15)->appends($request->query());
        $roles = Role::all();
        $statuses = ['active' => 'Active', 'pending' => 'Pending', 'inactive' => 'Inactive'];

        return view('users.index', compact('users', 'roles', 'statuses', ));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {

        $roles = Role::all(); // Fetch all roles for the role assignment dropdown
        $statuses = ['active' => 'Active', 'pending' => 'Pending', 'inactive' => 'Inactive']; // Define possible statuses

        return view('users.create', compact('roles', 'statuses')); // Pass roles and statuses to the view for form dropdowns
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['status'] = $request->input('status', 'pending');

        $user = User::create($data);

        // Assign roles
        if ($request->filled('roles')) {
            $user->roles()->sync($request->input('roles'));
        }

        // Log activity
        $logger = new ActivityLogger();
        $logger->causedBy(auth()->user())
               ->performedOn($user)
               ->log('created');

        return redirect()->route('users.show', $user)
                        ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $user->load('roles', 'permissions');
        $activities = ActivityLog::where('subject_id', $user->id)
            ->where('subject_type', User::class)
            ->latest()
            ->limit(20)
            ->get();

        return view('users.show', compact('user', 'activities'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        $userRoles = $user->roles->pluck('id')->toArray();
        $statuses = ['active' => 'Active', 'pending' => 'Pending', 'inactive' => 'Inactive'];

        return view('users.edit', compact('user', 'roles', 'userRoles', 'statuses'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        // Only hash password if it's provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        // Sync roles
        if ($request->filled('roles')) {
            $user->roles()->sync($request->input('roles'));
        }

        // Log activity
        $logger = new ActivityLogger();
        $logger->causedBy(auth()->user())
               ->performedOn($user)
               ->log('updated');

        return redirect()->route('users.show', $user)
                        ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Log activity before deletion
        $logger = new ActivityLogger();
        $logger->causedBy(auth()->user())
               ->performedOn($user)
               ->log('deleted');

        $user->delete();

        return redirect()->route('users.index')
                        ->with('success', 'User deleted successfully.');
    }

    /**
     * Bulk delete users.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
        ]);

        User::whereIn('id', $request->input('user_ids'))->delete();

        return redirect()->route('users.index')
                        ->with('success', count($request->input('user_ids')) . ' users deleted successfully.');
    }

    /**
     * Bulk assign roles to users.
     */
    public function bulkAssignRole(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        $role = Role::findById($request->input('role_id'));
        User::whereIn('id', $request->input('user_ids'))->each(function ($user) use ($role) {
            $user->assignRole($role);
        });

        return redirect()->route('users.index')
                        ->with('success', 'Role assigned to selected users.');
    }

    /**
     * Bulk update user status.
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'status' => 'required|in:active,pending,inactive',
        ]);

        User::whereIn('id', $request->input('user_ids'))
            ->update(['status' => $request->input('status')]);

        return redirect()->route('users.index')
                        ->with('success', 'User status updated successfully.');
    }

    /**
     * Export users to CSV.
     */
    public function export(Request $request)
    {
        $query = User::query();

        // Apply filters from request
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        if ($request->filled('role')) {
            $query->role($request->input('role'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $users = $query->get();

        $csv = "Name,Email,Status,Roles,Created At\n";

        foreach ($users as $user) {
            $roles = $user->roles->pluck('name')->implode('; ');
            $csv .= "\"{$user->name}\",\"{$user->email}\",\"{$user->status}\",\"{$roles}\",\"{$user->created_at->format('Y-m-d')}\"\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="users_' . now()->format('Y-m-d_His') . '.csv"');
    }
}
