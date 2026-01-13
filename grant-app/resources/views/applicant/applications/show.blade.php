@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('applicant.applications.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Applications
            </a>
        </div>

        <!-- Application Header -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">
                        {{ $application->grant->title ?? 'Unknown Grant' }}
                    </h1>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                        {{ ucfirst($application->grant->type ?? 'unknown') }} Grant
                    </span>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500 mb-1">Application ID</div>
                    <div class="text-lg font-semibold text-gray-900">#{{ $application->id }}</div>
                </div>
            </div>

            <!-- Status Badge -->
            <div class="mb-4">
                @switch($application->status)
                    @case('submitted')
                        <div class="inline-flex items-center px-4 py-2 rounded-lg bg-yellow-50 border border-yellow-200">
                            <i class="fas fa-clock text-yellow-600 mr-2"></i>
                            <span class="text-yellow-800 font-medium">Submitted - Under Review</span>
                        </div>
                        @break
                    @case('under_review')
                        <div class="inline-flex items-center px-4 py-2 rounded-lg bg-purple-50 border border-purple-200">
                            <i class="fas fa-search text-purple-600 mr-2"></i>
                            <span class="text-purple-800 font-medium">Under Review</span>
                        </div>
                        @break
                    @case('approved')
                        <div class="inline-flex items-center px-4 py-2 rounded-lg bg-green-50 border border-green-200">
                            <i class="fas fa-check-circle text-green-600 mr-2"></i>
                            <span class="text-green-800 font-medium">Approved</span>
                        </div>
                        @break
                    @case('rejected')
                        <div class="inline-flex items-center px-4 py-2 rounded-lg bg-red-50 border border-red-200">
                            <i class="fas fa-times-circle text-red-600 mr-2"></i>
                            <span class="text-red-800 font-medium">Rejected</span>
                        </div>
                        @break
                    @default
                        <div class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-50 border border-gray-200">
                            <i class="fas fa-info-circle text-gray-600 mr-2"></i>
                            <span class="text-gray-800 font-medium">{{ ucfirst($application->status) }}</span>
                        </div>
                @endswitch
            </div>

            <!-- Application Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="font-medium text-gray-700">Applied Date:</span>
                    <span class="ml-2 text-gray-600">{{ $application->created_at->format('F d, Y') }}</span>
                </div>
                <div>
                    <span class="font-medium text-gray-700">Last Updated:</span>
                    <span class="ml-2 text-gray-600">{{ $application->updated_at->format('F d, Y') }}</span>
                </div>
                @if($application->amount_requested)
                    <div>
                        <span class="font-medium text-gray-700">Amount Requested:</span>
                        <span class="ml-2 text-gray-900 font-semibold">${{ number_format($application->amount_requested, 2) }}</span>
                    </div>
                @endif
                @if($application->amount_awarded)
                    <div>
                        <span class="font-medium text-gray-700">Amount Awarded:</span>
                        <span class="ml-2 text-green-600 font-semibold">${{ number_format($application->amount_awarded, 2) }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Application Content -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Application Details</h2>
            
            @if($application->purpose)
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Purpose of Application</h3>
                    <div class="prose max-w-none text-gray-600 bg-gray-50 p-4 rounded-lg">
                        {{ nl2br(e($application->purpose)) }}
                    </div>
                </div>
            @endif

            @if($application->notes['project_summary'] ?? null)
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Project Summary</h3>
                    <div class="prose max-w-none text-gray-600 bg-gray-50 p-4 rounded-lg">
                        {{ nl2br(e($application->notes['project_summary'])) }}
                    </div>
                </div>
            @endif

            @if($application->notes['methodology'] ?? null)
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Methodology</h3>
                    <div class="prose max-w-none text-gray-600 bg-gray-50 p-4 rounded-lg">
                        {{ nl2br(e($application->notes['methodology'])) }}
                    </div>
                </div>
            @endif

            @if($application->notes['additional_info'] ?? null)
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Additional Information</h3>
                    <div class="prose max-w-none text-gray-600 bg-gray-50 p-4 rounded-lg">
                        {{ nl2br(e($application->notes['additional_info'])) }}
                    </div>
                </div>
            @endif

            @if(!($application->notes['project_summary'] ?? null) && !($application->notes['methodology'] ?? null) && !($application->notes['additional_info'] ?? null))
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-file-alt text-4xl mb-3"></i>
                    <p>No detailed information provided in this application.</p>
                </div>
            @endif
        </div>

        <!-- Grant Information -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Grant Information</h2>
            
            <div class="space-y-3">
                <div>
                    <span class="font-medium text-gray-700">Grant Title:</span>
                    <span class="ml-2 text-gray-900">{{ $application->grant->title ?? 'Unknown' }}</span>
                </div>
                
                <div>
                    <span class="font-medium text-gray-700">Grant Type:</span>
                    <span class="ml-2 text-gray-900">{{ ucfirst($application->grant->type ?? 'unknown') }}</span>
                </div>
                
                <div>
                    <span class="font-medium text-gray-700">Maximum Amount:</span>
                    <span class="ml-2 text-gray-900">${{ number_format($application->grant->amount ?? 0, 2) }}</span>
                </div>
                
                <div>
                    <span class="font-medium text-gray-700">Application Deadline:</span>
                    <span class="ml-2 text-gray-900">{{ $application->grant->deadline->format('F d, Y') ?? 'Unknown' }}</span>
                </div>
                
                <div>
                    <span class="font-medium text-gray-700">Requirements:</span>
                    <div class="mt-2 text-gray-600 bg-gray-50 p-3 rounded">
                        {{ nl2br(e($application->grant->requirements ?? 'No requirements listed')) }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Notes (if any) -->
        @if($application->admin_notes)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold text-blue-900 mb-3">
                    <i class="fas fa-sticky-note text-blue-600 mr-2"></i>
                    Admin Notes
                </h2>
                <div class="prose max-w-none text-blue-800">
                    {{ nl2br(e($application->admin_notes)) }}
                </div>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex justify-between items-center">
            <a href="{{ route('applicant.applications.index') }}" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-6 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Applications
            </a>
            
            <div class="space-x-3">
                @if($application->status === 'rejected')
                    <a href="{{ route('applicant.applications.create', $application->grant) }}" 
                       class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-6 rounded-lg transition-colors">
                        <i class="fas fa-redo mr-2"></i>
                        Reapply
                    </a>
                @endif
                
                <a href="{{ route('applicant.grants.show', $application->grant) }}" 
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg transition-colors">
                    <i class="fas fa-eye mr-2"></i>
                    View Grant
                </a>
            </div>
        </div>
    </div>
</div>
@endsection