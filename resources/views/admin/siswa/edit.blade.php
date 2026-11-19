<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('admin.siswa.index') }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Kelola Siswa</a>
                <h1 class="text-xl font-semibold text-gray-800 mt-1">Edit Akun Siswa</h1>
                <p class="text-sm text-gray-500">{{ $user->name }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <form action="{{ route('admin.siswa.update', $user) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">Nama</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                        @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                        @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">Kelas</label>
                        <select name="kelas"
                                class="w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach (['X', 'XI', 'XII'] as $kelas)
                                <option value="{{ $kelas }}"
                                    {{ old('kelas', $user->kelas) === $kelas ? 'selected' : '' }}>
                                    {{ $kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">Status Akun</label>
                        <select name="status"
                                class="w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                            @foreach (['aktif' => 'Aktif', 'lulus' => 'Lulus', 'nonaktif' => 'Nonaktif'] as $nilai => $label)
                                <option value="{{ $nilai }}"
                                    {{ old('status', $user->status) === $nilai ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">Password Baru (opsional)</label>
                        <input type="password" name="password"
                               class="w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500"
                               placeholder="Kosongkan kalau tidak mau ganti password">
                        @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation"
                               class="w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                    </div>

                    @for ($i = 1; $i <= 4; $i++)
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">
                                Rombel Pilihan {{ $i }} (opsional)
                            </label>
                            <select name="rombel_id_{{ $i }}"
                                    class="w-full rounded-lg shadow-sm border-gray-300 focus:border-brand-500 focus:ring-brand-500">
                                <option value="">-- Tidak ada --</option>
                                @foreach ($rombels as $rombel)
                                    <option value="{{ $rombel->id }}"
                                        {{ (string) old('rombel_id_' . $i, $rombelUser[$i - 1] ?? null) === (string) $rombel->id ? 'selected' : '' }}>
                                        {{ $rombel->mapel->nama_mapel }} ({{ $rombel->mapel->tingkat }}) - {{ $rombel->nama_rombel }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rombel_id_' . $i) <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    @endfor

                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-100 text-sm text-gray-600">
                        Tiap rombel harus dari mapel yang berbeda dan sesuai kelas siswa.
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                            Update
                        </button>
                        <a href="{{ route('admin.siswa.index') }}"
                           class="px-4 py-2 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>