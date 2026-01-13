<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application #{{ $application->id }} - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Mobile-specific styles */
        body {
            overflow-x: hidden;
        }
        
        img {
            max-width: 100%;
            height: auto;
        }
        
        /* Responsive touch targets */
        .touch-target {
            min-height: 44px;
            min-width: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Mobile navigation */
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        
        .mobile-menu.active {
            transform: translateX(0);
        }
        
        /* Responsive text */
        @media (max-width: 767px) {
            body {
                font-size: 16px;
            }
        }
        
        /* Responsive containers */
        @media (max-width: 767px) {
            .container-responsive {
                max-width: 100%;
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
        
        /* Stacking flex on mobile */
        @media (max-width: 767px) {
            .stack-mobile {
                flex-direction: column !important;
            }
            
            .stack-mobile > * {
                width: 100%;
            }
        }
        
        /* Responsive buttons */
        @media (max-width: 767px) {
            .btn-responsive {
                padding: 0.75rem 1rem;
                font-size: 1rem;
            }
        }
        
        /* Responsive cards */
        @media (max-width: 767px) {
            .card-responsive {
                margin: 0.5rem;
                padding: 1rem;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Admin Navigation -->
    <nav class="bg-gray-800 text-white shadow-lg">
        <div class="container-responsive max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <h1 class="text-xl font-bold">Grant Admin</h1>
                    
                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition touch-target">Dashboard</a>
                        <a href="{{ route('admin.applications.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition touch-target">Applications</a>
                        <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition touch-target">Users</a>
                        <a href="{{ route('admin.grants.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition touch-target">Grants</a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-sm">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 bg-red-600 rounded text-sm hover:bg-red-700 transition touch-target">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                    
                    <!-- Mobile menu button -->
                    <button id="mobile-menu-btn" class="md:hidden touch-target p-2 rounded-md hover:bg-gray-700">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="mobile-menu fixed inset-y-0 left-0 w-64 bg-gray-800 text-white z-50 md:hidden">
            <div class="p-4">
                <button id="close-menu" class="touch-target p-2 rounded-md hover:bg-gray-700 mb-4">
                    <i class="fas fa-times text-xl"></i>
                </button>
                
                <div class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-3 rounded-md text-sm font-medium hover:bg-gray-700 transition touch-target">Dashboard</a>
                    <a href="{{ route('admin.applications.index') }}" class="block px-3 py-3 rounded-md text-sm font-medium hover:bg-gray-700 transition touch-target">Applications</a>
                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-3 rounded-md text-sm font-medium hover:bg-gray-700 transition touch-target">Users</a>
                    <a href="{{ route('admin.grants.index') }}" class="block px-3 py-3 rounded-md text-sm font-medium hover:bg-gray-700 transition touch-target">Grants</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-responsive max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.applications.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 transition touch-target">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Applications
            </a>
        </div>

        <!-- Application Header -->
        <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start">
                <div class="mb-4 sm:mb-0">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Application #{{ $application->id }}</h1>
                    <p class="text-gray-600">Submitted by {{ $application->user->name }} on {{ $application->created_at->format('M d, Y H:i A') }}</p>
                </div>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-4">
                    <div class="text-center">
                        <span class="text-sm text-gray-500">Status</span>
                        <div class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                            @if ($application->status === 'submitted') bg-yellow-100 text-yellow-800
                            @elseif ($application->status === 'under_review') bg-blue-100 text-blue-800
                            @elseif ($application->status === 'approved') bg-green-100 text-green-800
                            @elseif ($application->status === 'rejected') bg-red-100 text-red-800
                            @endif">
                            {{ ucwords(str_replace('_', ' ', $application->status)) }}
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <span class="text-sm text-gray-500">Progress</span>
                        <div class="text-lg font-bold text-gray-900">{{ $application->progress }}%</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Application Details -->
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Application Details</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                <h3 class="font-medium text-gray-900 mb-2">Applicant Information</h3>
                                <div class="space-y-2">
                                    <p><strong>Name:</strong> {{ $application->user->name ?? 'N/A' }}</p>
                                    <p><strong>Email:</strong> {{ $application->user->email ?? 'N/A' }}</p>
                                    <p><strong>Phone:</strong> {{ $application->notes['phone'] ?? 'N/A' }}</p>
                                    <p><strong>Institution:</strong> {{ $application->notes['institution'] ?? 'N/A' }}</p>
                                    <p><strong>Department:</strong> {{ $application->notes['department'] ?? 'N/A' }}</p>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="font-medium text-gray-900 mb-2">Grant Information</h3>
                                <div class="space-y-2">
                                    <p><strong>Grant Title:</strong> {{ $application->grant->title }}</p>
                                    <p><strong>Amount Requested:</strong> ${{ number_format($application->requested_amount ?? 0, 2) }}</p>
                                    <p><strong>Application Title:</strong> {{ $application->notes['title'] ?? 'N/A' }}</p>
                                </div>
                            </div>
                    </div>
                    
                    <div class="mt-6">
                        <h3 class="font-medium text-gray-900 mb-2">Project Summary</h3>
                        <p class="text-gray-600">{{ $application->notes['project_summary'] ?? 'N/A' }}</p>
                    </div>
                    
                    <div class="mt-6">
                        <h3 class="font-medium text-gray-900 mb-2">Methodology</h3>
                        <p class="text-gray-600">{{ $application->notes['methodology'] ?? 'N/A' }}</p>
                    </div>
                    
                    <div class="mt-6">
                        <h3 class="font-medium text-gray-900 mb-2">Timeline</h3>
                        <p class="text-gray-600">{{ $application->notes['timeline'] ?? 'N/A' }}</p>
                    </div>
                    
                    <div class="mt-6">
                        <h3 class="font-medium text-gray-900 mb-2">Additional Information</h3>
                        <p class="text-gray-600">{{ $application->notes['additional_info'] ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Progress Timeline -->
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Progress Timeline</h2>
                    
                    <!-- Progress Bar -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">Progress</span>
                            <span class="text-sm font-bold text-gray-900">{{ $application->progress }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-4">
                            <div class="bg-blue-600 h-4 rounded-full transition-all duration-500" style="width: {{ $application->progress }}%"></div>
                        </div>
                    </div>

                    <!-- Timeline Events -->
                    <div class="space-y-4">
                        <div class="flex">
                            <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900">Application Submitted</p>
                                <p class="text-xs text-gray-500">{{ $application->submitted_at ? $application->submitted_at->format('M d, Y H:i A') : $application->created_at->format('M d, Y H:i A') }}</p>
                            </div>
                        </div>
                        
                        @if ($application->reviewed_at)
                            <div class="flex">
                                <div class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">Review Started</p>
                                    <p class="text-xs text-gray-500">{{ $application->reviewed_at ? $application->reviewed_at->format('M d, Y H:i A') : 'N/A' }}</p>
                                </div>
                            </div>
                        @endif
                        
                        @if ($application->status === 'approved')
                            <div class="flex">
                                <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">Application Approved</p>
                                    <p class="text-xs text-gray-500">{{ $application->reviewed_at ? $application->reviewed_at->format('M d, Y H:i A') : 'N/A' }}</p>
                                </div>
                            </div>
                        @endif
                        
                        @if ($application->status === 'rejected')
                            <div class="flex">
                                <div class="flex-shrink-0 w-2 h-2 bg-red-500 rounded-full mt-2"></div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">Application Rejected</p>
                                    <p class="text-xs text-gray-500">{{ $application->reviewed_at ? $application->reviewed_at->format('M d, Y H:i A') : 'N/A' }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                @if ($application->status === 'under_review')
                    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 card-responsive">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
                        <div class="space-y-3">
                            <form method="POST" action="{{ route('admin.applications.approve', $application) }}" 
                                  onsubmit="return confirm('Approve this application?')">
                                @csrf
                                <button type="submit" class="w-full px-4 py-3 bg-green-600 text-white rounded-md hover:bg-green-700 transition touch-target btn-responsive">
                                    <i class="fas fa-check mr-2"></i> Approve Application
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('admin.applications.reject', $application) }}" 
                                  onsubmit="return confirm('Reject this application?')">
                                @csrf
                                <button type="submit" class="w-full px-4 py-3 bg-red-600 text-white rounded-md hover:bg-red-700 transition touch-target btn-responsive">
                                    <i class="fas fa-times mr-2"></i> Reject Application
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Edit Status -->
                <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 card-responsive">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Update Status</h2>
                    <form method="POST" action="{{ route('admin.applications.update', $application) }}">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4">
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                    <option value="submitted" {{ $application->status === 'submitted' ? 'selected' : '' }}>Submitted</option>
                                    <option value="under_review" {{ $application->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                                    <option value="approved" {{ $application->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="progress" class="block text-sm font-medium text-gray-700 mb-2">Progress (%)</label>
                                <input type="number" name="progress" id="progress" min="0" max="100" value="{{ $application->progress }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <div>
                                <label for="review_notes" class="block text-sm font-medium text-gray-700 mb-2">Review Notes</label>
                                <textarea name="review_notes" id="review_notes" rows="4" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">{{ $application->review_notes ?? '' }}</textarea>
                            </div>
                            
                            <button type="submit" class="w-full px-4 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition touch-target btn-responsive">
                                <i class="fas fa-save mr-2"></i> Update Status
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Review Notes -->
                @if ($application->review_notes)
                    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6 card-responsive">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Review Notes</h2>
                        <p class="text-gray-600">{{ $application->review_notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMenuBtn = document.getElementById('close-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.add('active');
        });
        
        closeMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                mobileMenu.classList.remove('active');
            }
        });
    </script>
</body>
</html>