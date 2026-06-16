<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Jamaah') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Banner -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl mb-8 border border-gray-100">
                <div class="p-8 text-center sm:text-left sm:flex sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Selamat datang, {{ Auth::user()->name }}!</h3>
                        <p class="text-gray-600">
                            Terima kasih telah mempercayakan perjalanan ibadah Anda bersama Alhijaz Tour & Travel.
                        </p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-lg font-semibold text-white uppercase tracking-widest hover:bg-green-700 transition ease-in-out duration-150 shadow-md">
                            Hubungi Admin via WA
                        </a>
                    </div>
                </div>
            </div>

            <!-- Paket Rekomendasi -->
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-800 border-l-4 border-yellow-500 pl-3">Paket Rekomendasi Untuk Anda</h3>
                    <a href="{{ route('paket') }}" class="text-red-700 hover:text-red-800 font-semibold text-sm">Lihat Semua Paket &rarr;</a>
                </div>

                @if(isset($packages) && $packages->count() > 0)
                    <!-- GRID KARTU PRODUK -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($packages as $package)
                            <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden hover:shadow-[0_20px_40px_rgba(0,0,0,0.12)] transition-shadow duration-300 border border-gray-100 flex flex-col h-full">
                                <!-- Blok Gambar Pemicu Modal -->
                                <div class="w-full aspect-[3/4] relative cursor-pointer group bg-gray-50 flex items-center justify-center overflow-hidden" onclick="openModal('modal-pkg-{{ $package->id }}')">
                                    @if($package->image)
                                        <img src="{{ Storage::url($package->image) }}" alt="{{ $package->name }}" class="w-full h-full object-cover group-hover:scale-[1.02] group-hover:brightness-95 transition-all duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 group-hover:scale-[1.02] transition-all duration-300">
                                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Blok Aksi Bawah -->
                                <div class="p-4 flex flex-col gap-3 border-t border-gray-100 bg-white">
                                    <div class="flex items-center justify-center text-red-700 font-black text-sm md:text-base">
                                        <svg class="w-4 h-4 mr-1.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                        @if($package->base_price >= 1000000)
                                            Mulai Rp {{ number_format($package->base_price / 1000000, 1, ',', '.') }} Juta
                                        @else
                                            Mulai Rp {{ number_format($package->base_price, 0, ',', '.') }}
                                        @endif
                                    </div>
                                    <div class="grid grid-cols-2 gap-2 relative z-20">
                                        <div onclick="openModal('modal-pkg-{{ $package->id }}')" class="w-full text-center px-3 py-2 bg-white text-red-700 border border-red-700 hover:bg-red-50 text-xs md:text-sm font-bold rounded-xl transition-colors cursor-pointer select-none">
                                            Selengkapnya
                                        </div>
                                        <a href="https://wa.me/6285881534932" target="_blank" class="w-full text-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-xs md:text-sm font-bold rounded-xl transition-colors shadow-sm flex items-center justify-center">
                                            Konsultasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    
                @else
                    <div class="bg-white rounded-xl p-8 text-center border border-gray-100">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <p class="text-gray-500 font-medium">Belum ada paket rekomendasi saat ini.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Script Modal -->
<!-- MODAL POPUPS -->
                    @foreach($packages as $package)
                        <div id="modal-pkg-{{ $package->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-pkg-{{ $package->id }}')"></div>
                            
                            <!-- Modal Container -->
                            <div class="relative z-10 bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col transform scale-95 transition-transform duration-300 overflow-hidden">
                                
                                <!-- Close Button -->
                                <button onclick="closeModal('modal-pkg-{{ $package->id }}')" class="absolute top-4 right-4 p-2 bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-600 rounded-full z-10 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>

                                <!-- Content Area -->
                                <div class="overflow-y-auto p-6 md:p-8 flex-grow">
                                    <div class="flex flex-col md:flex-row gap-8">
                                        
                                        <!-- Kiri: Poster, Nama, Harga, Kamar (40%) -->
                                        <div class="md:w-[40%] space-y-6">
                                            <!-- Gambar -->
                                            <div class="rounded-xl overflow-hidden bg-gray-100 border border-gray-200 aspect-[4/3]">
                                                @if($package->image)
                                                    <img src="{{ Storage::url($package->image) }}" alt="{{ $package->name }}" class="w-full h-full object-contain">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Info Utama -->
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2 mb-3">
                                                    <span class="bg-red-100 text-red-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">{{ $package->type }}</span>
                                                    @if($package->package_category)
                                                        <span class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">{{ $package->package_category }}</span>
                                                    @endif
                                                </div>
                                                <h2 class="text-xl md:text-2xl font-black text-gray-900 leading-tight mb-2">{{ $package->name }}</h2>
                                                <div class="text-red-700 font-bold text-xl">Mulai Rp {{ number_format($package->base_price, 0, ',', '.') }}</div>
                                            </div>

                                            <!-- Tabel Harga Kamar -->
                                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                                <h4 class="font-bold text-gray-800 text-sm mb-3 uppercase tracking-wider border-b border-gray-200 pb-2">Rincian Harga Kamar</h4>
                                                <div class="space-y-2 text-sm">
                                                    <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                                        <span class="text-gray-600">Quad (Ber-4)</span>
                                                        <span class="font-bold text-gray-900">Rp {{ number_format($package->price_quad ?: 0, 0, ',', '.') }}</span>
                                                    </div>
                                                    <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                                        <span class="text-gray-600">Triple (Ber-3)</span>
                                                        <span class="font-bold text-gray-900">Rp {{ number_format($package->price_triple ?: 0, 0, ',', '.') }}</span>
                                                    </div>
                                                    <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                                        <span class="text-gray-600">Double (Ber-2)</span>
                                                        <span class="font-bold text-gray-900">Rp {{ number_format($package->price_double ?: 0, 0, ',', '.') }}</span>
                                                    </div>
                                                    <div class="flex justify-between items-center pb-2 border-b border-dashed border-gray-200">
                                                        <span class="text-gray-600">Single (Ber-1)</span>
                                                        <span class="font-bold text-gray-900">Rp {{ number_format($package->price_single ?: 0, 0, ',', '.') }}</span>
                                                    </div>
                                                    <div class="flex justify-between items-center">
                                                        <span class="text-gray-600">Infant (Bayi)</span>
                                                        <span class="font-bold text-gray-900">Rp {{ number_format($package->price_infant ?: 0, 0, ',', '.') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Kanan: Maskapai, Penerbangan, Hotel (60%) -->
                                        <div class="md:w-[60%] space-y-6">
                                            
                                            <!-- Status & Maskapai -->
                                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100 text-sm">
                                                <div>
                                                    <span class="text-gray-500 block text-[11px] uppercase tracking-wider mb-1">Maskapai</span>
                                                    <span class="font-bold text-gray-900 flex items-center gap-1">
                                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11l7-7 7 7M5 19h14"></path></svg>
                                                        {{ $package->airline ?: '-' }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="text-gray-500 block text-[11px] uppercase tracking-wider mb-1">Total Seat</span>
                                                    <span class="font-bold text-gray-900">{{ $package->total_seat ?: '0' }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-gray-500 block text-[11px] uppercase tracking-wider mb-1">Sisa Seat</span>
                                                    <span class="font-bold {{ $package->available_seat <= 5 ? 'text-red-600' : 'text-green-600' }}">{{ $package->available_seat ?: '0' }}</span>
                                                </div>
                                            </div>

                                            <!-- Penerbangan -->
                                            <div>
                                                <h4 class="font-bold text-gray-800 text-sm mb-3 uppercase tracking-wider border-b border-gray-200 pb-2">Jadwal & Penerbangan</h4>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <!-- Berangkat -->
                                                    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                                                        <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-3">Keberangkatan</div>
                                                        <div class="space-y-3 text-sm">
                                                            <div>
                                                                <div class="text-gray-500 text-xs">Tanggal</div>
                                                                <div class="font-bold text-gray-900">{{ $package->departure_date ? \Carbon\Carbon::parse($package->departure_date)->translatedFormat('d M Y') : '-' }}</div>
                                                            </div>
                                                            <div>
                                                                <div class="text-gray-500 text-xs">Rute</div>
                                                                <div class="font-bold text-gray-900">{{ $package->departure_route ?: '-' }}</div>
                                                            </div>
                                                            <div>
                                                                <div class="text-gray-500 text-xs">Kode & Waktu</div>
                                                                <div class="font-bold text-gray-900">{{ $package->departure_flight_code ?: '-' }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Pulang -->
                                                    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                                                        <div class="text-xs font-bold text-green-600 uppercase tracking-wider mb-3">Kepulangan</div>
                                                        <div class="space-y-3 text-sm">
                                                            <div>
                                                                <div class="text-gray-500 text-xs">Tanggal</div>
                                                                <div class="font-bold text-gray-900">{{ $package->return_date ? \Carbon\Carbon::parse($package->return_date)->translatedFormat('d M Y') : '-' }}</div>
                                                            </div>
                                                            <div>
                                                                <div class="text-gray-500 text-xs">Rute</div>
                                                                <div class="font-bold text-gray-900">{{ $package->return_route ?: '-' }}</div>
                                                            </div>
                                                            <div>
                                                                <div class="text-gray-500 text-xs">Kode & Waktu</div>
                                                                <div class="font-bold text-gray-900">{{ $package->return_flight_code ?: '-' }}</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Hotel & Dokumen -->
                                            <div>
                                                <h4 class="font-bold text-gray-800 text-sm mb-3 uppercase tracking-wider border-b border-gray-200 pb-2">Akomodasi & Dokumen</h4>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-100 text-sm">
                                                        <div class="flex items-start gap-2 mb-2">
                                                            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                            <div>
                                                                <span class="text-gray-500 text-xs block mb-0.5">Hotel Makkah</span>
                                                                <span class="font-bold text-gray-900">{{ $package->hotel_makkah ?: '-' }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-start gap-2 mb-2">
                                                            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 opacity-0" fill="none" viewBox="0 0 24 24"></svg>
                                                            <div>
                                                                <span class="text-gray-500 text-xs block mb-0.5">Hotel Madinah</span>
                                                                <span class="font-bold text-gray-900">{{ $package->hotel_madinah ?: '-' }}</span>
                                                            </div>
                                                        </div>
                                                        @if($package->hotel_transit)
                                                        <div class="flex items-start gap-2">
                                                            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 opacity-0" fill="none" viewBox="0 0 24 24"></svg>
                                                            <div>
                                                                <span class="text-gray-500 text-xs block mb-0.5">Hotel Transit</span>
                                                                <span class="font-bold text-gray-900">{{ $package->hotel_transit }}</span>
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </div>
                                                    
                                                    <div class="flex flex-col gap-3 justify-center">
                                                        @if($package->image)
                                                        <a href="{{ Storage::url($package->image) }}" target="_blank" class="flex items-center justify-center gap-2 bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 font-bold py-2.5 px-4 rounded-xl transition-colors text-sm">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                                            Unduh Brosur
                                                        </a>
                                                        @endif
                                                        <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center justify-center gap-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-2.5 px-4 rounded-xl transition-colors text-sm shadow-md">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                                            Konsultasi via WA
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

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
</x-app-layout>
