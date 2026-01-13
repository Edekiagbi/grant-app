@extends('layouts.auth')

@section('title', 'Create Account - Unify Grant')
@section('meta-description', 'Create your Unify Grant account to start applying for grants. Simple registration process with secure account management.')
@section('og-title', 'Create Account - Unify Grant')
@section('og-description', 'Join Unify Grant to access funding opportunities for education, business, and community projects.')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-emerald-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <a href="/" class="inline-flex items-center space-x-2 text-indigo-600 hover:text-indigo-700 transition-colors">
                <div class="w-8 h-8 bg-gradient-to-br from-indigo-600 to-emerald-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-gift text-white"></i>
                </div>
                <span class="text-2xl font-bold">Unify Grant</span>
            </a>
            <h2 class="mt-6 text-3xl font-bold text-gray-900">
                Create your account
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Join our community and start applying for grants today.
            </p>
        </div>

        <!-- Register Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Social Signup -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-6">
                <p class="text-center text-white text-sm font-medium mb-4">
                    Quick sign up with
                </p>
                <div class="flex justify-center space-x-4">
                    <button class="flex items-center justify-center w-12 h-12 bg-white/20 hover:bg-white/30 rounded-lg transition-colors">
                        <i class="fab fa-google text-white"></i>
                    </button>
                    <button class="flex items-center justify-center w-12 h-12 bg-white/20 hover:bg-white/30 rounded-lg transition-colors">
                        <i class="fab fa-facebook-f text-white"></i>
                    </button>
                    <button class="flex items-center justify-center w-12 h-12 bg-white/20 hover:bg-white/30 rounded-lg transition-colors">
                        <i class="fab fa-linkedin-in text-white"></i>
                    </button>
                </div>
            </div>

            <!-- Divider -->
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative bg-white px-4 text-xs text-gray-500">or continue with email</div>
            </div>

            <!-- Register Form -->
            <form class="p-8 space-y-6" method="POST" action="{{ route('register') }}">
                @csrf
                @csrf

                <!-- Name Field -->
                <div x-data="{ focused: false }" class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">
                        Full Name
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                             :class="focused ? 'text-indigo-600' : 'text-gray-400'">
                            <i class="fas fa-user"></i>
                        </div>
                        <input id="name" 
                               name="name" 
                               type="text" 
                               autocomplete="name"
                               x-focus="focused = true"
                               x-blur="focused = false"
                               required
                               value="{{ old('name') }}"
                               class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors {{ $errors->has('name') ? 'border-red-500' : '' }}"
                               placeholder="John Doe">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email Field -->
                <div x-data="{ focused: false }" class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                             :class="focused ? 'text-indigo-600' : 'text-gray-400'">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <input id="email" 
                               name="email" 
                               type="email" 
                               autocomplete="email"
                               x-focus="focused = true"
                               x-blur="focused = false"
                               required
                               value="{{ old('email') }}"
                               class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors {{ $errors->has('email') ? 'border-red-500' : '' }}"
                               placeholder="john@example.com">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Password Field -->
                <div x-data="{ focused: false, showPassword: false }" class="space-y-2">
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                             :class="focused ? 'text-indigo-600' : 'text-gray-400'">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input id="password" 
                               name="password" 
                               type="password" 
                               autocomplete="new-password"
                               x-focus="focused = true"
                               x-blur="focused = false"
                               required
                               class="pl-10 pr-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors {{ $errors->has('password') ? 'border-red-500' : '' }}"
                               placeholder="•••••••••">
                        <button type="button" 
                                x-on:click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class="fas" 
                               :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"
                               :class="focused ? 'text-indigo-600' : 'text-gray-400'"></i>
                        </button>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Password Confirmation Field -->
                <div x-data="{ focused: false, showPassword: false }" class="space-y-2">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                        Confirm Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                             :class="focused ? 'text-indigo-600' : 'text-gray-400'">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input id="password_confirmation" 
                               name="password_confirmation" 
                               type="password" 
                               autocomplete="new-password"
                               x-focus="focused = true"
                               x-blur="focused = false"
                               required
                               class="pl-10 pr-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors {{ $errors->has('password_confirmation') ? 'border-red-500' : '' }}"
                               placeholder="•••••••••">
                        <button type="button" 
                                x-on:click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class="fas" 
                               :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"
                               :class="focused ? 'text-indigo-600' : 'text-gray-400'"></i>
                        </button>
                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Account Type Field -->
                <div x-data="{ focused: false }" class="space-y-2">
                    <label for="role" class="block text-sm font-medium text-gray-700">
                        Account Type
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                             :class="focused ? 'text-indigo-600' : 'text-gray-400'">
                            <i class="fas fa-user-tag"></i>
                        </div>
                        <select id="role" 
                                name="role" 
                                x-focus="focused = true"
                                x-blur="focused = false"
                                required
                                class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors appearance-none {{ $errors->has('role') ? 'border-red-500' : '' }}">
                            <option value="">Select account type</option>
                            <option value="applicant" {{ old('role') == 'applicant' ? 'selected' : '' }}>Applicant</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </div>
                        @error('role')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-300 transform hover:scale-[1.02]">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-user-plus group-hover:translate-x-0.5 transition-transform duration-300"></i>
                    </span>
                    Create Account
                </button>
            </form>
        </div>

        <!-- Login Link -->
        <p class="mt-8 text-center text-sm text-gray-600">
            Already have an account? 
            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
                Sign in here
            </a>
        </p>

        <!-- Security Features -->
        <div class="mt-6 grid grid-cols-3 gap-4">
            <div class="text-center">
                <i class="fas fa-shield-alt text-indigo-600 text-2xl mb-2"></i>
                <p class="text-xs text-gray-600">256-bit encryption</p>
            </div>
            <div class="text-center">
                <i class="fas fa-lock text-indigo-600 text-2xl mb-2"></i>
                <p class="text-xs text-gray-600">Secure login</p>
            </div>
            <div class="text-center">
                <i class="fas fa-user-shield text-indigo-600 text-2xl mb-2"></i>
                <p class="text-xs text-gray-600">Privacy protected</p>
            </div>
        </div>
            </form>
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