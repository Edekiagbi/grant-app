<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GrantManagementController extends Controller
{
    public function __construct()
    {
        // Admin middleware handled in routes
    }

    public function index(): View
    {
        $grants = Grant::withCount('applications')
            ->withCount(['applications as approved_count' => function($query) {
                $query->where('status', 'approved');
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.grants.index', compact('grants'));
    }

    public function create(): View
    {
        return view('admin.grants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:research,education,community',
            'amount' => 'required|numeric|min:0',
            'requirements' => 'required|string',
            'deadline' => 'required|date|after:today',
            'is_active' => 'sometimes|boolean',
        ]);

        $grant = Grant::create($validated);

        return redirect()->route('admin.grants.index')
            ->with('success', 'Grant created successfully.');
    }

    public function show(Grant $grant): View
    {
        $grant->load(['applications.user', 'applications' => function($query) {
            $query->latest();
        }]);

        $stats = [
            'total' => $grant->applications()->count(),
            'submitted' => $grant->applications()->where('status', 'submitted')->count(),
            'under_review' => $grant->applications()->where('status', 'under_review')->count(),
            'approved' => $grant->applications()->where('status', 'approved')->count(),
            'rejected' => $grant->applications()->where('status', 'rejected')->count(),
        ];

        return view('admin.grants.show', compact('grant', 'stats'));
    }

    public function edit(Grant $grant): View
    {
        return view('admin.grants.edit', compact('grant'));
    }

    public function update(Request $request, Grant $grant)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:research,education,community',
            'amount' => 'required|numeric|min:0',
            'requirements' => 'required|string',
            'deadline' => 'required|date|after:today',
            'status' => 'required|in:active,inactive,closed',
            'is_active' => 'sometimes|boolean',
        ]);

        $grant->update($validated);

        return redirect()->route('admin.grants.index')
            ->with('success', 'Grant updated successfully.');
    }

    public function toggle(Grant $grant)
    {
        $grant->update(['is_active' => !$grant->is_active]);
        
        $status = $grant->is_active ? 'activated' : 'deactivated';
        
        return back()->with('success', "Grant {$status} successfully.");
    }

    public function destroy(Grant $grant)
    {
        // Check if grant has applications
        if ($grant->applications()->exists()) {
            return back()->with('error', 'Cannot delete grant with existing applications.');
        }

        $grant->delete();

        return redirect()->route('admin.grants.index')
            ->with('success', 'Grant deleted successfully.');
    }
}