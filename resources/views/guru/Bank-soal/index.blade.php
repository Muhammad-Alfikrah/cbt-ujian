<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-3 rounded-xl bg-red-100 text-red-700 text-sm">{{ session('error') }}</div>
            @endif

            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                <div>
                    @if ($ujian)
                        <a href="{{ route('ujian.soal.index', $ujian) }}" class="text-sm text-gray-500 hover:text-gray-800">
                            &larr; Kembali ke Daftar Soal Ujian
                        </a>
                    @elseif ($mapelAsal)
                        <a href="{{ route('mapel-saya.ujian', $mapelAsal) }}" class="text-sm text-gray-500 hover:text-gray-800">
                            &larr; Kembali ke Daftar Ujian
                        </a>
                    @else
                        <a href="{{ route('guru.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-800">
                            &larr; Kembali ke Dashboard
                        </a>
                    @endif

                    <h1 class="text-xl font-semibold text-gray-800">Bank Soal</h1>
                    <p class="text-sm text-gray-500">
                        {{ $mapels->first()->nama_mapel }}{{ $mapels->first()->tingkat ? ' - Kelas ' . $mapels->first()->tingkat : '' }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('bank-soal.import.form', ['mapel_id' => $mapelId, 'ujian_id' => $ujian?->id, 'dari_mapel' => $mapelAsal?->id]) }}"
                        class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        Import dari Excel
                    </a>
                    <a href="{{ route('bank-soal.create', ['mapel_id' => $mapelId, 'ujian_id' => $ujian?->id, 'dari_mapel' => $mapelAsal?->id]) }}"
                        class="px-3 py-1.5 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 transition">
                        Tambah Soal
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100 text-sm text-gray-600">
                                <th class="py-3 px-4 font-semibold">Pertanyaan</th>
                                <th class="py-3 px-4 font-semibold">Kunci</th>
                                <th class="py-3 px-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($soals as $soal)
                                <tr class="border-b border-gray-100 align-top hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-gray-800">
                                        {{ \Illuminate\Support\Str::limit($soal->pertanyaan, 100) }}
                                        @if ($soal->gambar_soal)
                                            <span class="ml-1 px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">ada gambar</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-brand-50 text-brand-700">{{ $soal->kunci_jawaban }}</span>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('bank-soal.edit', ['bankSoal' => $soal, 'ujian_id' => $ujian?->id, 'dari_mapel' => $mapelAsal?->id]) }}"
                                                class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Edit</a>
                                            <form method="POST" action="{{ route('bank-soal.destroy', $soal) }}"
                                                onsubmit="return confirm('Hapus soal ini dari bank soal?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1.5 bg-brand-50 text-brand-700 text-sm font-medium rounded-lg hover:bg-brand-100 transition">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-gray-500">Belum ada soal di bank soal.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $soals->links() }}
            </div>
        </div>
    </div>
</x-app-layout>