<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GlowCraft - LED Sign Board Studio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Orbitron:wght@400;700;900&family=Dancing+Script:wght@700&family=Pacifico&family=Satisfy&family=Righteous&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @stack('styles')
</head>
<body>
    <div class="cursor-glow" id="cursorGlow"></div>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <script>
        const navbar = document.getElementById('navbar');
        const hamburger = document.getElementById('hamburger');

        if (navbar && hamburger) {
            hamburger.addEventListener('click', function () {
                const isOpen = navbar.classList.toggle('nav-open');
                hamburger.setAttribute('aria-expanded', String(isOpen));
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
