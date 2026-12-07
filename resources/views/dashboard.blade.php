<x-app-layout>
    <!-- Banner Utama -->
    <div class="relative bg-gray-900 text-white">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1570125909232-eb263c188f7e?q=80&w=2071&auto=format&fit=crop" alt="Bus TripNusa" class="w-full h-full object-cover opacity-50">
        </div>
        <div class="relative max-w-7xl mx-auto py-24 px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl mb-4">Selamat Datang di TripNusa Bus</h1>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto mb-8">Layanan pemesanan tiket bus luar kota terpercaya. Pesan sekarang, dapatkan promo menarik, dan nikmati perjalanan Anda.</p>
            <a href="{{ route('bookings.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-300 transform hover:-translate-y-1">
                Pesan Tiket Sekarang
            </a>
        </div>
    </div>

    <!-- Info Cards (Background Gradasi Biru Muda) -->
    <div class="py-16 bg-gradient-to-b from-blue-50 to-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Card 1 -->
                <div class="bg-white p-8 rounded-2xl shadow-lg border border-blue-100 text-center hover:shadow-xl transition duration-300 transform hover:-translate-y-2">
                    <div class="mx-auto w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Tepat Waktu</h3>
                    <p class="text-gray-500 leading-relaxed">Jadwal keberangkatan yang pasti dan bisa Anda pilih sesuai kebutuhan perjalanan.</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-8 rounded-2xl shadow-lg border border-green-100 text-center hover:shadow-xl transition duration-300 transform hover:-translate-y-2">
                    <div class="mx-auto w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Harga Terbaik</h3>
                    <p class="text-gray-500 leading-relaxed">Dapatkan potongan harga dengan kode promo eksklusif yang tersedia setiap hari.</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-8 rounded-2xl shadow-lg border border-purple-100 text-center hover:shadow-xl transition duration-300 transform hover:-translate-y-2">
                    <div class="mx-auto w-16 h-16 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Nyaman & Aman</h3>
                    <p class="text-gray-500 leading-relaxed">Armada bus terbaik dengan fasilitas lengkap untuk kenyamanan perjalanan Anda.</p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>