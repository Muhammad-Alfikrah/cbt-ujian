<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('bank-soal.index', ['ujian_id' => $ujian?->id, 'dari_mapel' => $mapelTerkunci->id]) }}"
                    class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Bank Soal</a>
                <h1 class="text-xl font-semibold text-gray-800">Import Soal dari Excel</h1>
            </div>

            {{-- Hasil import (per-case) --}}
            @if (session('import_berhasil') !== null || session('import_errors'))
                <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-4">
                    <p class="font-semibold">
                        {{ session('import_berhasil', 0) }} soal berhasil dimasukkan,
                        {{ count(session('import_errors', [])) }} baris ditolak.
                    </p>
                    @if (!empty(session('import_errors')))
                        <ul class="list-disc ml-5 mt-2 text-sm space-y-1">
                            @foreach (session('import_errors') as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <p class="text-sm mt-3">
                            Perbaiki baris yang ditolak, lalu upload ulang file yang hanya berisi baris tersebut.
                            Jangan sertakan baris yang sudah berhasil karena akan masuk dua kali.
                        </p>
                    @endif
                </div>
            @endif

            {{-- Cara import --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-3">Cara import</h3>
                <ol class="list-decimal ml-5 text-sm text-gray-700 space-y-2">
                    <li>Download template di bawah, lalu isi di Excel. Satu file hanya untuk satu mapel.</li>
                    <li>Kolom <b>tipe</b> diisi <code>pilihan_ganda</code> atau <code>pilihan_ganda_kompleks</code>.</li>
                    <li>Kolom <b>opsi_a</b> sampai <b>opsi_e</b> wajib diisi semua.</li>
                    <li>Kolom <b>kunci</b>: untuk pilihan ganda isi 1 huruf (misal <code>B</code>).Untuk kompleks isi minimal 2 huruf dipisah koma (misal <code>A,C,E</code>). Jumlah huruf kunci menentukan petunjuk "Pilih N jawaban" dan batas centang di layar siswa.</li>
                    <li>Hapus 2 baris contoh di template (pertanyaan yang diawali "Contoh:" akan dilewati otomatis, tapi jangan memulai soal asli dengan kata itu).</li>
                    <li>Soal bergambar tidak bisa lewat Excel. Import dulu teksnya, lalu tambahkan gambar lewat tombol Edit.</li>
                    <li>Format file xlsx atau xls, maksimal 2 MB.</li>
                    <li>Baris yang valid tetap masuk, baris yang salah ditampilkan sebagai peringatan.</li>
                </ol>

                <a href="{{ route('bank-soal.import.template') }}"
                    class="inline-block mt-4 px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    Download Template
                </a>
            </div>

            {{-- Form upload --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <form method="POST" action="{{ route('bank-soal.import.proses') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @if ($ujian)
                        <input type="hidden" name="ujian_id" value="{{ $ujian->id }}">
                    @endif
                    @if ($mapelAsal)
                        <input type="hidden" name="dari_mapel" value="{{ $mapelAsal->id }}">
                    @endif

                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-xs text-gray-500">Mapel tujuan</p>
                        <p class="text-base font-semibold text-gray-800">
                            {{ $mapelTerkunci->nama_mapel }}{{ $mapelTerkunci->tingkat ? ' - Kelas ' . $mapelTerkunci->tingkat : '' }}
                        </p>
                        <input type="hidden" name="mapel_id" value="{{ $mapelTerkunci->id }}">
                        @error('mapel_id')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700">File Excel</label>
                        <input id="file" type="file" name="file" accept=".xlsx,.xls" required
                            class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-lg">
                        @error('file')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="px-4 py-2 bg-brand-700 hover:bg-brand-800 text-white text-sm font-medium rounded-lg transition">
                        Import Soal
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>