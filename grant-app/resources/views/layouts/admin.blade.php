<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Unify Grant') }} - @yield('title')</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <h1 class="text-xl font-bold text-indigo-600">
                                <i class="fas fa-shield-alt mr-2"></i>
                                Admin Panel
                            </h1>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- User Menu -->
                        <div class="relative">
                            <button type="button" 
                                    class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    id="user-menu-button"
                                    aria-expanded="false"
                                    aria-haspopup="true">
                                <span class="sr-only">Open user menu</span>
                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                    <span class="text-indigo-600 font-medium">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                </div>
                                <span class="ml-3 text-gray-700 text-sm font-medium">
                                    {{ auth()->user()->name }}
                                </span>
                                <i class="fas fa-chevron-down ml-2 text-gray-400"></i>
                            </button>
                            
                            <!-- Dropdown menu -->
                            <div class="hidden origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 divide-y divide-gray-100 focus:outline-none" 
                                 role="menu" 
                                 aria-orientation="vertical" 
                                 aria-labelledby="user-menu-button">
                                <div class="py-1" role="none">
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                        <i class="fas fa-user-circle mr-2"></i>
                                        Profile
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                        <i class="fas fa-cog mr-2"></i>
                                        Settings
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="block">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                                            <i class="fas fa-sign-out-alt mr-2"></i>
                                            Sign out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-white shadow-sm min-h-screen border-r border-gray-200">
                <div class="p-6">
                    <!-- Quick Stats -->
                    <div class="mb-6">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Quick Stats</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Total Applications</span>
                                <span class="font-medium text-gray-900">{{ \App\Models\Application::count() }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Pending Review</span>
                                <span class="font-medium text-yellow-600">{{ \App\Models\Application::where('status', 'submitted')->count() }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Total Grants</span>
                                <span class="font-medium text-gray-900">{{ \App\Models\Grant::count() }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="space-y-1">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Management</h3>
                        
                        <a href="{{ route('admin.dashboard') }}" 
                           class="{{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }} group flex items-center px-3 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-tachometer-alt text-gray-400 group-hover:text-indigo-500 mr-3"></i>
                            Dashboard
                        </a>
                        
                        <a href="{{ route('admin.applications.index') }}" 
                           class="{{ request()->routeIs('admin.applications.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }} group flex items-center px-3 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-file-alt text-gray-400 group-hover:text-indigo-500 mr-3"></i>
                            Manage Applications
                        </a>
                        
                        <a href="{{ route('admin.users.index') }}" 
                           class="{{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }} group flex items-center px-3 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-users text-gray-400 group-hover:text-indigo-500 mr-3"></i>
                            Manage Users
                        </a>
                        
                        <a href="{{ route('admin.grants.index') }}" 
                           class="{{ request()->routeIs('admin.grants.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }} group flex items-center px-3 py-2 text-sm font-medium rounded-md">
                            <i class="fas fa-gift text-gray-400 group-hover:text-indigo-500 mr-3"></i>
                            Manage Grants
                        </a>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-6">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Quick Actions</h3>
                        <div class="space-y-2">
                            <a href="{{ route('admin.grants.create') }}" 
                               class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg text-center transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Create Grant
                            </a>
                            <a href="{{ route('applicant.grants.index') }}" 
                               class="w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg text-center transition-colors">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                View Public Grants
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Page Content -->
            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    @vite(['resources/js/app.js'])
    <script>
        // Dropdown functionality
        document.getElementById('user-menu-button').addEventListener('click', function() {
            const dropdown = this.nextElementSibling;
            dropdown.classList.toggle('hidden');
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function closeDropdown(e) {
                if (!e.target.closest('#user-menu-button') && !e.target.closest('.hidden')) {
                    dropdown.classList.add('hidden');
                    document.removeEventListener('click', closeDropdown);
                }
            }, true);
        });
    </script>
</body>
</html>