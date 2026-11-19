<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('admin.pelanggaran.index') }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Pantau Pelanggaran</a>
                <h1 class="text-xl font-semibold text-gray-800 mt-1">Keputusan Pelanggaran</h1>
                <p class="text-sm text-gray-500">Tentukan tindakan untuk siswa yang di-kick.</p>
            </div>

            {{-- Ringkasan --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Siswa</dt>
                        <dd class="font-semibold text-gray-800">{{ $siswaModel->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Ujian</dt>
                        <dd class="font-semibold text-gray-800">{{ $ujianModel->judul }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Status sesi</dt>
                        <dd class="font-semibold text-gray-800">{{ $sesi ? $sesi->status : 'Tidak ada sesi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Sisa waktu ujian</dt>
                        <dd class="font-semibold text-gray-800">
                            @if ($sisaDetik > 0)
                                {{ floor($sisaDetik / 60) }} menit {{ $sisaDetik % 60 }} detik
                            @else
                                Habis
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Daftar log --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Log pelanggaran</h2>
                <ul class="divide-y divide-gray-100 text-sm">
                    @forelse ($logs as $log)
                        <li class="py-2 flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-block rounded-full px-2 py-0.5 text-xs font-medium bg-brand-50 text-brand-700">
                                {{ $log->jenis_pelanggaran }}
                            </span>
                            <span class="text-gray-500">
                                {{ \Carbon\Carbon::parse($log->waktu_kejadian)->format('d M Y H:i:s') }}
                            </span>
                        </li>
                    @empty
                        <li class="py-2 text-gray-400">Tidak ada log pelanggaran.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Form keputusan --}}
            <form method="POST"
                  action="{{ route('admin.pelanggaran.keputusan.simpan', [$siswaModel->id, $ujianModel->id]) }}"
                  x-data="{ pilihan: '{{ old('keputusan') }}' }"
                  onsubmit="return confirm('Yakin menjalankan keputusan ini? Tindakan ini tidak bisa dibatalkan.');"
                  class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4">
                @csrf

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 rounded-xl p-3 text-sm">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-3">
                    <label class="flex items-start gap-3 p-3 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50">
                        <input type="radio" name="keputusan" value="izinkan_lanjut" x-model="pilihan"
                               class="mt-1 text-brand-700 focus:ring-brand-500">
                        <span>
                            <span class="font-semibold text-gray-800">Izinkan lanjut</span>
                            <span class="block text-sm text-gray-500">
                                Sesi dibuka lagi, jawaban tetap, semua log pelanggaran siswa di ujian ini dihapus
                                (salinannya disimpan di riwayat).
                            </span>
                        </span>
                    </label>

                    <label class="flex items-start gap-3 p-3 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50">
                        <input type="radio" name="keputusan" value="mulai_ulang" x-model="pilihan"
                               class="mt-1 text-brand-700 focus:ring-brand-500">
                        <span>
                            <span class="font-semibold text-gray-800">Mulai ulang</span>
                            <span class="block text-sm text-gray-500">
                                Sesi dan semua jawaban siswa di ujian ini dihapus. Log pelanggaran tetap tersimpan.
                            </span>
                        </span>
                    </label>
                </div>

                {{-- Peringatan Izinkan lanjut --}}
                @if ($sisaDetik <= 0)
                    <div x-show="pilihan === 'izinkan_lanjut'" x-cloak
                         class="bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl p-3">
                        Waktu ujian siswa sudah habis. Waktu tetap berjalan tanpa kompensasi, jadi siswa akan
                        langsung diselesaikan lagi begitu membuka ujian.
                    </div>
                @else
                    <div x-show="pilihan === 'izinkan_lanjut'" x-cloak
                         class="bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl p-3">
                        Waktu ujian siswa tetap berjalan seperti biasa (tidak ada tambahan waktu).
                    </div>
                @endif

                {{-- Peringatan Mulai ulang --}}
                @if ($jadwalLewat || !$ujianAktif)
                    <div x-show="pilihan === 'mulai_ulang'" x-cloak
                         class="bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl p-3">
                        Ujian ini sudah lewat jadwal atau tidak berstatus aktif. Siswa tidak akan bisa memulai
                        ulang sampai ujian aktif dan jadwalnya masih berlaku.
                    </div>
                @endif

                <div>
                    <label for="alasan_admin" class="block text-sm font-medium text-gray-700 mb-1">
                        Alasan keputusan (wajib)
                    </label>
                    <textarea id="alasan_admin" name="alasan_admin" rows="4" required
                              class="w-full rounded-lg shadow-sm border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500">{{ old('alasan_admin') }}</textarea>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                        Jalankan Keputusan
                    </button>
                    <a href="{{ route('admin.pelanggaran.index') }}"
                       class="px-4 py-2 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                        Batal (tetap di-kick)
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>