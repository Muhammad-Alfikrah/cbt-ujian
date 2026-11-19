<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('ujian.rekap', $ujian) }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke rekap nilai</a>
                <h1 class="text-xl font-semibold text-gray-800 mt-1">Detail Jawaban</h1>
                <p class="text-sm text-gray-500">{{ $siswaModel->name }} &middot; {{ $ujian->judul }}</p>
            </div>

            <div class="space-y-3">
                @foreach ($jawabanPerSoal as $i => $item)
                    <div class="rounded-2xl border shadow-sm p-5 {{ $item->is_benar ? 'bg-green-50 border-green-200' : ($item->skor > 0 ? 'bg-amber-50 border-amber-200' : 'bg-red-50 border-red-200') }}">
                        <p class="font-medium text-gray-800">Soal {{ $i + 1 }}: {{ $item->soal->pertanyaan }}</p>

                        <div class="mt-2 text-sm space-y-1 text-gray-700">
                            <p>Jawaban siswa:
                                <span class="font-semibold">{{ $item->jawaban_siswa ?? '(tidak dijawab)' }}</span>
                            </p>
                            <p>Kunci jawaban: <span class="font-semibold">{{ $item->soal->kunci_jawaban }}</span></p>
                            <p>
                                @if ($item->is_benar)
                                    <span class="inline-flex items-center gap-1 text-green-700 font-semibold">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                        Benar
                                    </span>
                                @elseif ($item->skor > 0)
                                    <span class="inline-flex items-center gap-1 text-amber-700 font-semibold">
                                        Sebagian benar
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-red-700 font-semibold">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Salah
                                    </span>
                                @endif
                            </p>
                            <p>Skor soal: <span class="font-semibold">{{ rtrim(rtrim(number_format($item->skor, 2, '.', ''), '0'), '.') ?: '0' }}</span> / 1</p>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>