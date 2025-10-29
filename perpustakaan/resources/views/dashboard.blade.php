<x-app-layout>
    {{-- Kontainer utama untuk semua konten dashboard --}}
    <div class="px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    
        {{-- Hero Section --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-500 to-green-500 text-white p-6 md:p-8 shadow-xl">
            <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/10 rounded-full"></div>
            <div class="absolute top-10 left-10 w-24 h-24 bg-white/10 rounded-full"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-center md:text-left">
                    <h2 class="font-bold text-2xl md:text-3xl leading-tight">
                        Selamat Datang, {{ Auth::user()->name }}! 👋
                    </h2>
                    <p class="mt-2 text-white/90 max-w-xl">
                        Temukan buku dan lihat riwayat peminjaman
                    </p>
                </div>
                <div class="mt-6 md:mt-0 w-full md:w-auto md:min-w-[300px]">
                   <form action="{{ route('buku.index') }}" method="GET">
                        <div class="relative">
                            <input type="search" name="search" placeholder="Cari judul buku..." class="w-full py-3 pl-12 pr-4 rounded-full bg-white/30 placeholder-white/80 text-white focus:outline-none focus:ring-2 focus:ring-emerald-200 border-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 absolute left-4 top-1/2 -translate-y-1/2 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                   </form>
                 </div>
            </div>
        </div>
        
        {{-- Kartu Statistik dengan Ikon Animasi --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
            <a href="{{ route('peminjaman.index', ['status' => 'aktif']) }}" class="p-5 rounded-xl bg-white shadow-md border border-gray-100 flex items-center justify-between hover:shadow-lg transition-shadow cursor-pointer">
                <div>
                    <div class="text-sm font-medium text-gray-500">Total Buku Dipinjam</div>
                    <div class="mt-1 text-4xl font-bold text-indigo-600">{{ $stats['total_dipinjam'] }}</div>
                </div>
                <script src="https://cdn.lordicon.com/lordicon.js"></script>
                <lord-icon
                    src="https://cdn.lordicon.com/flvisirw.json"
                    trigger="hover"
                    colors="primary:#4f46e5,secondary:#eef2ff"
                    style="width:50px;height:50px">
                </lord-icon>
            </a>
            <a href="{{ route('peminjaman.index', ['status' => 'hari_ini']) }}" class="p-5 rounded-xl bg-white shadow-md border border-gray-100 flex items-center justify-between hover:shadow-lg transition-shadow cursor-pointer">
                <div>
                    <div class="text-sm font-medium text-gray-500">Peminjaman Hari Ini</div>
                    <div class="mt-1 text-4xl font-bold text-blue-600">{{ $stats['peminjaman_hari_ini'] }}</div>
                </div>
                <lord-icon
                    src="https://cdn.lordicon.com/flvisirw.json"
                    trigger="hover"
                    colors="primary:#2563eb,secondary:#dbeafe"
                    style="width:50px;height:50px">
                </lord-icon>
            </a>
            <a href="{{ route('peminjaman.index', ['status' => 'bulan_ini']) }}" class="p-5 rounded-xl bg-white shadow-md border border-gray-100 flex items-center justify-between hover:shadow-lg transition-shadow cursor-pointer">
                <div>
                    <div class="text-sm font-medium text-gray-500">Peminjaman Bulan Ini</div>
                    <div class="mt-1 text-4xl font-bold text-green-600">{{ $stats['peminjaman_bulan_ini'] }}</div>
                </div>
                <lord-icon
                    src="https://cdn.lordicon.com/rrbmabsx.json"
                    trigger="morph"
                    stroke="light"
                    state="morph-open"
                    colors="primary:#16a34a,secondary:#dcfce7"
                    style="width:50px;height:50px">
                </lord-icon>
            </a>
            <a href="{{ route('peminjaman.index', ['status' => 'segera']) }}" class="p-5 rounded-xl bg-white shadow-md border border-gray-100 flex items-center justify-between hover:shadow-lg transition-shadow cursor-pointer">
                <div>
                    <div class="text-sm font-medium text-gray-500">Jatuh Tempo < 3 Hari</div>
                    <div class="mt-1 text-4xl font-bold text-amber-600">{{ $stats['jatuh_tempo_segera'] }}</div>
                </div>
                <lord-icon
                    src="https://cdn.lordicon.com/kiynvdns.json"
                    trigger="hover"
                    colors="primary:#f59e0b,secondary:#fffbeb"
                    style="width:50px;height:50px">
                </lord-icon>
            </a>
            <a href="{{ route('peminjaman.index', ['status' => 'terlambat']) }}" class="p-5 rounded-xl bg-white shadow-md border border-gray-100 flex items-center justify-between hover:shadow-lg transition-shadow cursor-pointer">
                <div>
                    <div class="text-sm font-medium text-gray-500">Terlambat</div>
                    <div class="mt-1 text-4xl font-bold text-red-600">{{ $stats['terlambat'] }}</div>
                </div>
                <lord-icon
                    src="https://cdn.lordicon.com/rhvddzym.json"
                    trigger="hover"
                    colors="primary:#ef4444,secondary:#fee2e2"
                    style="width:50px;height:50px">
                </lord-icon>
            </a>
        </div>

        {{-- Buku yang Sedang Dipinjam --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-indigo-100 rounded-lg">
                        <img src="{{ asset('images/open-book.png') }}" alt="Book Icon" class="w-6 h-6 object-contain">
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Buku yang Sedang Dipinjam</h3>
                </div>
                <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-sm font-medium rounded-full">
                    {{ $bukuDipinjam->count() }} Buku
                </span>
            </div>
            
            @if($bukuDipinjam->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach ($bukuDipinjam as $p)
                        <div class="group relative bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-md hover:shadow-xl border border-gray-200 overflow-hidden transition-all duration-300 hover:-translate-y-1">
                            <div class="absolute top-4 right-4 z-10">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $p->status == 'terlambat' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                    {{ $p->status == 'terlambat' ? 'Terlambat' : 'Aktif' }}
                                </span>
                            </div>
                            
                            <div class="h-32 bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                                <script src="https://cdn.lordicon.com/lordicon.js"></script>
                                <lord-icon
                                    src="https://cdn.lordicon.com/rrbmabsx.json"
                                    trigger="morph"
                                    stroke="light"
                                    state="morph-open"
                                    colors="primary:#ffffff,secondary:#eef2ff"
                                    style="width:80px;height:80px">
                                </lord-icon>
                            </div>
                            
                            <div class="p-5">
                                <h4 class="font-bold text-lg text-gray-900 mb-1 line-clamp-2 group-hover:text-indigo-600 transition-colors">
                                    {{ $p->buku->judul }}
                                </h4>
                                <p class="text-sm text-gray-600 mb-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    Oleh: {{ $p->buku->penulis }}
                                </p>
                                
                                {{-- INI BARIS YANG DITAMBAHKAN --}}
                                <p class="text-sm text-gray-600 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    Dipinjam oleh: <strong>{{ $p->anggota->nama }}</strong>
                                </p>
                                
                                <div class="mt-3 pt-3 border-t border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-medium {{ $p->status == 'terlambat' ? 'text-red-600' : 'text-amber-600' }}">
                                            Jatuh Tempo:
                                        </span>
                                        <span class="text-xs font-semibold {{ $p->status == 'terlambat' ? 'text-red-600' : 'text-amber-600' }}">
                                            {{ \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->isoFormat('DD MMM YYYY', 'id') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                        <script src="https://cdn.lordicon.com/lordicon.js"></script>
                        <lord-icon
                            src="https://cdn.lordicon.com/ulhdtagq.json"
                            trigger="loop"
                            delay="2000"
                            colors="primary:#a5b4fc,secondary:#6b7280"
                            style="width:80px;height:80px">
                        </lord-icon>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Buku yang Dipinjam</h4>
                    <p class="text-gray-500 mb-6">Ayo mulai jelajahi koleksi buku perpustakaan!</p>
                    <a href="{{ route('buku.index') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Cari Buku
                    </a>
                </div>
            @endif
        </div>

        {{-- Buku Terpopuler --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-amber-100 rounded-lg">
                        <script src="https://cdn.lordicon.com/lordicon.js"></script>
                        <lord-icon
                            src="https://cdn.lordicon.com/xyboiuok.json"
                            trigger="loop"
                            delay="1500"
                            colors="primary:#f59e0b"
                            style="width:32px;height:32px">
                        </lord-icon>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Buku Terpopuler</h3>
                </div>
                <a href="{{ route('buku.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-lg transition-colors">
                    Lihat Semua
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                @forelse ($bukuPopuler as $buku)
                    <div class="group">
                        <a href="{{ route('buku.show', $buku->id) }}" class="block">
                            <div class="relative">
                                <div class="aspect-[3/4] w-full bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl overflow-hidden shadow-md transition-all duration-300 group-hover:shadow-xl group-hover:-translate-y-2">
                                    @if($buku->cover_url)
                                        <img src="{{ $buku->cover_url }}" alt="Cover {{ $buku->judul }}" class="w-full h-full object-cover object-center">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center">
                                            <script src="https://cdn.lordicon.com/lordicon.js"></script>
                                            <lord-icon
                                                src="https://cdn.lordicon.com/zbtbhzsg.json"
                                                trigger="hover"
                                                colors="primary:#121331,secondary:#ffffff,tertiary:#f24c00,quaternary:#66a1ee,quinary:#ffffff"
                                                style="width:60px;height:60px">
                                            </lord-icon>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-xl flex items-center justify-center">
                                    <div class="bg-white/90 backdrop-blur-sm rounded-full p-2">
                                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3 space-y-1">
                                <h5 class="text-sm font-bold text-gray-800 line-clamp-2 group-hover:text-indigo-600 transition-colors leading-tight">
                                    {{ $buku->judul }}
                                </h5>
                                <p class="text-xs text-gray-500 truncate">{{ $buku->penulis }}</p>
                                @if(isset($buku->kategori))
                                    <span class="inline-block px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">
                                        {{ $buku->kategori->nama ?? 'Umum' }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16">
                        <div class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                            <script src="https://cdn.lordicon.com/lordicon.js"></script>
                            <lord-icon
                                src="https://cdn.lordicon.com/xyboiuok.json"
                                trigger="loop"
                                delay="2000"
                                colors="primary:#a5b4fc,secondary:#6b7280"
                                style="width:50px;height:50px">
                            </lord-icon>
                        </div>
                        <p class="text-gray-500">Belum ada data buku populer.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>