<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'BesurekAI - Melestarikan Warisan Bengkulu')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <!-- Laravel Vite CSS and JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="selection:bg-heritageGreen selection:text-white min-h-screen flex flex-col {{ request()->routeIs('education') ? 'bg-background text-on-surface besurek-pattern-bg font-body-md' : (request()->routeIs('detection') ? 'bg-background text-on-background font-body-md besurek-pattern' : 'bg-[#F0F2F5] text-slate-800 font-sans') }}">
    <!-- MainHeader -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <nav class="max-w-[1200px] mx-auto px-6 py-4 flex items-center justify-between">
            <!-- Logo Section -->
            <div class="flex items-center">
                <span class="text-2xl font-bold text-heritageGreen" data-purpose="brand-logo">BesurekAI</span>
            </div>
            <!-- Navigation Links (Desktop) -->
            <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-gray-600">
                <a class="{{ request()->routeIs('home') ? 'text-heritageGreen border-b-2 border-heritageGreen pb-1' : 'hover:text-heritageGreen transition-colors' }}" href="{{ route('home') }}">Beranda</a>
                <a class="{{ request()->routeIs('education') ? 'text-heritageGreen border-b-2 border-heritageGreen pb-1' : 'hover:text-heritageGreen transition-colors' }}" href="{{ route('education') }}">Pusat Edukasi</a>
                <a class="{{ request()->routeIs('detection') ? 'text-heritageGreen border-b-2 border-heritageGreen pb-1' : 'hover:text-heritageGreen transition-colors' }}" href="{{ route('detection') }}">Dashboard Deteksi</a>
                <a class="{{ request()->routeIs('about') ? 'text-heritageGreen border-b-2 border-heritageGreen pb-1' : 'hover:text-heritageGreen transition-colors' }}" href="{{ route('about') }}">Tentang Kami</a>
            </div>
            <!-- CTA Button (Desktop) -->
            <div class="hidden md:block">
                <a href="{{ route('detection') }}" class="bg-heritageGreen text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-opacity-90 transition-all shadow-sm">
                    Coba Sekarang
                </a>
            </div>
            <!-- Hamburger Button (Mobile) -->
            <button id="mobile-menu-btn" class="md:hidden flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-100 transition-colors" aria-label="Toggle menu">
                <span id="hamburger-icon" class="material-symbols-outlined text-heritageGreen text-2xl">menu</span>
                <span id="close-icon" class="material-symbols-outlined text-heritageGreen text-2xl hidden">close</span>
            </button>
        </nav>
        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white shadow-lg">
            <div class="max-w-[1200px] mx-auto px-6 py-4 flex flex-col space-y-1">
                <a class="px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-heritageGreen/5 text-heritageGreen font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-heritageGreen' }} transition-colors" href="{{ route('home') }}">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-lg">home</span>
                        Beranda
                    </span>
                </a>
                <a class="px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('education') ? 'bg-heritageGreen/5 text-heritageGreen font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-heritageGreen' }} transition-colors" href="{{ route('education') }}">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-lg">menu_book</span>
                        Pusat Edukasi
                    </span>
                </a>
                <a class="px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('detection') ? 'bg-heritageGreen/5 text-heritageGreen font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-heritageGreen' }} transition-colors" href="{{ route('detection') }}">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-lg">search</span>
                        Dashboard Deteksi
                    </span>
                </a>
                <a class="px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('about') ? 'bg-heritageGreen/5 text-heritageGreen font-bold' : 'text-gray-600 hover:bg-gray-50 hover:text-heritageGreen' }} transition-colors" href="{{ route('about') }}">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-lg">info</span>
                        Tentang Kami
                    </span>
                </a>
                <div class="pt-3 pb-1">
                    <a href="{{ route('detection') }}" class="block w-full text-center bg-heritageGreen text-white px-6 py-3 rounded-xl text-sm font-semibold hover:bg-opacity-90 transition-all shadow-sm">
                        Coba Sekarang
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100">
        <div class="max-w-[1200px] mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between">
            <!-- Footer Logo and Copyright -->
            <div class="mb-6 md:mb-0">
                <span class="text-xl font-bold text-heritageGreen block mb-2">BesurekAI</span>
                <p class="text-xs text-gray-400">© 2024 BesurekAI. Melestarikan Warisan melalui Inovasi Digital.</p>
            </div>
            <!-- Footer Links -->
            <div class="flex flex-wrap justify-center gap-x-8 gap-y-4 text-xs font-medium text-gray-500">
                <a class="hover:text-heritageGreen" href="#">Kebijakan Privasi</a>
                <a class="hover:text-heritageGreen" href="#">Syarat &amp; Ketentuan</a>
                <a class="hover:text-heritageGreen" href="#">Kontak Kami</a>
                <a class="hover:text-heritageGreen" href="#">Peta Situs</a>
            </div>
        </div>
    </footer>

    <!-- Scroll Fade-In Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile menu toggle
            const menuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const hamburgerIcon = document.getElementById('hamburger-icon');
            const closeIcon = document.getElementById('close-icon');

            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', () => {
                    const isOpen = !mobileMenu.classList.contains('hidden');
                    if (isOpen) {
                        mobileMenu.classList.add('hidden');
                        hamburgerIcon.classList.remove('hidden');
                        closeIcon.classList.add('hidden');
                    } else {
                        mobileMenu.classList.remove('hidden');
                        hamburgerIcon.classList.add('hidden');
                        closeIcon.classList.remove('hidden');
                    }
                });
            }

            // Scroll reveal observer
            const observerOptions = { threshold: 0.1 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (entry.target.classList.contains('scroll-reveal')) {
                            entry.target.classList.add('visible');
                        } else {
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            entry.target.classList.remove('opacity-0', 'translate-y-10');
                        }
                    }
                });
            }, observerOptions);

            document.querySelectorAll('section > div').forEach(el => {
                if (!el.classList.contains('scroll-reveal')) {
                    el.classList.add('transition-all', 'duration-1000', 'opacity-0', 'translate-y-10');
                }
                observer.observe(el);
            });

            document.querySelectorAll('.scroll-reveal').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
</body>
</html>
