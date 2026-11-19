<x-guest-layout>
    <div class="rounded-xl bg-gradient-to-br from-brand-700 to-brand-900 p-5 text-center">
        <h1 class="text-xl font-semibold text-white">Masuk ke Sistem CBT</h1>
        <p class="mt-1 text-sm text-brand-100">
            Silakan masuk menggunakan akun yang telah didaftarkan
        </p>
    </div>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4 mt-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="mt-1 block w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
            @error('email')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password"
                   required autocomplete="current-password"
                   class="mt-1 block w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
            @error('password')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-gray-300 text-brand-700 shadow-sm focus:ring-brand-500">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        <div class="flex items-center justify-between gap-3 pt-1">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-sm text-gray-500 hover:text-gray-800 underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500">
                    Lupa password?
                </a>
            @else
                <span></span>
            @endif

            <button type="submit"
                    class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                Masuk
            </button>
        </div>
    </form>
</x-guest-layout>