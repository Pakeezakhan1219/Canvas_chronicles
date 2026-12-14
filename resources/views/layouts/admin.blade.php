
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | Canvas Chronicles</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #F8F4EC;
        }

        .heading {
            font-family: 'Playfair Display', serif;
        }

        .sidebar-link {
            transition: all .2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #B18A50;
            color: white;
        }
    </style>

    @stack('styles')
</head>

<body class="text-[#292522]" x-data="{ mobileMenuOpen: false }">

    <div class="min-h-screen flex">

        <!-- DESKTOP SIDEBAR -->
        <aside class="w-64 bg-[#45513D] text-white flex-shrink-0 hidden md:flex flex-col">

            <div class="px-6 py-8 border-b border-white/10 text-center">
                <div class="mb-2 flex justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" class="w-20 h-auto">
                </div>

                <h1 class="heading text-2xl text-[#E4C58D]">
                      <a href="{{route('home')}}" class="hover:text-white transition duration-300">
                    Canvas Chronicles
                </a>
                </h1>

                <p class="text-xs text-white/60 mt-2 tracking-widest uppercase">
                    Admin Panel
                </p>
            </div>

            @php
                $menuItems = [
                    ['name' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => '⌂'],
                    ['name' => 'Paintings', 'route' => 'admin.paintings.index', 'icon' => '▧'],
                    ['name' => 'Categories', 'route' => 'admin.categories.index', 'icon' => '▦'],
                    ['name' => 'Orders', 'route' => 'admin.orders.index', 'icon' => '🛍'],
                    ['name' => 'Customers', 'route' => 'admin.customers.index', 'icon' => '♙'],
                    ['name' => 'Reviews', 'route' => 'admin.reviews.index', 'icon' => '☆'],
                    ['name' => 'FAQs', 'route' => 'admin.faqs.index', 'icon' => '?'],
                    ['name' => 'Messages', 'route' => 'admin.chat.index', 'icon' => '☏'],
                    ['name' => 'Settings', 'route' => 'admin.settings.index', 'icon' => '⚙'],
                ];
            @endphp

            <nav class="flex-1 px-4 py-6 space-y-2">

                @foreach ($menuItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl
                       {{ request()->routeIs($item['route']) ? 'active' : 'text-white/80' }}">

                        <span class="text-xl w-6 text-center">{{ $item['icon'] }}</span>
                        <span class="font-medium text-sm">{{ $item['name'] }}</span>
                    </a>
                @endforeach

            </nav>

            <div class="p-5 border-t border-white/10">
                <p class="text-sm text-white/70 mb-3">
                    Logged in as {{ auth()->user()->name ?? 'Admin' }}
                </p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 transition">
                        ↪ &nbsp; Logout
                    </button>
                </form>
            </div>

        </aside>


        <!-- MOBILE SIDEBAR OVERLAY -->
        <div
            x-show="mobileMenuOpen"
            x-transition.opacity
            @click="mobileMenuOpen = false"
            class="fixed inset-0 bg-black/50 z-40 md:hidden"
            style="display: none;">
        </div>

        <!-- MOBILE SIDEBAR -->
        <aside
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 w-72 max-w-[85%] bg-[#45513D] text-white z-50 flex flex-col md:hidden overflow-y-auto"
            style="display: none;">

            <div class="px-6 py-6 border-b border-white/10 text-center relative">

                <button @click="mobileMenuOpen = false"
                    class="absolute right-4 top-4 text-white text-2xl">
                    &times;
                </button>

                <div class="mb-2 flex justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" class="w-16 h-auto">
                </div>

                <h1 class="heading text-xl text-[#E4C58D]">
                    <a href="{{route('home')}}" class="hover:text-white transition duration-300">
                    Canvas Chronicles
                </a>
                </h1>

                <p class="text-xs text-white/60 mt-2 tracking-widest uppercase">
                    Admin Panel
                </p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">

                @foreach ($menuItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="sidebar-link flex items-center gap-4 px-4 py-3 rounded-xl
                       {{ request()->routeIs($item['route']) ? 'active' : 'text-white/80' }}">

                        <span class="text-xl w-6 text-center">{{ $item['icon'] }}</span>
                        <span class="font-medium text-sm">{{ $item['name'] }}</span>
                    </a>
                @endforeach

            </nav>

            <div class="p-5 border-t border-white/10">
                <p class="text-sm text-white/70 mb-3">
                    Logged in as {{ auth()->user()->name ?? 'Admin' }}
                </p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 transition">
                        ↪ &nbsp; Logout
                    </button>
                </form>
            </div>

        </aside>


        <!-- MAIN CONTENT -->
        <main class="flex-1 min-w-0">

            <!-- TOP HEADER -->
            <header class="bg-white/90 border-b border-[#E5D9C8] px-4 md:px-9 py-4 md:py-5 flex justify-between items-center">

                <div class="flex items-center gap-3">

                    <!-- MOBILE MENU BUTTON -->
                    <button
                        @click="mobileMenuOpen = true"
                        class="md:hidden w-10 h-10 flex items-center justify-center rounded-lg bg-[#EEE5D7] text-[#45513D] text-2xl"
                        aria-label="Open admin menu">
                        ☰
                    </button>

                    <div>
                        <p class="text-xs text-[#8A806F] uppercase tracking-widest">
                            Canvas Chronicles
                        </p>

                        <h2 class="heading text-lg md:text-2xl font-semibold text-[#45513D]">
                            @yield('page-heading', 'Admin Panel')
                        </h2>
                    </div>

                </div>

                <div class="flex items-center gap-2 md:gap-3">

                    <div class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-[#EEE5D7] text-[#45513D] flex items-center justify-center font-bold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="hidden sm:block">
                        <p class="font-semibold text-sm">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </p>
                        <p class="text-xs text-[#8A806F]">Administrator</p>
                    </div>

                </div>

            </header>


            <!-- PAGE CONTENT -->
            <div class="p-4 md:p-9">

                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

                <footer class="text-center text-xs text-[#A39A8D] mt-10">
                    © {{ date('Y') }} Canvas Chronicles. All rights reserved.
                </footer>

            </div>

        </main>

    </div>

    @stack('scripts')

</body>
</html>
