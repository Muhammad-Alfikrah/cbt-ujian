<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('admin.rombel.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Kelola Rombel</a>
                <h1 class="mt-1 text-xl font-semibold text-gray-800">Edit Rombel</h1>
                <p class="text-sm text-gray-500">Ubah mapel atau nama rombel.</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <form action="{{ route('admin.rombel.update', $rombel) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Mapel Pilihan</label>
                        <select name="mapel_id"
                                class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                            <option value="">-- Pilih Mapel --</option>
                            @foreach ($mapels as $mapel)
                                <option value="{{ $mapel->id }}" @selected(old('mapel_id', $rombel->mapel_id) == $mapel->id)>
                                    Kelas {{ $mapel->tingkat }} - {{ $mapel->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                        @error('mapel_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Rombel</label>
                        <input type="text" name="nama_rombel" value="{{ old('nama_rombel', $rombel->nama_rombel) }}"
                               class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500" required>
                        @error('nama_rombel')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                            Simpan
                        </button>
                        <a href="{{ route('admin.rombel.index') }}"
                           class="px-4 py-2 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>