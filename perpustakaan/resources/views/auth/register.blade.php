<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-3xl font-extrabold text-indigo-700 mb-2">Daftar Akun Perpustakaan</h1>
        <p class="text-gray-500">Silakan isi data di bawah untuk membuat akun baru.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" class="block mt-1 w-full"
                          type="text"
                          name="name"
                          :value="old('name')"
                          required autofocus
                          autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                          type="password"
                          name="password"
                          required
                          autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                          type="password"
                          name="password_confirmation"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div>
            <button type="submit"
            class="w-full bg-white hover:bg-indigo-700 border border-black text-indigo-600 rounded font-bold py-2 transition hover:text-black shadow-lg mt-4">
            Daftar
            </button>
        </div>

        <div class="text-center">
            <a href="{{ route('login') }}" class="text-indigo-600 hover:underline text-sm">Sudah punya akun? Masuk</a>
        </div>
    </form>
</x-guest-layout>
