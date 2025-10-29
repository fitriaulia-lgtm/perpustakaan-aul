<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Rahida</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 h-full">
    <div class="min-h-screen flex flex-col items-center justify-center p-6 sm:p-0 bg-gradient-to-br from-indigo-50 to-purple-50">
        
        {{-- Navbar --}}
        <header class="absolute top-0 inset-x-0 py-6 px-4 sm:px-6 lg:px-8 z-10">
            <nav class="flex items-center justify-between max-w-7xl mx-auto">
                {{-- Logo & Nama Aplikasi --}}
                <a href="{{ url('/') }}" class="flex items-center space-x-2 text-xl font-bold text-gray-800 hover:text-indigo-600 transition duration-300">
                    <img src="{{ asset('images/logo-perpustakaan.png') }}" alt="Logo Perpustakaan " class="h-8 w-auto mix-blend-multiply">
                    <span>Perpustakaan Rahida</span>
                </a>
                
                {{-- Auth Links --}}
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-semibold text-indigo-600 hover:text-indigo-800 focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500 transition duration-300">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-indigo-600 border border-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition duration-300">Masuk</a>
                        @endauth
                    @endif
                </div>
            </nav>
        </header>

        {{-- Hero Section --}}
        <main class="w-full max-w-4xl text-center z-0 mt-20">
            <h1 class="text-5xl font-extrabold tracking-tight text-gray-900 leading-tight">
                Selamat Datang di <span class="text-indigo-600">Perpustakaan </span>
            </h1>
            <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto">
                Kelola koleksi buku, data anggota, peminjaman, dan laporan perpustakaan dengan mudah.
            </p>

            {{-- Feature Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12 px-4 sm:px-0">
                
                <div class="relative group bg-white rounded-xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                    <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-full text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition duration-300 mb-4">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.414 9.612 5 8.342 5c-2.91 0-5.46 2.378-5.46 5.3s2.55 5.3 5.46 5.3c1.27 0 2.49-.414 3.658-1.187m0 0a2.25 2.25 0 012.25 2.25c0 1.242.946 2.25 2.25 2.25s2.25-1.008 2.25-2.25a2.25 2.25 0 01-2.25-2.25m0 0C14.168 18.586 15.388 19 16.658 19c2.91 0 5.46-2.378 5.46-5.3s-2.55-5.3-5.46-5.3c-1.27 0-2.49.414-3.658 1.187m0 0V6.253"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-indigo-700 transition duration-300">Buku</h3>
                    <p class="mt-2 text-gray-600 group-hover:text-gray-700 transition duration-300">
                        Lihat dan kelola koleksi data buku.
                    </p>
                    <a href="{{ route('buku.index') }}" class="absolute inset-0"></a> {{-- Link overlay --}}
                </div>

                <div class="relative group bg-white rounded-xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                    <div class="flex items-center justify-center w-12 h-12 bg-purple-100 rounded-full text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition duration-300 mb-4">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h-4a2 2 0 01-2-2V4a2 2 0 012-2h4a2 2 0 012 2v16a2 2 0 01-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 6H5a2 2 0 00-2 2v12a2 2 0 002 2h2"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-purple-700 transition duration-300">Anggota</h3>
                    <p class="mt-2 text-gray-600 group-hover:text-gray-700 transition duration-300">
                        Kelola data anggota perpustakaan.
                    </p>
                     <a href="{{ route('anggota.index') }}" class="absolute inset-0"></a> {{-- Link overlay --}}
                </div>

                <div class="relative group bg-white rounded-xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                    <div class="flex items-center justify-center w-12 h-12 bg-green-100 rounded-full text-green-600 group-hover:bg-green-600 group-hover:text-white transition duration-300 mb-4">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-green-700 transition duration-300">Peminjaman & Pengembalian</h3>
                    <p class="mt-2 text-gray-600 group-hover:text-gray-700 transition duration-300">
                        Catat transaksi peminjaman dan pengembalian.
                    </p>
                     <a href="{{ route('peminjaman.index') }}" class="absolute inset-0"></a> {{-- Link overlay --}}
                </div>

                <div class="relative group bg-white rounded-xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                    <div class="flex items-center justify-center w-12 h-12 bg-red-100 rounded-full text-red-600 group-hover:bg-red-600 group-hover:text-white transition duration-300 mb-4">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-8v8m-4-8v8m9-5a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h10a2 2 0 012 2v10z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-red-700 transition duration-300">Laporan</h3>
                    <p class="mt-2 text-gray-600 group-hover:text-gray-700 transition duration-300">
                        Ringkasan dan statistik aktivitas perpustakaan.
                    </p>
                     <a href="{{ route('riwayat.index') }}" class="absolute inset-0"></a> {{-- Link overlay --}}
                </div>

            </div>
        </main>

        {{-- Footer --}}
        <footer class="mt-16 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} Perpustakaan Rahida. All rights reserved.
        </footer>
    </div>
</body>
</html>