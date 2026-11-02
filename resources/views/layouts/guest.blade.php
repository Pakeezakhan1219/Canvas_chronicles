
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Canvas Chronicles | Account</title>
   <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #F8F4EC;
        }

        .brand-font {
            font-family: 'Cormorant Garamond', serif;
        }
    </style>
</head>

<body class="antialiased">

    <div class="min-h-screen flex flex-col bg-[#F8F4EC]">

        {{-- HEADER --}}
        <header class="w-full border-b border-[#E9DFC9] bg-[#F8F4EC]">
            <div class="max-w-7xl mx-auto px-6 sm:px-10 py-5 flex items-center justify-between">

                <a href="{{ route('home') }}"
                   class="brand-font text-3xl sm:text-4xl font-medium tracking-wide text-[#45513D]">
                    Canvas <span class="italic text-[#B18A50]">Chronicles</span>
                </a>

                <a href="{{ route('home') }}"
                   class="text-[10px] sm:text-xs uppercase tracking-[0.18em] text-[#81786D] hover:text-[#45513D] transition">
                    Back to Store →
                </a>

            </div>
        </header>


        {{-- MAIN CONTENT --}}
        <main class="flex-1 flex items-center justify-center px-5 py-12 sm:py-16 relative overflow-hidden">

            {{-- Decorative background elements --}}
            <div class="absolute top-16 left-8 sm:left-20 text-[#B18A50]/20 text-5xl brand-font">
                ✦
            </div>

            <div class="absolute bottom-16 right-8 sm:right-20 text-[#45513D]/10 text-6xl brand-font">
                ✦
            </div>

            <div class="relative z-10 w-full max-w-md">
                {{ $slot }}
            </div>

        </main>


        {{-- FOOTER --}}
        <footer class="border-t border-[#E9DFC9] py-5 px-5 text-center">

            <p class="text-[10px] uppercase tracking-[0.2em] text-[#81786D]">
                © {{ date('Y') }} Canvas Chronicles. All rights reserved.
            </p>

            <p class="brand-font italic text-base text-[#B18A50] mt-1">
                Art that tells a story.
            </p>

        </footer>

    </div>

</body>
</html>
