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
    <nav class="bg-white shadow-md z-40 sticky top-0 w-full py-3 px-4 md:px-8 flex justify-between items-center">
        <!-- Kiri (Logo) -->
        <a href="{{ url('/') }}" class="flex-shrink-0">
            <img src="{{ asset('images/logo-alhijaz.png') }}" class="h-10" alt="Logo Alhijaz">
        </a>
        
        <!-- Tengah (Links) -->
        <div class="hidden md:flex gap-6 text-gray-700 font-medium">
            <a href="{{ url('/') }}" class="hover:text-red-700 transition">Home</a>

            <a href="{{ route('haji-khusus') }}" class="hover:text-red-700 transition">Haji Khusus</a>
            <a href="{{ route('paket') }}" class="hover:text-red-700 transition">Paket Umrah/Haji</a>
            <a href="{{ route('badal-umroh') }}" class="hover:text-red-700 transition">Badal Umroh</a>
        </div>

        <!-- Kanan (Auth) -->
        <div class="flex items-center gap-4">
            @guest
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-red-700 font-medium transition">Login Admin</a>
            @endguest

            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="bg-red-700 hover:bg-red-800 text-white font-medium px-4 py-2 rounded transition shadow-sm">Panel Admin</a>
                @else
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-red-700 font-medium transition hidden sm:inline-block">Pesanan Saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline m-0 p-0">
                        @csrf
                        <button type="submit" class="text-red-700 hover:text-red-900 font-medium transition border border-red-700 hover:bg-red-50 px-3 py-1.5 rounded">Logout</button>
                    </form>
                @endif
            @endauth
        </div>
    </nav>

    <!-- Hero Promo Slider Section -->
    <section class="w-full bg-gradient-to-b from-red-50 via-white to-white py-6 lg:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="relative w-full h-[150px] sm:h-[200px] md:h-[280px] lg:h-[350px] xl:h-[420px] overflow-hidden rounded-3xl shadow-[0_20px_50px_rgba(185,28,28,0.15)] border-4 border-white group bg-white">
                
                <!-- Slide 1 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100 z-10">
                    <img src="{{ asset('images/slide-1.jpg') }}" class="w-full h-full object-contain object-center" alt="Promo Slide 1">
                </div>
                
                <!-- Slide 2 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 z-0">
                    <img src="{{ asset('images/slide-2.jpg') }}" class="w-full h-full object-contain object-center" alt="Promo Slide 2">
                </div>
                
                <!-- Slide 3 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 z-0">
                    <img src="{{ asset('images/slide-3.jpg') }}" class="w-full h-full object-contain object-center" alt="Promo Slide 3">
                </div>
                
                <!-- Slide 4 -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 z-0">
                    <img src="{{ asset('images/slide-4.jpg') }}" class="w-full h-full object-contain object-center" alt="Promo Slide 4">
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
                        PAKET <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-700 to-red-500">UMRAH</span>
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

                        <div class="bg-gray-50/80 w-full h-80 flex items-center justify-center p-5 relative overflow-hidden cursor-pointer group-hover:bg-red-50/30 transition-colors duration-300" onclick="openModal('modal-umroh-{{ $loop->iteration }}')">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-100 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20"></div>
                            <img src="{{ $umroh->image ? asset('storage/' . $umroh->image) : asset('images/poster-umroh-1.jpg') }}" alt="{{ $umroh->name }}" class="max-w-full max-h-full object-contain rounded-lg drop-shadow-lg relative z-10 group-hover:scale-105 transition-transform duration-500">
                        </div>
                        
                        <div class="p-4 flex-grow bg-white z-10 flex flex-col justify-between">
                            <h3 class="font-bold text-base text-gray-900 leading-tight group-hover:text-red-700 transition-colors line-clamp-2 mb-3">{{ $umroh->name }}</h3>
                            
                            <div class="space-y-4">
                                <div class="bg-red-50/50 p-3 rounded-xl border border-red-50">
                                    <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block mb-0.5">Mulai dari</span>
                                    <div class="text-red-700 font-black text-lg flex items-center gap-1">
                                        Rp {{ number_format($umroh->base_price, 0, ',', '.') }}
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-2">
                                    <button onclick="openModal('modal-umroh-{{ $loop->iteration }}')" class="w-full text-center px-2 py-2.5 bg-white text-red-700 border-2 border-red-100 hover:border-red-700 hover:bg-red-50 text-xs font-bold rounded-xl transition-all duration-300">
                                        Detail
                                    </button>
                                    <a href="https://wa.me/6285881534932" target="_blank" class="w-full flex items-center justify-center gap-1.5 px-2 py-2.5 bg-red-700 hover:bg-red-800 text-white text-xs font-bold rounded-xl transition-colors shadow-md shadow-red-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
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
                        HAJI <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-600 to-yellow-500">KHUSUS</span>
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

                        <div class="bg-gray-50/80 w-full h-80 flex items-center justify-center p-5 relative overflow-hidden cursor-pointer group-hover:bg-yellow-50/30 transition-colors duration-300" onclick="openModal('modal-haji-{{ $loop->iteration }}')">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-100 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20"></div>
                            <img src="{{ $haji->image ? asset('storage/' . $haji->image) : asset('images/kategori-haji.jpg') }}" alt="{{ $haji->name }}" class="max-w-full max-h-full object-contain rounded-lg drop-shadow-lg relative z-10 group-hover:scale-105 transition-transform duration-500">
                        </div>
                        
                        <div class="p-4 flex-grow bg-white z-10 flex flex-col justify-between">
                            <h3 class="font-bold text-base text-gray-900 leading-tight group-hover:text-yellow-600 transition-colors line-clamp-2 mb-3">{{ $haji->name }}</h3>
                            
                            <div class="space-y-4">
                                <div class="bg-yellow-50/50 p-3 rounded-xl border border-yellow-50">
                                    <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block mb-0.5">Mulai dari</span>
                                    <div class="text-yellow-600 font-black text-lg flex items-center gap-1">
                                        $ {{ number_format($haji->base_price, 0, ',', '.') }}
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-2">
                                    <button onclick="openModal('modal-haji-{{ $loop->iteration }}')" class="w-full text-center px-2 py-2.5 bg-white text-yellow-600 border-2 border-yellow-100 hover:border-yellow-500 hover:bg-yellow-50 text-xs font-bold rounded-xl transition-all duration-300">
                                        Detail
                                    </button>
                                    <a href="https://wa.me/6285881534932" target="_blank" class="w-full flex items-center justify-center gap-1.5 px-2 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-bold rounded-xl transition-colors shadow-md shadow-yellow-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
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

    <footer class="bg-white border-t border-gray-200 mt-12 py-8 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} Alhijaz Tour. Hak Cipta Dilindungi.
    </footer>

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
