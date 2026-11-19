<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('admin.guru.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Kelola Akun Guru</a>
                <h1 class="mt-1 text-xl font-semibold text-gray-800">Tambah Akun Guru</h1>
                <p class="text-sm text-gray-500">Buat akun guru baru secara manual.</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <form action="{{ route('admin.guru.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('email')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" name="password"
                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('password')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                            Simpan
                        </button>
                        <a href="{{ route('admin.guru.index') }}"
                           class="px-4 py-2 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>