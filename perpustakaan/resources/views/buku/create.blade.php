<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Buku</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('buku.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="judul" value="Judul" />
                        <x-text-input id="judul" name="judul" type="text" maxlength="25" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" class="mt-1 block w-full" :value="old('judul')" required />
                        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="penulis" value="Penulis" />
                        <x-text-input id="penulis" name="penulis" type="text" maxlength="50" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" class="mt-1 block w-full" :value="old('penulis')" required />
                        <x-input-error :messages="$errors->get('penulis')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="kategori_id" value="Kategori" />
                        <select id="kategori_id" name="kategori_id" class="mt-1 block w-full border rounded p-2" required>
                            <option value="">-- Pilih --</option>
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}" @selected(old('kategori_id')==$k->id)>{{ $k->nama }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('kategori_id')" class="mt-2" />
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <x-input-label for="penerbit" value="Penerbit" />
                            <x-text-input id="penerbit" name="penerbit" type="text" maxlength="50" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" class="mt-1 block w-full" :value="old('penerbit')" />
                            <x-input-error :messages="$errors->get('penerbit')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="kota_penerbit" value="Kota Penerbit" />
                            <x-text-input id="kota_penerbit" name="kota_penerbit" type="text" maxlength="50" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" class="mt-1 block w-full" :value="old('kota_penerbit')" />
                            <x-input-error :messages="$errors->get('kota_penerbit')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="tahun_terbit" value="Tahun Terbit" />
                            <x-text-input id="tahun_terbit" name="tahun_terbit" type="text" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="mt-1 block w-full" :value="old('tahun_terbit')" />
                            <x-input-error :messages="$errors->get('tahun_terbit')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="isbn" value="ISBN" />
                            <x-text-input id="isbn" name="isbn" type="text" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="mt-1 block w-full" :value="old('isbn')" />
                            <x-input-error :messages="$errors->get('isbn')" class="mt-2" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="stok" value="Stok" />
                        <x-text-input id="stok" name="stok" type="number" class="mt-1 block w-full" :value="old('stok', 0)" required />
                        <x-input-error :messages="$errors->get('stok')" class="mt-2" />
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('buku.index') }}" class="px-4 py-2 border rounded">Batal</a>
                        <x-primary-button>Simpan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
