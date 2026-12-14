
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Canvas Chronicles | Art with a Story')</title>

    <meta name="description"
        content="@yield('meta_description', 'Discover original paintings, elegant calligraphy and handcrafted art at Canvas Chronicles.')">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&family=Great+Vibes&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        :root {
            --ivory: #F8F4EC;
            --cream: #E9DFC9;
            --gold: #B18A50;
            --gold-dark: #80613B;
            --olive: #45513D;
            --charcoal: #292522;
            --text-muted: #777064;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--ivory);
            color: var(--charcoal);
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        .serif {
            font-family: 'Cormorant Garamond', serif;
        }

        .script {
            font-family: 'Great Vibes', cursive;
        }

        .gold-text {
            color: var(--gold-dark);
        }

        .gold-button {
            background: var(--olive);
            color: white;
            transition: .25s ease;
        }

        .gold-button:hover {
            background: var(--gold-dark);
            transform: translateY(-2px);
        }

        .outline-button {
            border: 1px solid var(--gold);
            color: var(--gold-dark);
            transition: .25s ease;
        }

        .outline-button:hover {
            background: var(--gold);
            color: white;
        }

        .site-link {
            transition: color .2s ease;
        }

        .site-link:hover {
            color: var(--gold-dark);
        }

        .brand-logo {
            width: 62px;
            height: 62px;
            object-fit: cover;
            border-radius: 50%;
            border: 1px solid rgba(177, 138, 80, .45);
        }

        .art-card {
            background: #fffdf9;
            border: 1px solid var(--cream);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .art-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(54, 39, 24, .09);
        }

        .art-card img {
            transition: transform .6s ease;
        }

        .art-card:hover img {
            transform: scale(1.045);
        }

        .mobile-menu {
            animation: menuIn .2s ease-out;
        }

        @keyframes menuIn {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        input,
        textarea,
        select {
            max-width: 100%;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        @media (max-width: 640px) {
            .brand-logo {
                width: 48px;
                height: 48px;
            }

            .page-padding {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body x-data="{
    mobileMenuOpen: false,
    accountMenuOpen: false
}">

    {{-- Announcement bar --}}
    <div class="bg-[#45513D] text-white text-center px-3 py-2 text-[10px] sm:text-xs tracking-[.12em] uppercase">
        <span class="text-[#E6C995]">✦</span>
        Art that tells a story — made with love
        <span class="text-[#E6C995]">✦</span>
    </div>

    {{-- Header --}}
    <header class="sticky top-0 z-50 bg-[#F8F4EC]/95 backdrop-blur-md border-b border-[#E7DDCE]">

        <div class="max-w-7xl mx-auto px-4 sm:px-6">

            <div class="h-[76px] sm:h-[88px] flex items-center justify-between gap-3">

                {{-- Logo and brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 min-w-0">

                    <img src="{{ asset('images/logo.png') }}"
                        alt="Canvas Chronicles logo"
                        class="brand-logo shrink-0">

                    <span class="min-w-0">
                        <span class="block serif text-xl sm:text-2xl tracking-[.12em] leading-none">
                            CANVAS
                        </span>

                        <span class="block script text-xl sm:text-2xl text-[#80613B] -mt-1">
                            Chronicles
                        </span>
                    </span>

                </a>

                {{-- Desktop navigation --}}
                <nav class="hidden lg:flex items-center gap-7 text-[11px] uppercase tracking-[.16em] font-semibold">

                    <a href="{{ route('home') }}" class="site-link">Home</a>

                    <a href="{{ route('paintings.index') }}" class="site-link">Our Art</a>

                    <a href="{{ route('home') }}#about" class="site-link">Our Story</a>

                    <a href="{{ route('home') }}#contact" class="site-link">Contact</a>

                    <a href="{{ route('about') }}" class="site-link">About</a>

                </nav>

                {{-- Right actions --}}
                <div class="flex items-center gap-3 sm:gap-4">

                    @auth

                        {{-- Account Dropdown --}}
                        <div class="relative">

                            {{-- Account Button --}}
                            <button
                                type="button"
                                @click="
                                    accountMenuOpen = !accountMenuOpen;
                                    mobileMenuOpen = false;
                                "
                                @click.outside="accountMenuOpen = false"
                                @keydown.escape.window="accountMenuOpen = false"
                                class="flex items-center gap-2 group"
                                :aria-expanded="accountMenuOpen"
                                aria-label="Open account menu">

                                {{-- Profile Image / Initial --}}
                                <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-[#B18A50] bg-[#45513D] flex items-center justify-center shadow-sm group-hover:scale-105 transition">

                                    @if (auth()->user()->profile_photo_path)

                                        <img
                                            src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                                            alt="Profile"
                                            class="w-full h-full object-cover">

                                    @else

                                        <span class="text-white serif text-xl">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </span>

                                    @endif

                                </div>

                                <div class="hidden sm:block text-left">

                                    <span class="block text-[9px] uppercase tracking-[.15em] text-[#80613B]">
                                        Account
                                    </span>

                                    <span class="block text-xs font-semibold text-[#292522] max-w-[100px] truncate">
                                        {{ auth()->user()->name }}
                                    </span>

                                </div>

                                <span
                                    class="text-[#80613B] text-xs transition-transform"
                                    :class="accountMenuOpen ? 'rotate-180' : ''">
                                    ▼
                                </span>

                            </button>

                            {{-- Dropdown Menu --}}
                            <div
                                x-show="accountMenuOpen"
                                x-cloak
                                x-transition
                                @click.outside="accountMenuOpen = false"
                                class="absolute right-0 top-full mt-3 w-64 bg-[#F8F4EC] border border-[#E7DDCE] shadow-xl rounded-xl overflow-hidden z-[100]">

                                {{-- Account Header --}}
                                <div class="px-5 py-4 bg-[#45513D] text-white">

                                    <p class="serif text-xl">
                                        Welcome Back
                                    </p>

                                    <p class="text-xs text-white/70 mt-1 truncate">
                                        {{ auth()->user()->email }}
                                    </p>

                                </div>

                                {{-- Account Links --}}
                                <div class="p-2">

                                    <a href="{{ route('profile.edit') }}"
                                        class="flex items-center gap-3 px-4 py-3 text-sm text-[#292522] hover:bg-[#EEE5D7] rounded-lg transition">
                                        <span class="text-lg text-[#80613B]">♙</span>
                                        My Profile
                                    </a>

                                    <a href="{{ route('orders.index') }}"
                                        class="flex items-center gap-3 px-4 py-3 text-sm text-[#292522] hover:bg-[#EEE5D7] rounded-lg transition">
                                        <span class="text-lg text-[#80613B]">▤</span>
                                        My Orders
                                    </a>

                                    <a href="{{ route('wishlist.index') }}"
                                        class="flex items-center gap-3 px-4 py-3 text-sm text-[#292522] hover:bg-[#EEE5D7] rounded-lg transition">
                                        <span class="text-lg text-[#80613B]">♡</span>
                                        My Wishlist
                                    </a>

                                    <a href="{{ route('cart.index') }}"
                                        class="flex items-center gap-3 px-4 py-3 text-sm text-[#292522] hover:bg-[#EEE5D7] rounded-lg transition">
                                        <span class="text-lg text-[#80613B]">♧</span>
                                        My Cart
                                    </a>

                                    @if (auth()->user()->role === 'admin')

                                        <a href="{{ route('admin.dashboard') }}"
                                            class="flex items-center gap-3 px-4 py-3 text-sm text-[#292522] hover:bg-[#EEE5D7] rounded-lg transition">
                                            <span class="text-lg text-[#80613B]">⚙</span>
                                            Admin Dashboard
                                        </a>

                                    @endif

                                    <div class="border-t border-[#E7DDCE] my-2"></div>

                                    {{-- Logout --}}
                                    <form method="POST" action="{{ route('logout') }}">

                                        @csrf

                                        <button type="submit"
                                            class="w-full flex items-center gap-3 px-4 py-3 text-sm text-[#9B4D43] hover:bg-[#F5E8E3] rounded-lg transition text-left">

                                            <span class="text-lg">↪</span>
                                            Logout

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @else

                        {{-- Guest Actions --}}
                        <a href="{{ route('login') }}"
                            class="hidden sm:inline-block text-xs uppercase tracking-wider site-link">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                            class="hidden sm:inline-block bg-[#45513D] text-white px-5 py-3 rounded-full text-xs uppercase tracking-wider hover:bg-[#80613B] transition">
                            Register
                        </a>

                    @endauth

                    {{-- Mobile Menu Button --}}
                    <button
                        type="button"
                        @click="
                            mobileMenuOpen = !mobileMenuOpen;
                            accountMenuOpen = false;
                        "
                        class="lg:hidden w-10 h-10 flex items-center justify-center border border-[#E7DDCE] rounded-full"
                        aria-label="Toggle navigation"
                        :aria-expanded="mobileMenuOpen">

                        {{-- Hamburger Icon --}}
                        <svg
                            x-show="!mobileMenuOpen"
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M4 7h16M4 12h16M4 17h16" />

                        </svg>

                        {{-- Close Icon --}}
                        <svg
                            x-show="mobileMenuOpen"
                            x-cloak
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M6 6l12 12M18 6L6 18" />

                        </svg>

                    </button>

                </div>

            </div>

        </div>

        {{-- Mobile Navigation --}}
        <div
            x-show="mobileMenuOpen"
            x-cloak
            x-transition
            @click.outside="mobileMenuOpen = false"
            @keydown.escape.window="mobileMenuOpen = false"
            class="mobile-menu lg:hidden border-t border-[#E7DDCE] bg-[#F8F4EC]">

            <nav class="max-w-7xl mx-auto px-5 py-5 flex flex-col">

                <a
                    @click="mobileMenuOpen = false"
                    href="{{ route('home') }}"
                    class="py-3 border-b border-[#E7DDCE] text-sm">
                    Home
                </a>

                <a
                    @click="mobileMenuOpen = false"
                    href="{{ route('paintings.index') }}"
                    class="py-3 border-b border-[#E7DDCE] text-sm">
                    Explore Art
                </a>

                <a
                    @click="mobileMenuOpen = false"
                    href="{{ route('home') }}#about"
                    class="py-3 border-b border-[#E7DDCE] text-sm">
                    Our Story
                </a>

                <a
                    @click="mobileMenuOpen = false"
                    href="{{ route('home') }}#contact"
                    class="py-3 border-b border-[#E7DDCE] text-sm">
                    Contact
                </a>

                {{-- Corrected About Link --}}
                <a
                    @click="mobileMenuOpen = false"
                    href="{{ route('about') }}"
                    class="py-3 border-b border-[#E7DDCE] text-sm">
                    About
                </a>

                @auth

                    {{-- Mobile Account Information --}}
                    <div class="py-4 border-b border-[#E7DDCE]">

                        <div class="flex items-center gap-3">

                            <div class="w-11 h-11 rounded-full overflow-hidden border-2 border-[#B18A50] bg-[#45513D] flex items-center justify-center">

                                @if (auth()->user()->profile_photo_path)

                                    <img
                                        src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}"
                                        class="w-full h-full object-cover"
                                        alt="Profile">

                                @else

                                    <span class="text-white serif text-xl">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>

                                @endif

                            </div>

                            <div class="min-w-0">

                                <p class="font-semibold text-sm truncate">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="text-xs text-[#81786D] truncate">
                                    {{ auth()->user()->email }}
                                </p>

                            </div>

                        </div>

                    </div>

                    <p class="text-[10px] uppercase tracking-[.2em] text-[#80613B] pt-4 pb-2">
                        My Account
                    </p>

                    <a
                        @click="mobileMenuOpen = false"
                        href="{{ route('profile.edit') }}"
                        class="py-3 border-b border-[#E7DDCE] text-sm">
                        My Profile
                    </a>

                    <a
                        @click="mobileMenuOpen = false"
                        href="{{ route('orders.index') }}"
                        class="py-3 border-b border-[#E7DDCE] text-sm">
                        My Orders
                    </a>

                    <a
                        @click="mobileMenuOpen = false"
                        href="{{ route('wishlist.index') }}"
                        class="py-3 border-b border-[#E7DDCE] text-sm">
                        My Wishlist
                    </a>

                    <a
                        @click="mobileMenuOpen = false"
                        href="{{ route('cart.index') }}"
                        class="py-3 border-b border-[#E7DDCE] text-sm">
                        My Cart
                    </a>

                    @if (auth()->user()->role === 'admin')

                        <a
                            @click="mobileMenuOpen = false"
                            href="{{ route('admin.dashboard') }}"
                            class="py-3 border-b border-[#E7DDCE] text-sm">
                            ⚙ Admin Dashboard
                        </a>

                    @endif

                    {{-- Mobile Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="py-3">

                        @csrf

                        <button type="submit" class="text-sm text-[#9B4D43]">
                            Logout
                        </button>

                    </form>

                @else

                    <a
                        @click="mobileMenuOpen = false"
                        href="{{ route('login') }}"
                        class="py-3 border-b border-[#E7DDCE] text-sm">
                        Login
                    </a>

                    <a
                        @click="mobileMenuOpen = false"
                        href="{{ route('register') }}"
                        class="py-3 text-sm text-[#80613B] font-semibold">
                        Create an Account
                    </a>

                @endauth

            </nav>

        </div>

    </header>

    {{-- Flash messages --}}
    <main class="min-h-[60vh]">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-3">

            @if (session('success'))

                <div class="mb-4 p-4 rounded-xl bg-[#E8F0E4] text-[#385C37] text-sm border border-[#D4E4CE]">
                    {{ session('success') }}
                </div>

            @endif

            @if (session('error'))

                <div class="mb-4 p-4 rounded-xl bg-[#F8E8E6] text-[#8B3D3D] text-sm border border-[#EED1CE]">
                    {{ session('error') }}
                </div>

            @endif

            @if ($errors->any())

                <div class="mb-4 p-4 rounded-xl bg-[#F8E8E6] text-[#8B3D3D] text-sm border border-[#EED1CE]">

                    <ul class="list-disc pl-5 space-y-1">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

        </div>

        @yield('content')

    </main>

    {{-- Footer --}}
    <footer id="contact" class="mt-20 bg-[#292522] text-[#F8F4EC]">

        <div class="max-w-7xl mx-auto px-5 sm:px-6 py-12 sm:py-16">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">

                {{-- Brand --}}
                <div class="sm:col-span-2 lg:col-span-1">

                    <div class="flex items-center gap-3 mb-5">

                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="Canvas Chronicles"
                            class="w-16 h-16 rounded-full object-cover">

                        <div>

                            <p class="serif text-xl tracking-widest">
                                CANVAS
                            </p>

                            <p class="script text-2xl text-[#D5B77E] -mt-2">
                                Chronicles
                            </p>

                        </div>

                    </div>

                    <p class="text-sm text-white/60 leading-7 max-w-xs">
                        Every canvas holds a story. Discover art, faith and calligraphy created to bring beauty into
                        your space.
                    </p>

                </div>

                {{-- Explore --}}
                <div>

                    <h3 class="serif text-2xl text-[#D5B77E] mb-4">
                        Explore
                    </h3>

                    <div class="space-y-3 text-sm text-white/65 flex flex-col">

                        <a href="{{ route('home') }}" class="hover:text-white">
                            Home
                        </a>

                        <a href="{{ route('paintings.index') }}" class="hover:text-white">
                            All Artwork
                        </a>

                        <a href="{{ route('about') }}" class="hover:text-white">
                            Our Story
                        </a>

                    </div>

                </div>

                {{-- Customer Care --}}
                <div>

                    <h3 class="serif text-2xl text-[#D5B77E] mb-4">
                        Customer Care
                    </h3>

                    <div class="space-y-3 text-sm text-white/65 flex flex-col">

                        <a href="{{ route('chat.index') }}" class="hover:text-white">
                            Contact Us
                        </a>

                        <a href="{{ route('home') }}#faq" class="hover:text-white">
                            FAQs
                        </a>

                    </div>

                </div>

                {{-- Social Media --}}
                <div>

                    <h3 class="serif text-2xl text-[#D5B77E] mb-4">
                        Stay Inspired
                    </h3>

                    <p class="text-sm text-white/60 leading-6 mb-4">
                        Follow our latest artwork and creative moments.
                    </p>

                    <a
                        href="https://www.instagram.com/canvas_chronicles_k41/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 border border-[#B18A50] px-5 py-3 text-xs uppercase tracking-widest hover:bg-[#713D48] transition">

                        Instagram ↗

                    </a>

                </div>

            </div>

            {{-- Copyright --}}
            <div class="border-t border-white/15 mt-12 pt-6 flex flex-col sm:flex-row justify-between gap-3 text-xs text-white/40">

                <p>
                    © {{ date('Y') }} Canvas Chronicles. All rights reserved.
                </p>

                <p class="italic">
                    Art • Faith • Calligraphy
                </p>

            </div>

        </div>

    </footer>

    @stack('scripts')

    {{-- Floating Customer Chat Button --}}
    <a
        href="{{ route('chat.index') }}"
        class="fixed bottom-6 right-6 z-50 flex items-center gap-3 rounded-full bg-[#45513D] px-5 py-4 text-white shadow-xl transition-all duration-300 hover:bg-[#35402F] hover:-translate-y-1"
        aria-label="Open customer support chat">

        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-7 w-7"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8">

            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M8 10h8M8 14h5m-1 7-4-4H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-5l-4 4z" />

        </svg>

        <span class="text-sm font-semibold tracking-wide">
            Chat Box
        </span>

    </a>

</body>
</html>
