<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Application #{{ $application->id }} - Admin Panel</title>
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
                        <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition">Users</a>
                        <a href="{{ route('admin.grants.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 transition">Grants</a>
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
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Application #{{ $application->id }}</h1>
                <p class="text-gray-600">Update application status and review notes</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.applications.show', $application) }}" 
                   class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition">
                    <i class="fas fa-eye mr-2"></i> View
                </a>
                <a href="{{ route('admin.applications.index') }}" 
                   class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Back
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Form -->
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('admin.applications.update', $application) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Status Update -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Status Update</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Current Status</label>
                                @switch($application->status)
                                    @case('submitted')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-paper-plane mr-1"></i> Submitted
                                        </span>
                                        @break
                                    @case('under_review')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                            <i class="fas fa-search mr-1"></i> Under Review
                                        </span>
                                        @break
                                    @case('approved')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Approved
                                        </span>
                                        @break
                                    @case('rejected')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i> Rejected
                                        </span>
                                        @break
                                @endswitch
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">New Status</label>
                                <select name="status" id="status" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        onchange="handleStatusChange(this.value)">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" {{ $application->status === $status ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Progress Update -->
                            <div>
                                <label for="progress" class="block text-sm font-medium text-gray-700 mb-2">
                                    Progress: <span id="progressValue">{{ $application->progress }}</span>%
                                </label>
                                <input type="range" name="progress" id="progress" 
                                       min="0" max="100" value="{{ $application->progress }}"
                                       class="w-full"
                                       oninput="document.getElementById('progressValue').textContent = this.value">
                                <div class="flex justify-between text-xs text-gray-500 mt-1">
                                    <span>0%</span>
                                    <span>50%</span>
                                    <span>100%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Review Notes -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Review Notes</h2>
                        
                        <div>
                            <label for="review_notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Notes <span class="text-gray-500">(optional)</span>
                            </label>
                            <textarea name="review_notes" id="review_notes" rows="6" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Add your review notes here...">{{ $application->review_notes }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Max 1000 characters</p>
                        </div>

                        <!-- Quick Actions -->
                        <div class="mt-6">
                            <h3 class="text-sm font-medium text-gray-700 mb-3">Quick Status Updates</h3>
                            <div class="grid grid-cols-2 gap-3">
                                @if ($application->status === 'submitted')
                                    <button type="button" onclick="quickUpdate('under_review', 50)" 
                                            class="px-3 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition text-sm">
                                        <i class="fas fa-search mr-1"></i> Start Review
                                    </button>
                                @endif
                                
                                @if ($application->status === 'under_review')
                                    <button type="button" onclick="quickUpdate('approved', 100)" 
                                            class="px-3 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm">
                                        <i class="fas fa-check mr-1"></i> Approve
                                    </button>
                                    
                                    <button type="button" onclick="quickUpdate('rejected', 0)" 
                                            class="px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition text-sm">
                                        <i class="fas fa-times mr-1"></i> Reject
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.applications.show', $application) }}" 
                           class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                            <i class="fas fa-save mr-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Application Info -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Application Info</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Application ID</label>
                            <p class="text-gray-900">#{{ $application->id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Applicant</label>
                            <p class="text-gray-900">{{ $application->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $application->user->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Grant</label>
                            <p class="text-gray-900">{{ $application->grant->title }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Requested Amount</label>
                            <p class="text-lg font-bold text-gray-900">${{ number_format($application->requested_amount, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Submitted</label>
                            <p class="text-gray-900">{{ $application->submitted_at ? $application->submitted_at->format('M d, Y H:i') : 'N/A' }}</p>
                        </div>
                        @if ($application->reviewed_at)
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Last Reviewed</label>
                                <p class="text-gray-900">{{ $application->reviewed_at->format('M d, Y H:i') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Status Guidelines -->
                <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">Status Guidelines</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <strong class="text-blue-700">Submitted:</strong>
                            <p class="text-blue-600">Initial application state, pending review.</p>
                        </div>
                        <div>
                            <strong class="text-blue-700">Under Review:</strong>
                            <p class="text-blue-600">Application is actively being evaluated.</p>
                        </div>
                        <div>
                            <strong class="text-blue-700">Approved:</strong>
                            <p class="text-blue-600">Application approved, progress set to 100%.</p>
                        </div>
                        <div>
                            <strong class="text-blue-700">Rejected:</strong>
                            <p class="text-blue-600">Application not approved, reason required.</p>
                        </div>
                    </div>
                </div>

                <!-- Warning -->
                @if ($application->status === 'approved')
                    <div class="bg-yellow-50 rounded-lg p-6 border border-yellow-200">
                        <h3 class="text-lg font-semibold text-yellow-900 mb-2">
                            <i class="fas fa-exclamation-triangle mr-2"></i> Approved Application
                        </h3>
                        <p class="text-yellow-700 text-sm">
                            This application has already been approved. Changing the status may affect notifications to the applicant.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function handleStatusChange(status) {
            const progressField = document.getElementById('progress');
            
            switch(status) {
                case 'submitted':
                    progressField.value = 0;
                    break;
                case 'under_review':
                    progressField.value = 50;
                    break;
                case 'approved':
                    progressField.value = 100;
                    break;
                case 'rejected':
                    progressField.value = 0;
                    break;
            }
            
            document.getElementById('progressValue').textContent = progressField.value;
        }

        function quickUpdate(status, progress) {
            document.getElementById('status').value = status;
            document.getElementById('progress').value = progress;
            document.getElementById('progressValue').textContent = progress;
            
            if (status === 'rejected') {
                const notesField = document.getElementById('review_notes');
                if (!notesField.value.trim()) {
                    notesField.focus();
                    notesField.placeholder = 'Please provide a reason for rejection...';
                }
            }
        }

        // Auto-update progress value on page load
        document.addEventListener('DOMContentLoaded', function() {
            const progressField = document.getElementById('progress');
            if (progressField) {
                document.getElementById('progressValue').textContent = progressField.value;
            }
        });
    </script>
</body>
</html>