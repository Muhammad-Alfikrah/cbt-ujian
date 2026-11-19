<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogPelanggaran;
use App\Models\Ujian;
use Illuminate\Http\Request;
use App\Models\AuditKeputusan;

class AdminPelanggaranController extends Controller
{
    public function index(Request $request)
    {
        // Satu baris per (siswa, ujian, jenis pelanggaran)
        $query = LogPelanggaran::with(['siswa', 'ujian.mapel', 'ujian.rombel'])
            ->selectRaw('siswa_id, ujian_id, jenis_pelanggaran, COUNT(*) as jumlah, MAX(waktu_kejadian) as waktu_terakhir')
            ->groupBy('siswa_id', 'ujian_id', 'jenis_pelanggaran')
            ->orderByDesc('waktu_terakhir');

        if ($request->filled('ujian_id')) {
            $query->where('ujian_id', $request->ujian_id);
        }

        if ($request->filled('kelas')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas', $request->kelas);
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('waktu_kejadian', $request->tanggal);
        }

        $logs = $query->paginate(25)->withQueryString();

        $daftarUjian = Ujian::orderByDesc('created_at')->get(['id', 'judul']);

        // Total semua pelanggaran per pasangan siswa + ujian
        $totalPerSiswaUjian = LogPelanggaran::selectRaw('siswa_id, ujian_id, COUNT(*) as total')
            ->whereIn('siswa_id', $logs->pluck('siswa_id'))
            ->whereIn('ujian_id', $logs->pluck('ujian_id'))
            ->groupBy('siswa_id', 'ujian_id')
            ->get()
            ->mapWithKeys(fn ($r) => [$r->siswa_id . '-' . $r->ujian_id => $r->total]);

        $kickAktif = LogPelanggaran::query()
            ->join('sesi_ujian', function ($j) {
                $j->on('sesi_ujian.siswa_id', '=', 'log_pelanggaran.siswa_id')
                  ->on('sesi_ujian.ujian_id', '=', 'log_pelanggaran.ujian_id');
            })
            ->whereColumn('log_pelanggaran.waktu_kejadian', '>=', 'sesi_ujian.waktu_mulai')
            ->whereIn('log_pelanggaran.siswa_id', $logs->pluck('siswa_id'))
            ->whereIn('log_pelanggaran.ujian_id', $logs->pluck('ujian_id'))
            ->selectRaw('log_pelanggaran.siswa_id, log_pelanggaran.ujian_id')
            ->groupBy('log_pelanggaran.siswa_id', 'log_pelanggaran.ujian_id')
            ->get()
            ->mapWithKeys(fn ($r) => [$r->siswa_id . '-' . $r->ujian_id => true]);

        $riwayat = AuditKeputusan::with(['admin', 'siswa', 'ujian'])
            ->when($request->filled('ujian_id'), fn ($q) => $q->where('ujian_id', $request->ujian_id))
            ->orderByDesc('waktu_keputusan')
            ->paginate(10, ['*'], 'riwayat_page')
            ->withQueryString();

        return view('admin.pelanggaran.index', compact('logs', 'daftarUjian', 'totalPerSiswaUjian', 'kickAktif', 'riwayat'));
    }
}