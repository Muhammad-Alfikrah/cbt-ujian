<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('admin.mapel.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Kelola Mapel</a>
                <h1 class="mt-1 text-xl font-semibold text-gray-800">Tambah Mata Pelajaran</h1>
                <p class="text-sm text-gray-500">Isi data mapel baru, bisa untuk satu tingkat atau semua tingkat sekaligus.</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <form action="{{ route('admin.mapel.store') }}" method="POST" class="space-y-4"
                      x-data="{ semua: {{ old('semua_tingkat') ? 'true' : 'false' }} }">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Dasar Mapel</label>
                        <input type="text" name="kode_mapel" value="{{ old('kode_mapel') }}" maxlength="15"
                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                        <p class="text-xs text-gray-500 mt-1">
                            Akhiran tingkat ditambahkan otomatis. Contoh: isi <strong>BIN</strong>, hasilnya BIN-X, BIN-XI, atau BIN-XII.
                        </p>
                        @error('kode_mapel')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Mapel</label>
                        <input type="text" name="nama_mapel" value="{{ old('nama_mapel') }}"
                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                        @error('nama_mapel')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Mapel</label>
                        <select name="jenis"
                                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                            <option value="umum" @selected(old('jenis', 'umum') === 'umum')>Umum (semua siswa)</option>
                            <option value="pilihan" @selected(old('jenis') === 'pilihan')>Pilihan (hanya siswa yang memilih)</option>
                        </select>
                        @error('jenis')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tingkat</label>
                        <select name="tingkat" x-bind:disabled="semua"
                                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 disabled:bg-gray-100 disabled:text-gray-400">
                            <option value="">-- Pilih tingkat --</option>
                            @foreach (['X', 'XI', 'XII'] as $t)
                                <option value="{{ $t }}" @selected(old('tingkat') === $t)>Kelas {{ $t }}</option>
                            @endforeach
                        </select>
                        @error('tingkat')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                        <label class="inline-flex items-center mt-3">
                            <input type="checkbox" name="semua_tingkat" value="1" x-model="semua"
                                   class="rounded border-gray-300 text-brand-700 focus:ring-brand-500">
                            <span class="ml-2 text-sm text-gray-700">Buat untuk semua tingkat (X, XI, XII sekaligus)</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi (opsional)</label>
                        <textarea name="deskripsi" rows="3"
                                  class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                            Simpan
                        </button>
                        <a href="{{ route('admin.mapel.index') }}"
                           class="px-4 py-2 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>