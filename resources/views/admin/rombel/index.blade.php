<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-semibold text-gray-800">Kelola Rombel</h1>
                    <p class="text-sm text-gray-500">Rombel untuk mapel pilihan beserta jumlah siswanya.</p>
                </div>
                <a href="{{ route('admin.rombel.create') }}"
                   class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                    + Tambah Rombel
                </a>
            </div>

            @if (session('success'))
                <div class="bg-green-100 text-green-800 rounded-xl p-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 text-red-700 rounded-xl p-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Salin rombel antar tingkat --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-semibold text-gray-800">Salin Rombel dari Tingkat Lain</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Menyalin nama rombel semua mapel pilihan dari satu tingkat ke tingkat lain.
                    Rombel yang sudah ada dilewati. Penugasan guru tidak ikut disalin.
                </p>

                <form action="{{ route('admin.rombel.salin') }}" method="POST"
                      class="mt-4 flex flex-wrap items-end gap-3"
                      onsubmit="return confirm('Salin rombel sekarang?')">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Salin dari</label>
                        <select name="dari" required
                                class="mt-1 border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            @foreach (['X', 'XI', 'XII'] as $t)
                                <option value="{{ $t }}" @selected(old('dari') === $t)>Kelas {{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ke</label>
                        <select name="ke" required
                                class="mt-1 border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            @foreach (['X', 'XI', 'XII'] as $t)
                                <option value="{{ $t }}" @selected(old('ke', 'XI') === $t)>Kelas {{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                            class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                        Salin Rombel
                    </button>
                </form>

                @error('ke')
                    <p class="text-sm text-red-600 mt-2">Tingkat tujuan harus berbeda dari tingkat sumber.</p>
                @enderror
            </div>

            {{-- Daftar rombel --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="py-3 px-4 font-semibold">Tingkat</th>
                                <th class="py-3 px-4 font-semibold">Mapel Pilihan</th>
                                <th class="py-3 px-4 font-semibold">Nama Rombel</th>
                                <th class="py-3 px-4 font-semibold">Jumlah Siswa</th>
                                <th class="py-3 px-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rombels as $rombel)
                                <tr class="border-t border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 text-gray-700">{{ $rombel->mapel->tingkat }}</td>
                                    <td class="py-3 px-4 text-gray-700">{{ $rombel->mapel->nama_mapel }}</td>
                                    <td class="py-3 px-4 font-medium text-gray-800">{{ $rombel->nama_rombel }}</td>
                                    <td class="py-3 px-4">
                                        <span class="rounded-full px-2 py-0.5 text-xs bg-brand-50 text-brand-700">
                                            {{ $rombel->siswa_count }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.rombel.edit', $rombel) }}"
                                               class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.rombel.destroy', $rombel) }}" method="POST"
                                                  onsubmit="return confirm('Yakin hapus rombel ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-50 text-brand-700 hover:bg-brand-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-gray-500">
                                        Belum ada rombel.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>