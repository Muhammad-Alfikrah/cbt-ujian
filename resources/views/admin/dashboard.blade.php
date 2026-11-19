<x-app-layout>
    @php
        $ikon = [
            'guru'   => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
            'siswa'  => 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z',
            'ujian'  => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
            'mapel'  => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
            'rombel' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
            'jam'    => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
            'awas'   => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z',
        ];

        // Kartu berwarna: [label, angka, ikon, kelas warna kartu, kelas warna ikon]
        $kartuUtama = [
            ['Ujian Aktif', $ujianAktif, $ikon['ujian'], 'bg-brand-700', 'text-brand-700'],
            ['Sedang Ujian', $siswaSedangUjian, $ikon['jam'], 'bg-amber-500', 'text-amber-600'],
            ['Pelanggaran Hari Ini', $pelanggaranHariIni, $ikon['awas'], 'bg-gray-800', 'text-gray-800'],
            ['Total Siswa', $totalSiswa, $ikon['siswa'], 'bg-green-600', 'text-green-600'],
        ];

        // Kartu total kecil: [label, angka, ikon]
        $kartuTotal = [
            ['Total Guru', $totalGuru, $ikon['guru']],
            ['Total Ujian', $totalUjian, $ikon['ujian']],
            ['Total Mapel', $totalMapel, $ikon['mapel']],
            ['Total Rombel', $totalRombel, $ikon['rombel']],
        ];

        // Menu per grup: [judul, deskripsi, nama route]
        $menu = [
            'Data Master' => [
                ['Kelola Mapel', 'Tambah, ubah, hapus mapel per tingkat.', 'admin.mapel.index'],
                ['Kelola Rombel', 'Atur rombel mapel pilihan dan salin antar tingkat.', 'admin.rombel.index'],
                ['Penugasan Guru', 'Tugaskan guru ke mapel dan rombel.', 'admin.guru-mapel.index'],
            ],
            'Akun' => [
                ['Kelola Akun Guru', 'Daftar, tambah, ubah status akun guru.', 'admin.guru.index'],
                ['Kelola Akun Siswa', 'Daftar, status, dan import akun siswa.', 'admin.siswa.index'],
            ],
            'Ujian' => [
                ['Lihat Semua Ujian', 'Semua ujian dari semua guru.', 'admin.ujian.index'],
                ['Pantau Pelanggaran', 'Siswa yang terkena kick saat ujian.', 'admin.pelanggaran.index'],
            ],
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            {{-- Banner sambutan --}}
            <div class="rounded-2xl bg-gradient-to-br from-brand-700 to-brand-900 p-6 text-white shadow-sm">
                <p class="text-sm text-brand-100">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                <h1 class="mt-1 text-2xl font-semibold">Halo, {{ auth()->user()->name }}</h1>
                <p class="mt-1 text-sm text-brand-100">Pantau data sekolah dan kelola ujian CBT Radiata dari satu tempat.</p>
            </div>

            @if (session('success'))
                <div class="bg-green-100 text-green-800 rounded-xl p-3 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 text-red-700 rounded-xl p-3 text-sm">{{ session('error') }}</div>
            @endif

            {{-- Kartu berwarna --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($kartuUtama as [$label, $angka, $path, $warnaKartu, $warnaIkon])
                    <div class="{{ $warnaKartu }} rounded-2xl p-5 text-white shadow-sm flex items-center justify-between">
                        <div>
                            <div class="text-3xl font-semibold">{{ $angka }}</div>
                            <div class="mt-1 text-sm text-white/90">{{ $label }}</div>
                        </div>
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white {{ $warnaIkon }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                            </svg>
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Kartu total kecil --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($kartuTotal as [$label, $angka, $path])
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                            </svg>
                        </span>
                        <div>
                            <div class="text-xl font-semibold text-gray-800">{{ $angka }}</div>
                            <div class="text-xs text-gray-500">{{ $label }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Dua panel --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="font-semibold text-gray-800">Ujian Aktif</h2>
                        <a href="{{ route('admin.ujian.index') }}" class="text-sm text-brand-700 hover:text-brand-800">Lihat semua</a>
                    </div>
                    <div class="space-y-2">
                        @forelse ($daftarUjianAktif as $u)
                            <div class="rounded-xl bg-gray-50 border border-gray-100 p-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-medium text-gray-800">{{ $u->judul }}</span>
                                    <span class="rounded-full px-2 py-0.5 text-xs bg-green-100 text-green-800">aktif</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $u->mapel->nama_mapel ?? '-' }} &middot; {{ $u->guru->name ?? '-' }}
                                    &middot; {{ \Carbon\Carbon::parse($u->jadwal_mulai)->format('d/m H:i') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada ujian aktif.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="font-semibold text-gray-800">Pelanggaran Terbaru</h2>
                        <a href="{{ route('admin.pelanggaran.index') }}" class="text-sm text-brand-700 hover:text-brand-800">Lihat semua</a>
                    </div>
                    <div class="space-y-2">
                        @forelse ($pelanggaranTerbaru as $p)
                            <div class="rounded-xl bg-gray-50 border border-gray-100 p-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-medium text-gray-800">{{ $p->siswa }}</span>
                                    <span class="rounded-full px-2 py-0.5 text-xs bg-brand-50 text-brand-700">{{ $p->jenis_pelanggaran }}</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $p->ujian }} &middot; {{ \Carbon\Carbon::parse($p->waktu_kejadian)->format('d/m H:i') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada pelanggaran tercatat.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Menu per grup --}}
            @foreach ($menu as $judulGrup => $items)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                        <span class="h-4 w-1 rounded-full bg-brand-700"></span>
                        {{ $judulGrup }}
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($items as [$judul, $deskripsi, $rute])
                            <a href="{{ route($rute) }}"
                               class="group flex items-start justify-between gap-3 rounded-xl border border-gray-100 bg-gray-50 p-4 transition hover:bg-brand-50 hover:border-brand-200">
                                <div>
                                    <h3 class="font-medium text-gray-800 group-hover:text-brand-700">{{ $judul }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ $deskripsi }}</p>
                                </div>
                                <span class="text-gray-400 transition group-hover:translate-x-0.5 group-hover:text-brand-700">&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>