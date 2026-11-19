<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-3 rounded-xl bg-red-100 text-red-700 text-sm">{{ session('error') }}</div>
            @endif

            <div>
                <h1 class="text-xl font-semibold text-gray-800">Mapel Saya</h1>
                <p class="text-sm text-gray-500">
                    Mapel di bawah ini ditugaskan oleh super admin. Konfirmasi mapel yang kamu ampu supaya bisa membuat dan mengelola ujian.
                </p>
            </div>

            @if ($kartu->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center text-gray-500">
                    Belum ada mapel yang ditugaskan kepadamu. Hubungi super admin.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($kartu as $k)
                        @php $mapel = $k->mapel; @endphp
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 border-t-4 {{ $k->dikonfirmasi ? 'border-t-green-600' : 'border-t-amber-500' }} flex flex-col">
                            <div class="flex justify-between items-start gap-2">
                                <div>
                                    <div class="text-xs text-gray-400">{{ $mapel->kode_mapel }}</div>
                                    <div class="text-lg font-semibold text-gray-800">{{ $mapel->nama_mapel }}</div>
                                </div>
                                @if ($k->dikonfirmasi)
                                    <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Dikonfirmasi</span>
                                @else
                                    <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">Menunggu</span>
                                @endif
                            </div>

                            <div class="flex flex-wrap gap-1.5 mt-2">
                                <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">{{ ucfirst($mapel->jenis) }}</span>
                                @if ($mapel->tingkat)
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">Kelas {{ $mapel->tingkat }}</span>
                                @endif
                            </div>

                            @if ($mapel->jenis === 'pilihan')
                                <div class="mt-3">
                                    <div class="text-xs text-gray-500 mb-1">Rombel yang kamu pegang:</div>
                                    <div class="flex flex-wrap gap-1">
                                        @forelse ($k->rombels as $rombel)
                                            <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700">{{ $rombel->nama_rombel }}</span>
                                        @empty
                                            <span class="text-xs text-gray-400">-</span>
                                        @endforelse
                                    </div>
                                </div>
                            @endif

                            @if (!$k->dikonfirmasi)
                                <form method="POST" action="{{ route('mapel-saya.konfirmasi', $mapel) }}" class="mt-auto pt-4">
                                    @csrf
                                    <button type="submit"
                                        class="px-3 py-1.5 bg-brand-700 hover:bg-brand-800 text-white text-sm font-medium rounded-lg transition">
                                        Konfirmasi Mapel Ini
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>