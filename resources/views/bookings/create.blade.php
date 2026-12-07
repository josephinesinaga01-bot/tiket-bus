<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Tombol Kembali -->
            <a href="{{ route('bookings.index') }}" class="inline-flex items-center text-gray-600 hover:text-blue-600 mb-6 font-semibold transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar Jadwal
            </a>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-blue-600 p-6 text-white">
                    <h2 class="text-2xl font-bold">Konfirmasi Pesanan Anda</h2>
                    <p class="text-blue-100 mt-1">Periksa detail perjalanan Anda sebelum melanjutkan.</p>
                </div>

                <div class="p-8">
                    <!-- Info Jadwal -->
                    <div class="bg-gray-50 rounded-xl p-6 mb-8 border border-gray-200">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="text-sm text-gray-500 uppercase tracking-wide font-semibold">Bus</span>
                                <h3 class="text-xl font-bold text-gray-900">{{ $schedule->bus->name }}</h3>
                            </div>
                            <span class="bg-gray-200 text-gray-800 text-sm font-bold px-3 py-1 rounded-full">{{ $schedule->bus->plate_number }}</span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <span class="text-sm text-gray-500 block">Rute Perjalanan</span>
                                <span class="font-semibold text-lg text-gray-800 flex items-center">
                                    {{ $schedule->route->origin }} 
                                    <svg class="w-4 h-4 mx-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    {{ $schedule->route->destination }}
                                </span>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500 block">Waktu Keberangkatan</span>
                                <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('l, d F Y - H:i') }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                            <span class="font-bold text-gray-700">Harga per Kursi</span>
                            <span class="font-bold text-xl text-green-600">Rp {{ number_format($schedule->price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <form action="{{ route('bookings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Jumlah Kursi -->
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Jumlah Kursi</label>
                                <div class="relative">
                                    <input type="number" name="number_of_seats" min="1" max="{{ $schedule->available_seats }}" value="1" 
                                        class="w-full pl-4 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition font-semibold text-lg">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                                        Kursi
                                    </div>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Maksimal: {{ $schedule->available_seats }} kursi</p>
                                @error('number_of_seats') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Kode Promo -->
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Kode Promo <span class="text-sm font-normal text-gray-400">(Opsional)</span></label>
                                <input type="text" name="promo_code" placeholder="Misal: DESEMBER" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition uppercase font-semibold">
                                <!-- Link ke Halaman Promo -->
                                <a href="{{ route('promos.user') }}" class="text-xs text-blue-600 hover:underline mt-1 inline-block">Lihat promo yang tersedia</a>
                                
                                @error('promo_code') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8 text-sm text-blue-800 flex items-start">
                            <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p>Pastikan data pesanan Anda sudah benar. Total harga akhir dan potongan promo akan dihitung otomatis oleh sistem setelah Anda menekan tombol konfirmasi.</p>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-300 transform hover:-translate-y-1 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Konfirmasi Pemesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>