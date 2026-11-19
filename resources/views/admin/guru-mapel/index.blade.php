<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <h1 class="text-xl font-semibold text-gray-800">Penugasan Guru ke Mapel</h1>
                <p class="text-sm text-gray-500">Tugaskan guru ke mapel umum dan ke rombel mapel pilihan, per tingkat.</p>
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

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 rounded-xl p-3 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Tab tingkat --}}
            <div class="flex gap-2">
                @foreach (['X', 'XI', 'XII'] as $t)
                    <a href="{{ route('admin.guru-mapel.index', ['tingkat' => $t]) }}"
                       class="px-3 py-1.5 text-sm font-medium rounded-lg {{ $tingkat === $t ? 'bg-brand-700 text-white hover:bg-brand-800' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' }}">
                        Kelas {{ $t }}
                    </a>
                @endforeach
            </div>

            {{-- Mapel umum / agama --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-semibold text-gray-800">Mapel Umum</h2>
                <p class="text-sm text-gray-500 mt-1 mb-4">
                    Satu mapel satu guru. Guru perlu mengonfirmasi dulu sebelum bisa membuat ujian.
                </p>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="py-3 px-4 font-semibold">Mapel</th>
                                <th class="py-3 px-4 font-semibold">Guru Pengampu</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                                <th class="py-3 px-4"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mapels->where('jenis', 'umum') as $mapel)
                                @php $p = $penugasan->get('m' . $mapel->id); @endphp
                                <tr class="border-t border-gray-100 hover:bg-gray-50">
                                    <form method="POST" action="{{ route('admin.guru-mapel.simpan', $mapel) }}">
                                        @csrf
                                        <td class="py-3 px-4 font-medium text-gray-800">
                                            {{ $mapel->nama_mapel }}
                                            <span class="block text-xs text-gray-400">{{ $mapel->kode_mapel }}</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <select name="guru_id"
                                                    class="border-gray-300 rounded-lg text-sm focus:border-brand-500 focus:ring-brand-500">
                                                <option value="">- Belum ditugaskan -</option>
                                                @foreach ($gurus as $guru)
                                                    <option value="{{ $guru->id }}" @selected($p && $p->guru_id == $guru->id)>
                                                        {{ $guru->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="py-3 px-4">
                                            @if ($p && $p->status === 'dikonfirmasi')
                                                <span class="rounded-full px-2 py-0.5 text-xs bg-green-100 text-green-800">Dikonfirmasi</span>
                                            @elseif ($p)
                                                <span class="rounded-full px-2 py-0.5 text-xs bg-amber-100 text-amber-800">Menunggu</span>
                                            @else
                                                <span class="text-xs text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">
                                            <button type="submit"
                                                    class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                                                Simpan
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-500">Belum ada mapel umum di tingkat ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Mapel pilihan --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-semibold text-gray-800">Mapel Pilihan</h2>
                <p class="text-sm text-gray-500 mt-1 mb-4">
                    Satu rombel satu guru. Satu mapel boleh diampu banyak guru (beda rombel).
                </p>

                @forelse ($mapels->where('jenis', 'pilihan') as $mapel)
                    <div class="mb-5 pb-5 border-b border-gray-100 last:border-0 last:mb-0 last:pb-0">
                        <div class="font-medium text-gray-800">
                            {{ $mapel->nama_mapel }}
                            <span class="text-xs text-gray-400">({{ $mapel->kode_mapel }})</span>
                        </div>

                        @if ($mapel->rombel->isEmpty())
                            <p class="text-sm text-gray-500 mt-1">Belum ada rombel untuk mapel ini.</p>
                        @else
                            {{-- Tugaskan ke semua rombel --}}
                            <form method="POST" action="{{ route('admin.guru-mapel.semua-rombel', $mapel) }}"
                                  class="flex flex-wrap items-center gap-3 mt-3 p-3 rounded-xl bg-gray-50 border border-gray-100">
                                @csrf
                                <span class="text-sm w-40 text-gray-700">Semua rombel</span>
                                <select name="guru_id"
                                        class="border-gray-300 rounded-lg text-sm focus:border-brand-500 focus:ring-brand-500">
                                    <option value="">- Pilih guru -</option>
                                    @foreach ($gurus as $guru)
                                        <option value="{{ $guru->id }}">{{ $guru->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                        class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                                    Tugaskan ke semua rombel
                                </button>
                            </form>

                            {{-- Per rombel --}}
                            @foreach ($mapel->rombel as $rombel)
                                @php $p = $penugasan->get('r' . $rombel->id); @endphp
                                <form method="POST" action="{{ route('admin.guru-mapel.rombel', $rombel) }}"
                                      class="flex flex-wrap items-center gap-3 mt-2 px-3">
                                    @csrf
                                    <span class="text-sm w-40 text-gray-700">{{ $rombel->nama_rombel }}</span>

                                    <select name="guru_id"
                                            class="border-gray-300 rounded-lg text-sm focus:border-brand-500 focus:ring-brand-500">
                                        <option value="">- Belum ditugaskan -</option>
                                        @foreach ($gurus as $guru)
                                            <option value="{{ $guru->id }}" @selected($p && $p->guru_id == $guru->id)>
                                                {{ $guru->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit"
                                            class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                                        Simpan
                                    </button>

                                    @if ($p && $p->status === 'dikonfirmasi')
                                        <span class="rounded-full px-2 py-0.5 text-xs bg-green-100 text-green-800">Dikonfirmasi</span>
                                    @elseif ($p)
                                        <span class="rounded-full px-2 py-0.5 text-xs bg-amber-100 text-amber-800">Menunggu</span>
                                    @endif
                                </form>
                            @endforeach
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada mapel pilihan di tingkat ini.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>