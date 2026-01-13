@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Applications</h1>
                <p class="mt-2 text-gray-600">Track and manage your grant applications</p>
            </div>
            <a href="{{ route('applicant.grants.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Apply for New Grant
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                        <i class="fas fa-file-alt text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Applications</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $applications->total() }}</p>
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
                        <p class="text-2xl font-bold text-gray-900">{{ $applications->where('status', 'submitted')->count() }}</p>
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
                        <p class="text-2xl font-bold text-gray-900">{{ $applications->where('status', 'under_review')->count() }}</p>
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
                        <p class="text-2xl font-bold text-gray-900">{{ $applications->where('status', 'approved')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Application History</h2>
            </div>
            
            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Grant
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Applied Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Amount Requested
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($applications as $application)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $application->grant->title ?? 'Unknown Grant' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ ucfirst($application->grant->type ?? 'unknown') }} Grant
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $application->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @switch($application->status)
                                        @case('submitted')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-clock mr-1"></i>
                                                Submitted
                                            </span>
                                            @break
                                        @case('under_review')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                <i class="fas fa-search mr-1"></i>
                                                Under Review
                                            </span>
                                            @break
                                        @case('approved')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Approved
                                            </span>
                                            @break
                                        @case('rejected')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i>
                                                Rejected
                                            </span>
                                            @break
                                        @default
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ ucfirst($application->status) }}
                                            </span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @if($application->amount_requested)
                                        ${{ number_format($application->amount_requested, 2) }}
                                    @else
                                        <span class="text-gray-400">Not specified</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('applicant.applications.show', $application) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 mr-3 transition-colors">
                                        View
                                    </a>
                                    @if($application->status === 'rejected')
                                        <a href="{{ route('applicant.applications.create', $application->grant) }}" 
                                           class="text-green-600 hover:text-green-900 transition-colors">
                                            Reapply
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    <div class="text-gray-500">
                                        <i class="fas fa-inbox text-4xl mb-3"></i>
                                        <p class="text-lg font-medium">No applications found</p>
                                        <p class="text-sm">Start by applying for available grants.</p>
                                        <a href="{{ route('applicant.grants.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                            Browse Grants
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card View -->
            <div class="lg:hidden">
                @forelse($applications as $application)
                    <div class="border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition-colors">
                        <div class="p-4">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base font-medium text-gray-900 truncate">
                                        {{ $application->grant->title ?? 'Unknown Grant' }}
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        {{ ucfirst($application->grant->type ?? 'unknown') }} Grant
                                    </p>
                                </div>
                                @switch($application->status)
                                    @case('submitted')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-2 flex-shrink-0">
                                            <i class="fas fa-clock mr-1"></i>
                                            Submitted
                                        </span>
                                        @break
                                    @case('under_review')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 ml-2 flex-shrink-0">
                                            <i class="fas fa-search mr-1"></i>
                                            Review
                                        </span>
                                        @break
                                    @case('approved')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 ml-2 flex-shrink-0">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Approved
                                        </span>
                                        @break
                                    @case('rejected')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 ml-2 flex-shrink-0">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Rejected
                                        </span>
                                        @break
                                    @default
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 ml-2 flex-shrink-0">
                                            {{ ucfirst($application->status) }}
                                        </span>
                                @endswitch
                            </div>
                            
                            <div class="grid grid-cols-2 gap-2 mb-3 text-sm">
                                <div>
                                    <span class="text-gray-500">Applied:</span>
                                    <span class="text-gray-900 ml-1">{{ $application->created_at->format('M d, Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Amount:</span>
                                    <span class="text-gray-900 ml-1">
                                        @if($application->amount_requested)
                                            ${{ number_format($application->amount_requested, 0) }}
                                        @else
                                            <span class="text-gray-400">N/A</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex space-x-3">
                                <a href="{{ route('applicant.applications.show', $application) }}" 
                                   class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center py-2 px-4 rounded-lg font-medium transition-colors active:scale-98">
                                    View Details
                                </a>
                                @if($application->status === 'rejected')
                                    <a href="{{ route('applicant.applications.create', $application->grant) }}" 
                                       class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center py-2 px-4 rounded-lg font-medium transition-colors active:scale-98">
                                        Reapply
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-3"></i>
                        <p class="text-lg font-medium">No applications found</p>
                        <p class="text-sm mb-4">Start by applying for available grants.</p>
                        <a href="{{ route('applicant.grants.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
                            Browse Grants
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            @if($applications->hasPages())
                <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
                    {{ $applications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection