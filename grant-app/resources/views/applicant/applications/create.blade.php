@extends('layouts.app')

@push('styles')
<style>
.form-group {
    @apply space-y-2;
}
.form-group label {
    @apply text-sm font-medium text-gray-700;
}
.form-group input,
.form-group textarea {
    @apply border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500;
}
.form-group input:focus,
.form-group textarea:focus {
    @apply border-indigo-500 ring-indigo-500;
}

/* Mobile-specific styles */
body {
    overflow-x: hidden;
}

img {
    max-width: 100%;
    height: auto;
}

.touch-target {
    min-height: 44px;
    min-width: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

@media (max-width: 767px) {
    body {
        font-size: 16px;
    }
    
    .container-responsive {
        max-width: 100%;
        padding-left: 1rem;
        padding-right: 1rem;
    }
    
    .stack-mobile {
        flex-direction: column !important;
    }
    
    .stack-mobile > * {
        width: 100%;
    }
    
    .btn-responsive {
        padding: 0.75rem 1rem;
        font-size: 1rem;
    }
}
</style>
@endpush

@section('title', 'Apply for Grant - Unify Grant')
@section('meta-description', 'Apply for {{ $grant->title }}. Complete your application with our streamlined form. Upload documents and submit your proposal.')
@section('og-title', 'Apply for {{ $grant->title }} - Unify Grant')
@section('og-description', 'Submit your application for {{ $grant->title }} with our easy-to-use form. Upload supporting documents and track your application status.')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Progress Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
        <div class="container-responsive max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="mb-4 md:mb-0">
                    <h1 class="text-2xl font-bold">Apply for {{ $grant->title }}</h1>
                    <p class="text-indigo-100">Complete your application in 4 simple steps</p>
                </div>
                <div class="flex items-center space-x-2 md:space-x-4 stack-mobile">
                    <div class="flex flex-col md:flex-row items-center">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center mb-1 md:mb-0 md:mr-2">
                            <span class="text-white font-bold">1</span>
                        </div>
                        <span class="text-sm text-indigo-100">Basic Info</span>
                    </div>
                    <div class="flex flex-col md:flex-row items-center">
                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center mb-1 md:mb-0 md:mr-2">
                            <span class="text-white font-bold">2</span>
                        </div>
                        <span class="text-sm text-indigo-100">Project Details</span>
                    </div>
                    <div class="flex flex-col md:flex-row items-center">
                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center mb-1 md:mb-0 md:mr-2">
                            <span class="text-white font-bold">3</span>
                        </div>
                        <span class="text-sm text-indigo-100">Documents</span>
                    </div>
                    <div class="flex flex-col md:flex-row items-center">
                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center mb-1 md:mb-0 md:mr-2">
                            <span class="text-white font-bold">4</span>
                        </div>
                        <span class="text-sm text-indigo-100">Review</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-responsive max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow-xl overflow-hidden">
            <form x-data="{ 
                currentStep: 1, 
                submitting: false,
                submitted: false,
                formData: {
                    terms: false
                }
            }" 
                  method="POST" 
                  action="{{ route('applicant.applications.store') }}" 
                  enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="grant_id" value="{{ $grant->id }}">

                <!-- Progress Indicator -->
                <div class="bg-indigo-50 border-2 border-indigo-200 rounded-full h-3 w-full mb-8">
                    <div class="h-3 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-full transition-all duration-500" 
                         :style="`width: ${(currentStep / 4) * 100}%`"></div>
                </div>

                <!-- Step 1: Basic Information -->
                <div x-show="currentStep === 1" x-transition class="p-4 sm:p-8 space-y-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Step 1: Basic Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-8">
                        <!-- Personal Information -->
                        <div class="space-y-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Personal Information</h3>
                            
                            <div class="space-y-4">
                                <div class="form-group">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <input type="text" 
                                               name="name"
                                               required
                                               value="{{ auth()->user()->name ?? '' }}"
                                               class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                               placeholder="John Doe">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <input type="email" 
                                               name="email"
                                               required
                                               value="{{ auth()->user()->email ?? '' }}"
                                               class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                               placeholder="john@example.com">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                            <i class="fas fa-phone"></i>
                                        </div>
                                        <input type="tel" 
                                               name="phone"
                                               class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                               placeholder="+1 (800) 555-0123">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Institution Information -->
                        <div class="space-y-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Institution Information</h3>
                            
                            <div class="space-y-4">
                                <div class="form-group">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Institution Name *</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                            <i class="fas fa-university"></i>
                                        </div>
                                        <input type="text" 
                                               name="institution"
                                               required
                                               class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                               placeholder="University Medical Center">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                            <i class="fas fa-building"></i>
                                        </div>
                                        <input type="text" 
                                               name="department"
                                               class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                               placeholder="Research Department">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex flex-col sm:flex-row justify-between pt-6 border-t stack-mobile gap-4">
                        <button type="button" 
                                disabled
                                class="bg-gray-200 text-gray-400 py-2 px-4 rounded-lg cursor-not-allowed touch-target">
                            Previous
                        </button>
                        <button type="button" 
                                @click="currentStep = 2"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-6 rounded-lg transition-colors touch-target btn-responsive">
                            Next Step: Project Details
                            <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Project Details -->
                <div x-show="currentStep === 2" x-transition class="p-4 sm:p-8 space-y-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Step 2: Project Details</h2>
                    
                    <div class="space-y-6">
                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Project Title *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <input type="text" 
                                       name="title"
                                       required
                                       class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                       placeholder="Innovative AI in Healthcare Diagnostics">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Amount Requested *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <input type="number" 
                                       name="amount_requested"
                                       required
                                       class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                       placeholder="25000"
                                       min="500"
                                       max="{{ $grant->amount }}"
                                       step="1000">
                            </div>
                            <div class="text-xs text-gray-500 mt-1">Maximum available: ${{ number_format($grant->amount, 2) }}</div>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Project Summary *</label>
                            <div class="relative">
                                <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none text-gray-400">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <textarea name="project_summary"
                                          required
                                          rows="4"
                                          class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none"
                                          placeholder="Provide a comprehensive summary of your research project, objectives, and expected outcomes"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Research Methodology *</label>
                            <div class="relative">
                                <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none text-gray-400">
                                    <i class="fas fa-microscope"></i>
                                </div>
                                <textarea name="methodology"
                                          required
                                          rows="4"
                                          class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none"
                                          placeholder="Describe your research approach, methodology, and techniques"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Expected Timeline *</label>
                            <div class="relative">
                                <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none text-gray-400">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <textarea name="timeline"
                                          required
                                          rows="2"
                                          class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none"
                                          placeholder="Outline your project timeline with key milestones and deliverables"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Additional Information</label>
                            <div class="relative">
                                <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none text-gray-400">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <textarea name="additional_info"
                                          rows="3"
                                          class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none"
                                          placeholder="Any additional information that would support your application"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex flex-col sm:flex-row justify-between pt-6 border-t stack-mobile gap-4">
                        <button type="button" 
                                @click="currentStep = 1"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg transition-colors touch-target btn-responsive">
                            Previous Step
                        </button>
                        <button type="button" 
                                @click="currentStep = 3"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-6 rounded-lg transition-colors touch-target btn-responsive">
                            Next Step: Documents
                            <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 3: Documents -->
                <div x-show="currentStep === 3" x-transition class="p-4 sm:p-8 space-y-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Step 3: Supporting Documents</h2>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-8">
                        <!-- File Upload Area -->
                        <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-blue-900 mb-4">
                                <i class="fas fa-cloud-upload-alt mr-2"></i>
                                Upload Documents
                            </h3>
                            
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-indigo-400 transition-colors"
                                 @click="document.getElementById('fileInput').click()">
                                <input type="file" 
                                       id="fileInput"
                                       name="documents[]"
                                       multiple
                                       accept=".pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                       class="hidden">
                                
                                <div class="mb-4">
                                    <i class="fas fa-file-upload text-gray-400 text-4xl"></i>
                                </div>
                                <p class="text-gray-600 mb-2">Drop files here or click to browse</p>
                                <p class="text-xs text-gray-500">PDF, DOC, DOCX (Max 5MB each)</p>
                            </div>
                            
                            <!-- Uploaded Files List -->
                            <div id="uploadedFiles" class="mt-4 space-y-2" style="display: none;">
                                <h4 class="font-medium text-gray-700">Uploaded Files:</h4>
                                <div id="filesList"></div>
                            </div>
                        </div>

                        <!-- Required Documents List -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-yellow-800 mb-4">
                                <i class="fas fa-clipboard-list mr-2"></i>
                                Required Documents
                            </h3>
                            
                            <p class="text-sm text-gray-700 mb-4">
                                Please ensure you have the following documents ready:
                            </p>
                            
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <i class="fas fa-file-pdf text-yellow-600 mr-3 mt-1"></i>
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Research Proposal</span>
                                        <p class="text-xs text-gray-600">Detailed proposal (5-10 pages)</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-user-tie text-yellow-600 mr-3 mt-1"></i>
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Curriculum Vitae</span>
                                        <p class="text-xs text-gray-600">Principal investigator(s)</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-dollar-sign text-yellow-600 mr-3 mt-1"></i>
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Budget Breakdown</span>
                                        <p class="text-xs text-gray-600">Detailed cost justification</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-shield-alt text-yellow-600 mr-3 mt-1"></i>
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">IRB Approval</span>
                                        <p class="text-xs text-gray-600">If applicable</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-building text-yellow-600 mr-3 mt-1"></i>
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Facilities Description</span>
                                        <p class="text-xs text-gray-600">Available resources</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-database text-yellow-600 mr-3 mt-1"></i>
                                    <div>
                                        <span class="text-sm font-medium text-gray-800">Data Management Plan</span>
                                        <p class="text-xs text-gray-600">Data handling procedures</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex flex-col sm:flex-row justify-between pt-6 border-t stack-mobile gap-4">
                        <button type="button" 
                                @click="currentStep = 2"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg transition-colors touch-target btn-responsive">
                            Previous Step
                        </button>
                        <button type="button" 
                                @click="currentStep = 4"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-6 rounded-lg transition-colors touch-target btn-responsive">
                            Review & Submit
                            <i class="fas fa-check mr-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 4: Review & Submit -->
                <div x-show="currentStep === 4" x-transition class="p-4 sm:p-8 space-y-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Step 4: Review & Submit</h2>
                    
                    <!-- Application Summary -->
                    <div class="bg-gray-50 rounded-xl shadow-lg p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">
                            <i class="fas fa-clipboard-check text-indigo-600 mr-2"></i>
                            Application Summary
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-3 border-b pb-2">Personal Information</h4>
                                <div class="space-y-2 text-sm">
                                    <p><span class="font-medium">Name:</span> <span>{{ auth()->user()->name ?? 'Not provided' }}</span></p>
                                    <p><span class="font-medium">Email:</span> <span>{{ auth()->user()->email ?? 'Not provided' }}</span></p>
                                    <p><span class="font-medium">Phone:</span> <span id="review-phone">Not provided</span></p>
                                    <p><span class="font-medium">Institution:</span> <span id="review-institution">Not provided</span></p>
                                    <p><span class="font-medium">Department:</span> <span id="review-department">Not provided</span></p>
                                </div>
                            </div>
                            
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-3 border-b pb-2">Project Details</h4>
                                <div class="space-y-2 text-sm">
                                    <p><span class="font-medium">Title:</span> <span id="review-title">Not provided</span></p>
                                    <p><span class="font-medium">Amount Requested:</span> $<span id="review-amount">0</span></p>
                                    <p><span class="font-medium">Grant:</span> {{ $grant->title }}</p>
                                    <p><span class="font-medium">Documents:</span> <span id="review-documents">0</span> files uploaded</p>
                                </div>
                            </div>
                        </div>

                        <!-- Terms Agreement -->
                        <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4 mt-6">
                            <div class="flex items-start">
                                <input type="checkbox" 
                                       id="terms"
                                       name="terms"
                                       required
                                       x-model="formData.terms"
                                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded mt-1">
                                <div class="ml-3">
                                    <label for="terms" class="block text-sm text-gray-700 cursor-pointer">
                                        I agree to the <a href="#" class="text-indigo-600 hover:text-indigo-500 font-medium underline">Terms and Conditions</a> and <a href="#" class="text-indigo-600 hover:text-indigo-500 font-medium underline">Privacy Policy</a>
                                    </label>
                                    <p class="text-xs text-gray-600 mt-1">You must agree to terms before submitting your application</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex flex-col sm:flex-row justify-between pt-6 border-t stack-mobile gap-4">
                        <button type="button" 
                                @click="currentStep = 3"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg transition-colors touch-target btn-responsive">
                            Previous Step
                      </button>
<button type="submit" 
        :disabled="submitting || !formData.terms"
        @click="submitting = true"
        class="group relative w-full md:w-auto flex justify-center py-3 px-8 border border-transparent rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed touch-target btn-responsive">
    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
        <i class="fas fa-paper-plane" 
           :class="submitting ? 'animate-pulse' : ''"></i>
    </span>
    <span x-show="!submitting">Submit Application</span>
    <span x-show="submitting" class="flex items-center">
        <i class="fas fa-spinner fa-spin mr-2"></i>
        Submitting...
    </span>
</button>

                <!-- Success Message -->
                <div x-show="submitted && currentStep === 4" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100"
                     class="p-8 bg-green-50 border border-green-200 rounded-lg text-center">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-check-circle text-green-600 text-6xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-green-800 mb-2">Application Submitted Successfully!</h3>
                    <p class="text-green-600 mb-6">Your {{ $grant->title }} application has been received. You will be notified of a decision within 3-5 business days.</p>
                    <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="{{ route('applicant.dashboard') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-6 rounded-lg transition-colors touch-target btn-responsive">
                            <i class="fas fa-tachometer-alt mr-2"></i>
                            Go to Dashboard
                        </a>
                        <a href="{{ route('applicant.applications.index') }}" class="bg-white hover:bg-gray-50 text-indigo-600 font-medium py-3 px-6 rounded-lg border border-indigo-300 transition-colors touch-target btn-responsive">
                            <i class="fas fa-list mr-2"></i>
                            View Applications
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    if (form) {
        // Sync review section with form inputs
        const inputs = {
            phone: form.querySelector('input[name="phone"]'),
            institution: form.querySelector('input[name="institution"]'),
            department: form.querySelector('input[name="department"]'),
            title: form.querySelector('input[name="title"]'),
            amount_requested: form.querySelector('input[name="amount_requested"]'),
            project_summary: form.querySelector('textarea[name="project_summary"]'),
            methodology: form.querySelector('textarea[name="methodology"]'),
            timeline: form.querySelector('textarea[name="timeline"]'),
            additional_info: form.querySelector('textarea[name="additional_info"]'),
            documents: document.getElementById('fileInput')
        };
        
        const reviewElements = {
            phone: document.getElementById('review-phone'),
            institution: document.getElementById('review-institution'),
            department: document.getElementById('review-department'),
            title: document.getElementById('review-title'),
            amount: document.getElementById('review-amount'),
            documents: document.getElementById('review-documents')
        };
        
        // Update review section on input change
        Object.keys(inputs).forEach(key => {
            if (inputs[key] && reviewElements[key]) {
                inputs[key].addEventListener('input', function() {
                    if (key === 'amount_requested') {
                        reviewElements[key].textContent = this.value || '0';
                    } else if (key === 'documents') {
                        reviewElements[key].textContent = this.files ? this.files.length : '0';
                        
                        // Update uploaded files list
                        const uploadedFilesDiv = document.getElementById('uploadedFiles');
                        const filesListDiv = document.getElementById('filesList');
                        
                        if (this.files && this.files.length > 0) {
                            uploadedFilesDiv.style.display = 'block';
                            filesListDiv.innerHTML = '';
                            
                            Array.from(this.files).forEach((file, index) => {
                                const fileDiv = document.createElement('div');
                                fileDiv.className = 'flex items-center justify-between bg-white p-3 rounded-lg border border-gray-200';
                                fileDiv.innerHTML = `
                                    <div class="flex items-center">
                                        <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                                        <span class="text-sm text-gray-700 truncate max-w-xs">${file.name}</span>
                                    </div>
                                    <button type="button" 
                                            onclick="removeFile(${index})"
                                            class="text-red-500 hover:text-red-700 text-sm touch-target">
                                        <i class="fas fa-times"></i>
                                    </button>
                                `;
                                filesListDiv.appendChild(fileDiv);
                            });
                        } else {
                            uploadedFilesDiv.style.display = 'none';
                        }
                    } else {
                        reviewElements[key].textContent = this.value || 'Not provided';
                    }
                });
            }
        });
        
        form.addEventListener('submit', function(e) {
            // Remove Alpine.js interference by letting the form submit naturally
            // Only perform client-side validation
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('border-red-500');
                } else {
                    field.classList.remove('border-red-500');
                }
            });
            
            // Validate terms checkbox
            const termsCheckbox = form.querySelector('#terms');
            if (termsCheckbox && !termsCheckbox.checked) {
                isValid = false;
                termsCheckbox.classList.add('border-red-500');
            } else if (termsCheckbox) {
                termsCheckbox.classList.remove('border-red-500');
            }
            
            if (!isValid) {
                e.preventDefault();
                e.stopPropagation();
                alert('Please fill in all required fields and accept the terms and conditions.');
                return false;
            }
            
            // Allow natural form submission - don't prevent default
            // This will properly handle file uploads and POST data
            console.log('Form is valid, submitting...');
        });
        
        // Function to remove a file
        window.removeFile = function(index) {
            const fileInput = document.getElementById('fileInput');
            const dt = new DataTransfer();
            
            // Add all files except the one to remove
            Array.from(fileInput.files).forEach((file, i) => {
                if (i !== index) {
                    dt.items.add(file);
                }
            });
            
            fileInput.files = dt.files;
            
            // Trigger change event to update UI
            fileInput.dispatchEvent(new Event('change'));
        };
    }
});
</script>
@endsection