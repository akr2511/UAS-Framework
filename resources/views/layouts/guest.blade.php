<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Toko ABC') }}</title>

        <linkpreconnect="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-cover bg-center bg-no-repeat relative"
             style="background-image: url('{{ asset('images/bg-login.jpg') }}');">
            
            <div class="absolute inset-0 bg-emerald-900/40 backdrop-blur-[2px]"></div>

            <div class="w-full sm:max-w-3xl mt-4 p-0 bg-[#E8FBF6] shadow-2xl overflow-hidden sm:rounded-3xl border-t-4 border-emerald-500 z-10 relative">
                {{ $slot }}
            </div>
            
            <div class="mt-6 text-center text-sm text-white font-medium drop-shadow-md z-10">
                &copy; {{ date('Y') }} ABC Digital Technology. All rights reserved.
            </div>
        </div>
    </body>
</html>