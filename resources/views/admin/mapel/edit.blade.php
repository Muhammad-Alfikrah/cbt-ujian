<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('admin.mapel.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Kelola Mapel</a>
                <h1 class="mt-1 text-xl font-semibold text-gray-800">Edit Mata Pelajaran</h1>
                <p class="text-sm text-gray-500">Ubah data mapel. Tingkat tidak bisa diubah.</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <form action="{{ route('admin.mapel.update', $mapel) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tingkat</label>
                        <div class="mt-1 p-3 rounded-xl bg-gray-50 border border-gray-100 text-sm text-gray-600">
                            {{ $mapel->tingkat ? 'Kelas ' . $mapel->tingkat : 'Belum diatur' }}
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Tingkat tidak bisa diubah. Kalau salah, hapus lalu buat ulang mapelnya.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Mapel (sudah termasuk akhiran tingkat)</label>
                        <input type="text" name="kode_mapel"
                               value="{{ old('kode_mapel', $mapel->kode_mapel) }}"
                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                        @error('kode_mapel')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Mapel</label>
                        <input type="text" name="nama_mapel"
                               value="{{ old('nama_mapel', $mapel->nama_mapel) }}"
                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                        @error('nama_mapel')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Mapel</label>
                        <select name="jenis"
                                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                            <option value="umum" @selected(old('jenis', $mapel->jenis) === 'umum')>Umum (semua siswa)</option>
                            <option value="pilihan" @selected(old('jenis', $mapel->jenis) === 'pilihan')>Pilihan (hanya siswa yang memilih)</option>
                        </select>
                        @error('jenis')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi (opsional)</label>
                        <textarea name="deskripsi" rows="3"
                                  class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                            Perbarui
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