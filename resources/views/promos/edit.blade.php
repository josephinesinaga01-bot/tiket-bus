<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Promo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('promos.update', $promo->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Kode Promo</label>
                        <input type="text" name="code" value="{{ $promo->code }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 uppercase">
                        @error('code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Diskon (%)</label>
                        <input type="number" name="discount_percentage" value="{{ $promo->discount_percentage }}" min="1" max="100" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('discount_percentage') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Berlaku Sampai</label>
                        <input type="date" name="valid_until" value="{{ $promo->valid_until }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('valid_until') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6 flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ $promo->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <label for="is_active" class="ml-2 block text-gray-700 font-bold">Status Aktif</label>
                    </div>

                    <div class="mt-6" style="display: flex; justify-content: space-between; align-items: center;">
                        <button type="submit" style="background-color: #2563eb; color: white; padding: 10px 24px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                            Update Promo
                        </button>
                        <a href="{{ route('promos.index') }}" style="color: #6b7280; text-decoration: none; font-weight: 500;">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>