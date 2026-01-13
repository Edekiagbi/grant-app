<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Models\Application;
use App\Models\Grant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationManagementController extends Controller
{
    public function __construct()
    {
        // Middleware will be handled in routes
    }

    public function index(Request $request)
    {
        $query = Application::with(['user', 'grant']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by grant
        if ($request->has('grant_id') && $request->grant_id !== '') {
            $query->where('grant_id', $request->grant_id);
        }

        // Search by applicant name or email
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $applications = $query->latest()->paginate(15);
        $grants = Grant::all();
        $statuses = Application::getStatuses();

        return view('admin.applications.index', compact('applications', 'grants', 'statuses'));
    }

    public function show(Application $application)
    {
        $application->load(['user', 'grant']);
        return view('admin.applications.show', compact('application'));
    }

    public function edit(Application $application)
    {
        $application->load(['user', 'grant']);
        $statuses = Application::getStatuses();
        return view('admin.applications.edit', compact('application', 'statuses'));
    }

    public function update(UpdateApplicationStatusRequest $request, Application $application)
    {
        $request->validated();

        $oldStatus = $application->status;
        $newStatus = $request->status;

        // Update application
        $application->review_notes = $request->review_notes;
        $application->progress = $request->progress;

        // Handle status changes
        if ($newStatus === 'under_review' && $oldStatus === 'submitted') {
            $application->markAsUnderReview();
        } elseif ($newStatus === 'approved') {
            $application->approve($request->review_notes);
        } elseif ($newStatus === 'rejected') {
            $application->reject($request->review_notes);
        } else {
            // Simple status update without notification
            $application->status = $newStatus;
            $application->reviewed_at = now();
            $application->save();
        }

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Application updated successfully.');
    }

    public function approve(Request $request, Application $application)
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $application->approve($request->notes);

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Application approved successfully.');
    }

    public function reject(Request $request, Application $application)
    {
        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $application->reject($request->reason);

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Application rejected successfully.');
    }

    public function startReview(Application $application)
    {
        if ($application->status !== 'submitted') {
            return back()->withErrors(['status' => 'Only submitted applications can be marked as under review.']);
        }

        $application->markAsUnderReview();

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Application marked as under review.');
    }

    public function destroy(Application $application)
    {
        $application->delete();

        return redirect()
            ->route('admin.applications.index')
            ->with('success', 'Application deleted successfully.');
    }

    public function dashboard()
    {
        // Basic stats
        $stats = [
            'total' => Application::count(),
            'submitted' => Application::where('status', 'submitted')->count(),
            'under_review' => Application::where('status', 'under_review')->count(),
            'approved' => Application::where('status', 'approved')->count(),
            'rejected' => Application::where('status', 'rejected')->count(),
        ];

        // Monthly statistics for the last 6 months
        $monthlyStats = Application::selectRaw('
                DATE_FORMAT(submitted_at, "%Y-%m") as month,
                COUNT(*) as total,
                SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected
            ')
            ->where('submitted_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();

        // Grant performance
        $grantPerformance = Application::join('grants', 'applications.grant_id', '=', 'grants.id')
            ->selectRaw('
                grants.title,
                COUNT(*) as total_applications,
                SUM(CASE WHEN applications.status = "approved" THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN applications.status = "rejected" THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN applications.status = "approved" THEN 1 ELSE 0 END) / COUNT(*) * 100 as approval_rate
            ')
            ->groupBy('grants.id', 'grants.title')
            ->orderBy('total_applications', 'desc')
            ->take(5)
            ->get();

        // Recent applications
        $recentApplications = Application::with(['user', 'grant'])
            ->latest()
            ->take(5)
            ->get();

        // Pending reviews (submitted applications that need attention)
        $pendingReviews = Application::with(['user', 'grant'])
            ->where('status', 'submitted')
            ->oldest('submitted_at')
            ->take(3)
            ->get();

        // Total amount statistics
        $amountStats = Application::selectRaw('
            SUM(requested_amount) as total_requested,
            SUM(CASE WHEN status = "approved" THEN requested_amount ELSE 0 END) as total_approved,
            AVG(requested_amount) as average_requested
        ')
            ->first();

        return view('admin.applications.dashboard', compact(
            'stats', 
            'monthlyStats', 
            'grantPerformance', 
            'recentApplications', 
            'pendingReviews', 
            'amountStats'
        ));
    }
}