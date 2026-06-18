<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alhijaz Tour - Travel Umroh & Haji Terbaik</title>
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

            <a href="{{ route('haji-khusus') }}" class="relative group text-gray-700 hover:text-red-700 transition-colors py-1">
                Haji Khusus
                <span class="absolute left-0 bottom-0 w-0 group-hover:w-full h-0.5 bg-red-700 transition-all duration-300"></span>
            </a>
            <a href="{{ route('badal-umroh') }}" class="relative group text-gray-700 hover:text-red-700 transition-colors py-1">
                Badal Umroh
                <span class="absolute left-0 bottom-0 w-0 group-hover:w-full h-0.5 bg-red-700 transition-all duration-300"></span>
            </a>
            <a href="{{ route('paket') }}" class="relative group text-red-700 transition-colors py-1">
                Paket Umrah/Haji
                <span class="absolute left-0 bottom-0 w-full h-0.5 bg-red-700 transition-all duration-300"></span>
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
                    // Matikan slide & indikator saat ini
                    slides[currentSlide].classList.remove('opacity-100', 'z-10');
                    slides[currentSlide].classList.add('opacity-0', 'z-0');
                    indicators[currentSlide].classList.remove('bg-red-600', 'opacity-100');
                    indicators[currentSlide].classList.add('bg-white', 'opacity-50');
                    
                    // Geser indeks ke slide berikutnya
                    currentSlide = (currentSlide + 1) % slides.length;
                    
                    // Nyalakan slide & indikator baru
                    slides[currentSlide].classList.remove('opacity-0', 'z-0');
                    slides[currentSlide].classList.add('opacity-100', 'z-10');
                    indicators[currentSlide].classList.remove('bg-white', 'opacity-50');
                    indicators[currentSlide].classList.add('bg-red-600', 'opacity-100');
                }, 4000); // Slide berganti setiap 4 detik
            }
        });
    </script>

    <!-- Bottom Red Banner (Trust Indicators) -->
    <div class="bg-red-700 w-full py-6 z-20 relative flex flex-wrap justify-center gap-8 md:gap-16 items-center px-4 border-t-4 border-red-800">
        <div class="flex flex-col items-center group cursor-pointer">
            <img src="{{ asset('images/icon-travel.png') }}" class="h-16 md:h-20 mb-3 object-contain group-hover:scale-110 transition-transform duration-300" alt="Travel Resmi">
            <span class="text-white font-bold text-sm md:text-base">TRAVEL RESMI</span>
        </div>
        <div class="flex flex-col items-center group cursor-pointer">
            <img src="{{ asset('images/icon-akreditasi.png') }}" class="h-16 md:h-20 mb-3 object-contain group-hover:scale-110 transition-transform duration-300" alt="Akreditasi A">
            <span class="text-white font-bold text-sm md:text-base">AKREDITASI 'A'</span>
        </div>
        <div class="flex flex-col items-center group cursor-pointer">
            <img src="{{ asset('images/icon-iso.png') }}" class="h-16 md:h-20 mb-3 object-contain group-hover:scale-110 transition-transform duration-300" alt="ISO SNI">
            <span class="text-white font-bold text-sm md:text-base">ISO SNI 9001 : 2015</span>
        </div>
        <div class="bg-white rounded-2xl py-2 px-4 shadow-md flex items-center justify-center hover:shadow-lg hover:-translate-y-1 transition-all duration-300 cursor-pointer">
            <img src="{{ asset('images/google-rating.png') }}" class="h-16 md:h-20 object-contain" alt="Google Rating">
        </div>
    </div>


    <main class="py-16 bg-gradient-to-b from-gray-50 via-white to-gray-50 relative overflow-hidden">
        <!-- Decorative Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
            <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-red-100 rounded-full mix-blend-multiply filter blur-[100px] opacity-30"></div>
            <div class="absolute top-[40%] right-0 w-[400px] h-[400px] bg-yellow-100 rounded-full mix-blend-multiply filter blur-[100px] opacity-30"></div>
            <div class="absolute bottom-0 left-[20%] w-[600px] h-[600px] bg-red-50 rounded-full mix-blend-multiply filter blur-[100px] opacity-40"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24 relative z-10">
            
            <!-- 3. Rekomendasi Paket Umrah -->
            <section>
                <div class="text-center mb-12">
                    <span class="inline-block py-1.5 px-5 rounded-full bg-gradient-to-r from-red-100 to-yellow-100 border border-red-200 text-red-800 text-[10px] md:text-xs font-extrabold tracking-widest uppercase mb-3 shadow-sm">
                        Pilihan Utama
                    </span>
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900 uppercase tracking-tight">
                        REKOMENDASI PAKET <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-700 to-red-500">UMRAH</span>
                    </h2>
                    <p class="text-gray-500 text-sm mt-3 font-medium">Perjalanan ibadah umrah yang nyaman dan aman dengan fasilitas terbaik.</p>
                    <div class="w-20 h-1.5 bg-gradient-to-r from-red-500 to-red-700 mx-auto mt-5 rounded-full"></div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                    @foreach($paketUmroh as $umroh)
                    <!-- Kartu Umroh -->
                    <div class="group bg-white rounded-2xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden flex flex-col hover:shadow-[0_20px_40px_rgba(185,28,28,0.12)] hover:-translate-y-2 transition-all duration-300 h-full relative">
                        <!-- Badge -->
                        @if($umroh->package_category)
                        <div class="absolute top-4 right-4 z-30 bg-white/90 backdrop-blur-sm text-red-700 text-[10px] font-black px-3 py-1.5 rounded-full shadow-sm border border-red-100 uppercase tracking-widest">
                            {{ $umroh->package_category }}
                        </div>
                        @endif

                        <div class="bg-gray-50/80 w-full aspect-[1/1.414] flex items-center justify-center p-2 relative overflow-hidden cursor-pointer group-hover:bg-red-50/30 transition-colors duration-300" onclick="openModal('modal-umroh-{{ $loop->iteration }}')">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-100 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20"></div>
                            <img src="{{ $umroh->image ? asset('storage/' . $umroh->image) : asset('images/poster-umroh-1.jpg') }}" alt="{{ $umroh->name }}" class="w-full h-full object-cover rounded-lg drop-shadow-lg relative z-10 group-hover:scale-105 transition-transform duration-500">
                        </div>
                        
                        <div class="p-3 flex-grow bg-white z-10 flex flex-col justify-between">
                            <h3 class="font-bold text-sm text-gray-900 leading-tight group-hover:text-red-700 transition-colors line-clamp-2 mb-2">{{ $umroh->name }}</h3>
                            
                            <div class="space-y-3">
                                <div class="bg-red-50/50 p-2 rounded-lg border border-red-50">
                                    <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider block mb-0.5">Mulai dari</span>
                                    <div class="text-red-700 font-black text-base flex items-center gap-1">
                                        Rp {{ number_format($umroh->base_price, 0, ',', '.') }}
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-1.5">
                                    <button onclick="openModal('modal-umroh-{{ $loop->iteration }}')" class="w-full text-center px-2 py-1.5 bg-white text-red-700 border border-red-100 hover:border-red-700 hover:bg-red-50 text-[10px] font-bold rounded-lg transition-all duration-300">
                                        Detail
                                    </button>
                                    <a href="https://wa.me/6285881534932" target="_blank" class="w-full flex items-center justify-center gap-1 px-2 py-1.5 bg-red-700 hover:bg-red-800 text-white text-[10px] font-bold rounded-lg transition-colors shadow shadow-red-200">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>

            <!-- 4. Rekomendasi Paket Haji Khusus -->
            <section>
                <div class="text-center mb-12">
                    <span class="inline-block py-1.5 px-5 rounded-full bg-gradient-to-r from-yellow-100 to-orange-100 border border-yellow-200 text-yellow-800 text-[10px] md:text-xs font-extrabold tracking-widest uppercase mb-3 shadow-sm">
                        Layanan VIP
                    </span>
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900 uppercase tracking-tight">
                        REKOMENDASI PAKET <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-600 to-yellow-500">HAJI</span>
                    </h2>
                    <p class="text-gray-500 text-sm mt-3 font-medium">Wujudkan niat suci dengan fasilitas VIP dan masa tunggu lebih cepat.</p>
                    <div class="w-20 h-1.5 bg-gradient-to-r from-yellow-400 to-yellow-600 mx-auto mt-5 rounded-full"></div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                    @foreach($paketHaji as $haji)
                    <!-- Kartu Haji -->
                    <div class="group bg-white rounded-2xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden flex flex-col hover:shadow-[0_20px_40px_rgba(234,179,8,0.15)] hover:-translate-y-2 transition-all duration-300 h-full relative">
                        <!-- Badge -->
                        @if($haji->package_category)
                        <div class="absolute top-4 right-4 z-30 bg-white/90 backdrop-blur-sm text-yellow-700 text-[10px] font-black px-3 py-1.5 rounded-full shadow-sm border border-yellow-100 uppercase tracking-widest">
                            {{ $haji->package_category }}
                        </div>
                        @endif

                        <div class="bg-gray-50/80 w-full aspect-[1/1.414] flex items-center justify-center p-2 relative overflow-hidden cursor-pointer group-hover:bg-yellow-50/30 transition-colors duration-300" onclick="openModal('modal-haji-{{ $loop->iteration }}')">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-100 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20"></div>
                            <img src="{{ $haji->image ? asset('storage/' . $haji->image) : asset('images/kategori-haji.jpg') }}" alt="{{ $haji->name }}" class="w-full h-full object-cover rounded-lg drop-shadow-lg relative z-10 group-hover:scale-105 transition-transform duration-500">
                        </div>
                        
                        <div class="p-3 flex-grow bg-white z-10 flex flex-col justify-between">
                            <h3 class="font-bold text-sm text-gray-900 leading-tight group-hover:text-yellow-600 transition-colors line-clamp-2 mb-2">{{ $haji->name }}</h3>
                            
                            <div class="space-y-3">
                                <div class="bg-yellow-50/50 p-2 rounded-lg border border-yellow-50">
                                    <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider block mb-0.5">Mulai dari</span>
                                    <div class="text-yellow-600 font-black text-base flex items-center gap-1">
                                        $ {{ number_format($haji->base_price, 0, ',', '.') }}
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-1.5">
                                    <button onclick="openModal('modal-haji-{{ $loop->iteration }}')" class="w-full text-center px-2 py-1.5 bg-white text-yellow-600 border border-yellow-100 hover:border-yellow-500 hover:bg-yellow-50 text-[10px] font-bold rounded-lg transition-all duration-300">
                                        Detail
                                    </button>
                                    <a href="https://wa.me/6285881534932" target="_blank" class="w-full flex items-center justify-center gap-1 px-2 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-[10px] font-bold rounded-lg transition-colors shadow shadow-yellow-200">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>

            <!-- 5. Perlengkapan Umroh Jamaah -->
            <section class="relative pt-8">
                <!-- Premium Divider -->
                <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full flex justify-center items-center opacity-70">
                    <div class="w-1/4 h-[1px] bg-gradient-to-r from-transparent to-red-300"></div>
                    <div class="mx-4 text-red-300">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 12h3v8h14v-8h3L12 2z"/></svg>
                    </div>
                    <div class="w-1/4 h-[1px] bg-gradient-to-l from-transparent to-red-300"></div>
                </div>
                
                <div class="text-center mb-10 mt-8">
                    <span class="inline-block py-1.5 px-5 rounded-full bg-gradient-to-r from-gray-100 to-gray-200 border border-gray-200 text-gray-700 text-[10px] md:text-xs font-extrabold tracking-widest uppercase mb-3 shadow-sm">
                        Fasilitas
                    </span>
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900 uppercase tracking-tight">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-700 to-red-500">PERLENGKAPAN</span> JAMAAH
                    </h2>
                    <p class="text-gray-500 text-sm mt-3 font-medium">Termasuk paket perlengkapan lengkap dan biaya handling.</p>
                    <div class="w-20 h-1.5 bg-gradient-to-r from-red-500 to-red-700 mx-auto mt-5 rounded-full"></div>
                </div>
                
                <div class="flex justify-center px-4">
                    <div class="relative group w-full max-w-3xl">
                        <div class="absolute -inset-1 bg-gradient-to-r from-red-600 to-yellow-500 rounded-3xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
                        <div class="relative bg-white ring-1 ring-gray-900/5 rounded-3xl overflow-hidden shadow-2xl">
                            <img src="{{ asset('images/Perlengkapan-untuk-web.jpg') }}" alt="Perlengkapan Umroh Jamaah" class="w-full h-auto object-contain transform group-hover:scale-[1.02] transition-transform duration-700">
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- 4. Section Mengapa Alhijaz -->
    <section class="bg-gradient-to-br from-gray-50 via-white to-red-50 py-10 lg:py-16 relative overflow-hidden">
        <!-- Animated Background Blobs -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
            <div class="absolute top-10 left-10 w-96 h-96 bg-red-300 rounded-full mix-blend-multiply filter blur-[100px] opacity-30 animate-pulse"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-yellow-300 rounded-full mix-blend-multiply filter blur-[100px] opacity-20"></div>
        </div>

        <div class="max-w-5xl mx-auto px-4 relative z-10">
            <!-- Header -->
            <div class="text-center mb-10">
                <span class="inline-block py-1.5 px-5 rounded-full bg-gradient-to-r from-red-100 to-yellow-100 border border-red-200 text-red-800 text-[10px] md:text-xs font-extrabold tracking-widest uppercase mb-3 shadow-sm">
                    Keunggulan Kami
                </span>
                <h2 class="text-2xl md:text-3xl lg:text-4xl font-black text-gray-900 uppercase tracking-tight">
                    MENGAPA MEMILIH <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-yellow-500">ALHIJAZ?</span>
                </h2>
                <div class="w-16 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
                <!-- Card 1 -->
                <div class="group bg-white/80 backdrop-blur-xl rounded-2xl p-6 flex flex-col items-center text-center shadow-[0_4px_15px_rgb(0,0,0,0.04)] hover:shadow-[0_15px_30px_-10px_rgba(185,28,28,0.2)] hover:-translate-y-1.5 border border-gray-100 hover:border-red-200 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50/50 via-transparent to-red-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-yellow-300 mb-4 shadow-md shadow-red-200 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500 relative z-10 border-2 border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10 group-hover:text-red-700 transition-colors">Resmi & Berizin Lengkap</h3>
                    <p class="text-gray-600 leading-relaxed relative z-10 text-xs">Izin PPIU nomor U 490 tahun 2020 serta Izin PIHK dengan nomor 304 tahun 2022.</p>
                </div>

                <!-- Card 2 -->
                <div class="group bg-white/80 backdrop-blur-xl rounded-2xl p-6 flex flex-col items-center text-center shadow-[0_4px_15px_rgb(0,0,0,0.04)] hover:shadow-[0_15px_30px_-10px_rgba(185,28,28,0.2)] hover:-translate-y-1.5 border border-gray-100 hover:border-red-200 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50/50 via-transparent to-red-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-yellow-300 mb-4 shadow-md shadow-red-200 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500 relative z-10 border-2 border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10 group-hover:text-red-700 transition-colors">Akreditasi "A" Terbaik</h3>
                    <p class="text-gray-600 leading-relaxed relative z-10 text-xs">Biro perjalanan haji khusus & umroh terpercaya dengan predikat "A" dari kementerian terkait.</p>
                </div>

                <!-- Card 3 -->
                <div class="group bg-white/80 backdrop-blur-xl rounded-2xl p-6 flex flex-col items-center text-center shadow-[0_4px_15px_rgb(0,0,0,0.04)] hover:shadow-[0_15px_30px_-10px_rgba(185,28,28,0.2)] hover:-translate-y-1.5 border border-gray-100 hover:border-red-200 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50/50 via-transparent to-red-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-yellow-300 mb-4 shadow-md shadow-red-200 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500 relative z-10 border-2 border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10 group-hover:text-red-700 transition-colors">Standar Internasional</h3>
                    <p class="text-gray-600 leading-relaxed relative z-10 text-xs">Bersertifikasi SNI ISO 9001:2015 QMS Standar Layanan Internasional yang diakui global.</p>
                </div>

                <!-- Card 4 -->
                <div class="group bg-white/80 backdrop-blur-xl rounded-2xl p-6 flex flex-col items-center text-center shadow-[0_4px_15px_rgb(0,0,0,0.04)] hover:shadow-[0_15px_30px_-10px_rgba(185,28,28,0.2)] hover:-translate-y-1.5 border border-gray-100 hover:border-red-200 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50/50 via-transparent to-red-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-yellow-300 mb-4 shadow-md shadow-red-200 group-hover:scale-110 group-hover:-rotate-6 transition-transform duration-500 relative z-10 border-2 border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10 group-hover:text-red-700 transition-colors">Fasilitas Hotel Ring 1</h3>
                    <p class="text-gray-600 leading-relaxed relative z-10 text-xs">Hotel kami berlokasi strategis di ring 1 dekat masjid, baik di Masjidil Haram maupun Masjid Nabawi.</p>
                </div>

                <!-- Card 5 -->
                <div class="group bg-white/80 backdrop-blur-xl rounded-2xl p-6 flex flex-col items-center text-center shadow-[0_4px_15px_rgb(0,0,0,0.04)] hover:shadow-[0_15px_30px_-10px_rgba(185,28,28,0.2)] hover:-translate-y-1.5 border border-gray-100 hover:border-red-200 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50/50 via-transparent to-red-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-yellow-300 mb-4 shadow-md shadow-red-200 group-hover:scale-110 group-hover:-rotate-6 transition-transform duration-500 relative z-10 border-2 border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10 group-hover:text-red-700 transition-colors">Kepastian Berangkat</h3>
                    <p class="text-gray-600 leading-relaxed relative z-10 text-xs">Seluruh paket umrah sudah tertera tanggal keberangkatan, nomor pesawat, dan Itinerary perjalanan yang pasti.</p>
                </div>

                <!-- Card 6 -->
                <div class="group bg-white/80 backdrop-blur-xl rounded-2xl p-6 flex flex-col items-center text-center shadow-[0_4px_15px_rgb(0,0,0,0.04)] hover:shadow-[0_15px_30px_-10px_rgba(185,28,28,0.2)] hover:-translate-y-1.5 border border-gray-100 hover:border-red-200 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50/50 via-transparent to-red-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-yellow-300 mb-4 shadow-md shadow-red-200 group-hover:scale-110 group-hover:-rotate-6 transition-transform duration-500 relative z-10 border-2 border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10 group-hover:text-red-700 transition-colors">Penerbangan Direct</h3>
                    <p class="text-gray-600 leading-relaxed relative z-10 text-xs">Lebih banyak opsi penerbangan Direct Flight (langsung) tanpa transit, menghemat tenaga & waktu jamaah.</p>
                </div>

                <!-- Card 7 -->
                <div class="group bg-white/80 backdrop-blur-xl rounded-2xl p-6 flex flex-col items-center text-center shadow-[0_4px_15px_rgb(0,0,0,0.04)] hover:shadow-[0_15px_30px_-10px_rgba(185,28,28,0.2)] hover:-translate-y-1.5 border border-gray-100 hover:border-red-200 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50/50 via-transparent to-red-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-yellow-300 mb-4 shadow-md shadow-red-200 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500 relative z-10 border-2 border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10 group-hover:text-red-700 transition-colors">Aset Gedung Pribadi</h3>
                    <p class="text-gray-600 leading-relaxed relative z-10 text-xs">Memiliki aset gedung 4 lantai di Jl. Dewi Sartika Cawang, Jakarta Timur, dengan Ruang Manasik eksklusif.</p>
                </div>

                <!-- Card 8 -->
                <div class="group bg-white/80 backdrop-blur-xl rounded-2xl p-6 flex flex-col items-center text-center shadow-[0_4px_15px_rgb(0,0,0,0.04)] hover:shadow-[0_15px_30px_-10px_rgba(185,28,28,0.2)] hover:-translate-y-1.5 border border-gray-100 hover:border-red-200 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50/50 via-transparent to-red-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-yellow-300 mb-4 shadow-md shadow-red-200 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500 relative z-10 border-2 border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10 group-hover:text-red-700 transition-colors">Pembimbing Profesional</h3>
                    <p class="text-gray-600 leading-relaxed relative z-10 text-xs">Para pembimbing, Muthawif, dan Tour Leader kami sudah sangat berpengalaman dan profesional di bidangnya.</p>
                </div>

                <!-- Card 9 -->
                <div class="group bg-white/80 backdrop-blur-xl rounded-2xl p-6 flex flex-col items-center text-center shadow-[0_4px_15px_rgb(0,0,0,0.04)] hover:shadow-[0_15px_30px_-10px_rgba(185,28,28,0.2)] hover:-translate-y-1.5 border border-gray-100 hover:border-red-200 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-50/50 via-transparent to-red-50/50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-yellow-300 mb-4 shadow-md shadow-red-200 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500 relative z-10 border-2 border-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 relative z-10 group-hover:text-red-700 transition-colors">CS Standby 24 Jam</h3>
                    <p class="text-gray-600 leading-relaxed relative z-10 text-xs">Tim Customer Service Online kami sangat fast respon dan senantiasa standby melayani Anda 24 Jam penuh.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Section Dokumentasi Jamaah -->
    <section class="bg-gradient-to-b from-white via-red-50/20 to-white py-16 px-4 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-yellow-100 rounded-full mix-blend-multiply filter blur-[100px] opacity-40 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-red-100 rounded-full mix-blend-multiply filter blur-[100px] opacity-30 pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 relative z-10">
            <!-- Header -->
            <div class="text-center mb-16">
                <span class="inline-block py-1.5 px-5 rounded-full bg-gradient-to-r from-red-100 to-yellow-100 border border-red-200 text-red-800 text-[10px] md:text-xs font-extrabold tracking-widest uppercase mb-3 shadow-sm">
                    Umroh & Haji Khusus
                </span>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-700 to-red-900 uppercase tracking-tight">
                    DOKUMENTASI JAMAAH
                </h2>
                <div class="w-20 h-1.5 bg-gradient-to-r from-yellow-400 to-yellow-600 mx-auto mt-6 rounded-full"></div>
            </div>

            <!-- Grid Galeri Vertikal (Atas) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8 mb-8">
                
                <div class="group relative rounded-2xl shadow-[0_8px_20px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_-15px_rgba(185,28,28,0.2)] hover:-translate-y-2 transition-all duration-500 bg-white p-2.5 border border-gray-100">
                    <div class="overflow-hidden rounded-xl w-full relative">
                        <img src="{{ asset('images/foto-artis1.jpg.webp') }}" alt="Dokumentasi Jamaah 1" class="w-full h-auto block group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-red-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    </div>
                </div>
                
                <div class="group relative rounded-2xl shadow-[0_8px_20px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_-15px_rgba(185,28,28,0.2)] hover:-translate-y-2 transition-all duration-500 bg-white p-2.5 border border-gray-100">
                    <div class="overflow-hidden rounded-xl w-full relative">
                        <img src="{{ asset('images/foto-artis2.jpg.webp') }}" alt="Dokumentasi Jamaah 2" class="w-full h-auto block group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-red-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    </div>
                </div>

                <div class="group relative rounded-2xl shadow-[0_8px_20px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_-15px_rgba(185,28,28,0.2)] hover:-translate-y-2 transition-all duration-500 bg-white p-2.5 border border-gray-100">
                    <div class="overflow-hidden rounded-xl w-full relative">
                        <img src="{{ asset('images/Umroh6.jpg.webp') }}" alt="Dokumentasi Jamaah 3" class="w-full h-auto block group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-red-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    </div>
                </div>
                
                <div class="group relative rounded-2xl shadow-[0_8px_20px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_-15px_rgba(185,28,28,0.2)] hover:-translate-y-2 transition-all duration-500 bg-white p-2.5 border border-gray-100">
                    <div class="overflow-hidden rounded-xl w-full relative">
                        <img src="{{ asset('images/Umroh8.jpg.webp') }}" alt="Dokumentasi Jamaah 4" class="w-full h-auto block group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-red-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    </div>
                </div>
                
            </div>

            <!-- Grid Galeri Horizontal (Bawah) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8">

                <div class="group relative rounded-2xl shadow-[0_8px_20px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_-15px_rgba(185,28,28,0.2)] hover:-translate-y-2 transition-all duration-500 bg-white p-2.5 border border-gray-100">
                    <div class="overflow-hidden rounded-xl w-full relative">
                        <img src="{{ asset('images/turki2.jpg.webp') }}" alt="Dokumentasi Jamaah 5" class="w-full h-auto block group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-red-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    </div>
                </div>

                <div class="group relative rounded-2xl shadow-[0_8px_20px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_-15px_rgba(185,28,28,0.2)] hover:-translate-y-2 transition-all duration-500 bg-white p-2.5 border border-gray-100">
                    <div class="overflow-hidden rounded-xl w-full relative">
                        <img src="{{ asset('images/landscape-1446h.jpg.webp') }}" alt="Dokumentasi Jamaah 6" class="w-full h-auto block group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-red-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    </div>
                </div>
                
                <div class="group relative rounded-2xl shadow-[0_8px_20px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_-15px_rgba(185,28,28,0.2)] hover:-translate-y-2 transition-all duration-500 bg-white p-2.5 border border-gray-100">
                    <div class="overflow-hidden rounded-xl w-full relative">
                        <img src="{{ asset('images/haji-khusus-1446h.jpg.webp') }}" alt="Dokumentasi Jamaah 7" class="w-full h-auto block group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-red-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    </div>
                </div>
                
                <div class="group relative rounded-2xl shadow-[0_8px_20px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_-15px_rgba(185,28,28,0.2)] hover:-translate-y-2 transition-all duration-500 bg-white p-2.5 border border-gray-100">
                    <div class="overflow-hidden rounded-xl w-full relative">
                        <img src="{{ asset('images/Umroh-1447h.jpg.webp') }}" alt="Dokumentasi Jamaah 8" class="w-full h-auto block group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-red-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Section Legalitas & Galeri -->
    <section class="bg-gradient-to-br from-red-900 via-red-800 to-red-950 py-16 px-4 relative overflow-hidden">
        <!-- Dekorasi Latar Belakang -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-red-700/50 rounded-full mix-blend-screen filter blur-[120px] opacity-60 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-yellow-600/30 rounded-full mix-blend-screen filter blur-[100px] opacity-40 pointer-events-none"></div>

        <div class="max-w-5xl mx-auto px-6 relative z-10">
            <!-- Header Legalitas -->
            <div class="text-center mb-12">
                <span class="inline-block py-1 px-4 rounded-full bg-red-950/50 border border-red-700 text-yellow-300 text-[10px] md:text-xs font-bold tracking-widest uppercase mb-3 shadow-sm">
                    Kepercayaan & Keamanan
                </span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-white uppercase tracking-wider text-center">LEGALITAS ALHIJAZ</h2>
                <div class="w-20 h-1.5 bg-gradient-to-r from-yellow-400 to-yellow-600 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <!-- Tabel Data (Ukuran dipertahankan, desain dipercantik) -->
            <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.3)] border border-white/20 overflow-hidden mb-16 max-w-3xl mx-auto">
                <table class="w-full text-left border-collapse">
                    <tbody class="text-gray-800 text-xs md:text-sm">
                        <tr class="bg-white border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold w-1/3 md:w-1/4 text-red-900">Nama Perusahaan</td>
                            <td class="py-2 px-4 font-medium">PT. Alhijaz Indowisata</td>
                        </tr>
                        <tr class="bg-gray-50 border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">Nama Merk Dagang</td>
                            <td class="py-2 px-4 font-medium">Alhijaz Tours & Travels</td>
                        </tr>
                        <tr class="bg-white border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">Domisili</td>
                            <td class="py-2 px-4 font-medium">Graha Alhijaz Lt. 3 Jl. Dewi Sartika No. 239 A Cawang, Jaktim 13630</td>
                        </tr>
                        <tr class="bg-gray-50 border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">Akta Pendirian</td>
                            <td class="py-2 px-4 font-medium">12/2009</td>
                        </tr>
                        <tr class="bg-white border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">Notaris</td>
                            <td class="py-2 px-4 font-medium">Petrus Suandi Halim, SH.</td>
                        </tr>
                        <tr class="bg-gray-50 border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">NPWP</td>
                            <td class="py-2 px-4 font-medium font-mono">02.028.437.8-005.000</td>
                        </tr>
                        <tr class="bg-white border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">TDP</td>
                            <td class="py-2 px-4 font-medium font-mono">09.04.1.63.18694</td>
                        </tr>
                        <tr class="bg-gray-50 border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">SIUP</td>
                            <td class="py-2 px-4 font-medium font-mono">2138/-1.8554</td>
                        </tr>
                        <tr class="bg-white border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">Izin Haji</td>
                            <td class="py-2 px-4 font-bold"><span class="text-red-700 bg-red-50 border border-red-100 rounded inline-block px-2 py-0.5 shadow-sm">No.304 Tahun 2022</span></td>
                        </tr>
                        <tr class="bg-gray-50 border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">Izin Umroh</td>
                            <td class="py-2 px-4 font-bold"><span class="text-red-700 bg-red-50 border border-red-100 rounded inline-block px-2 py-0.5 shadow-sm">No.U.490 Tahun 2020</span></td>
                        </tr>
                        <tr class="bg-white border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">ASITA</td>
                            <td class="py-2 px-4 font-medium">0841/VIII/DPP/2003</td>
                        </tr>
                        <tr class="bg-gray-50 border-b border-gray-100 hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold text-red-900">IATA</td>
                            <td class="py-2 px-4 font-medium">HO 15-3 1053 6</td>
                        </tr>
                        <tr class="bg-white hover:bg-red-50/50 transition duration-300">
                            <td class="py-2 px-4 font-bold rounded-bl-2xl text-red-900">HIMPUH</td>
                            <td class="py-2 px-4 rounded-br-2xl font-medium">013/HIMPUH 2010</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Galeri Sertifikat -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 md:gap-6">
                <div class="group relative bg-white/90 backdrop-blur-sm rounded-xl p-3 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="{{ asset('images/Sertifikat-AKREDITASI-A-.jpg') }}" alt="Sertifikat Akreditasi A" class="w-full aspect-[4/3] object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="group relative bg-white/90 backdrop-blur-sm rounded-xl p-3 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="{{ asset('images/top_sellers.png') }}" alt="Top Sellers" class="w-full aspect-[4/3] object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="group relative bg-white/90 backdrop-blur-sm rounded-xl p-3 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="{{ asset('images/web-SERTIFIKAT-IATA.jpg') }}" alt="Sertifikat IATA" class="w-full aspect-[4/3] object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="group relative bg-white/90 backdrop-blur-sm rounded-xl p-3 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="{{ asset('images/from-amitra-syariah.jpg') }}" alt="Amitra Syariah" class="w-full aspect-[4/3] object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="group relative bg-white/90 backdrop-blur-sm rounded-xl p-3 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="{{ asset('images/Sertifikat-HIMPUH.jpg') }}" alt="Sertifikat HIMPUH" class="w-full aspect-[4/3] object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="group relative bg-white/90 backdrop-blur-sm rounded-xl p-3 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="{{ asset('images/zurich-syariah.jpg') }}" alt="Zurich Syariah" class="w-full aspect-[4/3] object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="group relative bg-white/90 backdrop-blur-sm rounded-xl p-3 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="{{ asset('images/Sertifikat-ASITA.jpg') }}" alt="Sertifikat ASITA" class="w-full aspect-[4/3] object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="group relative bg-white/90 backdrop-blur-sm rounded-xl p-3 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    <img src="{{ asset('images/Sertifikat-KAN.jpg') }}" alt="Sertifikat KAN" class="w-full aspect-[4/3] object-contain group-hover:scale-105 transition-transform duration-500">
                </div>
            </div>

            <!-- Tombol CTA WhatsApp -->
            <div class="mt-20 text-center relative z-20">
                <a href="https://wa.me/6285881534932" target="_blank" class="group relative overflow-hidden rounded-full bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold py-4 px-8 md:px-12 inline-flex items-center justify-center gap-3 shadow-[0_10px_40px_-10px_rgba(16,185,129,0.8)] hover:shadow-[0_20px_50px_-10px_rgba(16,185,129,1)] hover:-translate-y-1.5 transition-all duration-500 border border-green-400/50">
                    <!-- Efek kilau cahaya -->
                    <div class="absolute inset-0 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite] bg-gradient-to-r from-transparent via-white/30 to-transparent skew-x-12"></div>
                    
                    <!-- Animasi ping di belakang ikon -->
                    <div class="relative">
                        <div class="absolute inset-0 bg-white rounded-full opacity-30 animate-ping"></div>
                        <svg class="w-7 h-7 relative z-10" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    </div>
                    <span class="text-base md:text-lg tracking-wide drop-shadow-sm">Konsultasi Pendaftaran Haji & Umroh</span>
                </a>
            </div>
        </div>
    </section>



<!-- MODAL POPUPS UMROH -->
        @foreach($paketUmroh as $umroh)
            <div id="modal-umroh-{{ $loop->iteration }}" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
                <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-umroh-{{ $loop->iteration }}')"></div>
                
                <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col md:flex-row transform scale-95 transition-transform duration-300 overflow-hidden">
                    <button onclick="closeModal('modal-umroh-{{ $loop->iteration }}')" class="absolute top-4 right-4 p-2 bg-white/80 backdrop-blur-md text-gray-800 hover:bg-red-50 hover:text-red-600 rounded-full z-[150] transition-colors shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>

                    <!-- Kiri: Poster (40%) -->
                    <div class="w-full md:w-2/5 relative bg-gray-100 hidden md:block">
                        <img src="{{ $umroh->image ? asset('storage/' . $umroh->image) : asset('images/poster-umroh-1.jpg') }}" alt="{{ $umroh->name }}" class="w-full h-full object-contain absolute inset-0 m-0 p-0">
                    </div>
                    <div class="w-full md:hidden bg-gray-100 relative pt-[100%]">
                        <img src="{{ $umroh->image ? asset('storage/' . $umroh->image) : asset('images/poster-umroh-1.jpg') }}" alt="{{ $umroh->name }}" class="w-full h-full object-contain absolute inset-0 m-0 p-0">
                    </div>

                    <!-- Kanan: Data & Informasi (60%) -->
                    <div class="w-full md:w-3/5 p-6 md:p-8 overflow-y-auto max-h-[90vh] space-y-6">
                        <!-- Header & Harga -->
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                @if($umroh->package_category)
                                    <span class="bg-red-100 text-red-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">{{ $umroh->package_category }}</span>
                                @endif
                            </div>
                            <h2 class="text-2xl md:text-3xl font-black text-gray-900 leading-tight mb-2">{{ $umroh->name }}</h2>
                            <div class="text-red-700 font-bold text-2xl">Mulai Rp {{ number_format($umroh->base_price, 0, ',', '.') }}</div>
                        </div>

                        <!-- Rincian Harga Kamar Grid -->
                        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                            <h4 class="font-bold text-gray-800 text-sm mb-3 uppercase tracking-wider border-b border-gray-200 pb-2">Rincian Harga Kamar</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                    <span class="text-gray-600">Quad (Ber-4)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($umroh->price_quad ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                    <span class="text-gray-600">Triple (Ber-3)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($umroh->price_triple ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                    <span class="text-gray-600">Double (Ber-2)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($umroh->price_double ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                    <span class="text-gray-600">Single (Ber-1)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($umroh->price_single ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Infant (Bayi)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($umroh->price_infant ?: 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-b border-gray-200 my-4"></div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100 text-sm">
                            <div>
                                <span class="text-gray-500 block text-[11px] uppercase tracking-wider mb-1">Maskapai</span>
                                <span class="font-bold text-gray-900 flex items-center gap-1">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11l7-7 7 7M5 19h14"></path></svg>
                                    {{ $umroh->airline ?: '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-[11px] uppercase tracking-wider mb-1">Total Seat</span>
                                <span class="font-bold text-gray-900">{{ $umroh->total_seat ?: '0' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-[11px] uppercase tracking-wider mb-1">Sisa Seat</span>
                                <span class="font-bold {{ $umroh->available_seat <= 5 ? 'text-red-600' : 'text-green-600' }}">{{ $umroh->available_seat ?: '0' }}</span>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-bold text-gray-800 text-sm mb-3 uppercase tracking-wider border-b border-gray-200 pb-2">Jadwal & Penerbangan</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                                    <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-3">Keberangkatan</div>
                                    <div class="space-y-3 text-sm">
                                        <div>
                                            <div class="text-gray-500 text-xs">Tanggal</div>
                                            <div class="font-bold text-gray-900">{{ $umroh->departure_date ? \Carbon\Carbon::parse($umroh->departure_date)->translatedFormat('d M Y') : '-' }}</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-xs">Rute</div>
                                            <div class="font-bold text-gray-900">{{ $umroh->departure_route ?: '-' }}</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-xs">Kode & Waktu</div>
                                            <div class="font-bold text-gray-900">{{ $umroh->departure_flight_code ?: '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                                    <div class="text-xs font-bold text-green-600 uppercase tracking-wider mb-3">Kepulangan</div>
                                    <div class="space-y-3 text-sm">
                                        <div>
                                            <div class="text-gray-500 text-xs">Tanggal</div>
                                            <div class="font-bold text-gray-900">{{ $umroh->return_date ? \Carbon\Carbon::parse($umroh->return_date)->translatedFormat('d M Y') : '-' }}</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-xs">Rute</div>
                                            <div class="font-bold text-gray-900">{{ $umroh->return_route ?: '-' }}</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-xs">Kode & Waktu</div>
                                            <div class="font-bold text-gray-900">{{ $umroh->return_flight_code ?: '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-bold text-gray-800 text-sm mb-3 uppercase tracking-wider border-b border-gray-200 pb-2">Akomodasi & Dokumen</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-100 text-sm">
                                    <div class="flex items-start gap-2 mb-2">
                                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        <div>
                                            <span class="text-gray-500 text-xs block mb-0.5">Hotel Makkah</span>
                                            <span class="font-bold text-gray-900">{{ $umroh->hotel_makkah ?: '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2 mb-2">
                                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 opacity-0" fill="none" viewBox="0 0 24 24"></svg>
                                        <div>
                                            <span class="text-gray-500 text-xs block mb-0.5">Hotel Madinah</span>
                                            <span class="font-bold text-gray-900">{{ $umroh->hotel_madinah ?: '-' }}</span>
                                        </div>
                                    </div>
                                    @if($umroh->hotel_transit)
                                    <div class="flex items-start gap-2">
                                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 opacity-0" fill="none" viewBox="0 0 24 24"></svg>
                                        <div>
                                            <span class="text-gray-500 text-xs block mb-0.5">Hotel Transit</span>
                                            <span class="font-bold text-gray-900">{{ $umroh->hotel_transit }}</span>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="flex flex-col gap-3 justify-center">
                                    @if($umroh->image)
                                    <a href="{{ Storage::url($umroh->image) }}" target="_blank" class="flex items-center justify-center gap-2 bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 font-bold py-2.5 px-4 rounded-xl transition-colors text-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        Unduh Brosur
                                    </a>
                                    @endif
                                    <a href="https://wa.me/6285881534932" target="_blank" class="flex items-center justify-center gap-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-2.5 px-4 rounded-xl transition-colors text-sm shadow-md">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        Konsultasi WA
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
<!-- MODAL POPUPS HAJI -->
        @foreach($paketHaji as $haji)
            <div id="modal-haji-{{ $loop->iteration }}" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
                <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-haji-{{ $loop->iteration }}')"></div>
                
                <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col md:flex-row transform scale-95 transition-transform duration-300 overflow-hidden">
                    <button onclick="closeModal('modal-haji-{{ $loop->iteration }}')" class="absolute top-4 right-4 p-2 bg-white/80 backdrop-blur-md text-gray-800 hover:bg-yellow-50 hover:text-yellow-600 rounded-full z-[150] transition-colors shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>

                    <!-- Kiri: Poster (40%) -->
                    <div class="w-full md:w-2/5 relative bg-gray-100 hidden md:block">
                        <img src="{{ $haji->image ? asset('storage/' . $haji->image) : asset('images/kategori-haji.jpg') }}" alt="{{ $haji->name }}" class="w-full h-full object-contain absolute inset-0 m-0 p-0">
                    </div>
                    <div class="w-full md:hidden bg-gray-100 relative pt-[100%]">
                        <img src="{{ $haji->image ? asset('storage/' . $haji->image) : asset('images/kategori-haji.jpg') }}" alt="{{ $haji->name }}" class="w-full h-full object-contain absolute inset-0 m-0 p-0">
                    </div>

                    <!-- Kanan: Data & Informasi (60%) -->
                    <div class="w-full md:w-3/5 p-6 md:p-8 overflow-y-auto max-h-[90vh] space-y-6">
                        <!-- Header & Harga -->
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                @if($haji->package_category)
                                    <span class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">{{ $haji->package_category }}</span>
                                @endif
                            </div>
                            <h2 class="text-2xl md:text-3xl font-black text-gray-900 leading-tight mb-2">{{ $haji->name }}</h2>
                            <div class="text-yellow-600 font-bold text-2xl">Mulai $ {{ number_format($haji->base_price, 0, ',', '.') }}</div>
                        </div>

                        <!-- Rincian Harga Kamar Grid -->
                        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                            <h4 class="font-bold text-gray-800 text-sm mb-3 uppercase tracking-wider border-b border-gray-200 pb-2">Rincian Harga Kamar</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                    <span class="text-gray-600">Quad (Ber-4)</span>
                                    <span class="font-bold text-gray-900">$ {{ number_format($haji->price_quad ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                    <span class="text-gray-600">Triple (Ber-3)</span>
                                    <span class="font-bold text-gray-900">$ {{ number_format($haji->price_triple ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                    <span class="text-gray-600">Double (Ber-2)</span>
                                    <span class="font-bold text-gray-900">$ {{ number_format($haji->price_double ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                    <span class="text-gray-600">Single (Ber-1)</span>
                                    <span class="font-bold text-gray-900">$ {{ number_format($haji->price_single ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Infant (Bayi)</span>
                                    <span class="font-bold text-gray-900">$ {{ number_format($haji->price_infant ?: 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-b border-gray-200 my-4"></div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100 text-sm">
                            <div>
                                <span class="text-gray-500 block text-[11px] uppercase tracking-wider mb-1">Maskapai</span>
                                <span class="font-bold text-gray-900 flex items-center gap-1">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11l7-7 7 7M5 19h14"></path></svg>
                                    {{ $haji->airline ?: '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-[11px] uppercase tracking-wider mb-1">Total Seat</span>
                                <span class="font-bold text-gray-900">{{ $haji->total_seat ?: '0' }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 block text-[11px] uppercase tracking-wider mb-1">Sisa Seat</span>
                                <span class="font-bold {{ $haji->available_seat <= 5 ? 'text-red-600' : 'text-green-600' }}">{{ $haji->available_seat ?: '0' }}</span>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-bold text-gray-800 text-sm mb-3 uppercase tracking-wider border-b border-gray-200 pb-2">Jadwal & Penerbangan</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                                    <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-3">Keberangkatan</div>
                                    <div class="space-y-3 text-sm">
                                        <div>
                                            <div class="text-gray-500 text-xs">Tanggal</div>
                                            <div class="font-bold text-gray-900">{{ $haji->departure_date ? \Carbon\Carbon::parse($haji->departure_date)->translatedFormat('d M Y') : '-' }}</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-xs">Rute</div>
                                            <div class="font-bold text-gray-900">{{ $haji->departure_route ?: '-' }}</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-xs">Kode & Waktu</div>
                                            <div class="font-bold text-gray-900">{{ $haji->departure_flight_code ?: '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                                    <div class="text-xs font-bold text-green-600 uppercase tracking-wider mb-3">Kepulangan</div>
                                    <div class="space-y-3 text-sm">
                                        <div>
                                            <div class="text-gray-500 text-xs">Tanggal</div>
                                            <div class="font-bold text-gray-900">{{ $haji->return_date ? \Carbon\Carbon::parse($haji->return_date)->translatedFormat('d M Y') : '-' }}</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-xs">Rute</div>
                                            <div class="font-bold text-gray-900">{{ $haji->return_route ?: '-' }}</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-500 text-xs">Kode & Waktu</div>
                                            <div class="font-bold text-gray-900">{{ $haji->return_flight_code ?: '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-bold text-gray-800 text-sm mb-3 uppercase tracking-wider border-b border-gray-200 pb-2">Akomodasi & Dokumen</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-100 text-sm">
                                    <div class="flex items-start gap-2 mb-2">
                                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        <div>
                                            <span class="text-gray-500 text-xs block mb-0.5">Hotel Makkah</span>
                                            <span class="font-bold text-gray-900">{{ $haji->hotel_makkah ?: '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2 mb-2">
                                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 opacity-0" fill="none" viewBox="0 0 24 24"></svg>
                                        <div>
                                            <span class="text-gray-500 text-xs block mb-0.5">Hotel Madinah</span>
                                            <span class="font-bold text-gray-900">{{ $haji->hotel_madinah ?: '-' }}</span>
                                        </div>
                                    </div>
                                    @if($haji->hotel_transit)
                                    <div class="flex items-start gap-2">
                                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 opacity-0" fill="none" viewBox="0 0 24 24"></svg>
                                        <div>
                                            <span class="text-gray-500 text-xs block mb-0.5">Hotel Transit</span>
                                            <span class="font-bold text-gray-900">{{ $haji->hotel_transit }}</span>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="flex flex-col gap-3 justify-center">
                                    @if($haji->image)
                                    <a href="{{ Storage::url($haji->image) }}" target="_blank" class="flex items-center justify-center gap-2 bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 font-bold py-2.5 px-4 rounded-xl transition-colors text-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        Unduh Brosur
                                    </a>
                                    @endif
                                    <a href="https://wa.me/6285881534932" target="_blank" class="flex items-center justify-center gap-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-2.5 px-4 rounded-xl transition-colors text-sm shadow-md">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        Konsultasi WA
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    <!-- Script Modal -->
    <script>
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    modal.querySelector('.transform').classList.remove('scale-95');
                }, 10);
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('opacity-0');
                modal.querySelector('.transform').classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.style.overflow = 'auto';
                }, 300);
            }
        }
    </script>

    <!-- 5. Section Footer -->
    <footer class="bg-[#b91c1c] text-white py-6 relative mt-12">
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
