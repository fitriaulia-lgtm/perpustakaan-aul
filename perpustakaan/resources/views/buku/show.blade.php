<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Buku</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <div class="text-gray-500 text-sm">Judul</div>
                        <div class="font-medium">{{ $buku->judul }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 text-sm">Penulis</div>
                        <div class="font-medium">{{ $buku->penulis }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 text-sm">Kategori</div>
                        <div class="font-medium">{{ $buku->kategori->nama ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 text-sm">Penerbit</div>
                        <div class="font-medium">{{ $buku->penerbit ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 text-sm">Tahun Terbit</div>
                        <div class="font-medium">{{ $buku->tahun_terbit ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 text-sm">ISBN</div>
                        <div class="font-medium">{{ $buku->isbn ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500 text-sm">Stok</div>
                        <div class="font-medium">{{ $buku->stok }}</div>
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('buku.index') }}" class="px-4 py-2 border rounded">Kembali</a>
                    <a href="{{ route('buku.edit', $buku) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit</a>
                    <form action="{{ route('buku.destroy', $buku) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 bg-red-600 text-white rounded">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
