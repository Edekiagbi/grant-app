@extends('layouts.app')

@section('title', 'Available Grants - Unify Grant')
@section('meta-description', 'Browse and discover grant opportunities that match your needs. Filter by category, amount, and deadline. Find the perfect funding for your project.')
@section('og-title', 'Available Grants - Unify Grant')
@section('og-description', 'Explore available grants across education, business, and community categories. Use advanced filtering to find opportunities tailored to your specific needs and eligibility requirements.')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header with Search -->
    <div class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-900">Available Grants</h1>
                    <p class="text-sm text-gray-600">Find funding opportunities that match your needs</p>
                </div>
                
                <!-- Search and Filters -->
                <div class="flex items-center space-x-4">
                    <!-- Search Bar -->
                    <div x-data="{ search: '' }" class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" 
                               x-model="search"
                               placeholder="Search grants..." 
                               class="pl-10 pr-4 w-full md:w-80 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    </div>
                    
                    <!-- Category Filter -->
                    <div x-data="{ category: 'all' }" class="relative">
                        <select x-model="category" class="appearance-none border border-gray-300 rounded-lg py-2 pl-8 pr-10 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                            <option value="all">All Categories</option>
                            <option value="research">Research</option>
                            <option value="education">Education</option>
                            <option value="community">Community</option>
                        </select>
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-filter text-gray-400"></i>
                        </div>
                    </div>
                    
                    <!-- Sort Options -->
                    <div x-data="{ sort: 'deadline' }" class="relative">
                        <select x-model="sort" class="appearance-none border border-gray-300 rounded-lg py-2 pl-8 pr-10 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                            <option value="deadline">Deadline</option>
                            <option value="amount">Amount</option>
                            <option value="newest">Newest</option>
                            <option value="popularity">Popularity</option>
                        </select>
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-sort text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grants Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($grants->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($grants as $grant)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover transition-all duration-300">
                        <div class="relative h-48 bg-gradient-to-br from-{{ $grant->type === 'research' ? 'blue-500 to-indigo-600' : ($grant->type === 'education' ? 'emerald-500 to-teal-600' : 'amber-500 to-orange-600') }} p-4">
                            @if($grant->created_at->diffInDays(now()) <= 7)
                                <div class="absolute top-2 right-2">
                                    <span class="bg-yellow-400 text-xs font-bold px-2 py-1 rounded">NEW</span>
                                </div>
                            @endif
                            <div class="text-white text-center">
                                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-{{ $grant->type === 'research' ? 'microscope' : ($grant->type === 'education' ? 'graduation-cap' : 'hands-helping') }} text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-bold">{{ Str::limit($grant->title, 30) }}</h3>
                                <p class="text-sm text-white/80">{{ ucfirst($grant->type) }}</p>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs text-gray-500 uppercase tracking-wide">{{ ucfirst($grant->type) }}</span>
                                <span class="text-sm font-semibold text-gray-900">{{ ucfirst($grant->type) }}</span>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">
                                {{ Str::limit($grant->description, 100) }}
                            </p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-xs text-gray-500">Amount</span>
                                    <div class="text-lg font-bold text-green-600">${{ number_format($grant->amount, 2) }}</div>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs text-gray-500">Deadline</span>
                                    <div class="text-sm font-semibold {{ $grant->deadline->diffInDays(now()) <= 7 ? 'text-red-600' : 'text-amber-600' }}">
                                        {{ $grant->deadline->format('M d, Y') }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2 mt-4">
                                <a href="{{ route('applicant.grants.show', $grant) }}" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg text-center transition-colors">
                                    View Details
                                </a>
                                <a href="{{ route('applicant.applications.create', $grant) }}" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2 px-4 rounded-lg text-center transition-colors">
                                    Apply Now
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-search text-gray-400 text-5xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No grants available</h3>
                <p class="text-gray-600">There are currently no active grants available. Check back later!</p>
            </div>
        @endif

        <!-- Pagination -->
        @if($grants->hasPages())
            <div class="mt-8">
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-700">
                            Showing {{ $grants->firstItem() }}-{{ $grants->lastItem() }} of {{ $grants->total() }} grants
                        </span>
                        {{ $grants->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Floating Action Button -->
    <div class="fixed bottom-8 right-8 z-20">
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-full p-4 shadow-lg transition-all duration-300 transform hover:scale-110">
            <i class="fas fa-filter mr-2"></i>
            Filter Grants
        </button>
    </div>
</div>
@endsection