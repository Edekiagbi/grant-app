@extends('layouts.admin')

@section('title', 'Admin Dashboard - Unify Grant')
@section('meta-description', 'Admin dashboard for managing grants, applications, and users. Access comprehensive analytics, review tools, and system administration features.')
@section('og-title', 'Admin Dashboard - Unify Grant')
@section('og-description', 'Comprehensive admin dashboard for managing Unify Grant platform. Review applications, manage grants, oversee users, and access real-time analytics and reporting tools.')

@section('content')
<div class="min-h-screen bg-gray-100">
    <!-- Admin Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-8">
                    <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-shield-alt text-indigo-600"></i>
                        <span class="text-sm text-gray-600">{{ config('app.name', 'Admin Dashboard') }}</span>
                    </div>
                </div>
                
                <!-- User Menu -->
                <div class="relative">
                    <button @click="dropdownOpen = !dropdownOpen" 
                            class="flex items-center text-gray-600 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-indigo-500 transition-colors">
                        <i class="fas fa-user-circle"></i>
                        <span class="ml-2">{{ auth()->user()->name }}</span>
                        <i class="fas fa-chevron-down ml-1"></i>
                    </button>
                    
                    <div x-show="dropdownOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-100 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         @click.away="dropdownOpen = false"
                         class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-2xl border-0 z-50">
                        <div class="py-2">
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 rounded">
                                <i class="fas fa-tachometer-alt mr-2"></i>
                                Dashboard
                            </a>
                            <a href="{{ route('admin.users') }}" class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 rounded">
                                <i class="fas fa-users mr-2"></i>
                                Users
                            </a>
                            <a href="{{ route('admin.grants') }}" class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 rounded">
                                <i class="fas fa-gift text-gray-600 mr-2"></i>
                                Grants
                            </a>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-2">
                            <a href="{{ route('admin.applications.index') }}" class="block px-4 py-2 text-indigo-700 hover:bg-indigo-50 rounded">
                                <i class="fas fa-file-alt text-gray-600 mr-2"></i>
                                Applications
                            </a>
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 rounded">
                                <i class="fas fa-chart-bar text-gray-600 mr-2"></i>
                                Analytics
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="block">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-gray-700 hover:bg-red-50 rounded text-left">
                                    <i class="fas fa-sign-out-alt text-red-600"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Dashboard Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Overview Cards -->
            <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Total Applications Card -->
                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 text-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-file-alt text-3xl"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-bold">{{ $stats['total_applications'] }}</div>
                            <p class="text-indigo-100">Total Applications</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-indigo-200">{{ $stats['applications_trend'] }}</div>
                    </div>
                </div>

                <!-- Pending Review Card -->
                <div class="bg-gradient-to-br from-purple-500 to-indigo-600 text-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-3xl"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-bold">{{ $stats['pending_review'] }}</div>
                            <p class="text-purple-100">Pending Review</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-purple-200">{{ $stats['pending_review_trend'] }}</div>
                    </div>
                </div>

                <!-- New Users Card -->
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 text-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-3xl"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-bold">{{ $stats['new_users_month'] }}</div>
                            <p class="text-emerald-100">New Users (This Month)</p>
                        </div>
                    </div>
                </div>

                <!-- Revenue Card -->
                <div class="bg-gradient-to-br from-amber-500 to-orange-600 text-white rounded-2xl shadow-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-3xl"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-bold">${{ number_format($stats['total_revenue'], 2) }}</div>
                            <p class="text-amber-100">Total Revenue</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-amber-200">{{ $stats['revenue_trend'] }}</div>
                    </div>
                </div>
            </div>
            </div>

            <!-- Engagement Rate Card -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-chart-line text-3xl"></i>
                    </div>
                    <div>
                        <div class="text-3xl font-bold">78%</div>
                        <p class="text-gray-600">Engagement Rate</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-gray-200">{{ $stats['engagement_trend'] }}</div>
                    </div>
                </div>
            </div>
        </div>
            </div>

            <!-- Recent Activity -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Recent Applications Table -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Recent Applications
                            </h3>
                            <a href="#" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium transition-colors">
                                View All
                            </a>
                        </div>
                    </div>
                    
                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 text-gray-700 uppercase tracking-wider">
                                        <td>Application</td>
                                        <th>Applicant</td>
                                        <td>Grant</td>
                                        <td>Status</td>
                                        <td>Amount</td>
                                        <td>Submitted</td>
                                        <th>Actions</td>
                                    </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($recentApplications->count())
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">No recent applications found</td>
                                    </tr>
                                @else
                                    @foreach($recentApplications as $application)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center">
                                                        <img src="https://picsum.photos/seed/{{ $application->id }}/40/40.jpg" 
                                                             alt="{{ $application->user->name }}" 
                                                             class="w-8 h-8 rounded-full">
                                                    </div>
                                                    <div class="ml-3">
                                                        <div class="font-medium text-gray-900 truncate">{{ $application->user->name }}</div>
                                                        <p class="text-xs text-gray-500">{{ $application->user->email }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <a href="#" class="text-indigo-600 hover:text-indigo-700 font-medium">{{ $application->grant->title }}</a></a>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $application->status_color }}">
                                                    {{ $application->status_icon }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-2xl font-bold text-{{ $application->amount_formatted }}</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $application->submitted_at->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center space-x-2">
                                                    <button onclick="openModal({{ id: 'view-{{ $application->id }}' }})" 
                                                            class="text-indigo-600 hover:text-indigo-700 text-sm font-medium px-3 py-1 rounded transition-colors">
                                                        <i class="fas fa-eye"></i>
                                                    View
                                                    </button>
                                                    <button onclick="openModal({{ id: 'approve-{{ $application->id }}' }})" 
                                                            class="text-green-600 hover:text-green-700 text-sm font-medium px-3 py-1 rounded transition-colors">
                                                        <i class="fas fa-check"></i>
                                                        Approve
                                                    </button>
                                                    <button onclick="openModal({{ id: 'reject-{{ $application->id }}' }})" 
                                                            class="text-red-600 hover:text-red-700 text-sm font-medium px-3 py-1 rounded transition-colors">
                                                        <i class="fas fa-times"></i>
                                                        Reject
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

        <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <div class="flex justify-between">
                        <a href="#" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg transition-colors">
                            <i class="fas fa-download mr-2"></i>
                            Export Applications
                        </a>
                        <a href="#" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2 px-6 rounded-lg transition-colors">
                            <i class="fas fa-file-export mr-2"></i>
                            Export Report
                        </a>
                        <a href="#" class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-6 rounded-lg transition-colors">
                            <i class="fas fa-chart-line mr-2"></i>
                            Analytics
                        </a>
                    </div>
                </div>
            </div>

                <!-- Application Processing Modal -->
                <div id="view-1" x-data="{ show: false }" 
                     x-show="show" 
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75">
                    <div class="bg-white rounded-lg p-8 max-w-4xl mx-4">
                        <div class="text-center">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">
                                Application Details
                            </h3>
                        </div>
                        <button onclick="show = false" class="mt-6 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                            Close
                        </button>
                    </div>
                </div>

                <!-- Approval Modal -->
                <div id="approve-1" x-data="{ show: false }" 
                     x-show="show" 
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75">
                    <div class="bg-white rounded-lg p-8 max-w-4xl mx-4">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-check-circle text-4xl text-green-600"></i>
                            </div>
                            <h3 class="text-xl font-bold text-green-800 mb-4">Application Approved!</h3>
                            <p class="text-green-600">The application has been approved successfully.</p>
                        </div>
                        <button onclick="show = false" class="mt-6 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                            Close
                        </button>
                    </div>
                </div>

                <!-- Rejection Modal -->
                <div id="reject-1" x-data="{ show: false }" 
                     x-show="show" 
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75">
                    <div class="bg-white rounded-lg p-8 max-w-4xl mx-4">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-times-circle text-4xl text-red-600"></i>
                            </div>
                            <h3 class="text-xl font-bold text-red-800 mb-4">Application Rejected</h3>
                            <p class="text-red-600">The application did not meet requirements.</p>
                        </div>
                        <div class="mt-4">
                            <p class="text-red-600 mb-4">Reason: {{ $reason }}</p>
                        </div>
                        <button onclick="show = false" class="mt-6 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                            Close
                        </button>
                    </div>
                </div>

                <!-- Review Modal -->
                <div id="review-1" x-data="{ show: false }" 
                     x-show="show" 
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75">
                    <div class="bg-white rounded-lg p-8 max-w-4xl mx-4">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-search text-4xl text-purple-600"></i>
                            </div>
                            <h3 class="text-xl font-bold text-purple-800 mb-4">Start Review</h3>
                            <p class="text-purple-600">The application is now under review.</p>
                        </div>
                        <div class="mt-4">
                            <div class="text-purple-600 mb-4">Deadline: {{ $deadline }}</p>
                        </div>
                        <div class="mt-4">
                            <p class="text-purple-600">Target completion: 3-5 business days</p>
                        </div>
                        <button onclick="show = false" class="mt-6 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg transition-colors">
                            Close
                        </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            </div>
    </div>

    <!-- Stats Section -->
    <div class="lg:col-span-1 space-y-6">
                <!-- Application Status Chart -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>
                        Application Status Overview
                    </h3>
                    <div class="h-64 w-full">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <!-- Revenue Chart -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-chart-line text-indigo-600 mr-2"></i>
                        Revenue Overview
                    </h3>
                    <div class="h-64 w-full">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- User Growth Chart -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-user-chart text-indigo-600 mr-2"></i>
                        User Growth
                    </h3>
                    <div class="h-64 w-full">
                        <canvas id="userGrowthChart"></canvas>
                    </div>
                </div>
            </div>

                <!-- Grant Performance -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-trophy text-indigo-600 mr-2"></i>
                        Grant Performance
                    </h3>
                    <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">Most Popular Grants</span>
                                <a href="#" class="text-indigo-600 hover:text-indigo-700 font-medium">View All</a>
                            </div>
                                <span class="text-sm text-gray-500">{{ $topGrant->title }} Applications</span>
                            </div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="text-sm text-gray-500">Success Rate</span>
                                <div class="text-green-600 font-medium">{{ $topGrant->success_rate }}%</div>
                            </div>
                        </div>
                        <div class="text-sm text-gray-500">Total Awarded</span>
                                <div class="text-green-600 font-bold">${{ number_format($topGrant->amount_awarded) }}</div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Log -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-history text-indigo-600 mr-2"></i>
                        Recent Activity Log
                    </h3>
                    <div class="bg-white rounded-lg p-4">
                        <div class="space-y-3">
                            <div class="flex items-start space-y-3">
                                <div class="flex-shrink-0 w-8 h-8 text-gray-400 rounded-lg flex items-center">
                                    <i class="fas fa-check-circle text-green-500"></i>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-medium text-gray-900">{{ $activity->action }}</p>
                                        <span class="text-xs text-gray-500">{{ $activity->user }}</span>
                                    <span class="text-xs text-gray-400">{{ $activity->time }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-bolt text-indigo-600 mr-2"></i>
                        Quick Actions
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <a href="#" class="block bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-colors">
                            <i class="fas fa-user-plus mr-2"></i>
                            <span>Create Grant</span>
                        </a>
                        <a href="#" class="block bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-colors">
                            <span>Import Grant</span>
                        </a>
                        <a href="#" class="block bg-purple-600 hover:bg-purple-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-colors">
                            <span>Send Notifications</span>
                        </a>
                        <a href="#" class="block bg-red-600 hover:bg-red-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-colors">
                            <span>System Maintenance</span>
                        </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- System Health -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-server text-indigo-600 mr-2"></i>
                        System Health
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 text-green-400 rounded-lg flex items-center">
                                <i class="fas fa-check-circle text-green-600"></i>
                                    <span class="ml-3">
                                        <span class="text-sm font-medium text-gray-900">Database</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm text-green-500">Optimized</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 text-yellow-400 rounded-lg flex items-center">
                                <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                                    <span class="ml-3">
                                        <span class="text-sm font-medium text-gray-900">Server Load</span>
                                    <span class="text-yellow-600">High</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 text-blue-400 rounded-lg flex items-center">
                                <i class="fas fa-info-circle text-blue-400"></i>
                                    <span class="ml-3">
                                        <span class="text-sm font-medium text-gray-900">API Response</span>
                                    <span class="text-green-500">Good</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                        
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 text-gray-400 rounded-lg flex items-center">
                                <i class="fas fa-code text-gray-400"></i>
                                    <span class="ml-3">
                                        <span class="text-sm font-medium text-gray-900">Cache</span>
                                    <span class="text-green-500">Fast</span>
                                    </span>
                                </div>
                        </div>
                    </div>
                        </div>
                        
                        <div class="mt-2 flex justify-center">
                            <span class="text-sm text-gray-500">Uptime: 99.9%</span>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
            </div>

            <!-- Notifications Bell -->
            <div class="flex items-start">
                <div class="relative">
                    <div class="w-3 h-3 bg-red-500 rounded-full flex items-center justify-center">
                        <div class="absolute -top-0 right-0 w-2 h-2 bg-red-600 rounded-full flex items-center justify-center animate-pulse">
                            <span class="animate-ping">•</span>
                        </div>
                        <div class="absolute inset-y-0 right-0 w-2 h-2 bg-red-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-bell text-white"></i>
                        </div>
                        <span class="absolute -top-0 left-0 w-2 h-2 bg-white rounded-full flex items-center justify-center">
                            <span class="absolute top-0 right-0 w-2 h-2 bg-white rounded-full flex items-center justify-center animate-bounce">
                                <span class="animate-ping">•</span>
                                </div>
                            <span class="absolute -top-0 left-0 w-2 h-2 bg-white rounded-full flex items-center justify-center">
                                <span class="absolute top-0 left-0 w-2 h-2 bg-white rounded-full flex items-center justify-center">
                                    <i class="fas fa-exclamation-circle text-gray-400"></i>
                                <span class="absolute top-0 right-0 w-2 h-2 bg-white rounded-full flex items-center justify-center">
                                    <span class="text-xs text-gray-500">3 new</span>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="absolute -top-0 left-0 w-2 h-2 bg-white rounded-full flex items-center justify-center">
                            <span class="text-xs text-gray-500">Just now</span>
                                </div>
                        </div>
                    </div>
                        <div class="ml-8 text-gray-500">
                            <span class="text-xs text-gray-500">12 new notifications</span>
                        </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
</div>
@endsection

<script>
// Mock data for demonstration
const mockData = {
    recentApplications: [
        {
            id: 1,
            user: { id: 1, name: 'John Doe', email: 'john@example.com' },
            grant: { id: 1, title: 'Medical Research Grant', type: 'research' },
            amount_requested: 45000, status: 'approved', 
            created_at: '2026-01-15 10:30:45', submitted_at: '2026-01-14:22:30:45'
        },
        {
            id: 2, user: { id: 2, name: 'Jane Smith', email: 'jane@example.com' },
            grant: { id: 2, title: 'Student Excellence Scholarship', type: 'education' },
            amount_requested: 7500, status: 'under_review', 
            created_at: '2026-01-20:15:30:45', submitted_at: '2026-01-20:10:30:45'
        }
        // ... more applications
    ],
    topGrant: { 
        id: 3, title: 'Tech Innovation Grant', type: 'research' },
        applications_count: 12, success_rate: 92 },
        title: 'Tech Innovation Grant', amount: 100000, type: 'research'
    }
    ],
    totalApplications: 127,
    newUsersMonth: 15,
    engagementRate: 0.78,
    revenueTrend: '+15%',
    revenue: 125000,
    approvedApplications: 29,
    pendingReview: 3,
    submittedApplications: 95,
    underReviewApplications: 3
    },
    rejectedApplications: 0
}

// Initialize charts
document.addEventListener('DOMContentLoaded', function() {
    initCharts();
});

function initCharts() {
    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Submitted', 'Under Review', 'Approved', 'Rejected'],
            datasets: [mockData.stats.submittedApplications, mockData.stats.underReviewApplications, mockData.stats.approvedApplications, mockData.stats.rejectedApplications]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                    position: 'bottom'
                }
            }
        }
    });

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [5000, 8000, 12000, 16000, 21000, 25000]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false,
                    position: 'top'
                }
            }
        }
    });

    // User Growth Chart
    const growthCtx = document.getElementById('userGrowthChart').getContext('2d');
    new Chart(growthCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [50, 65, 80, 120]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false,
                    position: 'bottom'
                }
            }
        }
    });
}

// Activity Log
const activityLog = [
    { id: 1, type: 'application_submitted', user: 'John Doe', action: 'submitted', details: 'Grapp: 1', time: '2 hours ago' },
    { id: 2, type: 'application_approved', user: 'Jane Smith', action: 'approved', details: 'Grapp: 1', amount: 75000, time: '5 days ago' },
    // ... more activities
];
</script>
</script>
@endsection