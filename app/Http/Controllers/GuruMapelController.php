<?php

namespace App\Http\Controllers;

use App\Models\GuruMapel;
use App\Models\Mapel;
use App\Models\Ujian;

class GuruMapelController extends Controller
{
    public function index()
    {
        $penugasan = GuruMapel::with(['mapel', 'rombel'])
            ->where('guru_id', auth()->id())
            ->get();

        // Satu card per mapel. Untuk mapel pilihan, card memuat daftar rombel yang dipegang guru
        $kartu = $penugasan->groupBy('mapel_id')
            ->map(function ($rows) {
                return (object) [
                    'mapel'        => $rows->first()->mapel,
                    'rombels'      => $rows->pluck('rombel')->filter()->sortBy('nama_rombel')->values(),
                    'dikonfirmasi' => $rows->every(fn ($r) => $r->status === 'dikonfirmasi'),
                ];
            })
            ->sortBy(fn ($k) => $k->mapel->nama_mapel . $k->mapel->tingkat)
            ->values();

        return view('guru.mapel-saya.index', compact('kartu'));
    }

    public function konfirmasi(Mapel $mapel)
    {
        $guru = auth()->user();

        // Hanya baris penugasan milik guru ini untuk mapel tersebut
        // (mapel pilihan: semua rombel yang dipegang ikut terkonfirmasi sekaligus)
        $jumlah = GuruMapel::where('guru_id', $guru->id)
            ->where('mapel_id', $mapel->id)
            ->update(['status' => 'dikonfirmasi']);

        abort_if($jumlah === 0, 403);

        return back()->with('success', 'Mapel ' . $mapel->nama_mapel . ' berhasil dikonfirmasi.');
    }

    public function ujian(Mapel $mapel)
    {
        $guru = auth()->user();

        // Hanya boleh buka halaman mapel yang diampu dan sudah dikonfirmasi
        abort_if(! $guru->mapelAktif()->where('mapel.id', $mapel->id)->exists(), 403);

        $daftarUjian = Ujian::with('rombel')
            ->where('guru_id', $guru->id)
            ->where('mapel_id', $mapel->id)
            ->latest()
            ->get();

        return view('guru.mapel-saya.ujian', compact('mapel', 'daftarUjian'));
    }
}