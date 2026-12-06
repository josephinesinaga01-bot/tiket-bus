<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pesan Tiket Bus') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <h3 class="text-lg font-bold mb-4">Pilih Jadwal Keberangkatan</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($schedules as $schedule)
                    <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-bold text-lg">{{ $schedule->bus->name }}</span>
                            <span class="text-sm bg-gray-200 px-2 py-1 rounded">{{ $schedule->bus->plate_number }}</span>
                        </div>
                        <p class="text-gray-600 mb-2">{{ $schedule->route->origin }} <span class="font-bold text-blue-500">➔</span> {{ $schedule->route->destination }}</p>
                        
                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                            <span>Berangkat: {{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y, H:i') }}</span>
                            <span>Sisa: {{ $schedule->available_seats }} kursi</span>
                        </div>
                        
                        <div class="flex justify-between items-center mt-4 pt-4 border-t">
                            <span class="font-bold text-xl text-green-600">Rp {{ number_format($schedule->price, 0, ',', '.') }}</span>
                            <a href="{{ route('bookings.create', $schedule->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-2 text-center text-gray-500 py-8">Belum ada jadwal yang tersedia.</div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>