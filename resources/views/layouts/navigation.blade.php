
<nav x-data="{ open: false, userMenu: false }"
     class="bg-[#F8F4EC] border-b border-[#E9DFC9] relative z-50">

    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
        <div class="flex justify-between items-center h-20">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}"
                   class="font-['Cormorant_Garamond'] text-3xl sm:text-4xl font-medium tracking-wide text-[#45513D]">
                    Canvas <span class="italic text-[#B18A50]">Chronicles</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden sm:flex items-center gap-8">

                <a href="{{ route('home') }}"
                   class="text-[11px] uppercase tracking-[0.18em] text-[#81786D] hover:text-[#B18A50] transition
                   {{ request()->routeIs('home') ? 'text-[#45513D] font-semibold' : '' }}">
                    Home
                </a>

                <!-- User Dropdown -->
                <div class="relative" @click.outside="userMenu = false">

                    <button
                        @click="userMenu = !userMenu"
                        class="flex items-center gap-3 border border-[#E9DFC9] rounded-full px-4 py-2 text-sm text-[#45513D] hover:border-[#B18A50] transition"
                    >
                        <span class="w-8 h-8 rounded-full bg-[#45513D] text-white flex items-center justify-center font-['Cormorant_Garamond'] text-lg">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>

                        <span class="max-w-[130px] truncate">
                            {{ Auth::user()->name }}
                        </span>

                        <svg class="w-4 h-4 transition-transform duration-200"
                             :class="{ 'rotate-180': userMenu }"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.5" d="M6 9l6 6 6-6"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div
                        x-show="userMenu"
                        x-transition
                        x-cloak
                        class="absolute right-0 mt-3 w-56 bg-white border border-[#E9DFC9] rounded-xl shadow-lg overflow-hidden"
                    >
                        <div class="px-5 py-4 border-b border-[#EEE5D7]">
                            <p class="text-sm font-semibold text-[#292522] truncate">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-[#81786D] mt-1 truncate">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <div class="py-2">
                            <a href="{{ route('profile.edit') }}"
                               class="block px-5 py-3 text-sm text-[#81786D] hover:bg-[#F8F4EC] hover:text-[#45513D] transition">
                                My Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="w-full text-left px-5 py-3 text-sm text-[#A34F3F] hover:bg-[#FAF5F0] transition">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <div class="sm:hidden">
                <button
                    @click="open = !open"
                    class="p-2 text-[#45513D] hover:text-[#B18A50] transition"
                    aria-label="Toggle navigation menu"
                >
                    <svg x-show="!open" class="w-7 h-7" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <svg x-show="open" x-cloak class="w-7 h-7" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="open" x-transition x-cloak class="sm:hidden border-t border-[#E9DFC9] bg-[#F8F4EC]">

        <div class="px-5 py-4 space-y-2">

            <a href="{{ route('home') }}"
               class="block px-4 py-3 rounded-lg text-sm text-[#45513D] hover:bg-[#EEE5D7] transition">
                Home
            </a>

            <a href="{{ route('profile.edit') }}"
               class="block px-4 py-3 rounded-lg text-sm text-[#45513D] hover:bg-[#EEE5D7] transition">
                My Profile
            </a>

        </div>

        <div class="border-t border-[#E9DFC9] px-5 py-5">
            <p class="text-sm font-semibold text-[#292522]">
                {{ Auth::user()->name }}
            </p>

            <p class="text-xs text-[#81786D] mt-1">
                {{ Auth::user()->email }}
            </p>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf

                <button type="submit"
                        class="text-sm text-[#A34F3F] hover:text-[#873E32] transition">
                    Log Out →
                </button>
            </form>
        </div>

    </div>
</nav>
