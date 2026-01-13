@extends('layouts.auth')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-primary-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Logo/Branding -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-primary-600 to-indigo-600 rounded-2xl mb-4 shadow-lg">
                <i class="fas fa-lock text-white text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Set New Password</h2>
            <p class="text-gray-600">Choose a strong password for your account</p>
        </div>

        <!-- Reset Password Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form wire:submit="resetPassword" class="space-y-6">
                <!-- Email Address (Hidden) -->
                <input type="hidden" wire:model="email" value="{{ $email }}">

                <!-- Token (Hidden) -->
                <input type="hidden" wire:model="token" value="{{ $token }}">

                <!-- New Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        New Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400 text-sm"></i>
                        </div>
                        <input 
                            wire:model="password" 
                            id="password" 
                            name="password" 
                            type="password"
                            required
                            class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 text-sm"
                            placeholder="Enter new password"
                        >
                        <button 
                            type="button" 
                            @click="passwordVisible = !passwordVisible"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center"
                        >
                            <i class="fas text-gray-400 text-sm" :class="passwordVisible ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Confirm New Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400 text-sm"></i>
                        </div>
                        <input 
                            wire:model="password_confirmation" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            type="password"
                            required
                            class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 text-sm"
                            placeholder="Confirm new password"
                        >
                        <button 
                            type="button" 
                            @click="confirmPasswordVisible = !confirmPasswordVisible"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center"
                        >
                            <i class="fas text-gray-400 text-sm" :class="confirmPasswordVisible ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Requirements -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Password Requirements:</h4>
                    <ul class="text-xs text-gray-600 space-y-1">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            At least 8 characters long
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Contains uppercase and lowercase letters
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Contains at least one number
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            Contains at least one special character
                        </li>
                    </ul>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-primary-600 to-indigo-600 text-white py-3 px-4 rounded-lg font-medium hover:from-primary-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transform transition-all duration-200 hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="processing"
                >
                    <span wire:loading wire:target="resetPassword" class="flex items-center justify-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Resetting Password...
                    </span>
                    <span wire:loading.remove wire:target="resetPassword">
                        Reset Password
                    </span>
                </button>

                <!-- Success Message -->
                @if (session('status'))
                    <script>
                        // Redirect to login after successful reset
                        setTimeout(() => {
                            window.location.href = '{{ route("login") }}';
                        }, 2000);
                    </script>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-0.5 mr-3"></i>
                        <div>
                            <h4 class="text-sm font-medium text-green-800">Password Reset Successful!</h4>
                            <p class="text-sm text-green-700 mt-1">{{ session('status') }}</p>
                            <p class="text-xs text-green-600 mt-2">Redirecting to login...</p>
                        </div>
                    </div>
                @endif
            </form>

            <!-- Back to Login -->
            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm text-primary-600 hover:text-primary-500 font-medium flex items-center justify-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Login
                </a>
            </div>
        </div>

        <!-- Security Info -->
        <div class="mt-8 text-center">
            <div class="inline-flex items-center text-sm text-gray-500">
                <i class="fas fa-shield-alt mr-2 text-primary-500"></i>
                Your password is encrypted and secure
            </div>
        </div>

        <!-- Alert -->
        @if (session('error'))
            <div class="mt-4 bg-red-50 border border-red-200 rounded-lg p-4 flex items-start">
                <i class="fas fa-exclamation-triangle text-red-500 mt-0.5 mr-3"></i>
                <div>
                    <h4 class="text-sm font-medium text-red-800">Reset Link Error</h4>
                    <p class="text-sm text-red-700 mt-1">{{ session('error') }}</p>
                    <p class="text-xs text-red-600 mt-2">
                        <a href="{{ route('password.request') }}" class="underline">Request a new reset link</a>
                    </p>
                </div>
            </div>
        @endif
    </div>

    <script>
        // Password visibility toggles
        function initPasswordToggles() {
            const passwordInputs = document.querySelectorAll('input[type="password"]');
            const toggleButtons = document.querySelectorAll('button[type="button"]');
            
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('input');
                    const icon = this.querySelector('i');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });
        }

        document.addEventListener('DOMContentLoaded', initPasswordToggles);
    </script>
@endsection