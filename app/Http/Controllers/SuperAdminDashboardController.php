<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\Rombel;
use App\Models\Ujian;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SuperAdminDashboardController extends Controller
{
    public function index()
    {
        $totalGuru   = User::where('role', 'guru')->count();
        $totalSiswa  = User::where('role', 'siswa')->count();
        $totalUjian  = Ujian::count();
        $totalMapel  = Mapel::count();
        $totalRombel = Rombel::count();

        // Data baru untuk dashboard
        $ujianAktif = Ujian::where('status', 'aktif')->count();

        $siswaSedangUjian = DB::table('sesi_ujian as s')
            ->join('ujian as j', 'j.id', '=', 's.ujian_id')
            ->where('s.status', 'berlangsung')
            ->whereRaw('DATE_ADD(s.waktu_mulai, INTERVAL j.durasi_menit MINUTE) > NOW()')
            ->count();

        $pelanggaranHariIni = DB::table('log_pelanggaran')
            ->whereDate('waktu_kejadian', now()->toDateString())
            ->count();

        // 5 ujian aktif terdekat jadwalnya
        $daftarUjianAktif = Ujian::with(['mapel', 'guru'])
            ->where('status', 'aktif')
            ->orderBy('jadwal_mulai')
            ->take(5)
            ->get();

        // 5 pelanggaran terbaru (nama siswa + judul ujian)
        $pelanggaranTerbaru = DB::table('log_pelanggaran as l')
            ->join('users as u', 'u.id', '=', 'l.siswa_id')
            ->join('ujian as j', 'j.id', '=', 'l.ujian_id')
            ->select('u.name as siswa', 'j.judul as ujian', 'l.jenis_pelanggaran', 'l.waktu_kejadian')
            ->orderByDesc('l.waktu_kejadian')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalGuru', 'totalSiswa', 'totalUjian', 'totalMapel', 'totalRombel',
            'ujianAktif', 'siswaSedangUjian', 'pelanggaranHariIni',
            'daftarUjianAktif', 'pelanggaranTerbaru'
        ));
    }
}