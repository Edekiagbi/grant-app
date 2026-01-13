@extends('layouts.auth')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-primary-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Logo/Branding -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-primary-600 to-indigo-600 rounded-2xl mb-4 shadow-lg">
                <i class="fas fa-envelope-open-text text-white text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Verify Your Email</h2>
            <p class="text-gray-600">Please verify your email address to activate your account</p>
        </div>

        <!-- Verification Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <!-- Email Display -->
            <div class="bg-primary-50 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-envelope text-white text-sm"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-primary-900">Verification sent to:</p>
                        <p class="text-sm text-primary-700 font-mono">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="space-y-4 mb-6">
                <h3 class="text-sm font-medium text-gray-900">Next Steps:</h3>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 flex-shrink-0"></i>
                        <span>Check your inbox for the verification email</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 flex-shrink-0"></i>
                        <span>Click the verification link in the email</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5 mr-2 flex-shrink-0"></i>
                        <span>Check your spam folder if you don't see it</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-clock text-blue-500 mt-0.5 mr-2 flex-shrink-0"></i>
                        <span>Link expires in 24 hours</span>
                    </li>
                </ul>
            </div>

            <!-- Resend Verification Form -->
            <form wire:submit="resend" class="space-y-4">
                @if (session('resent'))
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <p class="text-sm text-green-800">Verification email resent successfully!</p>
                    </div>
                @endif

                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-primary-600 to-indigo-600 text-white py-3 px-4 rounded-lg font-medium hover:from-primary-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transform transition-all duration-200 hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="processing"
                >
                    <span wire:loading wire:target="resend" class="flex items-center justify-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Resending Verification...
                    </span>
                    <span wire:loading.remove wire:target="resend">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Resend Verification Email
                    </span>
                </button>
            </form>

            <!-- Action Buttons -->
            <div class="mt-6 space-y-3">
                <!-- Logout Option -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button 
                        type="submit" 
                        class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg font-medium hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-200"
                    >
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Sign Out and Login Later
                    </button>
                </form>

                <!-- Update Email -->
                <form method="POST" action="{{ route('logout') }}" class="inline" onsubmit="return confirm('This will sign you out so you can register with a different email.')">
                    @csrf
                    <button type="submit" class="w-full text-primary-600 hover:text-primary-500 py-2 px-4 rounded-lg font-medium border border-primary-200 hover:bg-primary-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200">
                        <i class="fas fa-edit mr-2"></i>
                        Use Different Email
                    </button>
                </form>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-8">
            <div class="bg-blue-50 rounded-lg p-4">
                <h3 class="text-sm font-medium text-blue-900 mb-2">
                    <i class="fas fa-question-circle mr-2"></i>
                    Having Trouble?
                </h3>
                <ul class="text-xs text-blue-700 space-y-1">
                    <li>• Make sure you entered the correct email address</li>
                    <li>• Add noreply@unifygrant.com to your contacts</li>
                    <li>• Wait a few minutes for the email to arrive</li>
                    <li>• Contact support if you still don't receive it</li>
                </ul>
            </div>
        </div>

        <!-- Security Info -->
        <div class="mt-6 text-center">
            <div class="inline-flex items-center text-sm text-gray-500">
                <i class="fas fa-shield-alt mr-2 text-primary-500"></i>
                Your account information is secure and encrypted
            </div>
        </div>
    </div>
</div>
@endsection