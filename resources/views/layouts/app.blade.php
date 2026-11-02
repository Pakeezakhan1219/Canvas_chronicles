
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Canvas Chronicles | My Account</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #F8F4EC;
            color: #292522;
        }

        .brand-font {
            font-family: 'Cormorant Garamond', serif;
        }
    </style>
</head>

<body class="antialiased">

    <div class="min-h-screen bg-[#F8F4EC]">

        <!-- Navigation -->
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-[#F8F4EC] border-b border-[#E9DFC9]">
                <div class="max-w-7xl mx-auto py-7 px-5 sm:px-8 lg:px-10">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

    </div>

</body>
</html>
