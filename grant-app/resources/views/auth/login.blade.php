@extends('layouts.auth')

@section('title', 'Sign In - Unify Grant')
@section('meta-description', 'Sign in to your Unify Grant account to access and manage your grant applications. Secure login with advanced security features.')
@section('og-title', 'Sign In - Unify Grant')
@section('og-description', 'Access your Unify Grant account dashboard to manage applications, track progress, and discover new funding opportunities.')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-emerald-50 flex items-center justify-center py-8 px-4 sm:py-12 sm:px-6 lg:px-8">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center space-x-2 text-indigo-600 hover:text-indigo-700 transition-colors">
                <div class="w-8 h-8 bg-gradient-to-br from-indigo-600 to-emerald-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-gift text-white"></i>
                </div>
                <span class="text-2xl font-bold">Unify Grant</span>
            </a>
            <h2 class="mt-6 text-2xl sm:text-3xl font-bold text-gray-900">
                Sign in to your account
            </h2>
            <p class="mt-2 text-sm sm:text-base text-gray-600">
                Welcome back! Please sign in to access your grant applications.
            </p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Social Login -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-4 sm:p-6">
                <p class="text-center text-white text-sm font-medium mb-4">
                    Quick sign in with
                </p>
                <div class="flex justify-center space-x-3 sm:space-x-4">
                    <button class="flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 bg-white/20 hover:bg-white/30 rounded-lg transition-colors active:scale-95">
                        <i class="fab fa-google text-white text-lg sm:text-xl"></i>
                    </button>
                    <button class="flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 bg-white/20 hover:bg-white/30 rounded-lg transition-colors active:scale-95">
                        <i class="fab fa-facebook-f text-white text-lg sm:text-xl"></i>
                    </button>
                    <button class="flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 bg-white/20 hover:bg-white/30 rounded-lg transition-colors active:scale-95">
                        <i class="fab fa-linkedin-in text-white text-lg sm:text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Divider -->
            <div class="relative px-6 py-4">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <span class="relative bg-white px-4 text-xs sm:text-sm text-gray-500">or continue with email</span>
            </div>

            <!-- Login Form -->
            <form class="px-4 sm:px-8 pb-6 sm:pb-8 space-y-4 sm:space-y-6" method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Field -->
                <div x-data="{ focused: false }" class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                             :class="focused ? 'text-indigo-600' : 'text-gray-400'">
                            <i class="fas fa-envelope text-sm sm:text-base"></i>
                        </div>
                        <input id="email" 
                               name="email" 
                               type="email" 
                               autocomplete="email"
                               x-focus="focused = true"
                               x-blur="focused = false"
                               required
                               value="{{ old('email') }}"
                               class="pl-10 w-full px-4 py-3 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors {{ $errors->has('email') ? 'border-red-500' : '' }}"
                               placeholder="john@example.com"
                               autocorrect="off"
                               autocapitalize="none"
                               spellcheck="false">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Password Field -->
                <div x-data="{ focused: false, showPassword: false }" class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Password
                        </label>
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-500 font-medium transition-colors">
                            Forgot?
                        </a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                             :class="focused ? 'text-indigo-600' : 'text-gray-400'">
                            <i class="fas text-sm sm:text-base" 
                               :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </div>
                        <input id="password" 
                               name="password" 
                               :type="showPassword ? 'text' : 'password'"
                               autocomplete="current-password"
                               x-focus="focused = true"
                               x-blur="focused = false"
                               required
                               class="pl-10 pr-10 w-full px-4 py-3 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors {{ $errors->has('password') ? 'border-red-500' : '' }}"
                               placeholder="•••••••••">
                        <button type="button" 
                                x-on:click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fas text-sm sm:text-base" 
                               :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember" 
                           name="remember" 
                           type="checkbox" 
                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-700">
                        Remember me
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-300 transform hover:scale-[1.02] active:scale-95 text-base font-medium">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-sign-in-alt group-hover:translate-x-0.5 transition-transform duration-300"></i>
                    </span>
                    Sign in
                </button>
            </form>
        </div>

        <!-- Register Link -->
        <p class="mt-6 sm:mt-8 text-center text-sm sm:text-base text-gray-600">
            Don't have an account? 
            <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
                Sign up for free
            </a>
        </p>

        <!-- Security Features -->
        <div class="mt-6 grid grid-cols-3 gap-2 sm:gap-4">
            <div class="text-center">
                <i class="fas fa-shield-alt text-indigo-600 text-xl sm:text-2xl mb-1 sm:mb-2"></i>
                <p class="text-xs text-gray-600">256-bit encryption</p>
            </div>
            <div class="text-center">
                <i class="fas fa-lock text-indigo-600 text-xl sm:text-2xl mb-1 sm:mb-2"></i>
                <p class="text-xs text-gray-600">Secure login</p>
            </div>
            <div class="text-center">
                <i class="fas fa-user-shield text-indigo-600 text-xl sm:text-2xl mb-1 sm:mb-2"></i>
                <p class="text-xs text-gray-600">Privacy protected</p>
            </div>
        </div>
    </div>

    <!-- Background Decorations -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-indigo-300 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-emerald-300 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/4 w-60 h-60 bg-purple-200 rounded-full opacity-10 blur-2xl"></div>
    </div>
</div>
@endsection