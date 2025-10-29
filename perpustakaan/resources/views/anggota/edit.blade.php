<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Anggota</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form action="{{ route('anggota.update', $anggota) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="nisn" value="NISN" />
                            <x-text-input id="nisn" name="nisn" type="text" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="mt-1 block w-full" :value="old('nisn', $anggota->nisn)" required />
                            <x-input-error :messages="$errors->get('nisn')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="nama" value="Nama" />
                            <x-text-input id="nama" name="nama" type="text" maxlength="50" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" class="mt-1 block w-full" :value="old('nama', $anggota->nama)" required />
                            <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="kelas" value="Kelas" />
                            <x-text-input id="kelas" name="kelas" type="text" maxlength="13" class="mt-1 block w-full" :value="old('kelas', $anggota->kelas)" />
                            <x-input-error :messages="$errors->get('kelas')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="telepon" value="Telepon" />
                            <x-text-input id="telepon" name="telepon" type="text" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="mt-1 block w-full" :value="old('telepon', $anggota->telepon)" />
                            <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
                        </div>
                    </div>
                    <div>
                        <x-input-label for="alamat" value="Alamat" />
                        <x-text-input id="alamat" name="alamat" type="text" maxlength="25" class="mt-1 block w-full" :value="old('alamat', $anggota->alamat)" />
                        <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('anggota.index') }}" class="px-4 py-2 border rounded">Batal</a>
                        <x-primary-button>Update</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
