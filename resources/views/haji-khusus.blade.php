<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haji Khusus - Alhijaz Tour</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-sm text-gray-800 bg-gray-50">

    <!-- 1. Top Bar -->
    <div class="bg-red-700 text-white text-sm py-2 px-4 md:px-8 w-full z-50 relative flex justify-between items-center">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
            <span>CS Cucu 0858 8153 4932</span>
        </div>
        <div></div>
    </div>

        <!-- 2. Main Navbar -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100 z-40 sticky top-0 w-full py-3 md:py-4 px-4 md:px-8 flex justify-between items-center transition-all duration-300">
        <!-- Kiri (Logo) -->
        <a href="{{ url('/') }}" class="flex-shrink-0 group">
            <img src="{{ asset('images/logo-alhijaz.png') }}" class="h-10 md:h-12 transform group-hover:scale-105 transition-transform duration-300" alt="Logo Alhijaz">
        </a>
        
        <!-- Tengah (Links) -->
        <div class="hidden md:flex gap-8 font-bold text-sm tracking-wide uppercase">
            <a href="{{ url('/') }}" class="relative group text-gray-700 hover:text-red-700 transition-colors py-1">
                Home
                <span class="absolute left-0 bottom-0 w-0 group-hover:w-full h-0.5 bg-red-700 transition-all duration-300"></span>
            </a>

            <a href="{{ route('haji-khusus') }}" class="relative group text-red-700 transition-colors py-1">
                Haji Khusus
                <span class="absolute left-0 bottom-0 w-full h-0.5 bg-red-700 transition-all duration-300"></span>
            </a>
            <a href="{{ route('badal-umroh') }}" class="relative group text-gray-700 hover:text-red-700 transition-colors py-1">
                Badal Umroh
                <span class="absolute left-0 bottom-0 w-0 group-hover:w-full h-0.5 bg-red-700 transition-all duration-300"></span>
            </a>
            <a href="{{ route('paket') }}" class="relative group text-gray-700 hover:text-red-700 transition-colors py-1">
                Paket Umrah/Haji
                <span class="absolute left-0 bottom-0 w-0 group-hover:w-full h-0.5 bg-red-700 transition-all duration-300"></span>
            </a>
        </div>

        <!-- Kanan (Auth) -->
        <div class="hidden md:flex items-center gap-4">
            @guest
                <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-red-700 uppercase tracking-wide transition-colors relative group py-1">
                    Login Admin
                    <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-red-700 transition-all duration-300 group-hover:w-full"></span>
                </a>
            @endguest

            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-red-700 to-red-800 hover:from-red-800 hover:to-red-900 text-white font-bold text-sm px-5 py-2.5 rounded-full transition-all shadow-[0_4px_14px_0_rgba(185,28,28,0.39)] hover:shadow-[0_6px_20px_rgba(185,28,28,0.23)] transform hover:-translate-y-0.5">Panel Admin</a>
                @else
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-red-700 font-bold text-sm tracking-wide transition hidden sm:inline-block">Pesanan Saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline m-0 p-0">
                        @csrf
                        <button type="submit" class="text-red-700 hover:text-white hover:bg-red-700 font-bold text-sm transition-all border-2 border-red-700 px-4 py-2 rounded-full shadow-sm hover:shadow-md">Logout</button>
                    </form>
                @endif
            @endauth
        </div>

        <!-- Mobile Menu Button (Hamburger) -->
        <div class="flex md:hidden items-center">
            <button id="mobile-menu-btn" type="button" class="text-gray-700 hover:text-red-700 focus:outline-none focus:text-red-700 transition duration-150 ease-in-out p-2">
                <svg class="h-7 w-7" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden absolute top-full left-0 w-full bg-white shadow-lg border-t border-gray-100 flex-col py-4 px-6 gap-4 md:hidden z-50">
            <!-- Links -->
            <a href="{{ url('/') }}" class="font-bold text-sm tracking-wide uppercase text-gray-700 hover:text-red-700 transition-colors">Home</a>
            <a href="{{ route('haji-khusus') }}" class="font-bold text-sm tracking-wide uppercase text-gray-700 hover:text-red-700 transition-colors">Haji Khusus</a>
            <a href="{{ route('badal-umroh') }}" class="font-bold text-sm tracking-wide uppercase text-gray-700 hover:text-red-700 transition-colors">Badal Umroh</a>
            <a href="{{ route('paket') }}" class="font-bold text-sm tracking-wide uppercase text-gray-700 hover:text-red-700 transition-colors">Paket Umrah/Haji</a>
            
            <hr class="border-gray-100">
            
            <!-- Auth -->
            @guest
                <a href="{{ route('login') }}" class="font-bold text-sm tracking-wide uppercase text-gray-700 hover:text-red-700 transition-colors">Login Admin</a>
            @endguest

            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="bg-red-700 text-white font-bold text-sm px-5 py-2.5 rounded-full text-center inline-block">Panel Admin</a>
                @else
                    <a href="{{ route('dashboard') }}" class="font-bold text-sm tracking-wide uppercase text-gray-700 hover:text-red-700 transition-colors">Pesanan Saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="text-red-700 font-bold text-sm text-left">Logout</button>
                    </form>
                @endif
            @endauth
        </div>
    </nav>

    <!-- Script Hamburger Menu -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');

            if (btn && menu) {
                btn.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                    menu.classList.toggle('flex');
                });
            }
        });
    </script>

    <!-- Hero Promo Slider Section -->
    <section class="w-full bg-gradient-to-b from-red-50 via-white to-white py-0 md:py-6 lg:py-8">
        <div class="w-full px-0 md:max-w-4xl md:mx-auto md:px-4 sm:md:px-6">
            <div class="relative w-full h-[200px] sm:h-[250px] md:h-[280px] lg:h-[350px] xl:h-[420px] overflow-hidden rounded-none md:rounded-3xl shadow-md md:shadow-[0_20px_50px_rgba(185,28,28,0.15)] border-0 md:border-4 border-white group bg-white">
                
                <!-- Slide 1 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100 z-10">
                    <img src="{{ asset('images/slide-1.jpg') }}" class="w-full h-full object-cover md:object-contain object-center" alt="Promo Slide 1">
                </div>
                
                <!-- Slide 2 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 z-0">
                    <img src="{{ asset('images/slide-2.jpg') }}" class="w-full h-full object-cover md:object-contain object-center" alt="Promo Slide 2">
                </div>
                
                <!-- Slide 3 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 z-0">
                    <img src="{{ asset('images/slide-3.jpg') }}" class="w-full h-full object-cover md:object-contain object-center" alt="Promo Slide 3">
                </div>
                
                <!-- Slide 4 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 z-0">
                    <img src="{{ asset('images/slide-4.jpg') }}" class="w-full h-full object-cover md:object-contain object-center" alt="Promo Slide 4">
                </div>

                <!-- Indikator Navigasi Bawah -->
                <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-30 flex space-x-3 bg-black/20 backdrop-blur-sm px-4 py-2 rounded-full">
                    <button class="slide-indicator w-2.5 h-2.5 rounded-full bg-red-600 opacity-100 shadow-md transition-all duration-300"></button>
                    <button class="slide-indicator w-2.5 h-2.5 rounded-full bg-white opacity-50 hover:opacity-100 shadow-md transition-all duration-300"></button>
                    <button class="slide-indicator w-2.5 h-2.5 rounded-full bg-white opacity-50 hover:opacity-100 shadow-md transition-all duration-300"></button>
                    <button class="slide-indicator w-2.5 h-2.5 rounded-full bg-white opacity-50 hover:opacity-100 shadow-md transition-all duration-300"></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Script Logika Auto Slider -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentSlide = 0;
            const slides = document.querySelectorAll('.hero-slide');
            const indicators = document.querySelectorAll('.slide-indicator');
            
            if(slides.length > 1) {
                setInterval(() => {
                    slides[currentSlide].classList.remove('opacity-100', 'z-10');
                    slides[currentSlide].classList.add('opacity-0', 'z-0');
                    indicators[currentSlide].classList.remove('bg-red-600', 'opacity-100');
                    indicators[currentSlide].classList.add('bg-white', 'opacity-50');
                    
                    currentSlide = (currentSlide + 1) % slides.length;
                    
                    slides[currentSlide].classList.remove('opacity-0', 'z-0');
                    slides[currentSlide].classList.add('opacity-100', 'z-10');
                    indicators[currentSlide].classList.remove('bg-white', 'opacity-50');
                    indicators[currentSlide].classList.add('bg-red-600', 'opacity-100');
                }, 4000);
            }
        });
    </script>

    <!-- Banner Merah Solusi Mudah (Full Width) -->
    <div class="bg-red-700 w-full py-6 relative z-20 mb-10 border-t-4 border-red-800">
        <div class="max-w-5xl mx-auto px-6">
            
            <div class="flex flex-col md:flex-row justify-between items-center gap-8 md:gap-12 w-full">
                
                <!-- Judul (Pojok Kiri) -->
                <div class="border-l-4 border-yellow-500 pl-5 text-left md:w-1/3">
                    <h2 class="text-2xl md:text-3xl lg:text-4xl font-black text-white tracking-tight uppercase leading-snug">SOLUSI MUDAH DAFTAR HAJI PLUS</h2>
                </div>

                <!-- Items diposisikan di sebelahnya -->
                <div class="flex flex-wrap justify-center gap-12 md:gap-16 items-center md:w-2/3 md:justify-end pr-4">
                    
                    <!-- Kolom Kiri -->
                    <div class="flex flex-col items-center">
                        <img src="{{ asset('images/best-price-1.png.webp') }}" class="h-20 md:h-24 mb-3 object-contain hover:scale-105 transition-transform" alt="Best Price">
                        <span class="text-white font-bold text-base md:text-lg text-center">Bayar DP $4.500</span>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="flex flex-col items-center">
                        <img src="{{ asset('images/AGREE-1.png') }}" class="h-20 md:h-24 mb-3 object-contain hover:scale-105 transition-transform" alt="Pembiayaan Syariah">
                        <span class="text-white font-bold text-base md:text-lg text-center">Pembiayaan Syariah No.Porsi</span>
                    </div>

                </div>

            </div>
            
        </div>
    </div>

    <!-- SEKSI A: Solusi & Keunggulan -->
    <section class="bg-white py-4 px-4">
        <div class="max-w-5xl mx-auto px-6">

            <!-- Kutipan Ayat -->
            <div class="text-center max-w-4xl mx-auto mb-16">
                <p class="text-lg md:text-xl text-gray-700 italic leading-relaxed">
                    "Barangsiapa mengingkari (kewajiban) haji, maka ketahuilah bahwa Allah Mahakaya (tidak memerlukan sesuatu) dari seluruh alam"
                </p>
                <p class="text-md font-bold text-red-800 mt-4">(QS Ali Imran: 97)</p>
            </div>

            <!-- Keunggulan Haji Khusus -->
            <div class="flex items-center justify-center gap-6 mb-12 w-full mx-auto relative">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-32 bg-red-100 rounded-full blur-3xl -z-10 opacity-60"></div>
                <div class="flex-grow h-[2px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
                <h2 class="text-2xl md:text-3xl lg:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-800 to-red-600 uppercase tracking-tight text-center leading-snug drop-shadow-sm">
                    KEUNGGULAN HAJI<br>KHUSUS ALHIJAZ
                </h2>
                <div class="flex-grow h-[2px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
            </div>

            <!-- Kontainer Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Kotak 1 -->
                <div class="group bg-gradient-to-br from-teal-900 to-teal-950 rounded-2xl p-8 flex flex-col h-full shadow-xl hover:shadow-[0_20px_50px_rgba(20,184,166,0.2)] border border-teal-800/50 hover:border-teal-500/30 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl group-hover:bg-teal-400/20 transition-colors duration-500"></div>
                    <div class="w-14 h-14 bg-teal-800/50 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-yellow-500/20 transition-all duration-500 border border-teal-700/50 group-hover:border-yellow-500/30 shadow-inner">
                        <svg class="w-7 h-7 text-yellow-400 group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-yellow-400 uppercase font-extrabold text-lg tracking-wide mb-3 group-hover:text-yellow-300 transition-colors">DP HANYA $4.500</h3>
                    <p class="text-teal-50 text-sm leading-relaxed opacity-90 group-hover:opacity-100 transition-opacity">Bayar DP via Transfer atau langsung. Porsi Kemenag proses 1 x 24 jam</p>
                </div>

                <!-- Kotak 2 -->
                <div class="group bg-gradient-to-br from-teal-900 to-teal-950 rounded-2xl p-8 flex flex-col h-full shadow-xl hover:shadow-[0_20px_50px_rgba(20,184,166,0.2)] border border-teal-800/50 hover:border-teal-500/30 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl group-hover:bg-teal-400/20 transition-colors duration-500"></div>
                    <div class="w-14 h-14 bg-teal-800/50 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-yellow-500/20 transition-all duration-500 border border-teal-700/50 group-hover:border-yellow-500/30 shadow-inner">
                        <svg class="w-7 h-7 text-yellow-400 group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21L12 5l7 16M12 5v16M8 21l4-10 4 10"></path></svg>
                    </div>
                    <h3 class="text-yellow-400 uppercase font-extrabold text-lg tracking-wide mb-3 group-hover:text-yellow-300 transition-colors">TENDA VIP</h3>
                    <p class="text-teal-50 text-sm leading-relaxed opacity-90 group-hover:opacity-100 transition-opacity">Maktab Mina VIP ber AC 113, 114, 115 jarak hanya 300 meter dari Jamarat</p>
                </div>

                <!-- Kotak 3 -->
                <div class="group bg-gradient-to-br from-teal-900 to-teal-950 rounded-2xl p-8 flex flex-col h-full shadow-xl hover:shadow-[0_20px_50px_rgba(20,184,166,0.2)] border border-teal-800/50 hover:border-teal-500/30 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl group-hover:bg-teal-400/20 transition-colors duration-500"></div>
                    <div class="w-14 h-14 bg-teal-800/50 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-yellow-500/20 transition-all duration-500 border border-teal-700/50 group-hover:border-yellow-500/30 shadow-inner">
                        <svg class="w-7 h-7 text-yellow-400 group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    </div>
                    <h3 class="text-yellow-400 uppercase font-extrabold text-lg tracking-wide mb-3 group-hover:text-yellow-300 transition-colors">SNI ISO 9001:2015 QMS</h3>
                    <p class="text-teal-50 text-sm leading-relaxed opacity-90 group-hover:opacity-100 transition-opacity">Alhijaz Telah Lulus Uji Dan Bersertifikasi Memenuhi Kualifikasi atas : SNI ISO 9001:2015 QMS Quality Management System.</p>
                </div>

                <!-- Kotak 4 -->
                <div class="group bg-gradient-to-br from-teal-900 to-teal-950 rounded-2xl p-8 flex flex-col h-full shadow-xl hover:shadow-[0_20px_50px_rgba(20,184,166,0.2)] border border-teal-800/50 hover:border-teal-500/30 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl group-hover:bg-teal-400/20 transition-colors duration-500"></div>
                    <div class="w-14 h-14 bg-teal-800/50 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-yellow-500/20 transition-all duration-500 border border-teal-700/50 group-hover:border-yellow-500/30 shadow-inner">
                        <svg class="w-7 h-7 text-yellow-400 group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="text-yellow-400 uppercase font-extrabold text-lg tracking-wide mb-3 group-hover:text-yellow-300 transition-colors">3 TAHAP BIMBINGAN</h3>
                    <p class="text-teal-50 text-sm leading-relaxed opacity-90 group-hover:opacity-100 transition-opacity">3 x Manasik, sebelum keberangkatan dengan simulasi miniatur Kabah</p>
                </div>

                <!-- Kotak 5 -->
                <div class="group bg-gradient-to-br from-teal-900 to-teal-950 rounded-2xl p-8 flex flex-col h-full shadow-xl hover:shadow-[0_20px_50px_rgba(20,184,166,0.2)] border border-teal-800/50 hover:border-teal-500/30 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl group-hover:bg-teal-400/20 transition-colors duration-500"></div>
                    <div class="w-14 h-14 bg-teal-800/50 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-yellow-500/20 transition-all duration-500 border border-teal-700/50 group-hover:border-yellow-500/30 shadow-inner">
                        <svg class="w-7 h-7 text-yellow-400 group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-yellow-400 uppercase font-extrabold text-lg tracking-wide mb-3 group-hover:text-yellow-300 transition-colors">USTADZ, MUTHAWIF 2 ORG/BUS</h3>
                    <p class="text-teal-50 text-sm leading-relaxed opacity-90 group-hover:opacity-100 transition-opacity">Selain ustad kami ada 2 orang muthawif setiap bus yang akan siap membimbing pelaksanaan rukun haji</p>
                </div>

                <!-- Kotak 6 -->
                <div class="group bg-gradient-to-br from-teal-900 to-teal-950 rounded-2xl p-8 flex flex-col h-full shadow-xl hover:shadow-[0_20px_50px_rgba(20,184,166,0.2)] border border-teal-800/50 hover:border-teal-500/30 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl group-hover:bg-teal-400/20 transition-colors duration-500"></div>
                    <div class="w-14 h-14 bg-teal-800/50 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-yellow-500/20 transition-all duration-500 border border-teal-700/50 group-hover:border-yellow-500/30 shadow-inner">
                        <svg class="w-7 h-7 text-yellow-400 group-hover:text-yellow-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-yellow-400 uppercase font-extrabold text-lg tracking-wide mb-3 group-hover:text-yellow-300 transition-colors">TOURLEADER</h3>
                    <p class="text-teal-50 text-sm leading-relaxed opacity-90 group-hover:opacity-100 transition-opacity">Seorang Tour Leader perwakilan dari Alhijaz yang akan bertugas mengatur segal hal teknis dan operasional</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SEKSI B: Biaya Haji Khusus -->
    <section class="relative bg-gradient-to-b from-[#8b1818] via-[#6e1313] to-red-950 py-16 px-4 text-white overflow-hidden">
        <!-- Ornamen Latar Belakang -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-20">
            <div class="absolute -top-20 -left-20 w-96 h-96 bg-red-500 rounded-full blur-3xl mix-blend-screen"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-yellow-600 rounded-full blur-3xl mix-blend-screen"></div>
        </div>

        <div class="max-w-6xl mx-auto px-6 relative z-10">
            <!-- Judul Section -->
            <div class="flex flex-col items-center justify-center text-center mb-12">
                <span class="text-yellow-400 font-bold tracking-widest text-sm mb-2 uppercase">Informasi Harga</span>
                <h2 class="text-2xl md:text-3xl lg:text-4xl font-black uppercase tracking-wider text-white drop-shadow-md">
                    BIAYA HAJI KHUSUS ALHIJAZ
                </h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-transparent via-yellow-500 to-transparent mt-4 rounded-full"></div>
            </div>

            <!-- Kontainer Gambar Biaya -->
            <div class="max-w-4xl mx-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 md:gap-10 items-center">
                    
                    <!-- Kolom Kiri -->
                    <div class="group overflow-hidden rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] bg-gradient-to-br from-yellow-100 to-white p-1.5 md:p-2 hover:scale-[1.03] hover:shadow-[0_0_40px_rgba(234,179,8,0.3)] border border-yellow-600/30 transition-all duration-500 transform perspective-1000">
                        <div class="overflow-hidden rounded-xl relative">
                            <!-- Efek cahaya kilauan saat dihover -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                            <img src="{{ asset('images/haji-2026.jpg') }}" alt="Biaya Haji 2026" class="w-full h-auto object-contain transition-transform duration-700 group-hover:scale-105">
                        </div>
                    </div>
                    
                    <!-- Kolom Kanan -->
                    <div class="group overflow-hidden rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] bg-gradient-to-br from-yellow-100 to-white p-1.5 md:p-2 hover:scale-[1.03] hover:shadow-[0_0_40px_rgba(234,179,8,0.3)] border border-yellow-600/30 transition-all duration-500 transform perspective-1000">
                        <div class="overflow-hidden rounded-xl relative">
                            <!-- Efek cahaya kilauan saat dihover -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                            <img src="{{ asset('images/WEB-HAJ2.jpg.webp') }}" alt="Web Haji 2" class="w-full h-auto object-contain transition-transform duration-700 group-hover:scale-105">
                        </div>
                    </div>

                </div>
            </div>

            <!-- Tombol Konsultasi WA Glowing -->
            <div class="mt-10 text-center">
                <div class="relative group inline-block">
                    <!-- Efek Glowing Background -->
                    <div class="absolute -inset-1 bg-gradient-to-r from-green-400 via-emerald-500 to-teal-500 rounded-full blur opacity-70 group-hover:opacity-100 transition duration-500 group-hover:duration-200 animate-pulse"></div>
                    
                    <!-- Tombol Utama -->
                    <a href="https://wa.me/6285881534932" target="_blank" class="relative inline-flex items-center justify-center gap-2 px-6 py-3 lg:px-8 lg:py-3.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-full font-extrabold text-base shadow-xl hover:scale-[1.02] transition-all duration-300 ring-1 ring-white/20">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Konsultasi Via WA Sekarang
                        <svg class="w-4 h-4 group-hover:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- SEKSI C: Cara Mudah Daftar -->
    <section class="bg-gradient-to-b from-white to-gray-50 py-10 px-4">
        <div class="max-w-4xl mx-auto px-6">
            
            <div class="flex items-center justify-center gap-6 mb-10 w-full mx-auto relative">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-48 h-24 bg-yellow-100 rounded-full blur-3xl -z-10 opacity-60"></div>
                <div class="flex-grow h-[1.5px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
                <h2 class="text-xl md:text-2xl lg:text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-800 to-red-600 uppercase tracking-tight text-center leading-snug drop-shadow-sm">
                    CARA MUDAH DAFTAR<br>HAJI KHUSUS
                </h2>
                <div class="flex-grow h-[1.5px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
            </div>

            <!-- Blok 1 -->
            <div class="group flex flex-col md:flex-row gap-8 items-center bg-white rounded-3xl p-6 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-gray-100 hover:shadow-[0_20px_50px_rgba(185,28,28,0.1)] transition-all duration-500 hover:-translate-y-1 relative overflow-hidden">
                <!-- Aksen Latar -->
                <div class="absolute -top-20 -left-20 w-40 h-40 bg-red-50 rounded-full blur-3xl"></div>
                
                <div class="w-full md:w-1/2 relative z-10">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-red-100 text-red-700 font-black text-lg mb-4 ring-4 ring-red-50 shadow-sm">1</div>
                    <h3 class="text-xl md:text-2xl font-extrabold text-gray-900 mb-4 group-hover:text-red-700 transition-colors">BAYAR DP $4.500</h3>
                    <div class="space-y-4 text-gray-600 text-base leading-relaxed">
                        <p class="font-bold text-gray-800 border-b-2 border-red-100 pb-2 inline-block">Dokumen Persyaratan yang diperlukan:</p>
                        <ul class="list-none space-y-3">
                            <li class="flex items-center gap-3 bg-gray-50 py-2 px-3 rounded-xl hover:bg-red-50 transition-colors border border-gray-100">
                                <div class="bg-green-100 p-1 rounded-full shadow-sm"><svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                                <span class="font-medium text-sm sm:text-sm">Fotokopi KTP & KK (Kartu Keluarga)</span>
                            </li>
                            <li class="flex items-center gap-3 bg-gray-50 py-2 px-3 rounded-xl hover:bg-red-50 transition-colors border border-gray-100">
                                <div class="bg-green-100 p-1 rounded-full shadow-sm"><svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                                <span class="font-medium text-sm sm:text-sm">Fotokopi Buku Nikah (suami istri)</span>
                            </li>
                            <li class="flex items-center gap-3 bg-gray-50 py-2 px-3 rounded-xl hover:bg-red-50 transition-colors border border-gray-100">
                                <div class="bg-green-100 p-1 rounded-full shadow-sm"><svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                                <span class="font-medium text-sm sm:text-sm">Fotokopi Akte Kelahiran / Ijazah</span>
                            </li>
                            <li class="flex items-center gap-3 bg-gray-50 py-2 px-3 rounded-xl hover:bg-red-50 transition-colors border border-gray-100">
                                <div class="bg-green-100 p-1 rounded-full shadow-sm"><svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                                <span class="font-medium text-sm sm:text-sm">Pas Foto berwarna latar putih</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="w-full md:w-1/2 flex justify-center relative z-10">
                    <img src="{{ asset('images/dp-bayar-tunai.jpg.webp') }}" alt="Bayar DP Tunai" class="max-h-72 w-auto object-contain rounded-xl shadow-xl border-4 border-white group-hover:scale-105 group-hover:-rotate-2 transition-all duration-500">
                </div>
            </div>

            <!-- Blok 2 (Zig-zag layout) -->
            <div class="group mt-8 flex flex-col md:flex-row-reverse gap-8 items-center bg-white rounded-3xl p-6 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-gray-100 hover:shadow-[0_20px_50px_rgba(234,179,8,0.15)] transition-all duration-500 hover:-translate-y-1 relative overflow-hidden">
                <!-- Aksen Latar -->
                <div class="absolute -bottom-20 -right-20 w-40 h-40 bg-yellow-50 rounded-full blur-3xl"></div>
                
                <div class="w-full md:w-1/2 relative z-10">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-yellow-100 text-yellow-700 font-black text-lg mb-4 ring-4 ring-yellow-50 shadow-sm">2</div>
                    <h3 class="text-xl md:text-2xl font-extrabold text-gray-900 mb-4 group-hover:text-yellow-600 transition-colors">PEMBIAYAAN SESUAI FATWA MUI</h3>
                    <div class="space-y-4 text-gray-600 text-base leading-relaxed">
                        <p class="font-bold text-gray-800 border-b-2 border-yellow-100 pb-2 inline-block">Solusi pembiayaan melalui Amitra Syariah:</p>
                        <ul class="list-none space-y-3">
                            <li class="flex items-center gap-3 bg-gray-50 py-2 px-3 rounded-xl hover:bg-yellow-50 transition-colors border border-gray-100">
                                <div class="bg-blue-100 p-1 rounded-full shadow-sm"><svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg></div>
                                <span class="text-sm sm:text-sm"><strong class="font-bold text-gray-900">Syar'i:</strong> Sesuai kaidah Islam tanpa riba</span>
                            </li>
                            <li class="flex items-center gap-3 bg-gray-50 py-2 px-3 rounded-xl hover:bg-yellow-50 transition-colors border border-gray-100">
                                <div class="bg-blue-100 p-1 rounded-full shadow-sm"><svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg></div>
                                <span class="text-sm sm:text-sm"><strong class="font-bold text-gray-900">Legal & Aman:</strong> Diawasi oleh OJK</span>
                            </li>
                            <li class="flex items-center gap-3 bg-gray-50 py-2 px-3 rounded-xl hover:bg-yellow-50 transition-colors border border-gray-100">
                                <div class="bg-blue-100 p-1 rounded-full shadow-sm"><svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg></div>
                                <span class="font-medium text-sm sm:text-sm">Syarat mudah, proses cepat, transparan</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="w-full md:w-1/2 flex justify-center relative z-10">
                    <img src="{{ asset('images/tabungan-hajj.jpg.webp') }}" alt="Tabungan Haji Amitra" class="max-h-72 w-auto object-contain rounded-xl shadow-xl border-4 border-white group-hover:scale-105 group-hover:rotate-2 transition-all duration-500">
                </div>
            </div>
            
        </div>
    </section>

    <!-- SEKSI D: Hotel Jamaah Haji -->
    <section class="bg-gradient-to-b from-gray-50 to-white py-12 px-4 relative overflow-hidden">
        <!-- Aksen Bulatan Transparan -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-red-50 rounded-full blur-3xl opacity-50 -z-10"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-yellow-50 rounded-full blur-3xl opacity-50 -z-10"></div>

        <div class="max-w-6xl mx-auto px-6 relative z-10">
            <div class="flex items-center justify-center gap-6 mb-12 w-full mx-auto relative">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-48 h-24 bg-red-100 rounded-full blur-3xl -z-10 opacity-60"></div>
                <div class="flex-grow h-[1.5px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
                <h2 class="text-xl md:text-2xl lg:text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-800 to-red-600 uppercase tracking-tight text-center leading-snug drop-shadow-sm">
                    HOTEL JAMAAH<br>HAJI ALHIJAZ
                </h2>
                <div class="flex-grow h-[1.5px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                <!-- Hotel 1 -->
                <div class="group overflow-hidden rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.08)] bg-white p-2 border border-gray-100 hover:shadow-[0_20px_40px_rgba(185,28,28,0.15)] transition-all duration-500 relative">
                    <div class="overflow-hidden rounded-xl relative">
                        <!-- Efek cahaya kilauan saat dihover -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                        <img src="{{ asset('images/sofwah_web.webp') }}" alt="Hotel Sofwah" class="w-full h-auto object-contain transition-transform duration-700">
                    </div>
                </div>
                
                <!-- Hotel 2 -->
                <div class="group overflow-hidden rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.08)] bg-white p-2 border border-gray-100 hover:shadow-[0_20px_40px_rgba(185,28,28,0.15)] transition-all duration-500 relative">
                    <div class="overflow-hidden rounded-xl relative">
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                        <img src="{{ asset('images/movenpcik-mdh-web.webp') }}" alt="Hotel Movenpick" class="w-full h-auto object-contain transition-transform duration-700">
                    </div>
                </div>
                
                <!-- Hotel 3 -->
                <div class="group overflow-hidden rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.08)] bg-white p-2 border border-gray-100 hover:shadow-[0_20px_40px_rgba(185,28,28,0.15)] transition-all duration-500 relative">
                    <div class="overflow-hidden rounded-xl relative">
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                        <img src="{{ asset('images/prestige_mekkahweb.webp') }}" alt="Hotel Prestige" class="w-full h-auto object-contain transition-transform duration-700">
                    </div>
                </div>
                
                <!-- Hotel 4 -->
                <div class="group overflow-hidden rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.08)] bg-white p-2 border border-gray-100 hover:shadow-[0_20px_40px_rgba(185,28,28,0.15)] transition-all duration-500 relative">
                    <div class="overflow-hidden rounded-xl relative">
                        <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                        <img src="{{ asset('images/Hotel-Al-Ritz-madinah-web.webp') }}" alt="Hotel Al Ritz" class="w-full h-auto object-contain transition-transform duration-700">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SEKSI E: Perlengkapan Haji -->
    <section class="bg-gradient-to-b from-white to-gray-50 py-12 px-4 relative overflow-hidden">
        <!-- Aksen Background -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-red-50 rounded-full blur-3xl opacity-50 -z-10"></div>
        <div class="max-w-5xl mx-auto px-6 relative z-10">
            <div class="flex items-center justify-center gap-6 mb-12 w-full mx-auto relative">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-48 h-24 bg-yellow-100 rounded-full blur-3xl -z-10 opacity-60"></div>
                <div class="flex-grow h-[1.5px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
                <h2 class="text-xl md:text-2xl lg:text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-800 to-red-600 uppercase tracking-tight text-center leading-snug drop-shadow-sm">
                    PERLENGKAPAN HAJI<br>KHUSUS
                </h2>
                <div class="flex-grow h-[1.5px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 max-w-4xl mx-auto">
                <div class="rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.08)] bg-white p-2 border border-gray-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                    <img src="{{ asset('images/Perlengkapan-Haji-2026-pr_web.webp') }}" alt="Perlengkapan Haji Perempuan" class="w-full h-auto object-contain rounded-xl">
                </div>
                <div class="rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.08)] bg-white p-2 border border-gray-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                    <img src="{{ asset('images/Perlengkapan-Haji-2026_web.webp') }}" alt="Perlengkapan Haji Laki-laki" class="w-full h-auto object-contain rounded-xl">
                </div>
            </div>
        </div>
    </section>

    <!-- SEKSI F: Dokumentasi Jamaah -->
    <section class="bg-gradient-to-b from-gray-50 to-white py-12 px-4 relative overflow-hidden">
        <!-- Aksen Background -->
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-yellow-50 rounded-full blur-3xl opacity-50 -z-10"></div>
        <div class="max-w-6xl mx-auto px-6 relative z-10">
            <div class="flex items-center justify-center gap-6 mb-12 w-full mx-auto relative">
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-48 h-24 bg-red-100 rounded-full blur-3xl -z-10 opacity-60"></div>
                <div class="flex-grow h-[1.5px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
                <h2 class="text-xl md:text-2xl lg:text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-800 to-red-600 uppercase tracking-tight text-center leading-snug drop-shadow-sm">
                    DOKUMENTASI JAMAAH<br>HAJI KHUSUS
                </h2>
                <div class="flex-grow h-[1.5px] bg-gradient-to-r from-transparent via-red-200 to-transparent hidden md:block"></div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                <!-- Foto 1 -->
                <div class="rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.06)] bg-white p-1.5 md:p-2 border border-gray-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                    <img src="{{ asset('images/haji2024_8-1.jpg.webp') }}" alt="Dokumentasi Jamaah Haji 1" class="w-full aspect-[4/3] object-cover rounded-lg">
                </div>
                <!-- Foto 2 -->
                <div class="rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.06)] bg-white p-1.5 md:p-2 border border-gray-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                    <img src="{{ asset('images/haji2024_2-1.jpg.webp') }}" alt="Dokumentasi Jamaah Haji 2" class="w-full aspect-[4/3] object-cover rounded-lg">
                </div>
                <!-- Foto 3 -->
                <div class="rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.06)] bg-white p-1.5 md:p-2 border border-gray-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                    <img src="{{ asset('images/haji-khusus-1446hnew.jpg.webp') }}" alt="Dokumentasi Jamaah Haji 3" class="w-full aspect-[4/3] object-cover rounded-lg">
                </div>
                <!-- Foto 4 -->
                <div class="rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.06)] bg-white p-1.5 md:p-2 border border-gray-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                    <img src="{{ asset('images/haji-khusus-1446h.jpg (1).webp') }}" alt="Dokumentasi Jamaah Haji 4" class="w-full aspect-[4/3] object-cover rounded-lg">
                </div>
                <!-- Foto 5 -->
                <div class="rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.06)] bg-white p-1.5 md:p-2 border border-gray-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                    <img src="{{ asset('images/haji2024_4.jpg.webp') }}" alt="Dokumentasi Jamaah Haji 5" class="w-full aspect-[4/3] object-cover rounded-lg">
                </div>
                <!-- Foto 6 -->
                <div class="rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.06)] bg-white p-1.5 md:p-2 border border-gray-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/0 via-white/40 to-white/0 opacity-0 group-hover:opacity-100 group-hover:translate-x-full duration-1000 transition-all -skew-x-12 z-10 pointer-events-none w-1/2 h-full"></div>
                    <img src="{{ asset('images/haji2024_7.jpg.webp') }}" alt="Dokumentasi Jamaah Haji 6" class="w-full aspect-[4/3] object-cover rounded-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- SEKSI G: FAQ -->
    <section class="bg-white py-8 px-4">
        <div class="max-w-5xl mx-auto px-6">
            <div class="flex items-center justify-center gap-4 mb-8 w-full mx-auto">
                <div class="flex-grow h-[1px] bg-yellow-600 hidden md:block"></div>
                <h2 class="text-xl md:text-2xl font-extrabold text-red-800 uppercase tracking-tight text-center leading-snug">
                    FAQ SEPUTAR HAJI
                </h2>
                <div class="flex-grow h-[1px] bg-yellow-600 hidden md:block"></div>
            </div>

            <div class="max-w-4xl mx-auto space-y-6">
                
                <!-- FAQ 1 -->
                <details class="group border-b border-gray-200 pb-4">
                    <summary class="flex items-center justify-between font-bold cursor-pointer list-none text-gray-800 group-open:text-red-800 focus:outline-none transition-colors duration-300 text-lg">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl group-open:hidden">+</span>
                            <span class="text-2xl hidden group-open:block">-</span>
                            Apa Bedanya Haji Khusus dan Haji Reguler ?
                        </div>
                    </summary>
                    <div class="mt-4 pl-7 text-gray-700 text-base leading-relaxed">
                        Haji Khusus (ONH Plus) diselenggarakan oleh travel haji resmi (swasta) dengan fasilitas eksklusif hotel bintang 5, dengan masa tunggu 8 hingga 9 tahun. Haji Reguler diselenggarakan oleh pemerintah dengan cara mendaftar ke bank syariah, fasilitas ekonomis, waktu tunggu biasanya lebih dari 15 tahun.
                    </div>
                </details>

                <!-- FAQ 2 -->
                <details class="group border-b border-gray-200 pb-4">
                    <summary class="flex items-center justify-between font-bold cursor-pointer list-none text-gray-800 group-open:text-red-800 focus:outline-none transition-colors duration-300 text-lg">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl group-open:hidden">+</span>
                            <span class="text-2xl hidden group-open:block">-</span>
                            Apa saja Keutamaan Ibadah Haji ?
                        </div>
                    </summary>
                    <div class="mt-4 pl-7 text-gray-700 text-base leading-relaxed space-y-4">
                        <p class="font-semibold text-gray-900 border-b border-gray-200 pb-2">Keutamaan Ibadah Haji</p>
                        <p><strong class="text-gray-900">Dapat Melebur Dosa.</strong> Mengerjakan ibadah haji dapat melebur dosa. Abu Hurairah RA berkata Nabi SAW bersabda, “Barangsiapa yang berhaji karena Allah, kemudian dia tidak bersetubuh dan berbuat kemaksiatan, maka dia pulang (ke negaranya) seperti anak yang baru dilahirkan ibunya,” (HR Bukhari dan Muslim).</p>
                        <p><strong class="text-gray-900">Mendapat Balasan Surga.</strong> Diriwayatkan oleh Imam Bukhari dan Muslim, dari Abu Hurairah RA, berikut bunyi sabda Rasulullah, “Umrah dan umrah yang akan datang dapat menghapus doa di antara keduanya. Haji yang mabrur, tidak ada balasan baginya kecuali surga,” (HR Bukhari).</p>
                        <p><strong class="text-gray-900">Haji sebagai Jihad.</strong> Haji juga termasuk ke dalam jihad. Dari Hasan bin Ali dikatakan ada seseorang yang menemui Rasulullah SAW, kemudian dia berkata, ‘Wahai Rasulullah, sesungguhnya aku adalah orang yang penakut dan lemah. Rasulullah SAW berkata kepadanya, “Mari berjihad yang di dalamnya tidak didapati duri; haji,” (HR Abdurazzak dan Thabrani).</p>
                        <p><strong class="text-gray-900">Menjadi Amalan yang Paling Utama.</strong> Keutamaan haji lainnya yaitu amalan yang paling utama. Abu Hurairah menyebut Nabi SAW pernah ditanya mengenai amal apa yang paling utama, beliau lalu menjawab,”Yaitu beriman kepada Allah dan rasul-Nya,” Beliau ditanya lagi, setelah tu apa? Rasulullah menjawab, “Berjihad di jalan Allah haji mabrur,” Haji mabrur ialah haji yang tidak disertai dengan perbuatan dosa. Haji dikatakan mabrur jika selesai mengerjakan haji maka orang tersebut semakin zuhud hidupnya, tidak tergoda dengan gelimang dunia dan lebih mengedepankan kehidupan di akhirat.</p>
                        <p><strong class="text-gray-900">Orang yang Melaksanakan Haji Adalah Tamu Allah.</strong> Abu Hurairah mengatakan Nabi SAW bersabda, “Orang-orang yang berhaji dan umrah adalah tamu Allah. Jika mereka berdoa, maka Allah mengabulkan doanya dan jika mereka memohon ampun maka Allah mengampuninya,” (HR Nasa’i, Ibnu Majah, Ibnu Hibban dan Ibnu Huzaimah).</p>
                        <p><strong class="text-gray-900">Biaya yang Dikeluarkan untuk Haji Sama seperti Biaya Jihad.</strong> Keutamaan selanjutnya dari melakukan ibadah haji yaitu biaya yang dikeluarkan sama dengan biaya jihad. Dalam sebuah riwayat, Rasulullah bersabda, “Nafkah saat haji sama dengan nafkah dalam (peperangan) di jalan Allah. Setiap ihram bernilai tujuh ratus kali lipat.” (HR Abu Abi Syaibah, Ahmad, Thabrani dan Baihaqi).</p>
                    </div>
                </details>

                <!-- FAQ 3 -->
                <details class="group border-b border-gray-200 pb-4">
                    <summary class="flex items-center justify-between font-bold cursor-pointer list-none text-gray-800 group-open:text-red-800 focus:outline-none transition-colors duration-300 text-lg">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl group-open:hidden">+</span>
                            <span class="text-2xl hidden group-open:block">-</span>
                            Apa yang dimaksud dengan Haji Tamattu ?
                        </div>
                    </summary>
                    <div class="mt-4 pl-7 text-gray-700 text-base leading-relaxed">
                        Hampir semua travel haji Indonesia melaksanakan haji dengan niat haji tamattu. Haji Tamattu adalah mendahulukan pelaksanaan Umroh lalu kemudian Haji.
                    </div>
                </details>

                <!-- FAQ 4 -->
                <details class="group border-b border-gray-200 pb-4">
                    <summary class="flex items-center justify-between font-bold cursor-pointer list-none text-gray-800 group-open:text-red-800 focus:outline-none transition-colors duration-300 text-lg">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl group-open:hidden">+</span>
                            <span class="text-2xl hidden group-open:block">-</span>
                            Bagaimana Alur Pendaftaran Haji Khusus ?
                        </div>
                    </summary>
                    <div class="mt-4 pl-7 text-gray-700 text-base leading-relaxed space-y-2">
                        <p>(1) Menyerahkan dokumen yang disebutkan pada syarat pendaftaran diatas</p>
                        <p>(2) Melunasi Uang muka (DP) sebesar USD4.500</p>
                        <p>(3) Jamaah Mendapat Bukti Kwitansi dari Alhijaz</p>
                        <p>(4) Proses Input data ke sistem Siskohat Departemen Agama RI.</p>
                        <p>(5) Alhijaz setor uang pangkal ke Rekening Menteri Agama RI.</p>
                        <p>(6) Kurang Lebih 2 pekan Calon Jamaah Haji mendapat lembar BPIH (Bukti Pembayaran Ibadah Haji) yg diterbikan oleh Bank Syariah.</p>
                        <p>(7) Di lembar surat BPIH tercantum Nomor Porsi / thaun keberangkatan serrta nomor SPPH (Surat Pendaftaran Pergi Haji.</p>
                    </div>
                </details>

                <!-- FAQ 5 -->
                <details class="group border-b border-gray-200 pb-4">
                    <summary class="flex items-center justify-between font-bold cursor-pointer list-none text-gray-800 group-open:text-red-800 focus:outline-none transition-colors duration-300 text-lg">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl group-open:hidden">+</span>
                            <span class="text-2xl hidden group-open:block">-</span>
                            Berapa tahun masa tunggu Haji Khusus Alhijaz ?
                        </div>
                    </summary>
                    <div class="mt-4 pl-7 text-gray-700 text-base leading-relaxed">
                        Masa tunggu sekitar 8 hingga 9 Tahun. Masa tunggu juga dapat di cek melalui website Kementerian Agama Republik Indonesia.
                    </div>
                </details>

            </div>
        </div>
    </section>

    <!-- 5. Section Footer -->
    <footer class="bg-[#b91c1c] text-white py-6 relative">
        <div class="max-w-5xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <!-- KOLOM 1 (Informasi & Pendaftaran) -->
                <div>
                    <h3 class="font-bold mb-4">INFORMASI & PENDAFTARAN</h3>
                    <img src="{{ asset('images/id-card-cucu.png') }}" alt="Konsultan Cucu Ruhaeti" class="w-full h-auto max-w-[250px] mx-auto rounded-md shadow-lg border-2 border-yellow-500">
                </div>

                <!-- KOLOM 2 (Legalitas Perusahaan) -->
                <div>
                    <h3 class="font-bold mb-4 text-lg">Legalitas Perusahaan :</h3>
                    <ul class="text-sm space-y-3">
                        <li><span class="font-semibold">Nama Perusahaan :</span> PT Alhijaz Indowisata</li>
                        <li><span class="font-semibold">Lokasi Kantor :</span> Jl. Dewi Sartika No.239A, Cawang, Kec. Kramat jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13630</li>
                        <li><span class="font-semibold">NPWP :</span> 02.028.437.8-005.000</li>
                        <li><span class="font-semibold">NIB :</span> 9120200910791</li>
                        <li><span class="font-semibold">Izin Haji & Umroh Kemenag:</span><br>PIHK Nomor 304 tahun 2022<br>PPIU Nomor U.490 tahun 2020</li>
                    </ul>
                </div>

                <!-- KOLOM 3 (Rekening Bank) -->
                <div>
                    <h3 class="font-bold text-lg">Rekening Rupiah</h3>
                    <ul class="text-sm space-y-2 mt-2">
                        <li>
                            <div class="font-semibold">Bank Syariah Indonesia (BSI)</div>
                            <div>a/n. PT ALHIJAZ INDOWISATA</div>
                            <div>No. Rek: 707-367-5598</div>
                        </li>
                        <li>
                            <div class="font-semibold">Bank Mandiri</div>
                            <div>a/n. PT ALHIJAZ INDOWISATA</div>
                            <div>No. Rek: 006-0008-012-225</div>
                        </li>
                        <li>
                            <div class="font-semibold">Bank Central Asia (BCA)</div>
                            <div>a/n. PT ALHIJAZ INDOWISATA</div>
                            <div>No. Rek: 273-221-1111</div>
                        </li>
                        <li>
                            <div class="font-semibold">Bank Muamalat</div>
                            <div>a/n. PT ALHIJAZ INDOWISATA</div>
                            <div>No. Rek: 32-0000-92-47</div>
                        </li>
                    </ul>

                    <h3 class="font-bold text-lg mt-6">Rekening Dollar</h3>
                    <ul class="text-sm space-y-2 mt-2">
                        <li>
                            <div class="font-semibold">Bank Syariah Indonesia (BSI)</div>
                            <div>a/n. PT ALHIJAZ INDOWISATA</div>
                            <div>No. Rek: 706-774-5587</div>
                        </li>
                        <li>
                            <div class="font-semibold">Bank Muamalat</div>
                            <div>a/n. PT ALHIJAZ INDOWISATA</div>
                            <div>No. Rek: 32-0000-83-22</div>
                        </li>
                    </ul>
                </div>

                <!-- KOLOM 4 (Google Maps) -->
                <div>
                    <iframe 
                        src="https://maps.google.com/maps?q=-6.251308,106.865544&hl=id&z=17&output=embed" 
                        class="w-full h-64 rounded-md shadow-md border-0" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

            </div>

            <!-- Sub-Footer -->
            <div class="border-t border-red-800 mt-12 pt-6 flex flex-col md:flex-row justify-between items-center text-xs">
                <p class="mb-4 md:mb-0">&copy; 2026 PT Alhijaz Tour Travel</p>
                <p>Travel Umroh Dan Haji Khusus by PT Alhijaz Indowisata</p>
            </div>
        </div>

        <!-- Tombol Scroll to Top -->
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="bg-red-900 p-2 rounded absolute right-4 bottom-4 cursor-pointer hover:bg-red-800 transition-colors">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
        </button>
    </footer>

</body>
</html>
