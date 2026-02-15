<div 
    x-data="{ lastScroll: 0, isScrolledDown: false }" 
    x-init="() => {
        window.addEventListener('scroll', () => {
            if (window.scrollY > lastScroll) {
                // Scrolling down
                isScrolledDown = true;
            } else {
                // Scrolling up
                isScrolledDown = false;
            }
            lastScroll = window.scrollY;
        });
    }"
    :class="{'-top-16': isScrolledDown, 'top-0': !isScrolledDown}"
    class="w-full sticky transition-all duration-300 ease-in-out md:top-0 top-0 p-4 z-40 bg-white min-h-16 flex items-center justify-between"
>
    <!-- Sidebar Toggle Button -->
    <button @click="sidebar = true; mainsML()" :class="{ 'hidden' : sidebar }" class="focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="20" class="text-gray-700">
            <path d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z"/>
        </svg>
    </button>

    <!-- Authentication Links -->
    <div class="flex items-center space-x-4 ml-auto">
        @auth
            <!-- If the user is authenticated, show the profile dropdown -->
            <div x-data="{ open: false }" class="relative" x-cloak>
                <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                    <img src="{{ Auth::user()->profile_photo_url }}" alt="Profile" class="w-8 h-8 rounded-full">
                    <span class="text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                    <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div 
                    x-show="open" 
                    @click.away="open = false"
                    class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50 py-1"
                >
                    <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        Account Setting
                    </a>
                    <form method="POST" action="{{ route('logout') }}" x-data>
                        @csrf
                        <a href="{{ route('logout') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                           @click.prevent="$root.submit();">
                            Logout
                        </a>
                    </form>
                </div>
            </div>
        @else
            <!-- If the user is not authenticated, show login/register links -->
            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-blue-500">
                    Login
                </a>
                <a href="{{ route('register') }}" class="text-sm font-medium text-gray-700 hover:text-blue-500">
                    Register
                </a>
            </div>
        @endauth
    </div>
</div>
