<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditKeputusan;
use App\Models\Jawaban;
use App\Models\LogPelanggaran;
use App\Models\SesiUjian;
use App\Models\Ujian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminKeputusanController extends Controller
{
    public function form(string $siswa, string $ujian)
    {
        $siswaModel = User::findOrFail($siswa);
        $ujianModel = Ujian::with('mapel')->findOrFail($ujian);
        $sesi = SesiUjian::where('siswa_id', $siswaModel->id)->where('ujian_id', $ujianModel->id)->first();

        $logs = LogPelanggaran::where('siswa_id', $siswaModel->id)
            ->where('ujian_id', $ujianModel->id)
            ->orderBy('waktu_kejadian')
            ->get();

        // Sisa waktu dan status jadwal, untuk peringatan di form
        $sisaDetik = null;
        if ($sesi) {
            $batas = $sesi->waktu_mulai->copy()->addMinutes($ujianModel->durasi_menit);
            $sisaDetik = max(0, now()->diffInSeconds($batas, false));
        }
        $jadwalLewat = now()->gt($ujianModel->jadwal_selesai);
        $ujianAktif = $ujianModel->status === 'aktif';

        return view('admin.pelanggaran.keputusan', compact(
            'siswaModel', 'ujianModel', 'sesi', 'logs', 'sisaDetik', 'jadwalLewat', 'ujianAktif'
        ));
    }

    public function simpan(Request $request, string $siswa, string $ujian)
    {
        $validated = $request->validate([
            'keputusan'    => 'required|in:izinkan_lanjut,mulai_ulang',
            'alasan_admin' => 'required|string|min:5|max:1000',
        ]);

        $siswaModel = User::findOrFail($siswa);
        $ujianModel = Ujian::findOrFail($ujian);

        $logs = LogPelanggaran::where('siswa_id', $siswaModel->id)
            ->where('ujian_id', $ujianModel->id)
            ->get();

        if ($logs->isEmpty()) {
            return back()->with('error', 'Tidak ada pelanggaran untuk siswa ini di ujian ini.');
        }

        $salinan = $logs->map(fn ($l) => [
            'jenis_pelanggaran' => $l->jenis_pelanggaran,
            'waktu_kejadian'    => $l->waktu_kejadian?->format('Y-m-d H:i:s'),
        ])->values()->all();

        DB::transaction(function () use ($validated, $siswaModel, $ujianModel, $salinan) {
            $sesi = SesiUjian::where('siswa_id', $siswaModel->id)
                ->where('ujian_id', $ujianModel->id)
                ->lockForUpdate()
                ->first();

            if ($validated['keputusan'] === 'izinkan_lanjut') {
                if ($sesi) {
                    $sesi->update([
                        'status'        => 'berlangsung',
                        'waktu_selesai' => null,
                        'perlu_token'   => true,
                    ]);
                }
                // Log dihapus supaya tidak tampil di guru; salinannya aman di audit_keputusan
                LogPelanggaran::where('siswa_id', $siswaModel->id)
                    ->where('ujian_id', $ujianModel->id)
                    ->delete();
            } else {
                // Mulai ulang: jawaban dan sesi dihapus, log tetap
                $soalIds = $ujianModel->soal()->pluck('id');
                Jawaban::where('siswa_id', $siswaModel->id)->whereIn('soal_id', $soalIds)->delete();
                if ($sesi) {
                    $sesi->delete();
                }
            }

            AuditKeputusan::create([
                'admin_id'            => auth()->id(),
                'siswa_id'            => $siswaModel->id,
                'ujian_id'            => $ujianModel->id,
                'keputusan'           => $validated['keputusan'],
                'alasan_admin'        => $validated['alasan_admin'],
                'salinan_pelanggaran' => $salinan,
                'waktu_keputusan'     => now(),
            ]);
        });

        return redirect()->route('admin.pelanggaran.index')
            ->with('success', 'Keputusan untuk ' . $siswaModel->name . ' berhasil disimpan.');
    }
}