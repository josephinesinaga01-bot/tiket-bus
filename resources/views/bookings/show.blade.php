<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden relative">
            
            <!-- Bagian Atas Struk -->
            <div class="bg-blue-600 p-6 text-center text-white relative">
                <h2 class="text-2xl font-bold tracking-widest uppercase mb-1">E-Tiket</h2>
                <p class="text-blue-200">TripNusa Bus</p>
                
                <!-- Efek Gerigi Struk -->
                <div class="absolute -bottom-3 left-0 right-0 flex justify-between px-2">
                    @for($i = 0; $i < 20; $i++)
                        <div class="w-4 h-4 bg-gray-100 rounded-full"></div>
                    @endfor
                </div>
            </div>

            <div class="p-8 pt-10">
                <div class="text-center mb-8">
                    <p class="text-sm text-gray-500 uppercase tracking-widest">Kode Booking</p>
                    <h3 class="text-3xl font-mono font-bold text-gray-800">TRIP-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</h3>
                </div>

                <div class="space-y-4 border-t border-b border-dashed border-gray-300 py-6 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nama Penumpang</span>
                        <span class="font-bold text-gray-800">{{ $booking->user->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Bus</span>
                        <span class="font-bold text-gray-800">{{ $booking->schedule->bus->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Rute</span>
                        <span class="font-bold text-gray-800">{{ $booking->schedule->route->origin }} - {{ $booking->schedule->route->destination }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Waktu</span>
                        <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Jumlah Kursi</span>
                        <span class="font-bold text-gray-800">{{ $booking->number_of_seats }} Kursi</span>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-8">
                    <span class="text-gray-500 font-bold uppercase">Total Mutasi</span>
                    <span class="text-3xl font-extrabold text-green-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>

                <div class="text-center text-sm text-gray-400">
                    <p>Terima kasih telah memesan!</p>
                    <p>E-Tiket ini juga telah dikirim ke email <strong>{{ $booking->user->email }}</strong></p>
                </div>
                
                <div class="mt-8 text-center">
                    <a href="{{ route('bookings.index') }}" class="text-blue-600 hover:underline font-semibold">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>