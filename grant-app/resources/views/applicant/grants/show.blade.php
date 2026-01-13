@extends('layouts.app')

@section('title', 'Medical Research Grant - Unify Grant')
@section('meta-description', 'View detailed information about the Medical Research Grant opportunity. Learn about eligibility requirements, application process, and funding amounts for innovative healthcare research projects.')
@section('og-title', 'Medical Research Grant - Unify Grant')
@section('og-description', 'Apply for the Medical Research Grant to fund innovative healthcare projects. This grant supports medical research with potential to advance patient care and healthcare outcomes. Detailed eligibility criteria and application requirements provided.')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Back Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('applicant.grants.index') }}" class="flex items-center text-indigo-600 hover:text-indigo-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Grants
                </a>
                
                <div class="flex items-center space-x-4">
                    <a href="#" class="text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="fas fa-share-alt mr-2"></i>
                        Share
                    </a>
                    <a href="#" class="text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="fas fa-bookmark mr-2"></i>
                        Save
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Grant Header -->
    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-microscope text-3xl"></i>
                    </div>
                    <div>
                        <span class="bg-yellow-400 text-xs font-bold px-3 py-1 rounded">NEW</span>
                    </div>
                </div>
                <div class="text-center">
                    <h1 class="text-3xl lg:text-4xl font-bold mb-2">Medical Research Grant</h1>
                    <div class="text-blue-100 mb-4">
                        <span class="inline-flex items-center">
                            <i class="fas fa-trophy mr-2"></i>
                            Premier Research Funding
                        </span>
                    </div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="flex items-center space-x-4 text-blue-100">
                        <span class="text-2xl font-bold">Up to $50,000</span>
                        <span class="text-lg ml-4">Available until March 15, 2026</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grant Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Overview -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">
                        <i class="fas fa-info-circle text-indigo-600 mr-2"></i>
                        Grant Overview
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-microscope text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Research Focus</h3>
                                <p class="text-sm text-gray-600">Medical research innovation and development</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-dollar-sign text-green-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Funding Amount</h3>
                                <p class="text-sm text-gray-600">$5,000 - $50,000 per project</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-purple-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Application Deadline</h3>
                                <p class="text-sm text-gray-600">March 15, 2026</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">
                        <i class="fas fa-file-alt text-indigo-600 mr-2"></i>
                        Grant Description
                    </h2>
                    
                    <div class="prose max-w-none text-gray-600 space-y-4">
                        <p>
                            The Medical Research Grant provides funding for innovative research projects that have the potential to significantly advance healthcare outcomes and patient care. We welcome applications from academic institutions, hospitals, and private research organizations working on groundbreaking medical research.
                        </p>
                        
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Research Focus Areas</h3>
                        <ul class="list-disc list-inside space-y-2 ml-4">
                            <li>Clinical trials and drug development</li>
                            <li>Medical device innovation</li>
                            <li>Healthcare technology and digital health solutions</li>
                            <li>Genomic research and precision medicine</li>
                            <li>Artificial intelligence in medical diagnostics</li>
                            <li>Biomedical engineering and regenerative medicine</li>
                            <li>Public health research and epidemiology</li>
                            <li>Healthcare outcomes research</li>
                        </ul>
                        
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Eligibility Requirements</h3>
                        <ul class="list-disc list-inside space-y-2 ml-4">
                            <li>Registered research institution, hospital, or qualified research organization</li>
                            <li>Demonstrated track record of successful research projects</li>
                            <li>Clear research methodology and objectives</li>
                            <li>Qualified principal investigator with relevant expertise</li>
                            <li>Adequate facilities and research infrastructure</li>
                            <li>Compliance with ethical research standards</li>
                            <li>Budget justification demonstrating efficient use of funds</li>
                            <li>Plan for dissemination and commercialization of research findings</li>
                        </ul>
                    </div>
                </div>

                <!-- Application Requirements -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">
                        <i class="fas fa-clipboard-check text-indigo-600 mr-2"></i>
                        Application Requirements
                    </h2>
                    
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Required Documents</h3>
                            <ul class="list-disc list-inside space-y-2 ml-4 text-sm text-gray-600">
                                <li>Detailed research proposal (5-10 pages)</li>
                                <li>Curriculum vitae of principal investigator(s)</li>
                                <li>Budget breakdown and justification</li>
                                <li>IRB approval (if applicable)</li>
                                <li>Facilities and resources description</li>
                                <li>Previous publications and research outcomes</li>
                                <li>Timeline and milestones</li>
                                <li>Collaboration agreements</li>
                                <li>Data management plan</li>
                            </ul>
                        </div>
                        
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Evaluation Criteria</h3>
                            <ul class="list-disc list-inside space-y-2 ml-4 text-sm text-gray-600">
                                <li>Scientific merit and innovation (40%)</li>
                                <li>Significance and impact on healthcare (25%)</li>
                                <li>Feasibility and methodology (20%)</li>
                                <li>Budget efficiency and cost-effectiveness (15%)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-rocket text-indigo-600 mr-2"></i>
                        Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <a href="{{ route('applicant.applications.create', 1) }}" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-colors">
                            <i class="fas fa-file-alt mr-2"></i>
                            Apply Now
                        </a>
                        <a href="#" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg text-center transition-colors">
                            <i class="fas fa-download mr-2"></i>
                            Download Guidelines
                        </a>
                        <a href="#" class="block w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 px-4 rounded-lg text-center transition-colors">
                            <i class="fas fa-question-circle mr-2"></i>
                            Get Help
                        </a>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-phone text-indigo-600 mr-2"></i>
                        Contact Information
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-gray-400 w-5"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Email</p>
                                <p class="text-sm text-gray-600">research@unifygrant.com</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone text-gray-400 w-5"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Phone</p>
                                <p class="text-sm text-gray-600">1-800-UNIFY (Option 2)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-chart-bar text-indigo-600 mr-2"></i>
                        Grant Statistics
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-500">Applications Received</span>
                            <span class="text-lg font-bold text-indigo-600">127</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-500">Success Rate</span>
                            <span class="text-lg font-bold text-green-600">23%</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-500">Total Awarded</span>
                            <span class="text-lg font-bold text-green-600">$2.3M</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Average Processing Time</span>
                            <span class="text-lg font-bold text-gray-600">45 days</span>
                        </div>
                    </div>
                </div>

                <!-- Similar Grants -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-clone text-indigo-600 mr-2"></i>
                        Similar Grants
                    </h3>
                    <div class="space-y-3">
                        <div class="card-hover border border-gray-200 rounded-lg p-3 cursor-pointer transition-colors">
                            <h4 class="font-medium text-gray-900 mb-1">Technology Innovation Grant</h4>
                            <p class="text-sm text-gray-600 mb-1">Tech startups and research</p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">$10,000 - $100,000</span>
                                <span class="text-sm text-green-600">Open</span>
                            </div>
                        </div>
                        </div>
                        <div class="card-hover border border-gray-200 rounded-lg p-3 cursor-pointer transition-colors">
                            <h4 class="font-medium text-gray-900 mb-1">Student Excellence Scholarship</h4>
                            <p class="text-sm text-gray-600 mb-1">Academic achievement</p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">$5,000 - $10,000</span>
                                <span class="text-sm text-amber-600">Closing Soon</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection