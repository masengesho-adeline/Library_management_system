<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
                    ->orWhere('student_id', 'like', "%{$request->search}%");
            });
        }

        if ($request->role) {
            $query->role($request->role);
        }

        $users = $query->with('roles')->latest()->paginate(15);
        $roles = Role::all();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        $parents = User::role('parent')->get();

        return view('users.create', compact('roles', 'parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'student_id' => 'nullable|string|max:50|unique:users',
            'grade' => 'nullable|string|max:50',
            'role' => 'required|exists:roles,name',
            'parent_id' => 'nullable|exists:users,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'phone' => $validated['phone'],
            'student_id' => $validated['student_id'],
            'grade' => $validated['grade'],
            'parent_id' => $validated['parent_id'],
        ]);

        $user->assignRole($validated['role']);

        ActivityLog::log('user_created', "User '{$user->name}' was created with role {$validated['role']}", $user);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $parents = User::role('parent')->where('id', '!=', $user->id)->get();

        return view('users.edit', compact('user', 'roles', 'parents'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
            'student_id' => 'nullable|string|max:50|unique:users,student_id,'.$user->id,
            'grade' => 'nullable|string|max:50',
            'role' => 'required|exists:roles,name',
            'parent_id' => 'nullable|exists:users,id',
            'is_active' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $validated['password'] = bcrypt($request->password);
        }

        $user->update($validated);
        $user->syncRoles([$validated['role']]);

        ActivityLog::log('user_updated', "User '{$user->name}' was updated", $user);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        ActivityLog::log('user_deleted', "User '{$user->name}' was deleted", $user);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
