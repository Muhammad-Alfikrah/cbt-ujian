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
                    <h1 class="text-xl font-semibold text-gray-800">Selamat datang, {{ auth()->user()->name }}</h1>
                    <p class="text-sm text-gray-500">Mapel yang kamu ampu</p>
                </div>
                <a href="{{ route('mapel-saya.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                    Mapel Saya
                </a>
            </div>

            @if ($jumlahMenunggu > 0)
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                    Ada {{ $jumlahMenunggu }} mapel yang menunggu konfirmasimu.
                    <a href="{{ route('mapel-saya.index') }}" class="font-semibold underline">Konfirmasi di Mapel Saya</a>
                </div>
            @endif

            @if ($mapels->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center text-gray-500">
                    Belum ada mapel aktif. Konfirmasi mapel yang ditugaskan kepadamu di Mapel Saya, atau hubungi super admin.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($mapels as $mapel)
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 border-t-4 border-t-brand-700 flex flex-col">
                            <div class="text-xs text-gray-400">{{ $mapel->kode_mapel }}</div>
                            <div class="text-lg font-semibold text-gray-800">{{ $mapel->nama_mapel }}</div>

                            <div class="flex flex-wrap gap-1.5 mt-2">
                                <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">{{ ucfirst($mapel->jenis) }}</span>
                                @if ($mapel->tingkat)
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">Kelas {{ $mapel->tingkat }}</span>
                                @endif
                                <span class="px-2 py-0.5 rounded-full text-xs bg-brand-50 text-brand-700">{{ $mapel->ujian_count }} ujian</span>
                            </div>

                            @if ($mapel->jenis === 'pilihan')
                                <div class="flex flex-wrap gap-1 mt-3">
                                    @forelse ($rombelPerMapel->get($mapel->id, collect()) as $rombel)
                                        <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700">{{ $rombel->nama_rombel }}</span>
                                    @empty
                                        <span class="text-xs text-gray-400">Rombel belum dikonfirmasi</span>
                                    @endforelse
                                </div>
                            @endif

                            <div class="flex flex-wrap gap-2 mt-auto pt-4">
                                <a href="{{ route('mapel-saya.ujian', $mapel) }}"
                                    class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
                                    Lihat Ujian
                                </a>
                                <a href="{{ route('ujian.create', ['mapel_id' => $mapel->id]) }}"
                                    class="px-3 py-1.5 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 transition">
                                    Buat Ujian
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>