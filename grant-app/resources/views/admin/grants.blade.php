<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grants - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Admin Navigation -->
    <nav class="bg-gray-800 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <h1 class="text-xl font-bold">Grant Admin</h1>
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition">Dashboard</a>
                        <a href="{{ route('admin.applications.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition">Applications</a>
                        <a href="{{ route('admin.users') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition">Users</a>
                        <a href="{{ route('admin.grants') }}" class="px-3 py-2 rounded-md text-sm font-medium bg-gray-900">Grants</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1 bg-red-600 rounded text-sm hover:bg-red-700 transition">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Grants Management</h1>
            <p class="text-gray-600">View and manage available grant opportunities</p>
        </div>

        <!-- Grants Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Grants</p>
                        <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Grant::count() }}</p>
                    </div>
                    <div class="text-blue-500 text-3xl">
                        <i class="fas fa-trophy"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Active Grants</p>
                        <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Grant::active()->count() }}</p>
                    </div>
                    <div class="text-green-500 text-3xl">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Applications</p>
                        <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Application::count() }}</p>
                    </div>
                    <div class="text-yellow-500 text-3xl">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Approval Rate</p>
                        <p class="text-3xl font-bold text-gray-900">
                            @php
                                $totalApps = \App\Models\Application::count();
                                $approvedApps = \App\Models\Application::where('status', 'approved')->count();
                                $rate = $totalApps > 0 ? round(($approvedApps / $totalApps) * 100, 1) : 0;
                            @endphp
                            {{ $rate }}%
                        </p>
                    </div>
                    <div class="text-purple-500 text-3xl">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grants Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Available Grants</h2>
                <p class="text-sm text-gray-600">All grant opportunities in system</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Max Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applications</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deadline</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse (\App\Models\Grant::withCount('applications')->get() as $grant)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #{{ $grant->id }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $grant->title }}</div>
                                    <div class="text-sm text-gray-500 max-w-xs truncate">{{ $grant->description }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ ucfirst($grant->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    ${{ number_format($grant->max_amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($grant->isActive())
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Active
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            <i class="fas fa-pause-circle mr-1"></i> Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $grant->applications_count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $grant->application_deadline ? $grant->application_deadline->format('M d, Y') : 'No deadline' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-trophy text-4xl mb-3"></i>
                                        <p class="text-lg font-medium">No grants found</p>
                                        <p class="text-sm">No grant opportunities have been created yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Grant Performance Chart -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Grant Performance</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Top Performing Grants</h3>
                    <div class="space-y-3">
                        @php
                            $topGrants = \App\Models\Grant::withCount('applications')
                                ->withCount(['applications as approved_count' => function($query) {
                                    $query->where('status', 'approved');
                                }])
                                ->orderBy('applications_count', 'desc')
                                ->take(5)
                                ->get();
                        @endphp
                        @forelse ($topGrants as $grant)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $grant->title }}</p>
                                    <p class="text-sm text-gray-600">{{ $grant->applications_count }} applications</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-green-600">{{ $grant->approved_count }} approved</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $grant->applications_count > 0 ? round(($grant->approved_count / $grant->applications_count) * 100, 1) : 0 }}% rate
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500">No grant data available.</p>
                        @endforelse
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Grant Types Distribution</h3>
                    <div class="space-y-3">
                        @php
                            $grantTypes = \App\Models\Grant::selectRaw('type, COUNT(*) as count')
                                ->groupBy('type')
                                ->get();
                        @endphp
                        @forelse ($grantTypes as $type)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ ucfirst($type->type) }}</p>
                                    <p class="text-sm text-gray-600">{{ $type->count }} grants</p>
                                </div>
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($type->count / \App\Models\Grant::count()) * 100 }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500">No grant type data available.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>