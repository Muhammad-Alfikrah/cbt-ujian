@php
    $badge = [
        'berlangsung' => ['Berlangsung', 'bg-amber-100 text-amber-700'],
        'tersedia'    => ['Bisa Dikerjakan', 'bg-brand-100 text-brand-700'],
        'akan_datang' => ['Akan Datang', 'bg-blue-100 text-blue-700'],
        'berakhir'    => ['Berakhir', 'bg-gray-200 text-gray-600'],
        'selesai'     => ['Selesai', 'bg-green-100 text-green-700'],
    ];
    $grup = [
        'berlangsung' => 'aktif',
        'tersedia'    => 'aktif',
        'akan_datang' => 'akan',
        'berakhir'    => 'selesai',
        'selesai'     => 'selesai',
    ];
@endphp

<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded-xl">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-xl">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- KOLOM KIRI --}}
                <div class="space-y-6 lg:col-span-1">

                    {{-- Perlu Dikerjakan --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-semibold text-gray-800 mb-3">Perlu Dikerjakan</h3>
                        @forelse ($perluDikerjakan as $u)
                            <div class="py-2 border-t border-gray-100 first:border-t-0">
                                <p class="text-sm font-medium text-gray-800">{{ $u->judul }}</p>
                                <p class="text-xs text-gray-500">{{ $u->mapel->nama_mapel ?? '-' }}</p>
                                <p class="text-xs text-gray-500">
                                    Batas: {{ \Carbon\Carbon::parse($u->jadwal_selesai)->format('d/m H:i') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Tidak ada ujian yang perlu dikerjakan.</p>
                        @endforelse
                    </div>

                    {{-- Ujian Minggu Ini --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-semibold text-gray-800 mb-3">Ujian Minggu Ini</h3>
                        @forelse ($ujianMingguIni as $u)
                            <div class="py-2 border-t border-gray-100 first:border-t-0">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="text-sm font-medium text-gray-800">{{ $u->judul }}</p>
                                    <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-medium {{ $badge[$u->status_tampil][1] }}">
                                        {{ $badge[$u->status_tampil][0] }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500">{{ $u->mapel->nama_mapel ?? '-' }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($u->jadwal_mulai)->format('d/m H:i') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Tidak ada ujian minggu ini.</p>
                        @endforelse
                    </div>
                </div>

                {{-- KOLOM KANAN --}}
                <div class="lg:col-span-2" x-data="{ tab: 'semua', q: '' }">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">

                        {{-- Tab + pencarian --}}
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach (['semua' => 'Semua', 'aktif' => 'Aktif', 'akan' => 'Akan Datang', 'selesai' => 'Selesai'] as $k => $label)
                                    <button type="button" @click="tab = '{{ $k }}'"
                                        :class="tab === '{{ $k }}' ? 'bg-brand-700 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                        class="px-3 py-1.5 rounded-full text-sm font-medium transition">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                            <input type="text" x-model="q" placeholder="Cari ujian atau mapel..."
                                class="w-full sm:w-64 rounded-full border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                        </div>

                        @if ($ujians->isEmpty())
                            <p class="text-center text-gray-500 py-8">Belum ada ujian aktif.</p>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach ($ujians as $ujian)
                                    @php
                                        $st = $ujian->status_tampil;
                                        $teks = strtolower($ujian->judul . ' ' . ($ujian->mapel->nama_mapel ?? '') . ' ' . $ujian->guru->name);
                                    @endphp

                                    <div x-show="(tab === 'semua' || tab === '{{ $grup[$st] }}') && (q === '' || {{ json_encode($teks) }}.includes(q.toLowerCase()))"
                                        class="border border-gray-200 rounded-2xl p-4 hover:border-brand-200 hover:shadow-md transition">

                                        <div class="flex items-start justify-between gap-2">
                                            <p class="text-xs font-medium text-brand-700">{{ $ujian->mapel->nama_mapel ?? 'Tanpa Mapel' }}</p>
                                            <span class="shrink-0 px-2 py-0.5 rounded-full text-xs font-medium {{ $badge[$st][1] }}">
                                                {{ $badge[$st][0] }}
                                            </span>
                                        </div>

                                        <h4 class="font-semibold text-gray-800 mt-1">{{ $ujian->judul }}</h4>
                                        <p class="text-sm text-gray-500">{{ $ujian->guru->name }}</p>
                                        <p class="text-xs text-gray-500 mt-2">
                                            {{ \Carbon\Carbon::parse($ujian->jadwal_mulai)->format('d/m/Y H:i') }}
                                            -
                                            {{ \Carbon\Carbon::parse($ujian->jadwal_selesai)->format('d/m/Y H:i') }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $ujian->durasi_menit }} menit</p>

                                        <div class="mt-3">
                                            @if ($st === 'berlangsung' && in_array($ujian->id, $sesiPerluToken))
                                                <form action="{{ route('siswa.ujian.mulai', $ujian) }}" method="POST"
                                                    class="flex flex-wrap items-center gap-2">
                                                    @csrf
                                                    <input type="text" name="token" maxlength="6" required
                                                        autocomplete="off" placeholder="Token"
                                                        class="w-24 px-2 py-1.5 border border-gray-300 rounded-lg text-sm uppercase tracking-widest focus:border-amber-500 focus:ring-amber-500">
                                                    <button type="submit"
                                                        class="px-4 py-1.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600 text-sm font-medium">
                                                        Lanjutkan
                                                    </button>
                                                </form>
                                            @elseif ($st === 'berlangsung')
                                                <a href="{{ route('siswa.ujian.kerjakan', ['ujian' => $ujian, 'nomor' => 1]) }}"
                                                    class="inline-block px-4 py-1.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600 text-sm font-medium">
                                                    Lanjutkan
                                                </a>
                                            @elseif ($st === 'tersedia')
                                                <form action="{{ route('siswa.ujian.mulai', $ujian) }}" method="POST"
                                                    class="flex flex-wrap items-center gap-2">
                                                    @csrf
                                                    <input type="text" name="token" maxlength="6" required
                                                        autocomplete="off" placeholder="Token"
                                                        class="w-24 px-2 py-1.5 border border-gray-300 rounded-lg text-sm uppercase tracking-widest focus:border-brand-500 focus:ring-brand-500">
                                                    <button type="submit"
                                                        class="px-4 py-1.5 bg-brand-700 text-white rounded-lg hover:bg-brand-800 text-sm font-medium">
                                                        Kerjakan
                                                    </button>
                                                </form>
                                            @elseif ($st === 'selesai')
                                                <span class="text-sm text-green-700 font-medium">Sudah dikumpulkan</span>
                                            @elseif ($st === 'akan_datang')
                                                <span class="text-sm text-gray-400">Belum waktunya</span>
                                            @else
                                                <span class="text-sm text-gray-400">Waktu berakhir</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>