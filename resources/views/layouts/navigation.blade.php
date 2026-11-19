@php
    $user = Auth::user();
    $role = $user->role;

    $home = match ($role) {
        'super_admin' => 'admin.dashboard',
        'guru'        => 'guru.dashboard',
        default       => 'siswa.dashboard',
    };

    $roleLabel = match ($role) {
        'super_admin' => 'Super Admin',
        'guru'        => 'Guru',
        default       => 'Siswa',
    };

    // Format item: ['label', 'route', 'pola-active']
    // Format grup: ['label' => ..., 'children' => [item, item, ...]]
    $menu = match ($role) {
        'super_admin' => [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
            ['label' => 'Data Master', 'children' => [
                ['Mapel', 'admin.mapel.index', 'admin.mapel.*'],
                ['Rombel', 'admin.rombel.index', 'admin.rombel.*'],
                ['Penugasan Guru', 'admin.guru-mapel.index', 'admin.guru-mapel.*'],
            ]],
            ['label' => 'Akun', 'children' => [
                ['Kelola Guru', 'admin.guru.index', 'admin.guru.*'],
                ['Kelola Siswa', 'admin.siswa.index', 'admin.siswa.*'],
                ['Import Siswa', 'admin.import-siswa.form', 'admin.import-siswa.*'],
            ]],
            ['label' => 'Ujian', 'children' => [
                ['Daftar Ujian', 'admin.ujian.index', 'admin.ujian.*'],
                ['Pantau Pelanggaran', 'admin.pelanggaran.index', 'admin.pelanggaran.*'],
            ]],
        ],
        'guru' => [
            ['Dashboard', 'guru.dashboard', 'guru.dashboard'],
            ['Mapel Saya', 'mapel-saya.index', 'mapel-saya.*'],
        ],
        default => [
            ['Dashboard', 'siswa.dashboard', 'siswa.dashboard'],
        ],
    };
@endphp

<nav x-data="{ open: false }" class="bg-brand-700 text-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Kiri: logo + menu --}}
            <div class="flex items-center">
                <a href="{{ route($home) }}" class="flex items-center gap-3 shrink-0">
                    <span class="flex items-center justify-center h-10 w-10 rounded-xl bg-white p-1">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-full w-full object-contain">
                    </span>
                    <span class="font-semibold text-lg tracking-wide">{{ config('app.name') }}</span>
                </a>

                <div class="hidden md:flex md:items-center md:gap-1 md:ms-8">
                    @foreach ($menu as $item)
                        @if (isset($item['children']))
                            @php
                                $grupAktif = collect($item['children'])->contains(fn ($c) => request()->routeIs($c[2]));
                            @endphp
                            <div class="relative" x-data="{ o: false }" @click.outside="o = false">
                                <button @click="o = !o" type="button"
                                    class="inline-flex items-center gap-1 px-3 py-2 rounded-lg text-sm font-medium transition
                                    {{ $grupAktif ? 'bg-brand-800 text-white' : 'text-red-100 hover:bg-brand-600 hover:text-white' }}">
                                    {{ $item['label'] }}
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <div x-show="o" style="display: none;"
                                    class="absolute left-0 mt-2 w-52 rounded-xl bg-white text-gray-700 shadow-lg ring-1 ring-black/5 py-1 z-50">
                                    @foreach ($item['children'] as $c)
                                        <a href="{{ route($c[1]) }}"
                                            class="block px-4 py-2 text-sm hover:bg-brand-50 hover:text-brand-700 {{ request()->routeIs($c[2]) ? 'font-semibold text-brand-700 bg-brand-50' : '' }}">
                                            {{ $c[0] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ route($item[1]) }}"
                                class="px-3 py-2 rounded-lg text-sm font-medium transition
                                {{ request()->routeIs($item[2]) ? 'bg-brand-800 text-white' : 'text-red-100 hover:bg-brand-600 hover:text-white' }}">
                                {{ $item[0] }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Kanan: profil --}}
            <div class="hidden md:flex md:items-center">
                <div class="relative" x-data="{ o: false }" @click.outside="o = false">
                    <button @click="o = !o" type="button" class="flex items-center gap-3 rounded-xl px-2 py-1 hover:bg-brand-600 transition">
                        <span class="flex items-center justify-center h-9 w-9 rounded-full bg-white text-brand-700 font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                        <span class="text-left leading-tight">
                            <span class="block text-sm font-medium">{{ $user->name }}</span>
                            <span class="block text-xs text-red-200">{{ $roleLabel }}</span>
                        </span>
                    </button>
                    <div x-show="o" style="display: none;"
                        class="absolute right-0 mt-2 w-48 rounded-xl bg-white text-gray-700 shadow-lg ring-1 ring-black/5 py-1 z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-brand-50 hover:text-brand-700">Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm hover:bg-brand-50 hover:text-brand-700">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Hamburger (HP) --}}
            <div class="flex items-center md:hidden">
                <button @click="open = !open" type="button" class="p-2 rounded-lg hover:bg-brand-600 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" style="display: none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menu HP --}}
    <div x-show="open" style="display: none;" class="md:hidden border-t border-brand-600">
        <div class="px-4 py-3 space-y-1">
            @foreach ($menu as $item)
                @if (isset($item['children']))
                    <div class="pt-2 text-xs uppercase tracking-wider text-red-200">{{ $item['label'] }}</div>
                    @foreach ($item['children'] as $c)
                        <a href="{{ route($c[1]) }}"
                            class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs($c[2]) ? 'bg-brand-800' : 'hover:bg-brand-600' }}">
                            {{ $c[0] }}
                        </a>
                    @endforeach
                @else
                    <a href="{{ route($item[1]) }}"
                        class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs($item[2]) ? 'bg-brand-800' : 'hover:bg-brand-600' }}">
                        {{ $item[0] }}
                    </a>
                @endif
            @endforeach
        </div>
        <div class="px-4 py-3 border-t border-brand-600">
            <div class="font-medium">{{ $user->name }}</div>
            <div class="text-xs text-red-200 mb-2">{{ $roleLabel }}</div>
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-sm hover:bg-brand-600">Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full text-left px-3 py-2 rounded-lg text-sm hover:bg-brand-600">Keluar</button>
            </form>
        </div>
    </div>
</nav>