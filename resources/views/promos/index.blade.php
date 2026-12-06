<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Promo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <a href="{{ route('promos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">
                    + Tambah Promo
                </a>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto mt-4">
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b">No</th>
                                <th class="py-2 px-4 border-b">Kode Promo</th>
                                <th class="py-2 px-4 border-b">Diskon (%)</th>
                                <th class="py-2 px-4 border-b">Berlaku Sampai</th>
                                <th class="py-2 px-4 border-b">Status</th>
                                <th class="py-2 px-4 border-b">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($promos as $index => $promo)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 px-4 text-center">{{ $index + 1 }}</td>
                                <td class="py-2 px-4 font-bold text-blue-600">{{ $promo->code }}</td>
                                <td class="py-2 px-4">{{ $promo->discount_percentage }}%</td>
                                <td class="py-2 px-4">{{ $promo->valid_until }}</td>
                                <td class="py-2 px-4">
                                    @if($promo->is_active)
                                        <span class="text-green-600 font-bold">Aktif</span>
                                    @else
                                        <span class="text-red-600 font-bold">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="py-2 px-4 text-center">
                                    <a href="{{ route('promos.edit', $promo->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('promos.destroy', $promo->id) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Yakin mau hapus promo ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-500">Belum ada data promo.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>