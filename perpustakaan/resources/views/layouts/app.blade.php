<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased h-full">
    <div x-data="{ sidebarOpen: window.innerWidth >= 768 }" 
         @resize.window="sidebarOpen = window.innerWidth >= 768" 
         class="flex h-full">

        {{-- Sidebar --}}
        <aside x-show="sidebarOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             @click.away="if (window.innerWidth < 768) sidebarOpen = false"
             class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-gray-200 flex flex-col transform md:static md:translate-x-0 transition duration-300 ease-in-out"> 
            
            {{-- Logo dan Nama Aplikasi --}}
            <div class="flex items-center justify-center h-20 border-b border-gray-200 shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 text-xl font-bold text-gray-800">
                    <img src="{{ asset('images/logo-perpustakaan.png') }}" alt="Logo Perpustakaan Rahida" class="h-10 w-auto">
                    <span>Perpustakaan</span>
                </a>
            </div>

            {{-- Navigasi Utama --}}
            <nav class="flex-grow p-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m0 0l-7 7m7-7v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                {{-- Menu untuk Admin dan Petugas --}}
                @if(auth()->user()->isAdmin())
                <a href="{{ route('buku.index') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('buku.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.414 9.612 5 8.342 5c-2.91 0-5.46 2.378-5.46 5.3s2.55 5.3 5.46 5.3c1.27 0 2.49-.414 3.658-1.187m0 0a2.25 2.25 0 012.25 2.25c0 1.242.946 2.25 2.25 2.25s2.25-1.008 2.25-2.25a2.25 2.25 0 01-2.25-2.25m0 0C14.168 18.586 15.388 19 16.658 19c2.91 0 5.46-2.378 5.46-5.3s-2.55-5.3-5.46-5.3c-1.27 0-2.49.414-3.658 1.187m0 0V6.253"></path></svg>
                    <span class="font-medium">Buku</span>
                </a>
                <a href="{{ route('kategori.index') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('kategori.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 6H5a2 2 0 00-2 2v12a2 2 0 002 2h2"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 6v12M7 6h6"></path></svg>
                    <span class="font-medium">Kategori</span>
                </a>
                <a href="{{ route('anggota.index') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('anggota.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h-4a2 2 0 01-2-2V4a2 2 0 012-2h4a2 2 0 012 2v16a2 2 0 01-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 6H5a2 2 0 00-2 2v12a2 2 0 002 2h2"></path></svg>
                    <span class="font-medium">Anggota</span>
                </a>
                @else
                {{-- Menu untuk Petugas (hanya lihat) --}}
                <a href="{{ route('buku.index') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('buku.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.414 9.612 5 8.342 5c-2.91 0-5.46 2.378-5.46 5.3s2.55 5.3 5.46 5.3c1.27 0 2.49-.414 3.658-1.187m0 0a2.25 2.25 0 012.25 2.25c0 1.242.946 2.25 2.25 2.25s2.25-1.008 2.25-2.25a2.25 2.25 0 01-2.25-2.25m0 0C14.168 18.586 15.388 19 16.658 19c2.91 0 5.46-2.378 5.46-5.3s-2.55-5.3-5.46-5.3c-1.27 0-2.49.414-3.658 1.187m0 0V6.253"></path></svg>
                    <span class="font-medium">Buku</span>
                </a>
                <a href="{{ route('kategori.index') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('kategori.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 6H5a2 2 0 00-2 2v12a2 2 0 002 2h2"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 6v12M7 6h6"></path></svg>
                    <span class="font-medium">Kategori</span>
                </a>
                <a href="{{ route('anggota.index') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('anggota.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h-4a2 2 0 01-2-2V4a2 2 0 012-2h4a2 2 0 012 2v16a2 2 0 01-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 6H5a2 2 0 00-2 2v12a2 2 0 002 2h2"></path></svg>
                    <span class="font-medium">Anggota</span>
                </a>
                @endif
                
                {{-- Menu untuk Admin dan Petugas (operasi penuh) --}}
                <a href="{{ route('peminjaman.index') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('peminjaman.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="font-medium">Peminjaman</span>
                </a>
                <a href="{{ route('pengembalian.index') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('pengembalian.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-medium">Pengembalian</span>
                </a>
                <a href="{{ route('riwayat.index') }}" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 {{ request()->routeIs('riwayat.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-3.13 0-6.19 1.12-8.48 3.12M12 8V4m0 4h4m-4 0l-4-4m4 4v4m0-4h-4m4 4c3.13 0 6.19-1.12 8.48-3.12M12 16v4m0-4h-4m4 0l4 4"></path></svg>
                    <span class="font-medium">Riwayat</span>
                </a>
            </nav>

            {{-- User Menu & Logout di Bawah --}}
            <div class="mt-auto p-4 border-t border-gray-200">
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex items-center p-2 rounded-lg hover:bg-gray-100">
                        <div class="flex flex-col">
                            <span class="font-semibold text-gray-700">{{ Auth::user()->name }}</span>
                            <span class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</span>
                        </div>
                        <svg class="ml-auto h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                    </button>
                    <div x-show="open"
                         x-transition
                         @click.away="open = false"
                         class="absolute bottom-full mb-2 w-full rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <div class="flex flex-col flex-1 w-full"> {{-- Padding kiri dihapus agar konten lebih dekat dengan sidebar --}}
            <header class="w-full flex items-center justify-between p-4 md:hidden">
                <h1 class="text-lg font-semibold">Dasbor</h1> {{-- Judul halaman mobile --}}
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </header>
            
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>