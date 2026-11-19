<?php

namespace App\Http\Controllers;

use App\Models\SesiUjian;
use App\Models\Ujian;
use Illuminate\Http\Request;
use App\Models\Jawaban;
use App\Models\Soal;
use App\Models\LogPelanggaran;

class SiswaUjianController extends Controller
{
    /**
     * Tampilkan daftar ujian yang aktif untuk siswa.
     */

    /**
     * Mulai ujian: buat sesi baru kalau belum ada.
     */
        /**
     * Cek apakah siswa yang login berhak akses ujian ini.
     * Mapel umum: semua siswa boleh. Mapel pilihan: siswa harus
     * masuk rombel yang PERSIS SAMA dengan rombel_id ujian ini.
     */
    private function cekAksesUjian(Ujian $ujian)
    {
        $kelasSiswa = auth()->user()->kelas;

        if (!$ujian->kelas || !$kelasSiswa || $ujian->kelas !== $kelasSiswa) {
            abort(403, 'Ujian ini bukan untuk kelas kamu.');
        }


        if (!$ujian->mapel || $ujian->mapel->jenis === 'umum') {
            return;
        }

        $rombelSiswa = auth()->user()->rombel()->pluck('rombel.id');

        if (!$ujian->rombel_id || !$rombelSiswa->contains($ujian->rombel_id)) {
            abort(403, 'Kamu tidak terdaftar di rombel untuk ujian mapel pilihan ini.');
        }
    }
    public function mulai(Request $request, Ujian $ujian)
    {
        if ($ujian->status !== 'aktif') {
            abort(403, 'Ujian ini tidak sedang aktif.');
        }

        $this->cekAksesUjian($ujian);

        $sesi = SesiUjian::where('siswa_id', auth()->id())
            ->where('ujian_id', $ujian->id)
            ->first();

        // Cek token: wajib untuk sesi baru, dan untuk sesi yang dibuka lagi oleh admin
        $butuhToken = !$sesi || ($sesi->status === 'berlangsung' && $sesi->perlu_token);

        if ($butuhToken) {
            $tokenInput = strtoupper(trim((string) $request->input('token')));

            if ($tokenInput === '' || !hash_equals((string) $ujian->token, $tokenInput)) {
                return redirect()->route('siswa.dashboard')
                    ->with('error', 'Token salah. Minta token yang benar ke pengawas.');
            }

            // Token benar: penanda dimatikan supaya tidak diminta lagi
            if ($sesi) {
                $sesi->perlu_token = false;
                $sesi->save();
            }
        }

        // Validasi jadwal di server, hanya berlaku saat mau bikin sesi baru
        // (siswa yang sudah punya sesi berlangsung tidak boleh diblokir di tengah ujian)
        if (!$sesi) {
            if (now()->lt($ujian->jadwal_mulai)) {
                abort(403, 'Ujian belum bisa diakses, belum waktunya.');
            }

            if (now()->gt($ujian->jadwal_selesai)) {
                abort(403, 'Waktu pengerjaan ujian ini sudah berakhir.');
            }

            $urutanSoal = $ujian->soal()->pluck('id')->shuffle()->values()->all();

            $sesi = SesiUjian::create([
                'siswa_id'     => auth()->id(),
                'ujian_id'     => $ujian->id,
                'waktu_mulai'  => now(),
                'status'       => 'berlangsung',
                'urutan_soal'  => $urutanSoal,
            ]);
        }

        if ($sesi->status === 'selesai') {
            return redirect()
                ->route('siswa.dashboard')
                ->with('error', 'Kamu sudah menyelesaikan ujian ini.');
        }

        return redirect()->route('siswa.ujian.kerjakan', ['ujian' => $ujian, 'nomor' => 1]);
    }

    public function kerjakan(Ujian $ujian, $nomor = 1)
    {
        $this->cekAksesUjian($ujian);
        $sesi = SesiUjian::where('siswa_id', auth()->id())
            ->where('ujian_id', $ujian->id)
            ->first();

        if (!$sesi || $sesi->status !== 'berlangsung') {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Kamu belum memulai ujian ini atau sudah menyelesaikannya.');
        }

        if ($sesi->perlu_token) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Masukkan token ujian dulu untuk melanjutkan.');
        }

        $batasWaktu = $sesi->waktu_mulai->copy()->addMinutes($ujian->durasi_menit);

        if (now()->greaterThanOrEqualTo($batasWaktu)) {
            $sesi->update(['status' => 'selesai', 'waktu_selesai' => now()]);
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Waktu ujian sudah habis.');
        }

        $urutanSoalIds = $sesi->urutan_soal ?? $ujian->soal()->pluck('id')->all();
        $totalSoal = count($urutanSoalIds);

        $nomor = max(1, min((int) $nomor, $totalSoal));
        $soalId = $urutanSoalIds[$nomor - 1];
        $soal = Soal::findOrFail($soalId);

        $jawabanTersimpan = Jawaban::where('siswa_id', auth()->id())
            ->where('soal_id', $soal->id)
            ->value('jawaban_siswa');


        $soalSudahDijawabIds = Jawaban::where('siswa_id', auth()->id())
            ->whereIn('soal_id', $urutanSoalIds)
            ->pluck('soal_id')
            ->all();

        $daftarSoal = collect($urutanSoalIds)->map(function ($id, $index) use ($soalSudahDijawabIds) {
            return [
                'nomor'         => $index + 1,
                'soal_id'       => $id,
                'sudah_dijawab' => in_array($id, $soalSudahDijawabIds),
            ];
        })->all();

        $sisaDetik = now()->diffInSeconds($batasWaktu);

        return view('siswa.ujian.kerjakan', compact(
            'ujian', 'soal', 'nomor', 'totalSoal', 'jawabanTersimpan', 'sisaDetik', 'daftarSoal'
        ));
    }

    public function jawab(Request $request, Ujian $ujian)
    {
        $validated = $request->validate([
            'soal_id'        => 'required|exists:soal,id',
            'jawaban_siswa'  => ['required', 'string', 'regex:/^[A-E](,[A-E])*$/'],
        ]);

        $soal = Soal::findOrFail($validated['soal_id']);

        // Rapikan jawaban: buang duplikat, urutkan (supaya "D,B" sama dengan "B,D")
        $pilihan = array_unique(explode(',', $validated['jawaban_siswa']));
        sort($pilihan);

        // Soal pilihan ganda biasa hanya boleh 1 jawaban
        $tipe = $soal->tipe ?? 'pilihan_ganda';
        if ($tipe === 'pilihan_ganda' && count($pilihan) !== 1) {
            return response()->json(['status' => 'error', 'message' => 'Soal ini hanya boleh satu jawaban'], 422);
        }

        // Hitung skor
        if ($tipe === 'pilihan_ganda_kompleks') {
            $kunci  = array_unique(explode(',', (string) $soal->kunci_jawaban));

            // Opsi A: jumlah centang tidak boleh lebih dari jumlah kunci
            if (count($pilihan) > count($kunci)) {
                return response()->json(['status' => 'error', 'message' => 'Jumlah pilihan melebihi jumlah jawaban yang diminta'], 422);
            }

            $benar  = count(array_intersect($pilihan, $kunci));
            $skor   = $benar / max(count($kunci), 1);
        } else {
            $skor = ($pilihan[0] === $soal->kunci_jawaban) ? 1 : 0;
        }

        $skor = round($skor, 2);

        Jawaban::updateOrCreate(
            [
                'siswa_id' => auth()->id(),
                'soal_id'  => $soal->id,
            ],
            [
                'jawaban_siswa' => implode(',', $pilihan),
                'is_benar'      => $skor == 1,
                'skor'          => $skor,
                'waktu_submit'  => now(),
            ]
        );

        return response()->json(['status' => 'ok']);
    }

    public function selesai(Request $request, Ujian $ujian)
    {
        $sesi = SesiUjian::where('siswa_id', auth()->id())
            ->where('ujian_id', $ujian->id)
            ->firstOrFail();

        if ($sesi->status === 'berlangsung') {
            $sesi->update([
                'status'        => 'selesai',
                'waktu_selesai' => now(),
            ]);
        }

        // Guru memilih menyembunyikan nilai: siswa hanya diberi tahu ujian sudah tersimpan
        if (! $ujian->tampilkan_nilai) {
            return redirect()
                ->route('siswa.dashboard')
                ->with('success', 'Ujian selesai! Jawabanmu sudah tersimpan.');
        }

        $totalSoal = $ujian->soal()->count();

        // Jumlahkan skor per soal (1 = benar penuh, 0-1 = parsial)
        $totalSkor = (float) Jawaban::whereIn('soal_id', $ujian->soal()->pluck('id'))
            ->where('siswa_id', auth()->id())
            ->sum('skor');

        // Buang nol di belakang koma: 2.50 jadi 2.5, 2.00 jadi 2
        $skorTampil = rtrim(rtrim(number_format($totalSkor, 2, '.', ''), '0'), '.');

        return redirect()
            ->route('siswa.dashboard')
            ->with('success', "Ujian selesai! Skor kamu: {$skorTampil} / {$totalSoal}");
    }
        public function laporPelanggaran(Request $request, Ujian $ujian)
    {
        $validated = $request->validate([
            'jenis_pelanggaran' => 'required|string|max:255',
        ]);

        $sesi = SesiUjian::where('siswa_id', auth()->id())
            ->where('ujian_id', $ujian->id)
            ->first();

        if (!$sesi || $sesi->status !== 'berlangsung') {
            return response()->json(['status' => 'diabaikan'], 200);
        }

        LogPelanggaran::create([
            'siswa_id'          => auth()->id(),
            'ujian_id'          => $ujian->id,
            'jenis_pelanggaran' => $validated['jenis_pelanggaran'],
            'waktu_kejadian'    => now(),
            'sudah_direset'     => false,
        ]);

        // Threshold 1x, langsung kick tanpa toleransi
        $sesi->update([
            'status'        => 'selesai',
            'waktu_selesai' => now(),
        ]);

        return response()->json([
            'status'         => 'dikick',
            'redirect'       => route('siswa.dashboard'),
        ]);
    }
}