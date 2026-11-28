<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-green-800">Buat Akun DALANG</h1>
        <p class="mt-2 text-sm text-gray-600">
            Belum punya akun? Isi data berikut untuk mulai berbelanja produk daur ulang.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text"
                          name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Alamat Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email"
                          name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password"
                          name="password" required autocomplete="new-password" />
            <p class="mt-1 text-xs text-gray-500">Gunakan minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                          name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="mt-6 w-full justify-center bg-green-700 hover:bg-green-800 focus:bg-green-800 active:bg-green-900 focus:ring-green-500 py-3">
            Daftar Akun
        </x-primary-button>
    </form>

    <div class="mt-6 border-t border-gray-200 pt-5 text-center">
        <p class="text-sm text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-green-700 hover:text-green-900 hover:underline">
                Masuk di sini
            </a>
        </p>
    </div>
</x-guest-layout>
