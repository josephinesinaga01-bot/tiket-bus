<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Jadwal Bus') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('schedules.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Bus</label>
                        <select name="bus_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">-- Pilih Bus --</option>
                            @foreach($buses as $bus)
                                <option value="{{ $bus->id }}">{{ $bus->name }} - {{ $bus->plate_number }}</option>
                            @endforeach
                        </select>
                        @error('bus_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Rute</label>
                        <select name="route_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">-- Pilih Rute --</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->origin }} - {{ $route->destination }}</option>
                            @endforeach
                        </select>
                        @error('route_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Waktu Berangkat</label>
                        <input type="datetime-local" name="departure_time" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('departure_time') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Harga Tiket (Rp)</label>
                        <input type="number" name="price" placeholder="Contoh: 150000" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Sisa Kursi</label>
                        <input type="number" name="available_seats" placeholder="Contoh: 40" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('available_seats') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-6" style="display: flex; justify-content: space-between; align-items: center;">
                        <button type="submit" style="background-color: #16a34a; color: white; padding: 10px 24px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                            Simpan Jadwal
                        </button>
                        <a href="{{ route('schedules.index') }}" style="color: #6b7280; text-decoration: none; font-weight: 500;">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>