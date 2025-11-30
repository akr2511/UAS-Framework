<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-800 leading-tight">
            {{ __('Tambah Barang Baru') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-green-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border-t-4 border-green-500">
                
                <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Nama Barang</label>
                        <input type="text" name="nama_barang" required placeholder="Contoh: Kertas A4"
                               class="mt-1 block w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Stok Awal</label>
                            <input type="number" name="stok" required min="0" 
                                   class="mt-1 block w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm">
                        </div>
                        
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Harga (Rp)</label>
                            <input type="number" name="harga" required min="0" 
                                   class="mt-1 block w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Kategori</label>
                        <select name="kategori" class="mt-1 block w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm">
                            <option value="Elektronik">Elektronik</option>
                            <option value="ATK">ATK (Alat Tulis Kantor)</option>
                            <option value="Perabot">Perabot</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <a href="{{ route('products.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">Batal</a>
                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 font-bold">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>