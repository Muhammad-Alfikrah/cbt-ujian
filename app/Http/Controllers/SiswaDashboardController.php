<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Ujian;
use App\Models\SesiUjian;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        $rombelIds = auth()->user()->rombel()->pluck('rombel.id');
        $kelasSiswa = auth()->user()->kelas;

        $ujians = Ujian::where('status', 'aktif')
            ->whereNotNull('kelas')
            ->where('kelas', $kelasSiswa)
            ->where(function ($query) use ($rombelIds) {
                $query->whereHas('mapel', function ($q) {
                    $q->where('jenis', 'umum');
                })
                ->orWhereIn('rombel_id', $rombelIds);
            })
            ->with(['guru', 'mapel'])
            ->orderBy('jadwal_mulai')
            ->get();

        $sesiSiswa = SesiUjian::where('siswa_id', auth()->id())
            ->pluck('status', 'ujian_id');

        $sesiPerluToken = SesiUjian::where('siswa_id', auth()->id())
            ->where('perlu_token', true)
            ->pluck('ujian_id')
            ->all();

        $sekarang = now();

        // Status tampilan tiap ujian (tidak disimpan ke database)
        $ujians->each(function ($u) use ($sesiSiswa, $sekarang) {
            $sesi = $sesiSiswa[$u->id] ?? null;

            if ($sesi === 'selesai') {
                $status = 'selesai';
            } elseif ($sesi === 'berlangsung') {
                $status = 'berlangsung';
            } elseif ($sekarang->lt(Carbon::parse($u->jadwal_mulai))) {
                $status = 'akan_datang';
            } elseif ($sekarang->gt(Carbon::parse($u->jadwal_selesai))) {
                $status = 'berakhir';
            } else {
                $status = 'tersedia';
            }

            $u->status_tampil = $status;
        });

        // Panel kiri atas: ujian yang jadwal mulainya minggu ini
        $awalMinggu = $sekarang->copy()->startOfWeek();
        $akhirMinggu = $sekarang->copy()->endOfWeek();
        $ujianMingguIni = $ujians->filter(function ($u) use ($awalMinggu, $akhirMinggu) {
            return Carbon::parse($u->jadwal_mulai)->between($awalMinggu, $akhirMinggu);
        })->values();

        // Panel kiri bawah: yang masih bisa/harus dikerjakan
        $perluDikerjakan = $ujians->filter(function ($u) {
            return in_array($u->status_tampil, ['berlangsung', 'tersedia']);
        })->values();

        return view('siswa.dashboard', compact(
            'ujians',
            'ujianMingguIni',
            'perluDikerjakan',
            'sesiPerluToken'
        ));
    }
}