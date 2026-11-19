<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('admin.siswa.index') }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Kelola Siswa</a>
                <h1 class="text-xl font-semibold text-gray-800 mt-1">Import Akun Siswa</h1>
                <p class="text-sm text-gray-500">Buat banyak akun siswa sekaligus dari file Excel.</p>
            </div>

            @if (session('error'))
                <div class="bg-red-100 text-red-700 rounded-xl p-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Petunjuk --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Cara import</h2>
                <ol class="list-decimal list-inside space-y-1 text-sm text-gray-700">
                    <li>Download template Excel di bawah ini.</li>
                    <li><span class="font-semibold text-brand-700">Hapus baris contoh</span> (baris ke-2) sebelum mengisi data siswa.</li>
                    <li>Isi data siswa, satu siswa per baris.</li>
                    <li>Upload file yang sudah diisi.</li>
                </ol>

                <div class="mt-4 p-3 rounded-xl bg-gray-50 border border-gray-100 text-sm text-gray-600 space-y-1">
                    <p><span class="font-semibold">tanggal_lahir:</span> tulis dengan format 2008-04-15. Tanggal ini menjadi password awal siswa (20080415).</p>
                    <p><span class="font-semibold">kelas:</span> pilih X, XI, atau XII. Kolom ini wajib diisi benar karena menentukan mapel tingkat mana yang dicocokkan ke rombel.</p>
                    <p><span class="font-semibold">rombel_1 sampai rombel_4:</span> opsional, format KODE_MAPEL|NAMA_ROMBEL (contoh: C1|Rombel 1). Tulis kode mapel tanpa akhiran tingkat; sistem otomatis memakai mapel yang sesuai kolom kelas (siswa kelas XI akan dicocokkan ke mapel tingkat XI). Tiap rombel harus dari mapel yang berbeda, dan mapel umum tidak boleh diisi di sini.</p>
                    <p><span class="font-semibold">Login siswa:</span> email otomatis NIS@cbt.local.</p>
                    <p>Baris yang benar tetap dibuat jadi akun. Baris yang salah dilewati dan ditampilkan sebagai peringatan. Perbaiki baris itu saja di file baru lalu upload ulang (jangan sertakan baris yang sudah berhasil, nanti ditolak karena NIS sudah terdaftar).</p>
                </div>

                <a href="{{ route('admin.import-siswa.template') }}"
                   class="inline-block mt-4 px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Download Template
                </a>
            </div>

            {{-- Hasil import: sebagian berhasil, sebagian ditolak --}}
            @if (session('import_errors'))
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                    <p class="font-semibold text-amber-800">
                        {{ session('import_berhasil', 0) }} akun berhasil dibuat,
                        {{ count(session('import_errors')) }} baris ditolak.
                    </p>
                    <p class="text-sm text-amber-700 mt-1 mb-2">
                        Perbaiki baris di bawah ini, lalu upload ulang hanya baris yang ditolak.
                    </p>
                    <ul class="list-disc list-inside text-sm text-amber-800 space-y-1 max-h-72 overflow-y-auto">
                        @foreach (session('import_errors') as $galat)
                            <li>{{ $galat }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form upload --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <form method="POST" action="{{ route('admin.import-siswa.proses') }}" enctype="multipart/form-data">
                    @csrf

                    <label for="file" class="block text-sm font-medium text-gray-700 mb-2">File Excel (.xlsx)</label>
                    <input type="file" name="file" id="file" accept=".xlsx,.xls"
                           class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none">

                    @error('file')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <div class="flex items-center gap-2 mt-5">
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                            Import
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