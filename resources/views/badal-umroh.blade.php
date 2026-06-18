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
            <a href="{{ route('badal-umroh') }}" class="relative group text-red-700 transition-colors py-1">
                Badal Umroh
                <span class="absolute left-0 bottom-0 w-full h-0.5 bg-red-700 transition-all duration-300"></span>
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



    <!-- Section Keunggulan Badal Umroh -->
    <section class="w-full bg-gradient-to-r from-red-900 via-red-800 to-red-900 py-12 relative overflow-hidden shadow-inner">
        <!-- Dekorasi Background -->
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/arabesque.png')] opacity-10 pointer-events-none"></div>
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-600 via-yellow-400 to-yellow-600 opacity-80"></div>
        <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-600 via-yellow-400 to-yellow-600 opacity-80"></div>

        <div class="max-w-5xl mx-auto px-6 relative z-10">
            <!-- Judul -->
            <div class="flex items-center justify-center gap-4 mb-10">
                <div class="w-12 md:w-20 h-[2px] bg-yellow-500"></div>
                <h2 class="text-white font-black text-xl md:text-3xl tracking-wider uppercase text-shadow-sm text-center">
                    KEUNGGULAN BADAL UMROH ALHIJAZ
                </h2>
                <div class="w-12 md:w-20 h-[2px] bg-yellow-500"></div>
            </div>

            <div class="flex flex-wrap justify-center gap-12 md:gap-24 items-start mt-8">
                
                <!-- Kolom 1 -->
                <div class="flex flex-col items-center justify-center group cursor-pointer">
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-full mb-5 shadow-[0_0_15px_rgba(234,179,8,0.2)] group-hover:shadow-[0_0_25px_rgba(234,179,8,0.5)] transition-all duration-300 border border-white/20 group-hover:border-yellow-400/50">
                        <img src="{{ asset('images/best-price-1.png.webp') }}" alt="Best Price" class="h-14 md:h-16 object-contain transform group-hover:scale-110 transition-transform duration-300 drop-shadow-lg">
                    </div>
                    <span class="text-white font-medium text-sm md:text-base tracking-widest uppercase mb-1 opacity-80">Best Price</span>
                    <p class="text-yellow-400 font-extrabold text-xl md:text-2xl tracking-wide drop-shadow-md">IDR 2,5 JUTA</p>
                </div>

                <!-- Kolom 2 -->
                <div class="flex flex-col items-center justify-center group cursor-pointer">
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-full mb-5 shadow-[0_0_15px_rgba(234,179,8,0.2)] group-hover:shadow-[0_0_25px_rgba(234,179,8,0.5)] transition-all duration-300 border border-white/20 group-hover:border-yellow-400/50">
                        <img src="{{ asset('images/umroh-icon.webp') }}" alt="Umroh Icon" class="h-14 md:h-16 object-contain transform group-hover:scale-110 transition-transform duration-300 drop-shadow-lg">
                    </div>
                    <span class="text-white font-medium text-sm md:text-base tracking-widest uppercase mb-1 opacity-80">Badal Umroh</span>
                    <p class="text-yellow-400 font-extrabold text-xl md:text-2xl tracking-wide drop-shadow-md">IDR 2,5 JUTA</p>
                </div>

                <!-- Kolom 3 -->
                <div class="flex flex-col items-center justify-center group cursor-pointer">
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-full mb-5 shadow-[0_0_15px_rgba(234,179,8,0.2)] group-hover:shadow-[0_0_25px_rgba(234,179,8,0.5)] transition-all duration-300 border border-white/20 group-hover:border-yellow-400/50">
                        <img src="{{ asset('images/YUTL-1.webp') }}" alt="Muthawif" class="h-14 md:h-16 object-contain transform group-hover:scale-110 transition-transform duration-300 drop-shadow-lg">
                    </div>
                    <span class="text-white font-medium text-sm md:text-base tracking-widest uppercase mb-1 opacity-80">Muthawif</span>
                    <p class="text-yellow-400 font-extrabold text-lg md:text-xl tracking-wide text-center leading-snug drop-shadow-md">Dilaksanakan Oleh<br><span class="text-white">Muthawif Di Mekkah</span></p>
                </div>

            </div>
        </div>
    </section>
    <!-- Seksi Kutipan Hadits -->
    <section class="w-full bg-white py-10 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <p class="text-lg md:text-xl font-semibold text-gray-800 leading-relaxed">
                "Wahai Rasulullah, Ayahku sudah sangat tua, tidak mampu haji, umrah dan perjalanan. Beliau menjawab 'Hajikanlah Ayahmu dan Umrahkanlah.'"
            </p>
            <p class="text-xs md:text-sm text-gray-400 mt-6 font-medium tracking-wide">
                (HR. Ibnu Majah, Tirmidzi, Nasai)
            </p>
        </div>
    </section>

    <!-- Seksi Biaya Badal Umroh -->
    <section class="w-full bg-[#800000] py-10 px-4">
        <div class="max-w-5xl mx-auto px-6">
            <!-- Judul -->
            <div class="mb-8 border-l-4 border-yellow-500 pl-4">
                <h2 class="text-xl md:text-2xl font-bold text-white uppercase tracking-wider drop-shadow-md">
                    BIAYA BADAL UMROH & HAJI
                </h2>
            </div>

            <!-- Pricing Card -->
            <div class="max-w-4xl mx-auto flex flex-col md:flex-row bg-white rounded-2xl shadow-2xl overflow-hidden">
                <!-- Sisi Kiri (Gambar) -->
                <div class="md:w-1/2">
                    <img src="{{ asset('images/brosur-badal.jpg') }}" alt="Brosur Badal Umroh" class="w-full h-full object-cover min-h-[300px]">
                </div>

                <!-- Sisi Kanan (Info) -->
                <div class="md:w-1/2 bg-gradient-to-br from-yellow-50 to-yellow-200 p-8 flex flex-col justify-center items-center text-center">
                    <h3 class="text-xl md:text-2xl font-extrabold text-red-800 mb-6 drop-shadow-sm">
                        BADAL UMROH IDR 2,5 JUTA
                    </h3>

                    <ul class="text-left space-y-4 mb-10 text-gray-800 font-semibold w-full max-w-xs">
                        <li class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-red-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Pelaksanaan Sesuai Kesepakatan
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-red-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Sertifikat Badal Umroh
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-red-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Cuplikan Video Badal Umroh
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-red-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Air Zamzam & Souvenir Cantik
                        </li>
                    </ul>

                    <a href="https://wa.me/6285881534932" target="_blank" class="w-full max-w-xs bg-green-500 hover:bg-green-600 text-white font-extrabold py-4 px-6 rounded-full shadow-[0_10px_20px_rgba(34,197,94,0.3)] hover:shadow-[0_10px_20px_rgba(34,197,94,0.5)] transition-all duration-300 transform hover:-translate-y-1 text-lg flex justify-center items-center gap-2">
                        Konsultasi Via WA
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Seksi Dokumentasi Badal -->
    <section class="w-full bg-gray-50 py-8 px-4">
        <div class="max-w-5xl mx-auto px-6">
            
            <!-- Judul Seksi -->
            <div class="flex items-center justify-center gap-4 mb-8">
                <div class="w-16 md:w-24 h-px bg-yellow-600"></div>
                <h2 class="text-xl md:text-2xl font-bold text-red-800 text-center tracking-wide">
                    DOKUMENTASI BADAL
                </h2>
                <div class="w-16 md:w-24 h-px bg-yellow-600"></div>
            </div>

            <!-- Grid Video -->
            <div class="max-w-3xl mx-auto grid grid-cols-1 sm:grid-cols-2 gap-8 mb-12">
                <div class="aspect-video rounded-lg overflow-hidden shadow-md bg-black hover:shadow-lg transition-shadow duration-300">
                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/TDl2f8SAUnQ" title="Dokumentasi Badal 1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="aspect-video rounded-lg overflow-hidden shadow-md bg-black hover:shadow-lg transition-shadow duration-300">
                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/P2XuFOMKNj4" title="Dokumentasi Badal 2" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="aspect-video rounded-lg overflow-hidden shadow-md bg-black hover:shadow-lg transition-shadow duration-300">
                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/wwugtG19AJg" title="Dokumentasi Badal 3" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="aspect-video rounded-lg overflow-hidden shadow-md bg-black hover:shadow-lg transition-shadow duration-300">
                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/6PwpjfWLQOs" title="Dokumentasi Badal 4" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>

            <!-- Gambar Muthawif -->
            <div class="text-center">
                <img src="{{ asset('images/PARA-USTAD-PEMBADAL-ALHIJAZ-1024x472-1.jpeg.webp') }}" alt="Muthawif Alhijaz" class="w-full max-w-lg mx-auto rounded-lg shadow-md mb-4 object-cover">
                <p class="text-xs text-gray-500 max-w-lg mx-auto italic leading-relaxed px-4">
                    Para muthawif / Ustad dari alhijaz yang melaksanakan amanah badal umroh dari para Jamaah. Urut dari kanan ke kiri, Ust Husnan, Ust Aziz, Ust Adam, Ust Hanafi
                </p>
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
