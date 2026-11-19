<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\Rombel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RombelController extends Controller
{
    public function index()
    {
        $rombels = Rombel::with('mapel')
            ->withCount('siswa')
            ->get()
            ->sortBy([
                ['mapel.tingkat', 'asc'],
                ['mapel.nama_mapel', 'asc'],
                ['nama_rombel', 'asc'],
            ])
            ->values();

        return view('admin.rombel.index', compact('rombels'));
    }

    public function create()
    {
        $mapels = Mapel::where('jenis', 'pilihan')
            ->orderBy('tingkat')
            ->orderBy('nama_mapel')
            ->get();

        return view('admin.rombel.create', compact('mapels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'mapel_id' => ['required', Rule::exists('mapel', 'id')->where('jenis', 'pilihan')],
            'nama_rombel' => [
                'required', 'string', 'max:100',
                Rule::unique('rombel', 'nama_rombel')->where('mapel_id', $request->mapel_id),
            ],
        ]);

        Rombel::create($data);

        return redirect()->route('admin.rombel.index')
            ->with('success', 'Rombel berhasil ditambahkan.');
    }

    public function edit(Rombel $rombel)
    {
        $mapels = Mapel::where('jenis', 'pilihan')
            ->orderBy('tingkat')
            ->orderBy('nama_mapel')
            ->get();

        return view('admin.rombel.edit', compact('rombel', 'mapels'));
    }

    public function update(Request $request, Rombel $rombel)
    {
        $data = $request->validate([
            'mapel_id' => ['required', Rule::exists('mapel', 'id')->where('jenis', 'pilihan')],
            'nama_rombel' => [
                'required', 'string', 'max:100',
                Rule::unique('rombel', 'nama_rombel')
                    ->where('mapel_id', $request->mapel_id)
                    ->ignore($rombel->id),
            ],
        ]);

        $rombel->update($data);

        return redirect()->route('admin.rombel.index')
            ->with('success', 'Rombel berhasil diperbarui.');
    }

    public function destroy(Rombel $rombel)
    {
        $rombel->delete();

        return redirect()->route('admin.rombel.index')
            ->with('success', 'Rombel berhasil dihapus.');
    }
    public function salin(Request $request)
    {
        $data = $request->validate([
            'dari' => ['required', Rule::in(['X', 'XI', 'XII'])],
            'ke' => ['required', Rule::in(['X', 'XI', 'XII']), 'different:dari'],
        ]);

        $disalin = 0;
        $dilewati = 0;
        $tanpaPasangan = 0;

        // Transaction: kalau ada yang gagal di tengah jalan, semua dibatalkan
        DB::transaction(function () use ($data, &$disalin, &$dilewati, &$tanpaPasangan) {
            $sumber = Mapel::where('jenis', 'pilihan')
                ->where('tingkat', $data['dari'])
                ->with('rombel')
                ->get();

            foreach ($sumber as $mapelSumber) {
                // C1-X -> kode dasar "C1" -> cari "C1-XI" di tingkat tujuan
                $kodeTujuan = Str::beforeLast($mapelSumber->kode_mapel, '-') . '-' . $data['ke'];

                $mapelTujuan = Mapel::where('jenis', 'pilihan')
                    ->where('tingkat', $data['ke'])
                    ->where('kode_mapel', $kodeTujuan)
                    ->first();

                if (! $mapelTujuan) {
                    if ($mapelSumber->rombel->isNotEmpty()) {
                        $tanpaPasangan++;
                    }
                    continue;
                }

                foreach ($mapelSumber->rombel as $rombelSumber) {
                    // firstOrCreate: kalau nama sudah ada di mapel tujuan, tidak dibuat ulang
                    $rombelBaru = Rombel::firstOrCreate([
                        'mapel_id' => $mapelTujuan->id,
                        'nama_rombel' => $rombelSumber->nama_rombel,
                    ]);

                    $rombelBaru->wasRecentlyCreated ? $disalin++ : $dilewati++;
                }
            }
        });

        $pesan = "{$disalin} rombel disalin, {$dilewati} dilewati (sudah ada).";
        if ($tanpaPasangan > 0) {
            $pesan .= " {$tanpaPasangan} mapel tidak punya pasangan di tingkat {$data['ke']}.";
        }

        return redirect()->route('admin.rombel.index')->with('success', $pesan);
    }
}