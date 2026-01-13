@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
            <p class="mt-2 text-gray-600">Manage grants, applications, and users</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                        <i class="fas fa-file-alt text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Applications</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Submitted</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['submitted'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                        <i class="fas fa-search text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Under Review</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['under_review'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Approved</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['approved'] }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-100 rounded-lg p-3">
                        <i class="fas fa-times-circle text-red-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Rejected</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['rejected'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Pending Reviews -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Pending Reviews</h2>
                        <a href="{{ route('admin.applications.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">View All</a>
                    </div>
                </div>
                <div class="p-6">
                    @if($pendingReviews->count() > 0)
                        <div class="space-y-4">
                            @foreach($pendingReviews as $application)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <div class="flex items-center">
                                            <div>
                                                <h3 class="text-sm font-medium text-gray-900">
                                                    {{ $application->user->name ?? 'Unknown User' }}
                                                </h3>
                                                <p class="text-sm text-gray-500">
                                                    {{ $application->grant->title ?? 'Unknown Grant' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-gray-500">
                                            {{ $application->created_at->format('M d, Y') }}
                                        </span>
                                        <a href="{{ route('admin.applications.show', $application) }}" 
                                           class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium py-1 px-3 rounded">
                                            Review
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-clipboard-check text-4xl mb-3"></i>
                            <p class="text-lg font-medium">No pending reviews</p>
                            <p class="text-sm">All applications have been processed.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('admin.applications.index') }}" 
                           class="block w-full text-left bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-medium py-3 px-4 rounded-lg transition-colors">
                            <i class="fas fa-file-alt mr-2"></i>
                            Manage Applications
                        </a>
                        <a href="{{ route('admin.users.index') }}" 
                           class="block w-full text-left bg-green-50 hover:bg-green-100 text-green-700 font-medium py-3 px-4 rounded-lg transition-colors">
                            <i class="fas fa-users mr-2"></i>
                            Manage Users
                        </a>
                        <a href="{{ route('admin.grants.index') }}" 
                           class="block w-full text-left bg-purple-50 hover:bg-purple-100 text-purple-700 font-medium py-3 px-4 rounded-lg transition-colors">
                            <i class="fas fa-gift mr-2"></i>
                            Manage Grants
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Applications & Grant Performance -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Applications -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Recent Applications</h2>
                </div>
                <div class="p-6">
                    @if($recentApplications->count() > 0)
                        <div class="space-y-3">
                            @foreach($recentApplications as $application)
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $application->user->name ?? 'Unknown User' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $application->grant->title ?? 'Unknown Grant' }} • {{ $application->created_at->format('M d, Y') }}
                                        </p>
                                    </div>
                                    <div>
                                        @switch($application->status)
                                            @case('submitted')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    Submitted
                                                </span>
                                                @break
                                            @case('under_review')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                    Under Review
                                                </span>
                                                @break
                                            @case('approved')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Approved
                                                </span>
                                                @break
                                            @case('rejected')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    Rejected
                                                </span>
                                                @break
                                        @endswitch
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p class="text-lg font-medium">No applications yet</p>
                            <p class="text-sm">Applications will appear here once submitted.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Grant Performance -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Grant Performance</h2>
                </div>
                <div class="p-6">
                    @if($grantPerformance->count() > 0)
                        <div class="space-y-3">
                            @foreach($grantPerformance as $grant)
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $grant->title }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $grant->applications_count }} applications
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $grant->approval_rate }}%
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            approval rate
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p class="text-lg font-medium">No grant data</p>
                            <p class="text-sm">Grant performance will appear here once applications are submitted.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection