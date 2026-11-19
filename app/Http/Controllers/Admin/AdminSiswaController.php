<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminSiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::siswa()->with('rombel.mapel');

        if ($request->filled('q')) {
            $kata = $request->q;
            $query->where(function ($w) use ($kata) {
                $w->where('name', 'like', "%{$kata}%")
                  ->orWhere('email', 'like', "%{$kata}%");
            });
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        if ($request->filled('status')) {
            $query->status($request->status);
        }

        if ($request->filled('rombel_id')) {
            $query->whereHas('rombel', function ($r) use ($request) {
                $r->where('rombel.id', $request->rombel_id);
            });
        }

        $siswas = $query->orderBy('kelas')->orderBy('name')->paginate(25)->withQueryString();
        $rombels = Rombel::with('mapel')->orderBy('mapel_id')->orderBy('nama_rombel')->get();

        return view('admin.siswa.index', compact('siswas', 'rombels'));
    }

    public function create()
    {
        $rombels = Rombel::with('mapel')->orderBy('mapel_id')->orderBy('nama_rombel')->get();

        return view('admin.siswa.create', compact('rombels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'kelas' => 'required|in:X,XI,XII',
            'rombel_id_1' => ['nullable', Rule::exists('rombel', 'id')],
            'rombel_id_2' => ['nullable', Rule::exists('rombel', 'id')],
            'rombel_id_3' => ['nullable', Rule::exists('rombel', 'id')],
            'rombel_id_4' => ['nullable', Rule::exists('rombel', 'id')],
        ]);

        $rombelIds = $this->kumpulkanRombelIds($validated);

        if ($pesan = $this->cekRombel($rombelIds, $validated['kelas'])) {
            return back()->withErrors(['rombel_id_1' => $pesan])->withInput();
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'siswa',
            'kelas' => $validated['kelas'],
            'status' => 'aktif',
            'email_verified_at' => now(),
        ]);

        $user->rombel()->sync($rombelIds);

        return redirect()->route('admin.siswa.index')->with('success', 'Akun siswa berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->pastikanSiswa($user);

        $rombels = Rombel::with('mapel')->orderBy('mapel_id')->orderBy('nama_rombel')->get();
        $rombelUser = $user->rombel()->pluck('rombel.id')->toArray();

        return view('admin.siswa.edit', compact('user', 'rombels', 'rombelUser'));
    }

    public function update(Request $request, User $user)
    {
        $this->pastikanSiswa($user);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'kelas' => 'required|in:X,XI,XII',
            'status' => 'required|in:aktif,lulus,nonaktif',
            'rombel_id_1' => ['nullable', Rule::exists('rombel', 'id')],
            'rombel_id_2' => ['nullable', Rule::exists('rombel', 'id')],
            'rombel_id_3' => ['nullable', Rule::exists('rombel', 'id')],
            'rombel_id_4' => ['nullable', Rule::exists('rombel', 'id')],
        ]);

        $rombelIds = $this->kumpulkanRombelIds($validated);

        if ($pesan = $this->cekRombel($rombelIds, $validated['kelas'])) {
            return back()->withErrors(['rombel_id_1' => $pesan])->withInput();
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->kelas = $validated['kelas'];
        $user->status = $validated['status'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();
        $user->rombel()->sync($rombelIds);

        return redirect()->route('admin.siswa.index')->with('success', 'Akun siswa berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->pastikanSiswa($user);

        $user->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Akun siswa berhasil dihapus.');
    }

    // Ubah status satu siswa dari daftar
    public function ubahStatus(Request $request, User $user)
    {
        $this->pastikanSiswa($user);

        $validated = $request->validate([
            'status' => 'required|in:aktif,lulus,nonaktif',
        ]);

        $user->status = $validated['status'];
        $user->save();

        return back()->with('success', 'Status ' . $user->name . ' diubah menjadi ' . $validated['status'] . '.');
    }

    // Ubah status semua siswa di satu kelas sekaligus (mis. semua kelas XII jadi lulus)
    public function statusMassal(Request $request)
    {
        $validated = $request->validate([
            'kelas' => 'required|in:X,XI,XII',
            'status' => 'required|in:aktif,lulus,nonaktif',
        ]);

        $jumlah = User::siswa()
            ->where('kelas', $validated['kelas'])
            ->update(['status' => $validated['status']]);

        return back()->with('success', $jumlah . ' siswa kelas ' . $validated['kelas'] . ' diubah menjadi ' . $validated['status'] . '.');
    }

    private function pastikanSiswa(User $user): void
    {
        if ($user->role !== 'siswa') {
            abort(403, 'Akun ini bukan akun siswa.');
        }
    }

    private function kumpulkanRombelIds(array $validated): array
    {
        return array_values(array_filter([
            $validated['rombel_id_1'] ?? null,
            $validated['rombel_id_2'] ?? null,
            $validated['rombel_id_3'] ?? null,
            $validated['rombel_id_4'] ?? null,
        ]));
    }

    // Mengembalikan pesan error, atau null kalau rombel valid
    private function cekRombel(array $rombelIds, string $kelas): ?string
    {
        if (empty($rombelIds)) {
            return null;
        }

        if (count($rombelIds) !== count(array_unique($rombelIds))) {
            return 'Rombel yang sama dipilih lebih dari sekali.';
        }

        $rombels = Rombel::with('mapel')->whereIn('id', $rombelIds)->get();

        if ($rombels->pluck('mapel_id')->unique()->count() !== $rombels->count()) {
            return 'Tiap rombel pilihan harus dari mapel yang berbeda.';
        }

        foreach ($rombels as $rombel) {
            if ($rombel->mapel->tingkat !== $kelas) {
                return 'Rombel ' . $rombel->mapel->nama_mapel . ' - ' . $rombel->nama_rombel
                    . ' bukan untuk kelas ' . $kelas . '.';
            }
        }

        return null;
    }
}