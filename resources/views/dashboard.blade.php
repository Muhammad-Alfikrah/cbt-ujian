<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="font-semibold text-lg text-gray-800 mb-4">Ujian Aktif</h3>

                @if (session('error'))
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Judul Ujian</th>
                            <th class="py-2">Guru</th>
                            <th class="py-2">Jadwal</th>
                            <th class="py-2">Durasi</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ujians as $ujian)
                            <tr class="border-b">
                                <td class="py-2">{{ $ujian->judul }}</td>
                                <td class="py-2">{{ $ujian->guru->name }}</td>
                                <td class="py-2">
                                    {{ \Carbon\Carbon::parse($ujian->jadwal_mulai)->format('d/m/Y H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($ujian->jadwal_selesai)->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-2">{{ $ujian->durasi_menit }} menit</td>
                                <td class="py-2">
                                    @php $statusSesi = $sesiSiswa[$ujian->id] ?? null; @endphp

                                    @if ($statusSesi === 'selesai')
                                        <span class="text-gray-500">Sudah selesai</span>
                                    @elseif ($statusSesi === 'berlangsung')
                                        <a href="{{ route('siswa.ujian.kerjakan', ['ujian' => $ujian, 'nomor' => 1]) }}"
                                            class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                            Lanjutkan
                                        </a>
                                    @else
                                        <form action="{{ route('siswa.ujian.mulai', $ujian) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                                Kerjakan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">Belum ada ujian aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>