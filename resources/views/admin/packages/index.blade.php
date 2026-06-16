<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Paket') }}
            </h2>
            <a href="{{ route('admin.packages.create') }}" class="px-4 py-2 bg-red-800 text-white rounded-md hover:bg-red-900 transition">
                Tambah Paket Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 px-4 py-3 bg-red-100 border border-red-400 text-red-700 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 border-b border-gray-200">Nama Paket</th>
                                <th class="p-3 border-b border-gray-200">Harga (Rp)</th>
                                <th class="p-3 border-b border-gray-200">Status</th>
                                <th class="p-3 border-b border-gray-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($packages as $package)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-3 border-b border-gray-200">{{ $package->name }}</td>
                                    <td class="p-3 border-b border-gray-200">{{ number_format($package->base_price, 0, ',', '.') }}</td>
                                    <td class="p-3 border-b border-gray-200">
                                        @if($package->is_active)
                                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Aktif</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="p-3 border-b border-gray-200">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.packages.edit', $package) }}" class="inline-flex items-center justify-center px-3 py-1 bg-yellow-500 text-white text-xs font-semibold rounded hover:bg-yellow-600 transition">Edit</a>
                                            <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" class="m-0 inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center px-3 py-1 bg-red-600 text-white text-xs font-semibold rounded hover:bg-red-700 transition">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-6 border-b border-gray-200 text-center text-gray-500">Belum ada paket yang ditambahkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
