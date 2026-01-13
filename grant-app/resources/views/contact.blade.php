@extends('layouts.public')

@section('title', 'Contact Us - Unify Grant')
@section('meta-description', 'Get in touch with Unify Grant. Contact our team for support, questions, or feedback. Find contact information, office hours, and response times.')
@section('og-title', 'Contact Unify Grant - Get in Touch')
@section('og-description', 'Reach out to the Unify Grant team for support, questions, or feedback. Multiple contact options available.')

@section('content')
<div class="bg-gray-50">
    <!-- Hero Section -->
    <section class="hero-gradient text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-4">Get in Touch</h1>
                <p class="text-xl text-indigo-100 max-w-2xl mx-auto">
                    We're here to help you on your journey. Reach out with any questions or feedback.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Send us a Message</h2>
                        
                        <form x-data="{ 
                            name: '', 
                            email: '', 
                            subject: '', 
                            message: '', 
                            submitted: false, 
                            submitting: false 
                        }" 
                              @submit.prevent="
                                submitting = true;
                                // Simulate form submission
                                setTimeout(() => {
                                    submitted = true;
                                    submitting = false;
                                    name = email = subject = message = '';
                                }, 1000);
                              "
                              class="space-y-6">
                            @csrf
                            
                            <!-- Name Field -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="name" 
                                       x-model="name"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                       placeholder="John Doe">
                            </div>

                            <!-- Email Field -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input type="email" 
                                       id="email" 
                                       x-model="email"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                       placeholder="john@example.com">
                            </div>

                            <!-- Subject Field -->
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                                    Subject <span class="text-red-500">*</span>
                                </label>
                                <select id="subject" 
                                        x-model="subject"
                                        required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                                    <option value="">Select a topic</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="technical">Technical Support</option>
                                    <option value="application">Application Help</option>
                                    <option value="partnership">Partnership Opportunity</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <!-- Message Field -->
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                    Message <span class="text-red-500">*</span>
                                </label>
                                <textarea id="message" 
                                          x-model="message"
                                          required
                                          rows="5"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none"
                                          placeholder="Tell us more about your inquiry..."></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" 
                                    :disabled="submitting"
                                    :class="submitting ? 'bg-gray-400 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700'"
                                    class="w-full text-white font-medium py-3 px-4 rounded-lg transition-colors flex items-center justify-center">
                                <span x-show="!submitting">Send Message</span>
                                <span x-show="submitting" class="flex items-center">
                                    <svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8 8 0 018 8 0 01-8 8z"></path>
                                    </svg>
                                    Sending...
                                </span>
                            </button>

                            <!-- Success Message -->
                            <div x-show="submitted" 
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 01-1.414 1.414l4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <p class="font-medium text-green-800">Message Sent Successfully!</p>
                                        <p class="text-sm text-green-600">We'll get back to you within 24 hours.</p>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Contact Information -->
                <div>
                    <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Get in Touch</h2>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-envelope text-indigo-600"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-medium text-gray-900">Email</h3>
                                    <p class="text-gray-600">support@unifygrant.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-phone text-emerald-600"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-medium text-gray-900">Phone</h3>
                                    <p class="text-gray-600">1-800-UNIFY (86439)</p>
                                    <p class="text-sm text-gray-500">Mon-Fri: 9AM-6PM EST</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt text-amber-600"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-medium text-gray-900">Office</h3>
                                    <p class="text-gray-600">123 Grant Street</p>
                                    <p class="text-gray-600">San Francisco, CA 94105</p>
                                    <p class="text-sm text-gray-500">United States</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Office Hours -->
                    <div class="bg-white rounded-2xl shadow-xl p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Office Hours</h2>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="font-medium text-gray-900">Monday - Friday</span>
                                <span class="text-gray-600">9:00 AM - 6:00 PM EST</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="font-medium text-gray-900">Saturday</span>
                                <span class="text-gray-600">10:00 AM - 4:00 PM EST</span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="font-medium text-gray-900">Sunday</span>
                                <span class="text-gray-600">Closed</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 p-4 bg-indigo-50 rounded-lg">
                            <p class="text-sm text-indigo-800 text-center">
                                <i class="fas fa-clock mr-2"></i>
                                Average response time: 24 hours
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Find answers to common questions about Unify Grant
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="card-hover bg-gray-50 p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        <i class="fas fa-question-circle text-indigo-600 mr-2"></i>
                        How do I apply for a grant?
                    </h3>
                    <p class="text-gray-600 text-sm">
                        Create an account, browse available grants, and complete our simple application form. The process typically takes 15-20 minutes.
                    </p>
                </div>
                
                <div class="card-hover bg-gray-50 p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        <i class="fas fa-question-circle text-indigo-600 mr-2"></i>
                        What types of grants are available?
                    </h3>
                    <p class="text-gray-600 text-sm">
                        We offer grants for education, business startups, community projects, and research initiatives. Each category has specific eligibility criteria.
                    </p>
                </div>
                
                <div class="card-hover bg-gray-50 p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        <i class="fas fa-question-circle text-indigo-600 mr-2"></i>
                        How long does the application process take?
                    </h3>
                    <p class="text-gray-600 text-sm">
                        Initial applications are reviewed within 3-5 business days. Complete review and funding decisions typically take 2-4 weeks.
                    </p>
                </div>
                
                <div class="card-hover bg-gray-50 p-6 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        <i class="fas fa-question-circle text-indigo-600 mr-2"></i>
                        Is there a cost to use Unify Grant?
                    </h3>
                    <p class="text-gray-600 text-sm">
                        Our platform is completely free for applicants. We only charge fees to grant organizations who want to list their opportunities.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-700 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Still Have Questions?</h2>
            <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
                Our support team is here to help you succeed on your funding journey.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/register" class="btn-secondary bg-white text-indigo-600 hover:bg-gray-100 px-8 py-4 rounded-lg text-lg font-semibold">
                    Start Applying
                </a>
                <a href="mailto:support@unifygrant.com" class="btn-outline border-2 border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-4 rounded-lg text-lg font-semibold">
                    <i class="fas fa-envelope mr-2"></i>
                    Email Support
                </a>
            </div>
        </div>
    </section>
</div>
@endsection