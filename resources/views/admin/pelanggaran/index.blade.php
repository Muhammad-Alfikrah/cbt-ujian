<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <h1 class="text-xl font-semibold text-gray-800">Pantau Pelanggaran Ujian</h1>
                <p class="text-sm text-gray-500">Daftar siswa yang melanggar aturan ujian dan keputusan admin.</p>
            </div>

            @if (session('success'))
                <div class="bg-green-100 text-green-800 rounded-xl p-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 text-red-700 rounded-xl p-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Filter --}}
            <form method="GET" action="{{ route('admin.pelanggaran.index') }}"
                  class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Ujian</label>
                    <select name="ujian_id"
                            class="rounded-lg shadow-sm border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                        <option value="">Semua ujian</option>
                        @foreach ($daftarUjian as $u)
                            <option value="{{ $u->id }}" @selected(request('ujian_id') == $u->id)>{{ $u->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Kelas</label>
                    <select name="kelas"
                            class="rounded-lg shadow-sm border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                        <option value="">Semua kelas</option>
                        @foreach (['X', 'XI', 'XII'] as $k)
                            <option value="{{ $k }}" @selected(request('kelas') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                           class="rounded-lg shadow-sm border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                        Terapkan
                    </button>
                    <a href="{{ route('admin.pelanggaran.index') }}"
                       class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Tabel pelanggaran --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="py-3 px-4 font-semibold">Terakhir Terjadi</th>
                                <th class="py-3 px-4 font-semibold">Siswa</th>
                                <th class="py-3 px-4 font-semibold">Kelas</th>
                                <th class="py-3 px-4 font-semibold">Ujian</th>
                                <th class="py-3 px-4 font-semibold">Mapel</th>
                                <th class="py-3 px-4 font-semibold">Jenis Pelanggaran</th>
                                <th class="py-3 px-4 font-semibold">Total</th>
                                <th class="py-3 px-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $tombolSudahAda = []; @endphp
                            @forelse ($logs as $log)
                                <tr class="border-t border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 text-gray-600 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($log->waktu_terakhir)->format('d M Y H:i:s') }}
                                    </td>
                                    <td class="py-3 px-4 font-medium text-gray-800">{{ $log->siswa->name ?? '-' }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $log->siswa->kelas ?? '-' }}</td>
                                    <td class="py-3 px-4 text-gray-600">
                                        {{ $log->ujian->judul ?? '-' }}
                                        @if ($log->ujian?->rombel)
                                            <span class="block text-xs text-gray-400">{{ $log->ujian->rombel->nama_rombel }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-gray-600">{{ $log->ujian->mapel->nama_mapel ?? '-' }}</td>
                                    <td class="py-3 px-4">
                                        <span class="inline-block rounded-full px-2 py-0.5 text-xs font-medium bg-brand-50 text-brand-700">
                                            {{ $log->jenis_pelanggaran }}
                                        </span>
                                        @if ($log->jumlah > 1)
                                            <span class="ml-1 text-xs text-gray-500">({{ $log->jumlah }}x)</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-gray-700">
                                        {{ $totalPerSiswaUjian[$log->siswa_id . '-' . $log->ujian_id] ?? 1 }} kali
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @php $kunci = $log->siswa_id . '-' . $log->ujian_id; @endphp
                                        @if (isset($kickAktif[$kunci]) && !isset($tombolSudahAda[$kunci]))
                                            @php $tombolSudahAda[$kunci] = true; @endphp
                                            <a href="{{ route('admin.pelanggaran.keputusan.form', [$log->siswa_id, $log->ujian_id]) }}"
                                               class="inline-block px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                                                Beri Keputusan
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-6 px-4 text-center text-gray-500">
                                        Belum ada pelanggaran tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($logs instanceof \Illuminate\Contracts\Pagination\Paginator)
                <div>
                    {{ $logs->links() }}
                </div>
            @endif

            {{-- Riwayat keputusan admin (hanya admin yang melihat) --}}
            <div class="pt-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Riwayat Keputusan Admin</h2>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 text-left text-gray-600">
                                <tr>
                                    <th class="py-3 px-4 font-semibold">Waktu Keputusan</th>
                                    <th class="py-3 px-4 font-semibold">Siswa</th>
                                    <th class="py-3 px-4 font-semibold">Ujian</th>
                                    <th class="py-3 px-4 font-semibold">Keputusan</th>
                                    <th class="py-3 px-4 font-semibold">Pelanggaran Saat Itu</th>
                                    <th class="py-3 px-4 font-semibold">Admin</th>
                                    <th class="py-3 px-4 font-semibold">Alasan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayat as $r)
                                    <tr class="border-t border-gray-100 align-top hover:bg-gray-50">
                                        <td class="py-3 px-4 text-gray-600 whitespace-nowrap">
                                            {{ $r->waktu_keputusan->format('d M Y H:i:s') }}
                                        </td>
                                        <td class="py-3 px-4 font-medium text-gray-800">{{ $r->siswa->name ?? '-' }}</td>
                                        <td class="py-3 px-4 text-gray-600">{{ $r->ujian->judul ?? '-' }}</td>
                                        <td class="py-3 px-4">
                                            @if ($r->keputusan === 'izinkan_lanjut')
                                                <span class="inline-block rounded-full px-2 py-0.5 text-xs font-medium bg-green-100 text-green-700">Dimaafkan, lanjut</span>
                                            @else
                                                <span class="inline-block rounded-full px-2 py-0.5 text-xs font-medium bg-amber-100 text-amber-700">Mulai ulang</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">
                                            @forelse (collect($r->salinan_pelanggaran ?? [])->groupBy('jenis_pelanggaran') as $jenis => $items)
                                                <span class="inline-block rounded-full px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-700">
                                                    {{ $jenis }}@if ($items->count() > 1) ({{ $items->count() }}x)@endif
                                                </span>
                                            @empty
                                                <span class="text-gray-400">-</span>
                                            @endforelse
                                        </td>
                                        <td class="py-3 px-4 text-gray-600">{{ $r->admin->name ?? '-' }}</td>
                                        <td class="py-3 px-4 text-gray-600 max-w-xs">{{ $r->alasan_admin }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-6 px-4 text-center text-gray-500">
                                            Belum ada keputusan admin.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div>
                {{ $riwayat->links() }}
            </div>
        </div>
    </div>
</x-app-layout>