@extends('layouts.app')

@section('title', 'Unify Grant - Empowering Communities Through Grant Opportunities')
@section('meta-description', 'Discover and apply for grants that match your needs. Unify Grant simplifies the application process, connecting you with funding opportunities in education, business, and community development.')
@section('og-title', 'Unify Grant - Empowering Communities')
@section('og-description', 'Connecting individuals with grant opportunities through simplified applications. Find funding for education, business, and community projects.')

@php
    $transparentNav = true;
@endphp

@section('content')
<div class="relative overflow-hidden">
    <!-- Hero Section with Carousel -->
    <section class="relative h-screen md:h-screen overflow-hidden touch-pan-y" x-data="{ currentSlide: 0, touchStartX: 0, touchEndX: 0 }">
        <!-- Image Carousel -->
        <div class="absolute inset-0 z-0" 
             @touchstart="touchStartX = $event.touches[0].clientX"
             @touchend="touchEndX = $event.changedTouches[0].clientX; handleSwipe()"
             x-init="handleSwipe = () => { const swipeDistance = touchEndX - touchStartX; if (Math.abs(swipeDistance) > 50) { if (swipeDistance > 0) { currentSlide = currentSlide > 0 ? currentSlide - 1 : 2; } else { currentSlide = currentSlide < 2 ? currentSlide + 1 : 0; } } }">
            <!-- Slide 1: Master's/University Student -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-1000" 
                 :class="currentSlide === 0 ? 'opacity-100' : 'opacity-0'"
                 style="background-image: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8A%3D%3D&auto=format&fit=crop&w=1200&q=80'); background-size: cover; background-position: center;">
                <picture>
                    <source media="(max-width: 768px)" srcset="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=60">
                    <source media="(min-width: 769px)" srcset="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80">
                </picture>
                <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/60"></div>
                <!-- TODO: Replace with African university student image -->
            </div>
            
            <!-- Slide 2: Community Development -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 opacity-0" 
                 :class="currentSlide === 1 ? 'opacity-100' : 'opacity-0'"
                 style="background-image: url('https://images.pexels.com/photos/3184431/pexels-photo-3184431.jpeg?auto=compress&cs=tinysrgb&w=1200'); background-size: cover; background-position: center;">
                <picture>
                    <source media="(max-width: 768px)" srcset="https://images.pexels.com/photos/3184431/pexels-photo-3184431.jpeg?auto=compress&cs=tinysrgb&w=800&q=60">
                    <source media="(min-width: 769px)" srcset="https://images.pexels.com/photos/3184431/pexels-photo-3184431.jpeg?auto=compress&cs=tinysrgb&w=1950">
                </picture>
                <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/60"></div>
                <!-- TODO: Replace with African community development/volunteering image -->
            </div>
            
            <!-- Slide 3: Business Professional -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 opacity-0" 
                 :class="currentSlide === 2 ? 'opacity-100' : 'opacity-0'"
                 style="background-image: url('https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8A%3D%3D&auto=format&fit=crop&w=1200&q=80'); background-size: cover; background-position: center;">
                <picture>
                    <source media="(max-width: 768px)" srcset="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=60">
                    <source media="(min-width: 769px)" srcset="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80">
                </picture>
                <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/60"></div>
                <!-- TODO: Replace with African business executive/entrepreneur image -->
            </div>
        </div>
        
        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-black/30 z-10"></div>
        
        <!-- Content -->
        <div class="relative z-20 h-full flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="text-center px-4 sm:px-0">
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-4 sm:mb-6 text-white animate-fadeInUp leading-tight">
                        Empowering Communities
                        <span class="block text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl mt-2 sm:mt-3 text-gray-200">
                            Through Grant Opportunities
                        </span>
                    </h1>
                    <p class="text-lg sm:text-xl md:text-2xl text-gray-100 mb-6 sm:mb-8 max-w-3xl mx-auto animate-fadeInUp px-4 sm:px-0" style="animation-delay: 0.2s">
                        Simplify your grant application process and connect with funding opportunities 
                        that transform your ideas into reality.
                    </p>
                    
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center items-center animate-fadeInUp px-4 sm:px-0" style="animation-delay: 0.4s">
                        <div class="relative w-full sm:w-auto" x-data="{ dropdownOpen: false }">
                            <button @click="dropdownOpen = !dropdownOpen" 
                                    class="w-full sm:w-auto btn-secondary bg-gradient-to-r from-emerald-500 to-emerald-600 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-lg text-base sm:text-lg font-semibold shadow-2xl hover:shadow-emerald-500/25 transform hover:scale-105 transition-all duration-300 active:scale-95 touch-target">
                                <i class="fas fa-rocket mr-2 sm:mr-3"></i>
                                Get a Grant
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 ml-2 inline-block transition-transform" 
                                     :class="dropdownOpen ? 'rotate-180' : ''" 
                                     fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                            
                            <div x-show="dropdownOpen" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 transform scale-100"
                                 x-transition:leave-end="opacity-0 transform scale-95"
                                 @click.away="dropdownOpen = false"
                                 class="absolute left-1/2 transform -translate-x-1/2 mt-2 sm:mt-3 w-52 sm:w-56 bg-white rounded-xl shadow-2xl border border-gray-100 py-2 sm:py-3 z-50">
                                <a href="/login" 
                                   class="flex items-center px-3 sm:px-4 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors group touch-target">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 sm:mr-3 text-gray-400 group-hover:text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1zm7.707 3.293a1 1 0 010 1.414L9.414 9H17a1 1 0 110 2H9.414l1.293 1.293a1 1 0 01-1.414 1.414l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    <div class="text-left">
                                        <div class="font-medium text-sm sm:text-base">Sign In</div>
                                        <div class="text-xs text-gray-500">Access your account</div>
                                    </div>
                                </a>
                                <div class="border-t border-gray-100 my-1 sm:my-2"></div>
                                <a href="/register" 
                                   class="flex items-center px-3 sm:px-4 py-3 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors group touch-target">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 sm:mr-3 text-gray-400 group-hover:text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6v1H3v-1a6 6 0 016-6z"/>
                                    </svg>
                                    <div class="text-left">
                                        <div class="font-medium text-sm sm:text-base">Create Account</div>
                                        <div class="text-xs text-gray-500">Start your journey</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        
                        <a href="#how-it-works" 
                           class="w-full sm:w-auto btn-outline border-2 border-white text-white hover:bg-white hover:text-indigo-600 px-6 sm:px-8 py-3 sm:py-4 rounded-lg text-base sm:text-lg font-semibold transition-all duration-300 transform hover:scale-105 active:scale-95 touch-target">
                            <i class="fas fa-play-circle mr-2 sm:mr-3"></i>
                            Learn More
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Carousel Indicators -->
        <div class="absolute bottom-4 sm:bottom-8 left-1/2 transform -translate-x-1/2 z-30">
            <div class="flex space-x-2">
                <button @click="currentSlide = 0" 
                        :class="currentSlide === 0 ? 'bg-white scale-110' : 'bg-white/50 hover:bg-white/70'"
                        class="carousel-indicator w-2 h-2 sm:w-3 sm:h-3 bg-white rounded-full transition-all duration-300 active:scale-125"></button>
                <button @click="currentSlide = 1"
                        :class="currentSlide === 1 ? 'bg-white scale-110' : 'bg-white/50 hover:bg-white/70'"
                        class="carousel-indicator w-2 h-2 sm:w-3 sm:h-3 bg-white rounded-full transition-all duration-300 active:scale-125"></button>
                <button @click="currentSlide = 2"
                        :class="currentSlide === 2 ? 'bg-white scale-110' : 'bg-white/50 hover:bg-white/70'"
                        class="carousel-indicator w-2 h-2 sm:w-3 sm:h-3 bg-white rounded-full transition-all duration-300 active:scale-125"></button>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="card-hover bg-gray-50 p-8 rounded-2xl">
                    <div class="text-5xl font-bold text-indigo-600 mb-3">$2.5M+</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Grant Funds Distributed</h3>
                    <p class="text-gray-600">Supporting communities nationwide</p>
                </div>
                <div class="card-hover bg-gray-50 p-8 rounded-2xl">
                    <div class="text-5xl font-bold text-emerald-600 mb-3">10,000+</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Successful Applications</h3>
                    <p class="text-gray-600">Empowering individuals and organizations</p>
                </div>
                <div class="card-hover bg-gray-50 p-8 rounded-2xl">
                    <div class="text-5xl font-bold text-amber-600 mb-3">98%</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Satisfaction Rate</h3>
                    <p class="text-gray-600">Trusted by our community</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">How It Works</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Our streamlined process makes it easy to find and apply for the right grants
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <i class="fas fa-search text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">1. Discover Grants</h3>
                    <p class="text-gray-600">
                        Browse our curated collection of grants across education, business, and community development categories.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <i class="fas fa-file-alt text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">2. Apply Easily</h3>
                    <p class="text-gray-600">
                        Complete simple, guided applications with our intuitive forms and document upload system.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <i class="fas fa-trophy text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">3. Get Funded</h3>
                    <p class="text-gray-600">
                        Track your application progress and receive funding to bring your projects to life.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Grant Categories -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Grant Categories</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Find the perfect grant for your specific needs and goals
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="card-hover bg-gradient-to-br from-blue-50 to-indigo-50 p-8 rounded-2xl border border-indigo-100">
                    <div class="w-16 h-16 bg-blue-500 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-graduation-cap text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Education Grants</h3>
                    <p class="text-gray-600 mb-4">
                        Support your academic journey with scholarships, research funding, and educational assistance.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Student Scholarships
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Research Funding
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Educational Programs
                        </li>
                    </ul>
                </div>
                
                <div class="card-hover bg-gradient-to-br from-green-50 to-emerald-50 p-8 rounded-2xl border border-emerald-100">
                    <div class="w-16 h-16 bg-emerald-500 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-briefcase text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Business Grants</h3>
                    <p class="text-gray-600 mb-4">
                        Fuel your entrepreneurial dreams with startup funding and business expansion support.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Startup Funding
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Business Expansion
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Innovation Grants
                        </li>
                    </ul>
                </div>
                
                <div class="card-hover bg-gradient-to-br from-amber-50 to-orange-50 p-8 rounded-2xl border border-amber-100">
                    <div class="w-16 h-16 bg-amber-500 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-hands-helping text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Community Grants</h3>
                    <p class="text-gray-600 mb-4">
                        Make a difference in your community with social impact and development funding.
                    </p>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Social Projects
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Community Development
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-2"></i>
                            Non-Profit Support
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Success Stories</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Hear from individuals who've transformed their ideas into reality
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <div class="flex items-center mb-4">
                        <img src="https://picsum.photos/seed/user1/60/60.jpg" alt="Sarah Johnson" class="w-14 h-14 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold text-gray-900">Sarah Johnson</h4>
                            <p class="text-sm text-gray-600">Education Grant Recipient</p>
                        </div>
                    </div>
                    <div class="flex mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-600 italic">
                        "Unify Grant made the application process so simple. I received funding for my master's degree and couldn't be happier with the experience!"
                    </p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <div class="flex items-center mb-4">
                        <img src="https://picsum.photos/seed/user2/60/60.jpg" alt="Michael Chen" class="w-14 h-14 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold text-gray-900">Michael Chen</h4>
                            <p class="text-sm text-gray-600">Business Grant Recipient</p>
                        </div>
                    </div>
                    <div class="flex mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-600 italic">
                        "The platform connected me with the perfect grant for my startup. The funding helped us launch our product and create jobs."
                    </p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <div class="flex items-center mb-4">
                        <img src="https://picsum.photos/seed/user3/60/60.jpg" alt="Emily Rodriguez" class="w-14 h-14 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold text-gray-900">Emily Rodriguez</h4>
                            <p class="text-sm text-gray-600">Community Grant Recipient</p>
                        </div>
                    </div>
                    <div class="flex mb-4">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <p class="text-gray-600 italic">
                        "Thanks to Unify Grant, our community center received funding to expand our youth programs. The impact has been incredible!"
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-700 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Ready to Get Started?</h2>
            <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
                Join thousands of individuals who have successfully secured funding through our platform.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/register" class="btn-secondary bg-white text-indigo-600 hover:bg-gray-100 px-8 py-4 rounded-lg text-lg font-semibold">
                    Create Account
                </a>
                <a href="#how-it-works" class="btn-outline border-2 border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-4 rounded-lg text-lg font-semibold">
                    Learn More
                </a>
            </div>
        </div>
    </section>
</div>

<!-- Carousel JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Touch and click handling for mobile carousel
    const heroSection = document.querySelector('[x-data*="currentSlide"]');
    let touchStartX = 0;
    let touchEndX = 0;
    
    if (heroSection) {
        // Add touch detection for better mobile experience
        heroSection.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        
        heroSection.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });
        
        function handleSwipe() {
            const swipeDistance = touchEndX - touchStartX;
            const minSwipeDistance = 50;
            
            if (Math.abs(swipeDistance) > minSwipeDistance) {
                const alpineData = Alpine.$data(heroSection);
                if (swipeDistance > 0) {
                    // Swipe right - previous slide
                    alpineData.currentSlide = alpineData.currentSlide > 0 ? alpineData.currentSlide - 1 : 2;
                } else {
                    // Swipe left - next slide
                    alpineData.currentSlide = alpineData.currentSlide < 2 ? alpineData.currentSlide + 1 : 0;
                }
            }
        }
    }
    
    // Improved autoplay that respects user interaction
    let userInteracted = false;
    const alpineElement = heroSection;
    
    if (alpineElement) {
        const alpineData = Alpine.$data(alpineElement);
        
        // Pause autoplay when user interacts
        alpineElement.addEventListener('touchstart', () => {
            userInteracted = true;
            setTimeout(() => userInteracted = false, 10000); // Resume after 10 seconds
        }, { passive: true });
        
        // Simple autoplay loop
        setInterval(() => {
            if (!userInteracted && alpineData) {
                alpineData.currentSlide = (alpineData.currentSlide + 1) % 3;
            }
        }, 5000);
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>
@endsection