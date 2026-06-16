<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $package->name }} - Alhijaz Tour</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-6">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ url()->previous() == url()->current() ? route('paket') : url()->previous() }}" class="font-bold text-xl text-red-700 flex items-center gap-2 hover:text-red-800 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header / Banner -->
    <div class="relative bg-red-900 text-white overflow-hidden shadow-md">
        <div class="absolute inset-0 opacity-20">
            @if($package->image)
                <img src="{{ Storage::url($package->image) }}" class="w-full h-full object-cover" alt="Background">
            @else
                <img src="{{ asset('images/kategori-umroh.jpg') }}" class="w-full h-full object-cover" alt="Background">
            @endif
            <div class="absolute inset-0 bg-gradient-to-r from-red-900 via-red-900/90 to-red-800/80"></div>
        </div>
        <div class="relative max-w-5xl mx-auto px-6 py-16 md:py-24">
            <div class="inline-flex items-center gap-2 mb-4">
                <span class="bg-yellow-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow">{{ $package->type }}</span>
                @if($package->package_category)
                    <span class="bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow">{{ $package->package_category }}</span>
                @endif
            </div>
            <h1 class="text-4xl md:text-5xl font-black mb-4 drop-shadow-md leading-tight">{{ $package->name }}</h1>
            <p class="text-lg md:text-xl text-red-100 max-w-2xl leading-relaxed">{{ $package->description ?? 'Nikmati perjalanan ibadah yang tenang, aman, dan nyaman bersama pelayanan terbaik dari Alhijaz Tour.' }}</p>
        </div>
    </div>

    <main class="py-12 relative -mt-8 z-10">
        <div class="max-w-5xl mx-auto px-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Kiri: Detail Informasi -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Penerbangan & Jadwal -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-md transition">
                        <div class="flex items-center gap-3 mb-6 border-b border-gray-100 pb-4">
                            <div class="bg-red-50 p-2 rounded-lg text-red-700">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800">Jadwal & Penerbangan</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Keberangkatan -->
                            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Keberangkatan</h3>
                                <div class="space-y-3">
                                    <div>
                                        <div class="text-xs text-gray-500">Tanggal</div>
                                        <div class="font-bold text-gray-900">{{ $package->departure_date ? \Carbon\Carbon::parse($package->departure_date)->translatedFormat('d F Y') : '-' }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Rute</div>
                                        <div class="font-bold text-gray-900">{{ $package->departure_route ?: '-' }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Kode Pesawat</div>
                                        <div class="font-bold text-gray-900">{{ $package->departure_flight_code ?: '-' }}</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Kepulangan -->
                            <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Kepulangan</h3>
                                <div class="space-y-3">
                                    <div>
                                        <div class="text-xs text-gray-500">Tanggal</div>
                                        <div class="font-bold text-gray-900">{{ $package->return_date ? \Carbon\Carbon::parse($package->return_date)->translatedFormat('d F Y') : '-' }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Rute</div>
                                        <div class="font-bold text-gray-900">{{ $package->return_route ?: '-' }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500">Kode Pesawat</div>
                                        <div class="font-bold text-gray-900">{{ $package->return_flight_code ?: '-' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-4 pt-6 border-t border-gray-100">
                            <div class="flex-1 bg-blue-50 text-blue-800 rounded-lg p-4">
                                <div class="text-xs uppercase tracking-wider font-bold mb-1">Maskapai</div>
                                <div class="font-bold text-lg flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11l7-7 7 7M5 19h14"></path></svg>
                                    {{ $package->airline ?: '-' }}
                                </div>
                            </div>
                            <div class="flex-1 bg-yellow-50 text-yellow-800 rounded-lg p-4">
                                <div class="text-xs uppercase tracking-wider font-bold mb-1">Total Seat</div>
                                <div class="font-bold text-lg">{{ $package->total_seat ?: '-' }}</div>
                            </div>
                            <div class="flex-1 bg-green-50 text-green-800 rounded-lg p-4">
                                <div class="text-xs uppercase tracking-wider font-bold mb-1">Sisa Seat</div>
                                <div class="font-bold text-lg">{{ $package->available_seat ?: '-' }}</div>
                            </div>
                        </div>
                        
                        @if($package->manasik_schedule)
                        <div class="mt-4 bg-gray-50 border border-gray-200 rounded-lg p-4 flex items-center gap-4">
                            <div class="bg-gray-200 p-2 rounded-full">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Jadwal Manasik</div>
                                <div class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($package->manasik_schedule)->translatedFormat('l, d F Y H:i') }}</div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Akomodasi Hotel -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-md transition">
                        <div class="flex items-center gap-3 mb-6 border-b border-gray-100 pb-4">
                            <div class="bg-yellow-50 p-2 rounded-lg text-yellow-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800">Akomodasi Hotel</h2>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="border border-gray-100 rounded-xl p-5 text-center bg-gray-50 hover:bg-white hover:border-yellow-300 transition shadow-sm">
                                <div class="text-xs font-bold text-gray-500 uppercase mb-2">Hotel Makkah</div>
                                <div class="font-bold text-gray-900 text-lg">{{ $package->hotel_makkah ?: '-' }}</div>
                            </div>
                            <div class="border border-gray-100 rounded-xl p-5 text-center bg-gray-50 hover:bg-white hover:border-yellow-300 transition shadow-sm">
                                <div class="text-xs font-bold text-gray-500 uppercase mb-2">Hotel Madinah</div>
                                <div class="font-bold text-gray-900 text-lg">{{ $package->hotel_madinah ?: '-' }}</div>
                            </div>
                            <div class="border border-gray-100 rounded-xl p-5 text-center bg-gray-50 hover:bg-white hover:border-yellow-300 transition shadow-sm">
                                <div class="text-xs font-bold text-gray-500 uppercase mb-2">Hotel Transit</div>
                                <div class="font-bold text-gray-900 text-lg">{{ $package->hotel_transit ?: '-' }}</div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Kanan: Pricing & Action -->
                <div class="lg:col-span-1 space-y-6">
                    
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden sticky top-24">
                        <div class="bg-red-700 p-6 text-center">
                            <h3 class="text-white font-bold uppercase tracking-wider mb-2 opacity-90 text-sm">Mulai Dari</h3>
                            <div class="text-3xl md:text-4xl font-black text-yellow-400 drop-shadow-md">
                                Rp {{ number_format($package->base_price, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Rincian Harga Kamar</h4>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                                    <span class="text-gray-600 font-medium">Quad (Sekamar Ber-4)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($package->price_quad ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                                    <span class="text-gray-600 font-medium">Triple (Sekamar Ber-3)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($package->price_triple ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                                    <span class="text-gray-600 font-medium">Double (Sekamar Ber-2)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($package->price_double ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                                    <span class="text-gray-600 font-medium">Single</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($package->price_single ?: 0, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600 font-medium">Infant (Bayi)</span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($package->price_infant ?: 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            
                            <div class="mt-8">
                                <a href="https://wa.me/6285881534932?text={{ urlencode('Halo Admin Alhijaz, saya ingin mendaftar paket '.$package->name) }}" target="_blank" class="w-full justify-center bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-4 px-6 rounded-xl text-lg inline-flex items-center gap-2 shadow-md transition-all hover:shadow-lg transform hover:-translate-y-1">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                    Pesan Sekarang via WA
                                </a>
                                <p class="text-center text-xs text-gray-400 mt-4">*Harga dan jadwal dapat berubah sewaktu-waktu</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </main>
    
    <footer class="bg-gray-900 mt-12 py-8 text-center text-gray-400 text-sm">
        <div class="max-w-5xl mx-auto px-6">
            &copy; {{ date('Y') }} Alhijaz Tour & Travel. Semua Hak Cipta Dilindungi.
        </div>
    </footer>
</body>
</html>
