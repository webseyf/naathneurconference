<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(15);
        $roles = User::ROLES;
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = User::ROLES;
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:' . implode(',', array_keys(User::ROLES)),
            'phone' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $user = User::create($validated);

        ActivityLog::record('user_created', "Created administrative account: {$user->email} [{$user->role}]");

        return redirect()->route('admin.users.index')->with('success', 'User account created.');
    }

    public function edit(User $user)
    {
        $roles = User::ROLES;
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:' . implode(',', array_keys(User::ROLES)),
            'phone' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active');

        $user->update($validated);

        ActivityLog::record('user_updated', "Updated administrative account: {$user->email} [{$user->role}]");

        return redirect()->route('admin.users.index')->with('success', 'User account updated.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own active administrative account.');
        }

        $email = $user->email;
        $user->delete();

        ActivityLog::record('user_deleted', "Deleted administrative account: {$email}");

        return redirect()->route('admin.users.index')->with('success', 'User account removed.');
    }
}
