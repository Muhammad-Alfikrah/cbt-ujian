<x-guest-layout>
    <div class="rounded-xl bg-gradient-to-br from-brand-700 to-brand-900 p-5 text-center">
        <h1 class="text-xl font-semibold text-white">Lupa Password?</h1>
        <p class="mt-1 text-sm text-brand-100">
            Reset password dilakukan oleh admin sekolah.
        </p>
    </div>

    <div class="mt-5 text-center">
        <p class="text-sm text-gray-500">
            Silakan hubungi admin atau pengawas ujian dengan menyebutkan NIS atau nama kamu.
        </p>

        <a href="{{ route('login') }}"
           class="inline-block mt-5 px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
            Kembali ke Halaman Masuk
        </a>
    </div>
</x-guest-layout>