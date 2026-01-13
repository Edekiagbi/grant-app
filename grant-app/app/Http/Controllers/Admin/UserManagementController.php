<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    public function __construct()
    {
        // Admin middleware handled in routes
    }

    public function index(): View
    {
        $users = User::withCount('applications')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $user->load(['applications.grant', 'applications' => function($query) {
            $query->latest();
        }]);

        $stats = [
            'total' => $user->applications()->count(),
            'submitted' => $user->applications()->where('status', 'submitted')->count(),
            'under_review' => $user->applications()->where('status', 'under_review')->count(),
            'approved' => $user->applications()->where('status', 'approved')->count(),
            'rejected' => $user->applications()->where('status', 'rejected')->count(),
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,applicant',
            'status' => 'sometimes|in:active,inactive',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin() && $user->id === Auth::user()->id) {
            return back()->with('error', 'You cannot delete your own admin account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}