<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CaptainMount</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <nav class="bg-white shadow px-4 py-3 flex items-center justify-between">
        <a href="/" class="text-xl font-bold text-green-700">CaptainMount</a>
        <button id="nav-toggle" class="md:hidden text-green-700 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>
        <div id="nav-menu" class="hidden md:flex md:items-center md:space-x-6 absolute md:static top-16 left-0 w-full md:w-auto bg-white md:bg-transparent shadow md:shadow-none z-50">
            <a href="/treks" class="block px-4 py-2 md:p-0 hover:text-green-700">Treks</a>
            <a href="/blog" class="block px-4 py-2 md:p-0 hover:text-green-700">Blog</a>
            @php
                $waLink = isset($whatsappConfig) && $whatsappConfig->phone_number ?
                    'https://wa.me/' . ltrim($whatsappConfig->phone_number, '+') . '?text=' . urlencode($whatsappConfig->default_message ?? '') :
                    '/booking';
            @endphp
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="block px-4 py-2 md:p-0 bg-green-600 text-white rounded hover:bg-green-700 transition md:bg-green-600 md:text-white md:px-3 md:py-1">Book Now</a>
        </div>
        <script>
            const navToggle = document.getElementById('nav-toggle');
            const navMenu = document.getElementById('nav-menu');
            navToggle.addEventListener('click', () => {
                navMenu.classList.toggle('hidden');
            });
        </script>
    </nav>
    <main class="flex-1">
        @yield('content')
    </main>
    <footer class="bg-white shadow p-4 flex flex-col md:flex-row justify-between items-center text-gray-500 text-sm">
        <div class="text-left">
            &copy; 2025 CaptainMount. All rights reserved.<br>
            Your trusted partner for adventure bookings.
        </div>
        <div class="mt-4 md:mt-0 flex flex-wrap gap-4 text-right">
            @isset($pages)
                @foreach($pages as $page)
                    <a href="/{{ $page->slug }}" class="hover:text-green-700">{{ $page->title }}</a>
                @endforeach
            @endisset
        </div>
    </footer>
</body>
</html>
