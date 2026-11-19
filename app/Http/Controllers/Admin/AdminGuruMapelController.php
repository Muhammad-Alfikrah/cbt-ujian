<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuruMapel;
use App\Models\Mapel;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminGuruMapelController extends Controller
{
    public function index(Request $request)
    {
        $tingkat = in_array($request->query('tingkat'), ['X', 'XI', 'XII'])
            ? $request->query('tingkat')
            : 'X';

        $mapels = Mapel::where('tingkat', $tingkat)
            ->with(['rombel' => fn ($q) => $q->orderBy('nama_rombel')])
            ->orderBy('jenis')
            ->orderBy('nama_mapel')
            ->get();

        // Kunci: "m{id mapel}" untuk penugasan umum, "r{id rombel}" untuk penugasan pilihan
        $penugasan = GuruMapel::with('guru')
            ->whereIn('mapel_id', $mapels->pluck('id'))
            ->get()
            ->keyBy(fn ($p) => $p->rombel_id ? 'r' . $p->rombel_id : 'm' . $p->mapel_id);

        $gurus = User::where('role', 'guru')->orderBy('name')->get();

        return view('admin.guru-mapel.index', compact('tingkat', 'mapels', 'penugasan', 'gurus'));
    }

    // Mapel umum/agama: 1 mapel 1 guru (rombel_id kosong)
    public function simpan(Request $request, Mapel $mapel)
    {
        if ($mapel->jenis !== 'umum') {
            return back()->with('error', 'Mapel pilihan ditugaskan per rombel, bukan per mapel.');
        }

        $guruId = $this->ambilGuruId($request);

        if (!$guruId) {
            $this->lepas($mapel->id, null);
            return back()->with('success', 'Penugasan guru untuk mapel ini dilepas.');
        }

        $pesan = $this->tugaskan($mapel->id, null, $guruId);

        return back()->with('success', $pesan);
    }

    // Mapel pilihan: 1 rombel 1 guru
    public function simpanRombel(Request $request, Rombel $rombel)
    {
        $mapel = Mapel::findOrFail($rombel->mapel_id);

        if ($mapel->jenis !== 'pilihan') {
            return back()->with('error', 'Penugasan per rombel hanya untuk mapel pilihan.');
        }

        $guruId = $this->ambilGuruId($request);

        if (!$guruId) {
            $this->lepas($mapel->id, $rombel->id);
            return back()->with('success', 'Penugasan guru untuk rombel ini dilepas.');
        }

        $pesan = $this->tugaskan($mapel->id, $rombel->id, $guruId);

        return back()->with('success', $pesan);
    }

    // Mapel pilihan: tugaskan 1 guru ke semua rombel mapel itu sekaligus
    public function simpanSemuaRombel(Request $request, Mapel $mapel)
    {
        if ($mapel->jenis !== 'pilihan') {
            return back()->with('error', 'Fitur ini hanya untuk mapel pilihan.');
        }

        $guruId = $this->ambilGuruId($request);

        if (!$guruId) {
            return back()->with('error', 'Pilih guru dulu.');
        }

        $rombelIds = Rombel::where('mapel_id', $mapel->id)->pluck('id');

        if ($rombelIds->isEmpty()) {
            return back()->with('error', 'Mapel ini belum punya rombel.');
        }

        DB::transaction(function () use ($mapel, $rombelIds, $guruId) {
            foreach ($rombelIds as $rombelId) {
                $this->tugaskan($mapel->id, $rombelId, $guruId);
            }
        });

        return back()->with('success', 'Guru ditugaskan ke ' . $rombelIds->count() . ' rombel.');
    }

    // ---- Fungsi bantu ----

    private function ambilGuruId(Request $request): ?int
    {
        $data = $request->validate([
            'guru_id' => ['nullable', 'exists:users,id'],
        ]);

        if (empty($data['guru_id'])) {
            return null;
        }

        $guru = User::where('id', $data['guru_id'])
            ->where('role', 'guru')
            ->firstOrFail();

        return (int) $guru->id;
    }

    private function cari(int $mapelId, ?int $rombelId)
    {
        $q = GuruMapel::where('mapel_id', $mapelId);

        return $rombelId === null
            ? $q->whereNull('rombel_id')
            : $q->where('rombel_id', $rombelId);
    }

    private function lepas(int $mapelId, ?int $rombelId): void
    {
        $this->cari($mapelId, $rombelId)->delete();
    }

    private function tugaskan(int $mapelId, ?int $rombelId, int $guruId): string
    {
        $lama = $this->cari($mapelId, $rombelId)->first();

        // Guru sama: status konfirmasi jangan direset
        if ($lama && (int) $lama->guru_id === $guruId) {
            return 'Tidak ada perubahan.';
        }

        if ($lama) {
            $lama->update(['guru_id' => $guruId, 'status' => 'menunggu']);
        } else {
            GuruMapel::create([
                'guru_id'   => $guruId,
                'mapel_id'  => $mapelId,
                'rombel_id' => $rombelId,
                'status'    => 'menunggu',
            ]);
        }

        return 'Guru berhasil ditugaskan, menunggu konfirmasi dari guru.';
    }
}