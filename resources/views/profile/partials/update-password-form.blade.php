<section>
    <header>
        <h2 class="text-lg font-semibold text-gray-800">Ganti Password</h2>
        <p class="mt-1 text-sm text-gray-500">
            Gunakan password yang panjang dan sulit ditebak supaya akun tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-medium text-gray-700">Password Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password"
                   autocomplete="current-password"
                   class="mt-1 block w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
            @if ($errors->updatePassword->get('current_password'))
                <p class="text-sm text-red-600 mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-medium text-gray-700">Password Baru</label>
            <input id="update_password_password" name="password" type="password"
                   autocomplete="new-password"
                   class="mt-1 block w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
            @if ($errors->updatePassword->get('password'))
                <p class="text-sm text-red-600 mt-1">{{ $errors->updatePassword->first('password') }}</p>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                   autocomplete="new-password"
                   class="mt-1 block w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
            @if ($errors->updatePassword->get('password_confirmation'))
                <p class="text-sm text-red-600 mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</p>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                Simpan
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-700"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>