<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        <h1 class="text-xl font-semibold text-gray-900 mb-2">Lupa Password DALANG?</h1>
        Masukkan email yang terdaftar. Kami akan mengirim tautan untuk membuat password baru.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                          :value="old('email')" required autofocus autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('login') }}" class="text-sm text-green-700 hover:underline">Kembali ke Login</a>
            <x-primary-button>Kirim Link Reset Password</x-primary-button>
        </div>
    </form>
</x-guest-layout>
