<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Form Pemesanan Tiket') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Info Jadwal -->
                <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-6">
                    <h3 class="font-bold text-blue-800 text-lg mb-2">{{ $schedule->bus->name }} ({{ $schedule->bus->plate_number }})</h3>
                    <p class="text-blue-700">{{ $schedule->route->origin }} ➔ {{ $schedule->route->destination }}</p>
                    <p class="text-blue-700">Berangkat: {{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M Y, H:i') }}</p>
                    <p class="text-blue-700 font-bold mt-2">Harga: Rp {{ number_format($schedule->price, 0, ',', '.') }} / kursi</p>
                </div>

                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Jumlah Kursi (Maksimal: {{ $schedule->available_seats }})</label>
                        <input type="number" name="number_of_seats" min="1" max="{{ $schedule->available_seats }}" value="1" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('number_of_seats') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Kode Promo (Opsional)</label>
                        <input type="text" name="promo_code" placeholder="Contoh: DESEMBER" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 uppercase">
                        @error('promo_code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-6" style="display: flex; justify-content: space-between; align-items: center;">
                        <button type="submit" style="background-color: #16a34a; color: white; padding: 10px 24px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                            Konfirmasi Pemesanan
                        </button>
                        <a href="{{ route('bookings.index') }}" style="color: #6b7280; text-decoration: none; font-weight: 500;">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>