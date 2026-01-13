<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreApplicationRequest;
use App\Models\Grant;
use App\Models\Application;

class ApplicationController extends Controller
{
    public function __construct()
    {
        // Middleware handled in routes
    }

    public function create(Grant $grant)
    {
        if (!$grant->isActive()) {
            abort(404, 'Grant is not active or deadline has passed');
        }

        $existingApplication = Application::where('user_id', request()->user()->id)
            ->where('grant_id', $grant->id)
            ->first();

        if ($existingApplication) {
            return redirect()->route('applicant.dashboard')
                ->with('error', 'You have already applied for this grant');
        }

        return view('applicant.applications.create', compact('grant'));
    }

    public function store(StoreApplicationRequest $request, Grant $grant)
    {
        if (!$grant->isActive()) {
            abort(404, 'Grant is not active or deadline has passed');
        }

        $existingApplication = Application::where('user_id', $request->user()->id)
            ->where('grant_id', $grant->id)
            ->first();

        if ($existingApplication) {
            return redirect()->route('applicant.dashboard')
                ->with('error', 'You have already applied for this grant');
        }

        $validated = $request->validated();

        // Handle document uploads
        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('application_documents', 'public');
                    $documents[] = [
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                        'size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                    ];
                }
            }
        }

        // Prepare application data as JSON
        $applicationData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'institution' => $validated['institution'],
            'department' => $validated['department'],
            'title' => $validated['title'],
            'amount_requested' => $validated['amount_requested'],
            'project_summary' => $validated['project_summary'],
            'methodology' => $validated['methodology'],
            'timeline' => $validated['timeline'],
            'additional_info' => $validated['additional_info'],
            'documents' => $documents,
        ];

        $application = Application::createWithNotifications([
            'user_id' => $request->user()->id,
            'grant_id' => $grant->id,
            'status' => 'submitted',
            'progress' => 0,
            'requested_amount' => $validated['amount_requested'],
            'notes' => $applicationData,
            'submitted_at' => now(),
        ]);

        return redirect()->route('applicant.applications.index')
            ->with('success', 'Your application has been submitted successfully!');
    }

    public function index(Request $request)
    {
        $applications = Application::where('user_id', $request->user()->id)
            ->with('grant')
            ->latest()
            ->paginate(10);

        return view('applicant.applications.index', compact('applications'));
    }

    public function show(Request $request, Application $application)
    {
        if ($application->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        $application->load('grant');

        return view('applicant.applications.show', compact('application'));
    }
}