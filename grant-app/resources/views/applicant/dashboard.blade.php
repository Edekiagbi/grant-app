@extends('layouts.app')

@section('title', 'Dashboard - Unify Grant')
@section('meta-description', 'Access your Unify Grant applicant dashboard. Track applications, view progress, and discover new funding opportunities with our intuitive dashboard.')
@section('og-title', 'Applicant Dashboard - Unify Grant')
@section('og-description', 'Manage your grant applications and track progress in real-time. View application status, download documents, and discover new funding opportunities through your personalized dashboard.')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Dashboard Header -->
    <div class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between py-4 sm:py-0 sm:h-16 space-y-3 sm:space-y-0">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Applicant Dashboard</h1>
                    <p class="text-sm text-gray-600">Welcome back, {{ auth()->user()->name }}!</p>
                </div>
                
                <!-- User Actions -->
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <a href="#" class="flex items-center text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="fas fa-user-circle text-lg sm:text-base"></i>
                        <span class="hidden sm:inline ml-2">Profile</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="flex items-center text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="fas fa-sign-out-alt text-lg sm:text-base"></i>
                            <span class="hidden sm:inline ml-2">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Welcome Card -->
                <div class="bg-gradient-to-br from-indigo-600 to-purple-600 text-white rounded-2xl shadow-xl p-4 sm:p-6 mb-6">
                    <div class="flex flex-col sm:flex-row sm:items-center mb-4 sm:mb-6">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mb-3 sm:mb-0 sm:mr-4">
                            <i class="fas fa-rocket text-xl sm:text-3xl"></i>
                        </div>
                        <div class="text-center sm:text-left">
                            <h2 class="text-xl sm:text-2xl font-bold">Welcome to Your Dashboard</h2>
                            <p class="text-indigo-100 text-sm sm:text-base">Track your applications and discover new opportunities</p>
                        </div>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        <div class="text-center bg-white/10 rounded-lg p-3">
                            <div class="text-2xl sm:text-3xl font-bold text-white">{{ $totalApplications }}</div>
                            <p class="text-indigo-100 text-xs sm:text-sm">Total Applications</p>
                        </div>
                        <div class="text-center bg-white/10 rounded-lg p-3">
                            <div class="text-2xl sm:text-3xl font-bold text-green-400">{{ $submittedApplications }}</div>
                            <p class="text-green-100 text-xs sm:text-sm">Submitted</p>
                        </div>
                        <div class="text-center bg-white/10 rounded-lg p-3">
                            <div class="text-2xl sm:text-3xl font-bold text-purple-400">{{ $underReviewApplications }}</div>
                            <p class="text-purple-100 text-xs sm:text-sm">Under Review</p>
                        </div>
                        <div class="text-center bg-white/10 rounded-lg p-3">
                            <div class="text-2xl sm:text-3xl font-bold text-emerald-400">{{ $approvedApplications }}</div>
                            <p class="text-emerald-100 text-xs sm:text-sm">Approved</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Applications -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-clock text-indigo-600 mr-2"></i>
                        Recent Applications
                    </h3>
                    <div class="space-y-4">
                        @forelse($recentApplications as $application)
                            <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-{{ $application->grant->type === 'research' ? 'blue' : ($application->grant->type === 'education' ? 'emerald' : ($application->grant->type === 'community' ? 'amber' : 'purple')) }}-500 rounded-full flex items-center justify-center text-white">
                                            <i class="fas fa-microscope text-sm"></i>
                                        </div>
                                        <div class="ml-3 text-left">
                                            <h4 class="font-medium text-gray-900">{{ $application->grant->title }}</h4>
                                            <p class="text-xs text-gray-500">{{ $application->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $application->status_color }}">
                                            {{ $application->status_icon }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center">No recent applications</p>
                        @endforelse
                        <div class="text-center mt-4">
                            <a href="{{ route('applicant.applications.index') }}" class="text-indigo-600 hover:text-indigo-700 font-medium transition-colors">
                                View All Applications
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Application Status Breakdown -->
                <div class="bg-white rounded-2xl shadow-xl p-4 sm:p-6">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">
                        <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>
                        Application Status
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
                        <!-- Submitted -->
                        <div class="bg-blue-50 rounded-lg p-3 sm:p-4 text-center">
                            <div class="text-2xl sm:text-3xl font-bold text-blue-600">{{ $submittedApplications }}</div>
                            <p class="text-blue-600 text-sm sm:text-base">Submitted</p>
                            <div class="text-xs sm:text-sm text-blue-500 mt-1">{{ $totalApplications > 0 ? number_format($submittedApplications / $totalApplications * 100, 1) : 0 }}% of total</div>
                        </div>
                        
                        <!-- Under Review -->
                        <div class="bg-purple-50 rounded-lg p-3 sm:p-4 text-center">
                            <div class="text-2xl sm:text-3xl font-bold text-purple-600">{{ $underReviewApplications }}</div>
                            <p class="text-purple-600 text-sm sm:text-base">Under Review</p>
                            <div class="text-xs sm:text-sm text-purple-500 mt-1">{{ $totalApplications > 0 ? number_format($underReviewApplications / $totalApplications * 100, 1) : 0 }}% of total</div>
                        </div>
                        
                        <!-- Approved -->
                        <div class="bg-green-50 rounded-lg p-3 sm:p-4 text-center">
                            <div class="text-2xl sm:text-3xl font-bold text-green-600">{{ $approvedApplications }}</div>
                            <p class="text-green-600 text-sm sm:text-base">Approved</p>
                            <div class="text-xs sm:text-sm text-green-500 mt-1">{{ $totalApplications > 0 ? number_format($approvedApplications / $totalApplications * 100, 1) : 0 }}% of total</div>
                        </div>
                        
                        <!-- Rejected -->
                        <div class="bg-red-50 rounded-lg p-3 sm:p-4 text-center">
                            <div class="text-2xl sm:text-3xl font-bold text-red-600">{{ $rejectedApplications }}</div>
                            <p class="text-red-600 text-sm sm:text-base">Rejected</p>
                            <div class="text-xs sm:text-sm text-red-500 mt-1">{{ $totalApplications > 0 ? number_format($rejectedApplications / $totalApplications * 100, 1) : 0 }}% of total</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Grant Categories -->
                <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-layer-group text-indigo-600 mr-2"></i>
                        Grant Categories
                    </h3>
                    <div class="grid grid-cols-1 gap-4">
                        <a href="{{ route('applicant.grants.index') }}" 
                           class="group bg-gradient-to-br from-blue-500 to-indigo-600 text-white rounded-xl p-4 hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mb-2 mx-auto">
                                    <i class="fas fa-search text-2xl"></i>
                                </div>
                                <h4 class="font-medium">Browse All Grants</h4>
                                <p class="text-blue-100">Discover opportunities</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-xl p-4 sm:p-6">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-3 sm:mb-4">
                        <i class="fas fa-bolt text-indigo-600 mr-2"></i>
                        Quick Actions
                    </h3>
                    <div class="grid grid-cols-1 gap-3 sm:gap-4">
                        <a href="{{ route('applicant.grants.index') }}" 
                           class="block bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-colors active:scale-98">
                            <i class="fas fa-plus mr-2"></i>
                            <span>Apply for Grant</span>
                        </a>
                        
                        <a href="{{ route('applicant.grants.index') }}" 
                           class="block bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-colors active:scale-98">
                            <i class="fas fa-search mr-2"></i>
                            <span>Browse Grants</span>
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-history text-indigo-600 mr-2"></i>
                        Recent Activity
                    </h3>
                    <div class="space-y-4">
                        @forelse($recentActivities as $activity)
                            <div class="flex items-start bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                                <div class="flex-shrink-0 w-10 h-10 bg-{{ $activity->type_color ?? 'gray' }}-500 rounded-full flex items-center justify-center">
                                    <i class="{{ $activity->icon ?? 'fas fa-bell' }} text-white"></i>
                                </div>
                                <div class="ml-3 flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $activity->title ?? 'Recent Activity' }}</p>
                                    <p class="text-xs text-gray-500">{{ $activity->description ?? 'System activity recorded' }}</p>
                                    <p class="text-xs text-gray-400">{{ $activity->time_ago ?? 'Just now' }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center">No recent activity</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Floating Action Button -->
        <div class="fixed bottom-4 sm:bottom-8 right-4 sm:right-8 z-20">
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-full p-3 sm:p-4 shadow-lg transition-all duration-300 transform hover:scale-110 active:scale-95">
                <i class="fas fa-plus text-sm sm:text-base"></i>
                <span class="hidden sm:inline ml-2">Apply Now</span>
            </button>
        </div>
    </div>
</div>

@endsection