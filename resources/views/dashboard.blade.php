<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-800 leading-tight">
            {{ __('Dashboard Utama') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-green-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-8 border-green-500">
                <div class="p-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">
                                Selamat Datang, <span class="text-green-600">{{ Auth::user()->name }}</span>!
                            </h3>
                            <p class="mt-2 text-gray-600">
                                Anda login sebagai <span class="uppercase font-bold text-green-700 bg-green-100 px-2 py-1 rounded text-xs tracking-wide">{{ Auth::user()->role }}</span>. 
                                Selamat beraktivitas di sistem manajemen Toko ABC.
                            </p>
                        </div>
                        <div class="hidden md:block text-green-200">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-24 h-24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72m-13.5 8.65h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="bg-green-100 p-2 rounded-full mr-3 text-green-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5M12 6.75h1.5M15 6.75h1.5M9 10.5h1.5M12 10.5h1.5M15 10.5h1.5M9 14.25h1.5M12 14.25h1.5M15 14.25h1.5M9 18h1.5M12 18h1.5M15 18h1.5" />
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-800">Tentang Toko ABC</h4>
                        </div>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Toko ABC adalah perusahaan retail modern yang berdedikasi untuk menyediakan barang berkualitas tinggi dengan harga yang kompetitif. Berdiri sejak tahun 2025, kami telah melayani ribuan pelanggan dan bekerja sama dengan berbagai supplier terpercaya.
                        </p>
                        <p class="text-gray-600 leading-relaxed">
                            Sistem Manajemen Stok ini adalah wujud komitmen kami untuk menjaga transparansi, efisiensi, dan akurasi data barang demi kepuasan pelanggan dan kemajuan perusahaan.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white shadow-sm sm:rounded-lg p-6 border-t-4 border-green-400">
                            <h5 class="font-bold text-lg text-gray-800 mb-2">Visi Kami</h5>
                            <p class="text-gray-600 text-sm">
                                "Menjadi pusat retail terdepan yang mengintegrasikan teknologi modern dalam setiap aspek pelayanan."
                            </p>
                        </div>
                        <div class="bg-white shadow-sm sm:rounded-lg p-6 border-t-4 border-green-400">
                            <h5 class="font-bold text-lg text-gray-800 mb-2">Misi Kami</h5>
                            <ul class="list-disc list-inside text-gray-600 text-sm space-y-1">
                                <li>Memberikan pelayanan terbaik.</li>
                                <li>Menjamin ketersediaan stok barang.</li>
                                <li>Inovasi teknologi berkelanjutan.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-green-700 text-white shadow-sm sm:rounded-lg p-6">
                        <h4 class="font-bold text-lg mb-4 border-b border-green-500 pb-2">Statistik Singkat</h4>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span>Status Toko</span>
                                <span class="bg-green-500 text-xs font-bold px-2 py-1 rounded">Buka</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span>Lokasi Toko</span>
                                <span class="font-semibold">Indonesia</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span>Tahun Berdiri</span>
                                <span class="font-semibold">2025</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-green-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                            Hubungi Kami
                        </h4>
                        <div class="text-sm text-gray-600 space-y-3">
                            <p>
                                <strong>Head Office:</strong><br>
                                Jl. Teknologi No. 123, Kawasan Bisnis, Indonesia.
                            </p>
                            <p>
                                <strong>Email:</strong><br>
                                support@tokoabc.com
                            </p>
                            <p>
                                <strong>Telepon:</strong><br>
                                0123-4567-8910
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>