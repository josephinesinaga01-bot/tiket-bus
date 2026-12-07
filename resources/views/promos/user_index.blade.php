<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Promo Menarik Hari Ini</h2>
                <p class="text-gray-500">Gunakan kode di bawah ini saat memesan tiket untuk mendapatkan potongan harga!</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($promos as $promo)
                <!-- Desain Voucher Promo -->
                <div class="relative bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-xl overflow-hidden transform hover:scale-105 transition duration-300">
                    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-24 h-24 bg-white opacity-10 rounded-full"></div>
                    <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-24 h-24 bg-white opacity-10 rounded-full"></div>
                    
                    <div class="p-6 relative z-10 flex flex-col h-full justify-between">
                        <div>
                            <span class="text-blue-200 text-sm font-semibold uppercase tracking-wider">Diskon Spesial</span>
                            <h3 class="text-4xl font-extrabold text-white mt-1">{{ $promo->discount_percentage }}%</h3>
                        </div>
                        
                        <div class="mt-6">
                            <p class="text-blue-100 text-sm mb-1">Gunakan Kode:</p>
                            <div class="bg-white/20 border border-white/30 rounded-lg p-2 text-center backdrop-blur-sm">
                                <span class="text-2xl font-mono font-bold text-white tracking-widest">{{ $promo->code }}</span>
                            </div>
                            <p class="text-blue-200 text-xs mt-3 text-right">Berlaku s.d. {{ \Carbon\Carbon::parse($promo->valid_until)->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada promo yang tersedia saat ini.</p>
                </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('bookings.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-full shadow-lg transition">
                    Pesan Tiket Sekarang
                </a>
            </div>
        </div>
    </div>
</x-app-layout>