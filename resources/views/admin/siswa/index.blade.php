<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-semibold text-gray-800">Kelola Akun Siswa</h1>
                    <p class="text-sm text-gray-500">Tambah, import, ubah status, dan hapus akun siswa.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.import-siswa.form') }}"
                       class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                        Import Siswa
                    </a>
                    <a href="{{ route('admin.siswa.create') }}"
                       class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                        + Tambah Siswa
                    </a>
                </div>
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

            {{-- Filter --}}
            <form method="GET" action="{{ route('admin.siswa.index') }}"
                  class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 grid grid-cols-1 md:grid-cols-5 gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email"
                       class="rounded-lg shadow-sm border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500">

                <select name="kelas"
                        class="rounded-lg shadow-sm border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="">Semua kelas</option>
                    @foreach (['X', 'XI', 'XII'] as $k)
                        <option value="{{ $k }}" {{ request('kelas') === $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>

                <select name="rombel_id"
                        class="rounded-lg shadow-sm border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="">Semua rombel</option>
                    @foreach ($rombels as $rombel)
                        <option value="{{ $rombel->id }}" {{ (string) request('rombel_id') === (string) $rombel->id ? 'selected' : '' }}>
                            {{ $rombel->mapel->nama_mapel }} ({{ $rombel->mapel->tingkat }}) - {{ $rombel->nama_rombel }}
                        </option>
                    @endforeach
                </select>

                <select name="status"
                        class="rounded-lg shadow-sm border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="">Semua status</option>
                    @foreach (['aktif', 'lulus', 'nonaktif'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                        Filter
                    </button>
                    <a href="{{ route('admin.siswa.index') }}"
                       class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Ubah status massal per kelas --}}
            <form action="{{ route('admin.siswa.status-massal') }}" method="POST"
                  class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-wrap items-center gap-3 text-sm"
                  onsubmit="return confirm('Ubah status SEMUA siswa di kelas ini?')">
                @csrf
                <span class="text-gray-700 font-medium">Ubah status satu kelas sekaligus:</span>
                <select name="kelas"
                        class="rounded-lg shadow-sm border-gray-300 text-sm py-1.5 focus:border-brand-500 focus:ring-brand-500">
                    @foreach (['X', 'XI', 'XII'] as $k)
                        <option value="{{ $k }}">Kelas {{ $k }}</option>
                    @endforeach
                </select>
                <span class="text-gray-500">jadi</span>
                <select name="status"
                        class="rounded-lg shadow-sm border-gray-300 text-sm py-1.5 focus:border-brand-500 focus:ring-brand-500">
                    @foreach (['aktif', 'lulus', 'nonaktif'] as $s)
                        <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button type="submit"
                        class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                    Terapkan
                </button>
            </form>

            {{-- Tabel --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="py-3 px-4 font-semibold">Nama</th>
                                <th class="py-3 px-4 font-semibold">Email</th>
                                <th class="py-3 px-4 font-semibold">Kelas</th>
                                <th class="py-3 px-4 font-semibold">Rombel</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                                <th class="py-3 px-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswas as $siswa)
                                <tr class="border-t border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 font-medium text-gray-800">{{ $siswa->name }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $siswa->email }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $siswa->kelas ?? '-' }}</td>
                                    <td class="py-3 px-4 text-gray-600">
                                        @forelse ($siswa->rombel as $r)
                                            <div>{{ $r->mapel->nama_mapel }} - {{ $r->nama_rombel }}</div>
                                        @empty
                                            <span class="text-gray-400">-</span>
                                        @endforelse
                                    </td>
                                    <td class="py-3 px-4">
                                        <form action="{{ route('admin.siswa.status', $siswa) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()"
                                                    class="rounded-lg shadow-sm border-gray-300 text-xs py-1 focus:border-brand-500 focus:ring-brand-500">
                                                @foreach (['aktif', 'lulus', 'nonaktif'] as $s)
                                                    <option value="{{ $s }}" {{ $siswa->status === $s ? 'selected' : '' }}>
                                                        {{ ucfirst($s) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.siswa.edit', $siswa) }}"
                                               class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.siswa.destroy', $siswa) }}" method="POST"
                                                  onsubmit="return confirm(@js('Yakin hapus akun ' . $siswa->name . '?'))">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-50 text-brand-700 hover:bg-brand-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 px-4 text-center text-gray-500">
                                        Tidak ada siswa yang cocok.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $siswas->links() }}
            </div>
        </div>
    </div>
</x-app-layout>