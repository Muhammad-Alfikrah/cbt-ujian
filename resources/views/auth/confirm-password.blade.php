<x-guest-layout>
    <div class="mb-4 text-sm text-gray-500">
        Ini adalah area yang diamankan. Silakan konfirmasi password kamu sebelum melanjutkan.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password"
                   required autocomplete="current-password"
                   class="mt-1 block w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
            @error('password')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end pt-1">
            <button type="submit"
                    class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                Konfirmasi
            </button>
        </div>
    </form>
</x-guest-layout>