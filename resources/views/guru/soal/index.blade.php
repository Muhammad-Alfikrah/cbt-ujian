<x-app-layout>
    @php $terkunci = $ujian->punyaSesi(); @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-3 rounded-xl bg-red-100 text-red-700 text-sm">{{ session('error') }}</div>
            @endif

            @if ($terkunci)
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                    Ujian ini sudah dikerjakan siswa, jadi soal terkunci dan tidak bisa ditambah, diubah, atau dihapus.
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                <div>
                    <a href="{{ route('mapel-saya.ujian', $ujian->mapel_id) }}" class="text-sm text-gray-500 hover:text-gray-800">
                        &larr; Kembali ke Daftar Ujian
                    </a>
                    <h1 class="text-xl font-semibold text-gray-800">Daftar Soal {{ $ujian->judul }}</h1>
                    <p class="text-sm text-gray-500">{{ $soals->count() }} soal</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('bank-soal.index', ['mapel_id' => $ujian->mapel_id, 'ujian_id' => $ujian->id]) }}"
                        class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        Kelola Bank Soal
                    </a>
                    @unless ($terkunci)
                        <a href="{{ route('ujian.bank', $ujian) }}"
                            class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                            Ambil dari Bank Soal
                        </a>
                        <a href="{{ route('ujian.soal.create', $ujian) }}"
                            class="px-3 py-1.5 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 transition">
                            Tambah Soal
                        </a>
                    @endunless
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100 text-sm text-gray-600">
                                <th class="py-3 px-4 w-12 font-semibold">No</th>
                                <th class="py-3 px-4 font-semibold">Pertanyaan</th>
                                <th class="py-3 px-4 font-semibold">Kunci</th>
                                <th class="py-3 px-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($soals as $index => $soal)
                                <tr class="border-b border-gray-100 align-top hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-gray-500">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 text-gray-800">
                                        {{ Str::limit($soal->pertanyaan, 80) }}
                                        @if ($soal->gambar_soal)
                                            <span class="ml-1 px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">ada gambar</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-brand-50 text-brand-700">{{ $soal->kunci_jawaban }}</span>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if ($terkunci)
                                            <span class="text-sm text-gray-400">Terkunci</span>
                                        @else
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('soal.edit', $soal) }}"
                                                    class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Edit</a>
                                                <form action="{{ route('soal.destroy', $soal) }}" method="POST"
                                                    onsubmit="return confirm('Hapus soal ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1.5 bg-brand-50 text-brand-700 text-sm font-medium rounded-lg hover:bg-brand-100 transition">Hapus</button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500">Belum ada soal.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>