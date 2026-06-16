<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Paket') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-10 font-sans">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Edit Paket: {{ $package->name }}</h1>
                <p class="text-gray-500 mt-2">Perbarui informasi paket di bawah ini secara detail.</p>
            </div>

            <form method="POST" action="{{ route('admin.packages.update', $package->id) }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow-md p-8">
                @csrf
                @method('PUT')

                <!-- SEKSI 1: Informasi Utama -->
                <div class="mb-10">
                    <h2 class="text-xl font-bold text-gray-800 border-b border-gray-200 pb-2 mb-6">Informasi Utama</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Kategori</label>
                            <select name="type" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2 bg-white" required>
                                <option value="umroh" {{ old('type', $package->type) == 'umroh' ? 'selected' : '' }}>Paket Umrah</option>
                                <option value="haji" {{ old('type', $package->type) == 'haji' ? 'selected' : '' }}>Paket Haji</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Nama Paket</label>
                            <input type="text" name="name" value="{{ old('name', $package->name) }}" placeholder="Misal: Reguler Paket Rahmah 9 Hari" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Maskapai</label>
                            <input type="text" name="airline" value="{{ old('airline', $package->airline) }}" placeholder="Misal: Saudia / Emirates" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Total Seat</label>
                            <input type="number" name="total_seat" value="{{ old('total_seat', $package->total_seat) }}" placeholder="0" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Sisa Seat</label>
                            <input type="number" name="available_seat" value="{{ old('available_seat', $package->available_seat) }}" placeholder="0" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700">Jadwal Manasik</label>
                            <input type="datetime-local" name="manasik_schedule" value="{{ old('manasik_schedule', $package->manasik_schedule ? \Carbon\Carbon::parse($package->manasik_schedule)->format('Y-m-d\TH:i') : '') }}" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                        </div>
                    </div>
                </div>

                <!-- SEKSI 2: Jadwal & Penerbangan -->
                <div class="mb-10">
                    <h2 class="text-xl font-bold text-gray-800 border-b border-gray-200 pb-2 mb-6">Jadwal & Penerbangan</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        <!-- Keberangkatan -->
                        <div class="bg-gray-50 p-6 rounded-lg border border-gray-100">
                            <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11l7-7 7 7M5 19h14"></path></svg>
                                Keberangkatan
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700">Tanggal Berangkat</label>
                                    <input type="date" name="departure_date" value="{{ old('departure_date', $package->departure_date ? \Carbon\Carbon::parse($package->departure_date)->format('Y-m-d') : '') }}" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700">Rute Berangkat</label>
                                    <input type="text" name="departure_route" value="{{ old('departure_route', $package->departure_route) }}" placeholder="Misal: CGK - JED" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700">Kode Pesawat & Waktu Berangkat</label>
                                    <input type="text" name="departure_flight_code" value="{{ old('departure_flight_code', $package->departure_flight_code) }}" placeholder="Misal: SV 819 - 10:30" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                                </div>
                            </div>
                        </div>

                        <!-- Kepulangan -->
                        <div class="bg-gray-50 p-6 rounded-lg border border-gray-100">
                            <h3 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7M5 5h14"></path></svg>
                                Kepulangan
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700">Tanggal Pulang</label>
                                    <input type="date" name="return_date" value="{{ old('return_date', $package->return_date ? \Carbon\Carbon::parse($package->return_date)->format('Y-m-d') : '') }}" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700">Rute Pulang</label>
                                    <input type="text" name="return_route" value="{{ old('return_route', $package->return_route) }}" placeholder="Misal: MED - CGK" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700">Kode Pesawat & Waktu Pulang</label>
                                    <input type="text" name="return_flight_code" value="{{ old('return_flight_code', $package->return_flight_code) }}" placeholder="Misal: SV 816 - 15:45" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- SEKSI 3: Harga Dasar & Hotel -->
                <div class="mb-10">
                    <h2 class="text-xl font-bold text-gray-800 border-b border-gray-200 pb-2 mb-6">Harga Dasar & Hotel</h2>
                    
                    <!-- Grup Harga -->
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-3 uppercase tracking-wide">Harga Kamar (Rp / $)</label>
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase">Quad (Ber-4)</label>
                                <input type="number" name="price_quad" value="{{ old('price_quad', $package->price_quad) }}" placeholder="0" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase">Triple (Ber-3)</label>
                                <input type="number" name="price_triple" value="{{ old('price_triple', $package->price_triple) }}" placeholder="0" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase">Double (Ber-2)</label>
                                <input type="number" name="price_double" value="{{ old('price_double', $package->price_double) }}" placeholder="0" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase">Single (Ber-1)</label>
                                <input type="number" name="price_single" value="{{ old('price_single', $package->price_single) }}" placeholder="0" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase">Infant</label>
                                <input type="number" name="price_infant" value="{{ old('price_infant', $package->price_infant) }}" placeholder="0" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                            </div>
                        </div>
                    </div>

                    <!-- Grup Hotel & Jenis -->
                    <div class="mt-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Hotel Madinah</label>
                                <input type="text" name="hotel_madinah" value="{{ old('hotel_madinah', $package->hotel_madinah) }}" placeholder="Misal: Al Saha Hotel" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Hotel Makkah</label>
                                <input type="text" name="hotel_makkah" value="{{ old('hotel_makkah', $package->hotel_makkah) }}" placeholder="Misal: Rayyana Ajyad" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Hotel Transit/Dubai (Opsional)</label>
                                <input type="text" name="hotel_transit" value="{{ old('hotel_transit', $package->hotel_transit) }}" placeholder="Nama Hotel Transit" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">Jenis Paket</label>
                                <input type="text" name="package_category" value="{{ old('package_category', $package->package_category) }}" placeholder="Misal: RAHMAH / HEMAT" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEKSI 4: Dokumen Tambahan & Tombol Aksi -->
                <div>
                    <h2 class="text-xl font-bold text-gray-800 border-b border-gray-200 pb-2 mb-6">Dokumen Tambahan</h2>
                    <div class="mb-6 max-w-md">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">File Brosur / Poster Saat Ini</label>
                        @if($package->image)
                            <div class="mb-4 relative rounded-lg overflow-hidden border border-gray-200 w-32 h-32 bg-gray-50 flex items-center justify-center">
                                <img src="{{ asset('storage/' . $package->image) }}" alt="Preview" class="object-contain w-full h-full">
                            </div>
                        @else
                            <div class="mb-4 text-sm text-gray-500 italic">Belum ada gambar/poster yang diunggah.</div>
                        @endif

                        <label class="block text-sm font-semibold text-gray-700">Unggah Brosur / Poster Baru (Opsional)</label>
                        <input type="file" name="image" accept="image/*,.pdf" class="w-full border border-gray-300 rounded-md focus:ring-2 focus:ring-red-700 focus:border-red-700 mt-1 p-2 bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 cursor-pointer">
                        <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-end items-center gap-4 mt-8 pt-4 border-t border-gray-200">
                    <a href="{{ route('admin.packages.index') }}" class="text-gray-600 bg-transparent hover:bg-gray-100 font-medium py-2 px-6 rounded-md transition-colors duration-200">
                        Batal
                    </a>
                    <button type="submit" class="bg-red-800 hover:bg-red-900 text-white font-bold py-2.5 px-8 rounded-lg shadow-md transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                        Perbarui Paket
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
