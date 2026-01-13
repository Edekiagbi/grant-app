@props(['isTransparent' => false])

<nav x-data="{ isOpen: false, isScrolled: false }" 
     x-init="window.addEventListener('scroll', () => { isScrolled = window.pageYOffset > 10 })"
     :class="[
        'fixed top-0 left-0 right-0 z-50 transition-all duration-300',
        isTransparent && !isScrolled ? 'bg-transparent' : 'nav-blur shadow-sm',
        isScrolled ? 'shadow-md' : ''
     ]"
     class="nav">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="/" class="flex items-center">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-indigo-600 to-emerald-500 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-gray-900" :class="isTransparent && !isScrolled ? 'text-white' : 'text-gray-900'">
                            Unify Grant
                        </span>
                    </div>
                </a>
            </div>

             <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium transition-colors">
                    Home
                </a>
                <a href="/about" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium transition-colors">
                    About Us
                </a>
                <a href="/contact" class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium transition-colors">
                    Contact
                </a>
                
                @guest
                 <!-- Get a Grant Dropdown for Guests -->
                 <div class="relative" x-data="{ dropdownOpen: false }" 
                      @mouseenter="window.innerWidth >= 768 ? dropdownOpen = true : null"
                      @mouseleave="window.innerWidth >= 768 ? dropdownOpen = false : null">
                     <button @click="window.innerWidth < 768 ? dropdownOpen = !dropdownOpen : window.location.href='/login'" 
                             @keydown.enter="window.innerWidth < 768 ? dropdownOpen = !dropdownOpen : window.location.href='/login'"
                             class="bg-white text-gray-800 border border-gray-200 px-6 py-2 rounded-lg text-sm font-medium shadow-sm hover:shadow-md transition-all duration-200 hover:bg-gray-50 min-w-[140px] flex items-center justify-between">
                         Get a Grant
                         <svg class="w-4 h-4 ml-2 transition-transform duration-200" 
                              :class="dropdownOpen ? 'rotate-180' : ''" 
                              fill="none" stroke="currentColor" viewBox="0 0 24 24">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                         </svg>
                     </button>
                     
                     <div x-show="dropdownOpen" 
                          x-transition:enter="transition ease-out duration-150"
                          x-transition:enter-start="opacity-0 transform scale-95 -translate-y-2"
                          x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                          x-transition:leave="transition ease-in duration-100"
                          x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
                          x-transition:leave-end="opacity-0 transform scale-95 -translate-y-2"
                          @click.away="dropdownOpen = false"
                          class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100/50 backdrop-blur-sm py-1 z-50">
                         <a href="{{ route('login') }}" 
                            class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition-all duration-150 group">
                             <svg class="w-4 h-4 mr-3 text-gray-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                             </svg>
                             <span class="font-medium">Sign In</span>
                         </a>
                         <a href="{{ route('register') }}" 
                            class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition-all duration-150 group">
                             <svg class="w-4 h-4 mr-3 text-gray-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                             </svg>
                             <span class="font-medium">Create Account</span>
                         </a>
                     </div>
                 </div>
                 @endguest
                 
                 @auth
                     <!-- Dashboard Button for Authenticated Users -->
                     <a href="{{ route('applicant.dashboard') }}" 
                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm font-medium shadow-sm hover:shadow-md hover:bg-indigo-700 transition-all duration-200 min-w-[140px] flex items-center justify-center">
                         Dashboard
                     </a>
                 @endauth
            </div>

<!-- Mobile menu button -->
            <div class="md:hidden">
                <button id="mobile-menu-button"
                        @click="isOpen = !isOpen" 
                        :class="isTransparent && !isScrolled ? 'text-white' : 'text-gray-700'"
                        class="p-3 rounded-lg hover:bg-gray-100 hover:bg-opacity-20 transition-all duration-200 active:scale-95"
                        aria-label="Toggle mobile menu">
                    <div class="relative w-6 h-6">
                        <!-- Hamburger icon -->
                        <div x-show="!isOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                             class="absolute inset-0 flex flex-col justify-center space-y-1.5">
                            <span class="block w-6 h-0.5 bg-current transform transition-all duration-300"></span>
                            <span class="block w-6 h-0.5 bg-current transform transition-all duration-300"></span>
                            <span class="block w-6 h-0.5 bg-current transform transition-all duration-300"></span>
                        </div>
                        <!-- Close icon -->
                        <div x-show="isOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                             class="absolute inset-0 flex items-center justify-center">
                            <span class="block w-6 h-0.5 bg-current transform rotate-45"></span>
                            <span class="block w-6 h-0.5 bg-current transform -rotate-45 absolute"></span>
                        </div>
                    </div>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" 
             x-show="isOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform scale-95 -translate-y-2"
             x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-75"
             x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 transform scale-95 -translate-y-2"
             x-cloak
             :class="{ 'active': isOpen }"
             class="md:hidden absolute top-full left-0 right-0 bg-white rounded-xl shadow-2xl border border-gray-100 mt-2 mx-4"
             style="z-index: 999;">
            <div class="p-4">
                <!-- Navigation Links -->
                <div class="space-y-1">
                    <a href="/" @click="isOpen = false" class="flex items-center px-4 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg text-base font-medium transition-all duration-200 active:scale-98">
                        <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Home
                    </a>
                    <a href="/about" @click="isOpen = false" class="flex items-center px-4 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg text-base font-medium transition-all duration-200 active:scale-98">
                        <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        About Us
                    </a>
                    <a href="/contact" @click="isOpen = false" class="flex items-center px-4 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg text-base font-medium transition-all duration-200 active:scale-98">
                        <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Contact
                    </a>
                    @guest
                    <a href="{{ route('login') }}" @click="isOpen = false" class="flex items-center px-4 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg text-base font-medium transition-all duration-200 active:scale-98">
                        <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Get a Grant
                    </a>
                    @endguest
                </div>
                
                <!-- Auth Section -->
                <div class="mt-6 pt-6 border-t border-gray-100">
                    @auth
                        <a href="{{ route('applicant.dashboard') }}" @click="isOpen = false" class="flex items-center justify-center w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-3 rounded-lg font-medium transition-all duration-200 active:scale-98">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Dashboard
                        </a>
                    @else
                        <div class="space-y-3">
                            <a href="{{ route('register') }}" @click="isOpen = false" class="flex items-center justify-center w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-3 rounded-lg font-medium transition-all duration-200 active:scale-98">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                                Create Account
                            </a>
                            <a href="{{ route('login') }}" @click="isOpen = false" class="flex items-center justify-center w-full border-2 border-indigo-600 text-indigo-600 hover:bg-indigo-600 hover:text-white px-4 py-3 rounded-lg font-medium transition-all duration-200 active:scale-98">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                Sign In
                            </a>
                        </div>
                    @endauth
                </div>
                
                <!-- Quick Links -->
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <div class="grid grid-cols-2 gap-3">
                        <a href="#" @click="isOpen = false" class="flex items-center justify-center px-3 py-2 text-sm text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-200">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Help
                        </a>
                        <a href="#" @click="isOpen = false" class="flex items-center justify-center px-3 py-2 text-sm text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-200">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            FAQs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Spacer for fixed navbar -->
<div class="h-16"></div>

<!-- Mobile Menu JavaScript Fallback -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
            mobileMenu.classList.toggle('show');
            
            // Ensure menu is visible when active
            if (mobileMenu.classList.contains('active')) {
                mobileMenu.style.display = 'block';
                mobileMenu.style.visibility = 'visible';
                mobileMenu.style.zIndex = '999';
            }
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.remove('active');
                mobileMenu.classList.remove('show');
            }
        });
        
        // Close menu when clicking on links
        const menuLinks = mobileMenu.querySelectorAll('a');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                mobileMenu.classList.remove('show');
            });
        });
    }
});
</script>