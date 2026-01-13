@extends('layouts.public')

@section('title', 'About Us - Unify Grant')
@section('meta-description', 'Learn about Unify Grant\'s mission to empower communities through simplified grant applications. Discover our team, values, and commitment to making funding accessible.')
@section('og-title', 'About Unify Grant - Our Mission & Team')
@section('og-description', 'Meet the team behind Unify Grant and learn about our mission to connect individuals with funding opportunities through innovative technology.')

@section('content')
<div class="bg-gray-50">
    <!-- Hero Section -->
    <section class="hero-gradient text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl sm:text-5xl font-bold mb-6 animate-fadeInUp">About Unify Grant</h1>
                <p class="text-xl sm:text-2xl text-indigo-100 max-w-3xl mx-auto mb-8 animate-fadeInUp" style="animation-delay: 0.2s">
                    Empowering communities by connecting individuals with the funding opportunities they need to succeed.
                </p>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="animate-slideInLeft">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mission</h2>
                    <div class="text-lg text-gray-600 mb-8 leading-relaxed">
                        <p class="mb-6">
                            At Unify Grant, we believe that great ideas deserve support, and that financial barriers shouldn't stand in the way of innovation and community progress. Our mission is to democratize access to funding opportunities through technology.
                        </p>
                        <p>
                            We're building a world where anyone with a vision can find the resources they need to bring it to life, regardless of their background or circumstances.
                        </p>
                    </div>
                </div>
                
                <div class="animate-slideInLeft" style="animation-delay: 0.2s">
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 p-8 rounded-2xl">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-bullseye text-white text-3xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Our Vision</h3>
                            <p class="text-gray-600">
                                A future where every great idea has the opportunity to thrive through accessible funding and community support.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Core Values</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    The principles that guide everything we do
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="card-hover bg-white p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Innovation</h3>
                    <p class="text-gray-600 text-sm">
                        Constantly improving our platform to serve our community better
                    </p>
                </div>
                
                <div class="card-hover bg-white p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-emerald-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Transparency</h3>
                    <p class="text-gray-600 text-sm">
                        Clear processes and honest communication with all our stakeholders
                    </p>
                </div>
                
                <div class="card-hover bg-white p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-amber-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Community</h3>
                    <p class="text-gray-600 text-sm">
                        Building connections and supporting collective success
                    </p>
                </div>
                
                <div class="card-hover bg-white p-6 rounded-xl text-center">
                    <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Trust</h3>
                    <p class="text-gray-600 text-sm">
                        Maintaining security and reliability in everything we do
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Meet Our Team</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    The passionate individuals working behind the scenes to make grant funding accessible
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="card-hover bg-gray-50 p-6 rounded-xl text-center">
                    <img src="https://picsum.photos/seed/team1/150/150.jpg" alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Alexandra Chen</h3>
                    <p class="text-sm text-indigo-600 font-medium mb-3">CEO & Founder</p>
                    <p class="text-gray-600 text-sm">
                        Former grant administrator passionate about democratizing funding access
                    </p>
                    <div class="flex justify-center space-x-3 mt-4">
                        <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
                
                <div class="card-hover bg-gray-50 p-6 rounded-xl text-center">
                    <img src="https://picsum.photos/seed/team2/150/150.jpg" alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Marcus Johnson</h3>
                    <p class="text-sm text-indigo-600 font-medium mb-3">CTO</p>
                    <p class="text-gray-600 text-sm">
                        Tech innovator focused on building scalable and user-friendly platforms
                    </p>
                    <div class="flex justify-center space-x-3 mt-4">
                        <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
                
                <div class="card-hover bg-gray-50 p-6 rounded-xl text-center">
                    <img src="https://picsum.photos/seed/team3/150/150.jpg" alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Sarah Williams</h3>
                    <p class="text-sm text-indigo-600 font-medium mb-3">Head of Community</p>
                    <p class="text-gray-600 text-sm">
                        Community builder dedicated to creating supportive networks for our users
                    </p>
                    <div class="flex justify-center space-x-3 mt-4">
                        <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
                
                <div class="card-hover bg-gray-50 p-6 rounded-xl text-center">
                    <img src="https://picsum.photos/seed/team4/150/150.jpg" alt="Team Member" class="w-24 h-24 rounded-full mx-auto mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">David Park</h3>
                    <p class="text-sm text-indigo-600 font-medium mb-3">Head of Grants</p>
                    <p class="text-gray-600 text-sm">
                        Grant expert ensuring quality funding opportunities across all categories
                    </p>
                    <div class="flex justify-center space-x-3 mt-4">
                        <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-indigo-600 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="card-hover bg-white p-8 rounded-2xl">
                    <div class="text-5xl font-bold text-indigo-600 mb-3">5000+</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Grants Available</h3>
                    <p class="text-gray-600">
                        Carefully curated funding opportunities across multiple sectors
                    </p>
                </div>
                <div class="card-hover bg-white p-8 rounded-2xl">
                    <div class="text-5xl font-bold text-emerald-600 mb-3">50+</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Partner Organizations</h3>
                    <p class="text-gray-600">
                        Trusted funding partners committed to community development
                    </p>
                </div>
                <div class="card-hover bg-white p-8 rounded-2xl">
                    <div class="text-5xl font-bold text-amber-600 mb-3">24/7</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Support Available</h3>
                    <p class="text-gray-600">
                        Dedicated help center and community support around the clock
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-700 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Join Our Mission</h2>
            <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
                Be part of the movement that's making funding accessible for everyone with a dream.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/register" class="btn-secondary bg-white text-indigo-600 hover:bg-gray-100 px-8 py-4 rounded-lg text-lg font-semibold">
                    Create Account
                </a>
                <a href="/contact" class="btn-outline border-2 border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-4 rounded-lg text-lg font-semibold">
                    Contact Us
                </a>
            </div>
        </div>
    </section>
</div>
@endsection