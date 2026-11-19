<?php

namespace App\Http\Controllers;

use App\Models\GuruMapel;

class GuruDashboardController extends Controller
{
    public function index()
    {
        $guru = auth()->user();

        // Hanya mapel yang ditugaskan dan sudah dikonfirmasi, lengkap dengan jumlah ujian milik guru ini
        $mapels = $guru->mapelAktif()
            ->withCount(['ujian' => fn ($q) => $q->where('guru_id', $guru->id)])
            ->orderBy('nama_mapel')
            ->get();

        // Rombel yang dipegang guru (mapel pilihan), dikelompokkan per mapel
        $rombelPerMapel = $guru->rombelAktif()
            ->orderBy('nama_rombel')
            ->get()
            ->groupBy('mapel_id');

        // Pengingat: jumlah MAPEL (bukan jumlah baris) yang masih menunggu konfirmasi
        $jumlahMenunggu = GuruMapel::where('guru_id', $guru->id)
            ->where('status', 'menunggu')
            ->distinct()
            ->count('mapel_id');

        return view('guru.dashboard', compact('mapels', 'rombelPerMapel', 'jumlahMenunggu'));
    }
}