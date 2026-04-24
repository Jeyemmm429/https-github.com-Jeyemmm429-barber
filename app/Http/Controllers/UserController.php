<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $users = User::with('roles')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $usersWithRoles = $users->map(function (User $user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->roles->first()?->name ?? 'customer',
                'created_at' => $user->created_at->format('M d, Y'),
            ];
        });

        return Inertia::render('Users/Index', [
            'users' => $usersWithRoles,
            'total' => $users->total(),
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:superadmin,admin,customer',
        ]);

        // Prevent removing superadmin role from all users
        if ($user->hasRole('superadmin') && $validated['role'] !== 'superadmin') {
            $otherAdmins = User::whereHas('roles', function ($query) {
                $query->where('name', 'superadmin');
            })->where('id', '!=', $user->id)->exists();

            if (!$otherAdmins) {
                return back()->withErrors([
                    'role' => 'At least one superadmin must exist in the system.',
                ]);
            }
        }

        // Remove all roles and assign new role
        $user->syncRoles([$validated['role']]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "User role updated to {$validated['role']}.",
        ]);

        return back();
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        // Prevent deleting if it's the last superadmin
        if ($user->hasRole('superadmin')) {
            $otherAdmins = User::whereHas('roles', function ($query) {
                $query->where('name', 'superadmin');
            })->where('id', '!=', $user->id)->exists();

            if (!$otherAdmins) {
                return back()->withErrors([
                    'user' => 'Cannot delete the last superadmin user.',
                ]);
            }
        }

        // Prevent deleting your own account
        if ($request->user()->id === $user->id) {
            return back()->withErrors([
                'user' => 'You cannot delete your own account.',
            ]);
        }

        $user->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'User deleted successfully.',
        ]);

        return back();
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:superadmin,admin,customer',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "User {$validated['name']} created successfully with role {$validated['role']}.",
        ]);

        return back();
    }
}