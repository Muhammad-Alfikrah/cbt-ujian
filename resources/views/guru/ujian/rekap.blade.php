<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('mapel-saya.ujian', $ujian->mapel_id) }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke daftar ujian</a>
                <h1 class="text-xl font-semibold text-gray-800 mt-1">Rekap Nilai</h1>
                <p class="text-sm text-gray-500">{{ $ujian->judul }}</p>
            </div>

            @if (session('success'))
                <div class="rounded-xl p-3 text-sm bg-green-100 text-green-800">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="py-3 px-4 font-semibold">Nama Siswa</th>
                                <th class="py-3 px-4 font-semibold">Skor</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                                <th class="py-3 px-4 font-semibold">Pelanggaran</th>
                                <th class="py-3 px-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekap as $r)
                                <tr class="border-t border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 font-medium text-gray-800">{{ $r->siswa->name ?? '(siswa tidak ditemukan)' }}</td>
                                    <td class="py-3 px-4 text-gray-700">{{ $r->skor }} / {{ $r->total_soal }}</td>
                                    <td class="py-3 px-4">
                                        @if ($r->kena_pelanggaran)
                                            <span class="rounded-full px-2 py-0.5 text-xs font-medium bg-brand-50 text-brand-700">Dikick (pelanggaran)</span>
                                        @elseif ($r->status_sesi === 'selesai')
                                            <span class="rounded-full px-2 py-0.5 text-xs font-medium bg-green-100 text-green-700">Selesai</span>
                                        @else
                                            <span class="rounded-full px-2 py-0.5 text-xs font-medium bg-amber-100 text-amber-700">Sedang mengerjakan</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        @if ($r->jumlah_pelanggaran > 0)
                                            <span class="rounded-full px-2 py-0.5 text-xs font-medium bg-brand-50 text-brand-700">{{ $r->jumlah_pelanggaran }} kali</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('ujian.rekap.detail', ['ujian' => $ujian, 'siswa' => $r->siswa->id]) }}"
                                            class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                                            Lihat detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-gray-500">Belum ada siswa yang mengerjakan ujian ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>