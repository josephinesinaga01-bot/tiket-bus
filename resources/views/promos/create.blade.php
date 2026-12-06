<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Promo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('promos.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Kode Promo</label>
                        <input type="text" name="code" placeholder="Contoh: MUDIKASIK" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 uppercase">
                        @error('code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Diskon (%)</label>
                        <input type="number" name="discount_percentage" placeholder="Contoh: 10" min="1" max="100" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('discount_percentage') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Berlaku Sampai</label>
                        <input type="date" name="valid_until" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('valid_until') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-6" style="display: flex; justify-content: space-between; align-items: center;">
                        <button type="submit" style="background-color: #16a34a; color: white; padding: 10px 24px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                            Simpan Promo
                        </button>
                        <a href="{{ route('promos.index') }}" style="color: #6b7280; text-decoration: none; font-weight: 500;">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>