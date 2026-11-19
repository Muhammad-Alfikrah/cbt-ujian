<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('ujian.soal.index', $ujian) }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Daftar Soal</a>
                <div class="flex flex-wrap items-center justify-between gap-2 mt-1">
                    <div>
                        <h1 class="text-xl font-semibold text-gray-800">Ambil dari Bank Soal</h1>
                        <p class="text-sm text-gray-500">{{ $ujian->judul }}</p>
                    </div>
                    <a href="{{ route('bank-soal.index', ['mapel_id' => $ujian->mapel_id, 'ujian_id' => $ujian->id]) }}"
                        class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                        Kelola Bank Soal
                    </a>
                </div>
            </div>

            @if (session('error'))
                <div class="rounded-xl p-3 text-sm bg-red-100 text-red-700">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl p-3 text-sm bg-red-100 text-red-700">Pilih minimal 1 soal dulu.</div>
            @endif

            <div class="rounded-xl p-3 text-sm bg-gray-50 border border-gray-100 text-gray-600">
                Soal yang dipilih akan disalin ke ujian ini. Setelah disalin, soal di ujian dan di bank berdiri sendiri-sendiri.
            </div>

            @if ($banks->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center text-sm text-gray-500">
                    Bank soal untuk mapel ini masih kosong.
                </div>
            @else
                <form action="{{ route('ujian.bank.salin', $ujian) }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-600">
                                    <tr>
                                        <th class="py-3 px-4 w-8">
                                            <input type="checkbox" id="pilih-semua"
                                                class="rounded border-gray-300 text-brand-700 focus:ring-brand-500">
                                        </th>
                                        <th class="py-3 px-4 font-semibold">Pertanyaan</th>
                                        <th class="py-3 px-4 font-semibold">Tipe</th>
                                        <th class="py-3 px-4 font-semibold">Kunci</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($banks as $b)
                                        <tr class="border-t border-gray-100 align-top hover:bg-gray-50">
                                            <td class="py-3 px-4">
                                                <input type="checkbox" name="soal_ids[]" value="{{ $b->id }}"
                                                    class="cek-soal rounded border-gray-300 text-brand-700 focus:ring-brand-500">
                                            </td>
                                            <td class="py-3 px-4 text-gray-800">
                                                {{ Str::limit($b->pertanyaan, 80) }}
                                                @if ($b->gambar_soal)
                                                    <span class="ml-1 rounded-full px-2 py-0.5 text-xs bg-gray-100 text-gray-600">ada gambar</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-gray-600">
                                                {{ $b->tipe === 'pilihan_ganda_kompleks' ? 'PG Kompleks' : 'Pilihan Ganda' }}
                                            </td>
                                            <td class="py-3 px-4">
                                                <span class="rounded-full px-2 py-0.5 text-xs font-medium bg-brand-50 text-brand-700">{{ $b->kunci_jawaban }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                        Salin ke Ujian
                    </button>
                </form>

                <script>
                    document.getElementById('pilih-semua').addEventListener('change', function () {
                        document.querySelectorAll('.cek-soal').forEach(function (c) {
                            c.checked = this.checked;
                        }, this);
                    });
                </script>
            @endif

        </div>
    </div>
</x-app-layout>