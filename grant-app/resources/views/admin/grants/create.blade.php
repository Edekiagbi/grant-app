@extends('layouts.admin')

@section('title', 'Create Grant - Admin Panel')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Create New Grant</h1>
            <p class="text-gray-600">Create a new grant opportunity for applicants</p>
        </div>

        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <form method="POST" action="{{ route('admin.grants.store') }}" class="space-y-6 p-8">
                @csrf
                
                <!-- Basic Information -->
                <div class="space-y-6">
                    <h2 class="text-xl font-semibold text-gray-900 border-b pb-2">Basic Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Grant Title *
                            </label>
                            <input type="text" 
                                   id="title"
                                   name="title" 
                                   required
                                   value="{{ old('title') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="e.g., Medical Research Grant">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                                Grant Type *
                            </label>
                            <select id="type"
                                    name="type" 
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Select a type</option>
                                <option value="research" {{ old('type') == 'research' ? 'selected' : '' }}>Research</option>
                                <option value="education" {{ old('type') == 'education' ? 'selected' : '' }}>Education</option>
                                <option value="community" {{ old('type') == 'community' ? 'selected' : '' }}>Community</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description *
                        </label>
                        <textarea id="description"
                                  name="description" 
                                  required
                                  rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Provide a detailed description of the grant opportunity">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Grant Details -->
                <div class="space-y-6">
                    <h2 class="text-xl font-semibold text-gray-900 border-b pb-2">Grant Details</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                                Grant Amount ($) *
                            </label>
                            <input type="number" 
                                   id="amount"
                                   name="amount" 
                                   required
                                   min="0"
                                   step="0.01"
                                   value="{{ old('amount') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="50000">
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="deadline" class="block text-sm font-medium text-gray-700 mb-2">
                                Application Deadline *
                            </label>
                            <input type="date" 
                                   id="deadline"
                                   name="deadline" 
                                   required
                                   min="{{ now()->addDay()->format('Y-m-d') }}"
                                   value="{{ old('deadline') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            @error('deadline')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label for="requirements" class="block text-sm font-medium text-gray-700 mb-2">
                            Requirements *
                        </label>
                        <textarea id="requirements"
                                  name="requirements" 
                                  required
                                  rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="List the specific requirements for this grant">{{ old('requirements') }}</textarea>
                        @error('requirements')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Settings -->
                <div class="space-y-6">
                    <h2 class="text-xl font-semibold text-gray-900 border-b pb-2">Settings</h2>
                    
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-700">
                                Make this grant active immediately
                            </span>
                        </label>
                        <p class="mt-1 text-xs text-gray-500">
                            Active grants will be visible to applicants and can receive applications
                        </p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.grants.index') }}" 
                       class="text-gray-600 hover:text-gray-800 font-medium">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    
                    <div class="space-x-4">
                        <button type="button" 
                                onclick="window.history.back()"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg transition-colors">
                            Back
                        </button>
                        
                        <button type="submit" 
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            Create Grant
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection