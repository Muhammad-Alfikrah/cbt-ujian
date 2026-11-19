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
                    <h1 class="text-xl font-semibold text-gray-800">Ujian {{ $mapel->nama_mapel }}</h1>
                    <p class="text-sm text-gray-500">
                        {{ $mapel->kode_mapel }} &middot; {{ ucfirst($mapel->jenis) }} &middot; {{ $daftarUjian->count() }} ujian
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('bank-soal.index', ['mapel_id' => $mapel->id, 'dari_mapel' => $mapel->id]) }}"
                        class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                        Bank Soal
                    </a>
                    <a href="{{ route('ujian.create', ['mapel_id' => $mapel->id]) }}"
                        class="px-3 py-1.5 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 transition">
                        Buat Ujian
                    </a>
                </div>
            </div>

            @if ($daftarUjian->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center text-gray-500">
                    Belum ada ujian untuk mapel ini.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($daftarUjian as $ujian)
                        @php
                            $warnaStatus = match ($ujian->status) {
                                'aktif' => 'bg-green-100 text-green-700',
                                'selesai' => 'bg-gray-200 text-gray-600',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col">
                            <div class="flex justify-between items-start gap-3">
                                <div class="text-lg font-semibold text-gray-800">{{ $ujian->judul }}</div>
                                <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-medium capitalize {{ $warnaStatus }}">
                                    {{ $ujian->status }}
                                </span>
                            </div>

                            <div class="text-sm text-gray-500 space-y-0.5 mt-2">
                                <div>Kelas {{ $ujian->kelas }}@if ($ujian->rombel) &middot; {{ $ujian->rombel->nama_rombel }}@endif</div>
                                <div>{{ \Carbon\Carbon::parse($ujian->jadwal_mulai)->format('d M Y, H:i') }} - {{ \Carbon\Carbon::parse($ujian->jadwal_selesai)->format('H:i') }}</div>
                                <div>{{ $ujian->durasi_menit }} menit</div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 mt-auto pt-4">
                                <a href="{{ route('ujian.soal.index', $ujian) }}"
                                    class="px-3 py-1.5 bg-brand-700 hover:bg-brand-800 text-white text-sm font-medium rounded-lg transition">Kelola Soal</a>
                                <a href="{{ route('ujian.rekap', $ujian) }}"
                                    class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Rekap</a>
                                <a href="{{ route('ujian.edit', $ujian) }}"
                                    class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Edit</a>

                                <form action="{{ route('ujian.duplikasi', $ujian->id) }}" method="POST"
                                    onsubmit="return confirm('Duplikasi ujian ini beserta semua soalnya?')">
                                    @csrf
                                    <button type="submit"
                                        class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Duplikasi</button>
                                </form>

                                <form method="POST" action="{{ route('ujian.destroy', $ujian) }}"
                                    onsubmit="return confirm('Hapus ujian ini beserta soalnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1.5 bg-brand-50 text-brand-700 text-sm font-medium rounded-lg hover:bg-brand-100 transition">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>