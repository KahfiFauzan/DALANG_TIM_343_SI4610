<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-green-800">Masuk ke DALANG</h1>
        <p class="mt-2 text-sm text-gray-600">
            Masuk untuk melihat katalog, membeli barang daur ulang, dan memantau pesanan.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                          :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password"
                          name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4 flex items-center justify-between gap-2">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                       class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500"
                       name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-green-700 hover:text-green-900 hover:underline"
                   href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <x-primary-button class="mt-6 w-full justify-center bg-green-700 hover:bg-green-800 focus:bg-green-800 active:bg-green-900 focus:ring-green-500 py-3">
            Masuk
        </x-primary-button>
    </form>

    <div class="mt-6 border-t border-gray-200 pt-5 text-center">
        <p class="text-sm text-gray-600 mb-3">Belum punya akun DALANG?</p>
        <a href="{{ route('register') }}"
           class="inline-flex w-full items-center justify-center rounded-lg border-2 border-green-700 px-4 py-3 text-sm font-bold text-green-800 transition hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
            Daftar Sekarang
        </a>
    </div>
</x-guest-layout>
