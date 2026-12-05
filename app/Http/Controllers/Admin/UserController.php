<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')
            ->latest()
            ->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['role', 'rentals', 'reservations', 'reviews']);
        return view('admin.users.show', compact('user'));
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id'
        ]);

        // Prevent changing own role
        if ($user->id === auth()->id()) {
            return back()->with('error', __('messages.cannot_change_own_role'));
        }

        $user->update($validated);

        return back()->with('success', __('messages.updated_successfully', ['resource' => 'User role']));
    }
} 