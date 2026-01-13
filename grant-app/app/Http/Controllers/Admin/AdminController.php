<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    // Middleware is handled in routes/web.php

    public function dashboard()
    {
        // Basic stats
        $stats = [
            'total' => \App\Models\Application::count(),
            'submitted' => \App\Models\Application::where('status', 'submitted')->count(),
            'under_review' => \App\Models\Application::where('status', 'under_review')->count(),
            'approved' => \App\Models\Application::where('status', 'approved')->count(),
            'rejected' => \App\Models\Application::where('status', 'rejected')->count(),
        ];

        // Recent applications
        $recentApplications = \App\Models\Application::with(['user', 'grant'])
            ->latest()
            ->take(5)
            ->get();

        // Pending reviews
        $pendingReviews = \App\Models\Application::with(['user', 'grant'])
            ->where('status', 'submitted')
            ->oldest('created_at')
            ->take(3)
            ->get();

        // Grant performance
        $grantPerformance = \App\Models\Grant::withCount('applications')
            ->withCount(['applications as approved_count' => function($query) {
                $query->where('status', 'approved');
            }])
            ->withCount(['applications as rejected_count' => function($query) {
                $query->where('status', 'rejected');
            }])
            ->orderBy('applications_count', 'desc')
            ->take(5)
            ->get()
            ->map(function ($grant) {
                $grant->approval_rate = $grant->applications_count > 0 
                    ? round(($grant->approved_count / $grant->applications_count) * 100, 1) 
                    : 0;
                return $grant;
            });

        return view('admin.dashboard', compact(
            'stats', 
            'recentApplications', 
            'pendingReviews', 
            'grantPerformance'
        ));
    }

    public function users()
    {
        $users = User::where('role', 'applicant')
            ->withCount('applications')
            ->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function grants()
    {
        return view('admin.grants');
    }
}