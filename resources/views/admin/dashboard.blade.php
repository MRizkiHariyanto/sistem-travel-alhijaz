<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-800">
                    <div class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Total Paket Tersedia</div>
                    <div class="text-3xl font-bold mt-2 text-red-900">{{ $totalPaket }}</div>
                </div>
            </div>
            
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Selamat Datang di Dasbor Admin</h3>
                <p class="text-gray-600">
                    Melalui dasbor ini, Anda dapat mengelola katalog paket Umrah dan Haji yang akan ditampilkan di halaman utama website. 
                    Semua transaksi dan pemesanan saat ini diarahkan langsung ke WhatsApp admin.
                </p>
                <div class="mt-6">
                    <a href="{{ route('admin.packages.create') }}" class="inline-flex items-center px-4 py-2 bg-red-800 text-white rounded-md hover:bg-red-900 transition">
                        + Tambah Paket Rekomendasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
