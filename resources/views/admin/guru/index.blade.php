<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-semibold text-gray-800">Kelola Akun Guru</h1>
                    <p class="text-sm text-gray-500">Daftar akun guru beserta status akunnya.</p>
                </div>
                <a href="{{ route('admin.guru.create') }}"
                   class="px-3 py-1.5 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                    + Tambah Guru
                </a>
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
                                <th class="py-3 px-4 font-semibold">Nama</th>
                                <th class="py-3 px-4 font-semibold">Email</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                                <th class="py-3 px-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($gurus as $guru)
                                <tr class="border-t border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 font-medium text-gray-800">{{ $guru->name }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $guru->email }}</td>
                                    <td class="py-3 px-4">
                                        @if ($guru->status === 'aktif')
                                            <span class="rounded-full px-2 py-0.5 text-xs bg-green-100 text-green-800">Aktif</span>
                                        @else
                                            <span class="rounded-full px-2 py-0.5 text-xs bg-gray-100 text-gray-600 capitalize">{{ $guru->status }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.guru.edit', $guru) }}"
                                               class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                                                Edit
                                            </a>

                                            {{-- @js membuat nama aman dipakai di dalam string JavaScript --}}
                                            <form action="{{ route('admin.guru.destroy', $guru) }}" method="POST"
                                                  onsubmit="return confirm(@js('Yakin hapus akun ' . $guru->name . '?'))">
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
                                    <td colspan="4" class="py-6 text-center text-gray-500">
                                        Belum ada akun guru.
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