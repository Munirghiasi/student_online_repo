<nav x-data="{ open: false }" class="navbar-custom shadow-lg" style="
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-bottom: none;
">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="bg-white/20 p-2 rounded-xl backdrop-blur-sm transition-all duration-300 group-hover:bg-white/30 group-hover:scale-105">
                            <x-application-logo class="block h-8 w-auto filter brightness-0 invert" />
                        </div>
                        <span class="text-white font-bold text-xl hidden md:block" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                            Student Online
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="nav-link-custom">
                        <i class="bi bi-speedometer2 me-2"></i>
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48" class="dropdown-custom">
                    <x-slot name="trigger">
                        <button class="user-menu-trigger inline-flex items-center px-4 py-2 text-sm leading-4 font-medium rounded-xl text-white bg-white/10 backdrop-blur-sm hover:bg-white/20 focus:outline-none transition-all duration-300 ease-out border border-white/20 hover:border-white/30 hover:scale-105 hover:shadow-lg">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-purple-400 to-pink-400 rounded-full flex items-center justify-center text-white font-semibold text-sm shadow-md">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="font-semibold">{{ Auth::user()->name }}</span>
                            </div>

                            <div class="ms-2 transition-transform duration-300">
                                <svg class="fill-current h-4 w-4 transform transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="py-1 dropdown-content-custom">
                            <x-dropdown-link :href="route('profile.edit')" class="dropdown-item-custom">
                                <i class="bi bi-person me-3 text-purple-500"></i>
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" class="dropdown-item-custom logout-item"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    <i class="bi bi-box-arrow-right me-3 text-red-400"></i>
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="mobile-menu-btn inline-flex items-center justify-center p-3 rounded-xl text-white bg-white/10 backdrop-blur-sm hover:bg-white/20 focus:outline-none transition-all duration-300 border border-white/20">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden mobile-menu-content" style="
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.98) 0%, rgba(118, 75, 162, 0.98) 100%);
        backdrop-filter: blur(20px);
    ">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="mobile-nav-link">
                <i class="bi bi-speedometer2 me-3"></i>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/20">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-white/70">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="mobile-nav-link">
                    <i class="bi bi-person me-3"></i>
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" class="mobile-nav-link logout-mobile"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        <i class="bi bi-box-arrow-right me-3"></i>
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
/* Custom Navbar Styles */
.navbar-custom {
    backdrop-filter: blur(10px);
    position: relative;
    z-index: 1000;
}

/* Navigation Links */
.nav-link-custom {
    @apply px-4 py-2 rounded-xl text-white/90 font-medium transition-all duration-300 ease-out border border-transparent;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
}

.nav-link-custom:hover {
    @apply text-white bg-white/20 border-white/30 transform scale-105;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.nav-link-custom.active {
    @apply text-white bg-white/25 border-white/40;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

/* Dropdown Styles */
.dropdown-content-custom {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    overflow: hidden;
}

.dropdown-item-custom {
    @apply px-4 py-3 text-gray-700 hover:text-gray-900 transition-all duration-200 ease-out border-b border-gray-100 last:border-b-0;
    display: flex;
    align-items: center;
}

.dropdown-item-custom:hover {
    @apply bg-gradient-to-r from-purple-50 to-pink-50 transform scale-105;
    margin-left: 4px;
    margin-right: 4px;
    border-radius: 8px;
}

.dropdown-item-custom.logout-item:hover {
    @apply bg-gradient-to-r from-red-50 to-orange-50;
}

/* User Menu Trigger Animation */
.user-menu-trigger:hover svg {
    transform: rotate(180deg);
}

/* Mobile Menu Styles */
.mobile-menu-btn {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.mobile-menu-btn:hover {
    transform: scale(1.1);
}

.mobile-menu-content {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.mobile-nav-link {
    @apply px-4 py-3 text-white/90 font-medium transition-all duration-200 ease-out border-l-4 border-transparent flex items-center;
}

.mobile-nav-link:hover {
    @apply text-white bg-white/10 border-l-4 border-white/50;
    padding-left: 20px;
}

.mobile-nav-link.active {
    @apply text-white bg-white/15 border-l-4 border-white;
}

.mobile-nav-link.logout-mobile:hover {
    @apply bg-red-500/20 border-l-4 border-red-400;
}

/* Logo Hover Effects */
.logo-container:hover .logo-icon {
    transform: rotate(-10deg) scale(1.1);
}

/* Glass morphism effects */
.glass-effect {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Smooth transitions for all interactive elements */
* {
    transition-property: color, background-color, border-color, transform, box-shadow;
    transition-duration: 0.3s;
    transition-timing-function: ease-out;
}
</style>

<script>
// Add some interactive animations
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effect to user avatar
    const userTrigger = document.querySelector('.user-menu-trigger');
    if (userTrigger) {
        userTrigger.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        userTrigger.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    }

    // Add click animation to mobile menu button
    const mobileBtn = document.querySelector('.mobile-menu-btn');
    if (mobileBtn) {
        mobileBtn.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
        });
    }
});
</script>