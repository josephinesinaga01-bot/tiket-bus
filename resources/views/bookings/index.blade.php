<x-app-layout>
    <!-- Banner Utama -->
    <div class="relative bg-gray-900 text-white">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1570125909232-eb263c188f7e?q=80&w=2071&auto=format&fit=crop" alt="Bus" class="w-full h-full object-cover opacity-40">
        </div>
        <div class="relative max-w-7xl mx-auto py-24 px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl mb-4 font-sans">Pesan Tiket Bus Anda</h1>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto font-light">Perjalanan luar kota jadi lebih mudah. Pilih jadwal, dapatkan promo, dan berangkat dengan nyaman.</p>
        </div>
    </div>

    <div class="py-12 bg-gradient-to-b from-blue-50 to-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded-lg shadow-sm flex items-center" role="alert">
                    <svg class="h-6 w-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-800 font-sans">Jadwal Keberangkatan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($schedules as $schedule)
                <!-- CARD DENGAN ANIMASI GOYANG & SHADOW BIRU -->
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl hover:shadow-blue-200 overflow-hidden transition-all duration-300 transform hover:-translate-y-2 hover:scale-[1.02] border border-gray-100 group">
                    
                    <!-- Gambar Bus -->
                    <div class="h-48 w-full bg-gray-200 relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=800&auto=format&fit=crop" alt="Bus" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-white text-gray-800 text-sm font-bold px-3 py-1 rounded-full shadow-md">
                            {{ $schedule->bus->plate_number }}
                        </div>
                    </div>

                    <!-- Detail -->
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-gray-900 font-sans">{{ $schedule->bus->name }}</h3>
                            <span class="text-sm bg-blue-100 text-blue-800 font-semibold px-2 py-1 rounded">{{ $schedule->bus->capacity }} Kursi</span>
                        </div>
                        
                        <div class="flex items-center text-gray-600 mb-4">
                            <svg class="h-5 w-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span class="font-semibold text-lg">{{ $schedule->route->origin }} <span class="text-blue-500 mx-2">➔</span> {{ $schedule->route->destination }}</span>
                        </div>

                        <div class="flex justify-between text-sm text-gray-500 mb-4 border-b pb-4">
                            <span class="flex items-center font-medium">
                                <svg class="h-4 w-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ \Carbon\Carbon::parse($schedule->departure_time)->format('d M, H:i') }}
                            </span>
                            <span class="flex items-center font-medium">
                                <svg class="h-4 w-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                Sisa: {{ $schedule->available_seats }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center mt-2">
                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wider font-bold">Harga</p>
                                <span class="font-extrabold text-2xl text-green-600">Rp {{ number_format($schedule->price, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('bookings.create', $schedule->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md hover:shadow-blue-300 transition-all duration-300">
                                Pesan
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12 bg-white rounded-xl shadow">
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Belum ada jadwal</h3>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>