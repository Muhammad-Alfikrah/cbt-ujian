<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <h1 class="text-xl font-semibold text-gray-800">Daftar Ujian</h1>
                <p class="text-sm text-gray-500">Semua ujian dari semua guru. Token hanya terlihat di halaman ini.</p>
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

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="py-3 px-4 font-semibold">Judul</th>
                                <th class="py-3 px-4 font-semibold">Guru</th>
                                <th class="py-3 px-4 font-semibold">Mapel</th>
                                <th class="py-3 px-4 font-semibold">Jadwal Mulai</th>
                                <th class="py-3 px-4 font-semibold">Jadwal Selesai</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                                <th class="py-3 px-4 font-semibold">Token</th>
                                <th class="py-3 px-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ujians as $ujian)
                                <tr class="border-t border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 font-medium text-gray-800">{{ $ujian->judul }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $ujian->guru->name ?? '-' }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $ujian->mapel->nama_mapel ?? '-' }}</td>
                                    <td class="py-3 px-4 text-gray-600 whitespace-nowrap">{{ $ujian->jadwal_mulai }}</td>
                                    <td class="py-3 px-4 text-gray-600 whitespace-nowrap">{{ $ujian->jadwal_selesai }}</td>
                                    <td class="py-3 px-4">
                                        @php
                                            $warnaStatus = match ($ujian->status) {
                                                'aktif' => 'bg-green-100 text-green-700',
                                                'selesai' => 'bg-gray-100 text-gray-600',
                                                default => 'bg-amber-100 text-amber-700',
                                            };
                                        @endphp
                                        <span class="inline-block rounded-full px-2 py-0.5 text-xs font-medium capitalize {{ $warnaStatus }}">
                                            {{ $ujian->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-block rounded-lg px-2 py-0.5 bg-brand-50 text-brand-700 font-mono font-semibold tracking-widest">
                                            {{ $ujian->token }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <form action="{{ route('admin.ujian.token', $ujian) }}" method="POST"
                                              onsubmit="return confirm('Ganti token ujian ini? Siswa yang sedang mengerjakan tidak terpengaruh, tapi siswa yang belum masuk atau akan lanjut harus memakai token baru.')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                                                Ganti Token
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-6 px-4 text-center text-gray-500">
                                        Belum ada ujian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>