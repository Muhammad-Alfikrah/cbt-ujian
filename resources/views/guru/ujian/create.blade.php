<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ request('mapel_id') ? route('mapel-saya.ujian', request('mapel_id')) : route('guru.dashboard') }}"
                    class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali</a>
                <h1 class="text-xl font-semibold text-gray-800 mt-1">Buat Ujian Baru</h1>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <form method="POST" action="{{ route('ujian.store') }}">
                    @csrf

                    <div class="mb-4 p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-xs text-gray-500">Mata Pelajaran</p>
                        <p class="mt-0.5 text-sm font-semibold text-gray-800">
                            {{ $mapelTerkunci->kode_mapel }} - {{ $mapelTerkunci->nama_mapel }} (Kelas {{ $mapelTerkunci->tingkat ?? '-' }})
                        </p>
                        <input type="hidden" name="mapel_id" value="{{ $mapelTerkunci->id }}">
                        <x-input-error :messages="$errors->get('mapel_id')" class="mt-2" />
                    </div>

                    @if ($mapelTerkunci->jenis === 'pilihan')
                        <div class="mb-4">
                            <x-input-label for="rombel_id" :value="__('Rombel')" />
                            <select id="rombel_id" name="rombel_id" required
                                class="block mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">
                                <option value="">-- Pilih Rombel --</option>
                                @foreach ($rombels as $rombel)
                                    <option value="{{ $rombel->id }}" {{ old('rombel_id') == $rombel->id ? 'selected' : '' }}>
                                        {{ $rombel->nama_rombel }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('rombel_id')" class="mt-2" />
                        </div>
                    @endif

                    <div class="mb-4">
                        <x-input-label for="judul" :value="__('Judul Ujian')" />
                        <x-text-input id="judul" name="judul" type="text"
                            class="block mt-1 w-full rounded-lg focus:border-brand-500 focus:ring-brand-500"
                            :value="old('judul')" required />
                        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="kelas_tampil" :value="__('Kelas')" />
                        <input id="kelas_tampil" type="text" value="{{ $mapelTerkunci->tingkat ?? '-' }}" readonly
                            class="block mt-1 w-full bg-gray-100 border-gray-300 rounded-lg shadow-sm text-gray-700 cursor-not-allowed" />
                        <p class="mt-1 text-xs text-gray-500">Kelas otomatis mengikuti tingkat mapel.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="jadwal_mulai" :value="__('Jadwal Mulai')" />
                            <x-text-input id="jadwal_mulai" name="jadwal_mulai" type="datetime-local"
                                class="block mt-1 w-full rounded-lg focus:border-brand-500 focus:ring-brand-500"
                                :value="old('jadwal_mulai')" required />
                            <x-input-error :messages="$errors->get('jadwal_mulai')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="jadwal_selesai" :value="__('Jadwal Selesai')" />
                            <x-text-input id="jadwal_selesai" name="jadwal_selesai" type="datetime-local"
                                class="block mt-1 w-full rounded-lg focus:border-brand-500 focus:ring-brand-500"
                                :value="old('jadwal_selesai')" required />
                            <x-input-error :messages="$errors->get('jadwal_selesai')" class="mt-2" />
                        </div>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="durasi_menit" :value="__('Durasi (menit)')" />
                        <x-text-input id="durasi_menit" name="durasi_menit" type="number"
                            class="block mt-1 w-full rounded-lg focus:border-brand-500 focus:ring-brand-500"
                            :value="old('durasi_menit', 60)" required />
                        <x-input-error :messages="$errors->get('durasi_menit')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <input type="hidden" name="tampilkan_nilai" value="0">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="tampilkan_nilai" value="1"
                                class="rounded border-gray-300 text-brand-700 focus:ring-brand-500"
                                @checked(old('tampilkan_nilai', 1))>
                            <span class="text-sm text-gray-700">Tampilkan nilai ke siswa setelah ujian selesai</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                            Simpan Ujian
                        </button>
                        <a href="{{ request('mapel_id') ? route('mapel-saya.ujian', request('mapel_id')) : route('guru.dashboard') }}"
                            class="px-4 py-2 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>