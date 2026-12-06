<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Jadwal Bus') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Tombol Tambah -->
                <a href="{{ route('schedules.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">
                    + Tambah Jadwal
                </a>

                <!-- Notifikasi Sukses -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Tabel Data -->
                <div class="overflow-x-auto mt-4">
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b">No</th>
                                <th class="py-2 px-4 border-b">Nama Bus</th>
                                <th class="py-2 px-4 border-b">Rute</th>
                                <th class="py-2 px-4 border-b">Waktu Berangkat</th>
                                <th class="py-2 px-4 border-b">Harga</th>
                                <th class="py-2 px-4 border-b">Sisa Kursi</th>
                                <th class="py-2 px-4 border-b">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($schedules as $index => $schedule)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 px-4 text-center">{{ $index + 1 }}</td>
                                <td class="py-2 px-4">{{ $schedule->bus->name }} ({{ $schedule->bus->plate_number }})</td>
                                <td class="py-2 px-4">{{ $schedule->route->origin }} - {{ $schedule->route->destination }}</td>
                                <td class="py-2 px-4">{{ $schedule->departure_time }}</td>
                                <td class="py-2 px-4">Rp {{ number_format($schedule->price, 0, ',', '.') }}</td>
                                <td class="py-2 px-4 text-center">{{ $schedule->available_seats }}</td>
                                <td class="py-2 px-4 text-center">
                                    <a href="{{ route('schedules.edit', $schedule->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Yakin mau hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500">Belum ada data jadwal.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>