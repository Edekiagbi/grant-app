<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicantController extends Controller
{
    public function __construct()
    {
        // Middleware is handled in routes file
    }

    public function dashboard()
    {
        // Get applicant's applications
        $applications = Auth::user()
            ->applications()
            ->with('grant')
            ->latest()
            ->get();

        // Get statistics
        $stats = [
            'total' => Auth::user()->applications()->count(),
            'submitted' => Auth::user()->applications()->where('status', 'submitted')->count(),
            'under_review' => Auth::user()->applications()->where('status', 'under_review')->count(),
            'approved' => Auth::user()->applications()->where('status', 'approved')->count(),
            'rejected' => Auth::user()->applications()->where('status', 'rejected')->count(),
        ];

        // Pass individual variables to match the view expectations
        return view('applicant.dashboard', [
            'applications' => $applications,
            'recentApplications' => $applications->take(5),
            'totalApplications' => $stats['total'],
            'submittedApplications' => $stats['submitted'],
            'underReviewApplications' => $stats['under_review'],
            'approvedApplications' => $stats['approved'],
            'rejectedApplications' => $stats['rejected'],
            'recentActivities' => collect(), // Empty collection for now
        ]);
    }
}