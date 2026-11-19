<?php

namespace App\Http\Controllers;

use App\Models\Ujian;
use App\Models\SesiUjian;
use App\Models\Jawaban;
use App\Models\LogPelanggaran;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Mapel;
use App\Models\Rombel;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UjianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ujians = Ujian::where('guru_id', auth()->id())
            ->orderBy('jadwal_mulai', 'desc')
            ->get();

        return view('guru.ujian.index', compact('ujians'));
    }

    public function create()
    {
        $user = auth()->user();
        $mapelTerkunci = $user->mapelAktif()
            ->where('mapel.id', (int) request('mapel_id'))
            ->first();

        if (! $mapelTerkunci) {
            return redirect()
                ->route('mapel-saya.index')
                ->with('error', 'Buat ujian lewat salah satu mapel kamu.');
        }


        $rombels = $user->rombelAktif()
            ->where('rombel.mapel_id', $mapelTerkunci->id)
            ->orderBy('nama_rombel')
            ->get();

        return view('guru.ujian.create', compact('mapelTerkunci', 'rombels'));
    }

    public function store(Request $request)
    {
        $validated = $this->validasiUjian($request);
        $validated['guru_id'] = auth()->id();
        $validated['status'] = 'draft';

        Ujian::create($validated);

        return redirect()->route('mapel-saya.ujian', $validated['mapel_id'])
            ->with('success', 'Ujian berhasil dibuat.');
    }

        public function show(string $id)
        {
            $ujian = Ujian::where('guru_id', auth()->id())->with('soal')->findOrFail($id);

            return view('guru.ujian.show', compact('ujian'));
        }

    public function edit(string $id)
    {
        $user = auth()->user();
        $ujian = Ujian::where('guru_id', $user->id)->findOrFail($id);

        $mapelTerkunci = $user->mapelAktif()
            ->where('mapel.id', $ujian->mapel_id)
            ->first();

        if (! $mapelTerkunci) {
            return redirect()
                ->route('mapel-saya.index')
                ->with('error', 'Mapel ujian ini tidak lagi kamu ampu.');
        }


        $rombels = $user->rombelAktif()
            ->where('rombel.mapel_id', $mapelTerkunci->id)
            ->orderBy('nama_rombel')
            ->get();

        return view('guru.ujian.edit', compact('ujian', 'mapelTerkunci', 'rombels'));
    }

    public function update(Request $request, string $id)
    {
        $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($id);

        $request->merge(['mapel_id' => $ujian->mapel_id]);

        $validated = $this->validasiUjian($request, true);

        $ujian->update($validated);

        return redirect()->route('mapel-saya.ujian', $validated['mapel_id'])
            ->with('success', 'Ujian berhasil diperbarui.');
    }

        public function destroy(string $id)
        {
            $ujian = Ujian::where('guru_id', auth()->id())->findOrFail($id);
            $mapelId = $ujian->mapel_id;
            $ujian->delete();

            return redirect()->route('mapel-saya.ujian', $mapelId)->with('success', 'Ujian berhasil dihapus.');
        }

    public function rekapNilai(string $id)
    {
        $ujian = Ujian::where('guru_id', auth()->id())->with('soal')->findOrFail($id);
        $totalSoal = $ujian->soal->count();

        $sesiList = SesiUjian::where('ujian_id', $ujian->id)->get();

        $rekap = $sesiList->map(function ($sesi) use ($ujian, $totalSoal) {
            $siswa = User::find($sesi->siswa_id);

            $totalSkor = (float) Jawaban::where('siswa_id', $sesi->siswa_id)
                ->whereIn('soal_id', $ujian->soal->pluck('id'))
                ->sum('skor');
            $logPelanggaran = LogPelanggaran::where('siswa_id', $sesi->siswa_id)
                ->where('ujian_id', $ujian->id);

            $jumlahPelanggaran = (clone $logPelanggaran)->count();

            $kenaPelanggaran = (clone $logPelanggaran)
                ->where('waktu_kejadian', '>=', $sesi->waktu_mulai)
                ->exists();

            return (object) [
                'siswa'            => $siswa,
                'skor'             => rtrim(rtrim(number_format($totalSkor, 2, '.', ''), '0'), '.'),
                'total_soal'       => $totalSoal,
                'status_sesi'      => $sesi->status,
                'kena_pelanggaran' => $kenaPelanggaran,
                'jumlah_pelanggaran' => $jumlahPelanggaran,
            ];
        });

        return view('guru.ujian.rekap', compact('ujian', 'rekap'));
    }

    public function detailSiswa(string $id, string $siswa)
    {
        $ujian = Ujian::where('guru_id', auth()->id())->with('soal')->findOrFail($id);
        $siswaModel = User::findOrFail($siswa);

        $jawabanPerSoal = $ujian->soal->map(function ($soal) use ($siswaModel) {
            $jawaban = Jawaban::where('siswa_id', $siswaModel->id)
                ->where('soal_id', $soal->id)
                ->first();

            return (object) [
                'soal'          => $soal,
                'jawaban_siswa' => $jawaban->jawaban_siswa ?? null,
                'is_benar'      => $jawaban->is_benar ?? false,
                'skor'          => (float) ($jawaban->skor ?? 0),
            ];
        });

        return view('guru.ujian.rekap-detail', compact('ujian', 'siswaModel', 'jawabanPerSoal'));
    }
        public function duplikasi(string $id)
    {
        $asli = Ujian::where('guru_id', auth()->id())->with('soal')->findOrFail($id);

        // Hanya boleh duplikasi ujian dari mapel yang diampu dan sudah dikonfirmasi
        abort_if(! auth()->user()->mapelAktif()->where('mapel.id', $asli->mapel_id)->exists(), 403);

        $baru = DB::transaction(function () use ($asli) {
            $baru = $asli->replicate();
            $baru->judul = $asli->judul . ' (Salinan)';
            $baru->status = 'draft';
            $baru->token = null; 
            $baru->save();

            foreach ($asli->soal as $soal) {
                $soalBaru = $soal->replicate();
                $soalBaru->ujian_id = $baru->id;

                // Salin juga file gambarnya supaya tidak dipakai bersama
                if ($soal->gambar_soal && Storage::disk('public')->exists($soal->gambar_soal)) {
                    $ekstensi = pathinfo($soal->gambar_soal, PATHINFO_EXTENSION);
                    $pathBaru = 'soal/' . Str::uuid() . '.' . $ekstensi;
                    Storage::disk('public')->copy($soal->gambar_soal, $pathBaru);
                    $soalBaru->gambar_soal = $pathBaru;
                }

                $soalBaru->save();
            }

            return $baru;
        });

        return redirect()->route('mapel-saya.ujian', $baru->mapel_id)
            ->with('success', 'Ujian berhasil diduplikasi sebagai draft.');
    }
    /**
 * Validasi bersama untuk store dan update.
 * Kelas TIDAK diambil dari form, selalu dari tingkat mapel.
 */
    private function validasiUjian(Request $request, bool $denganStatus = false): array
    {
        $user = auth()->user();

        // Mapel harus termasuk mapel aktif guru ini
        $mapel = $user->mapelAktif()->where('mapel.id', $request->mapel_id)->first();

        if (! $mapel) {
            throw ValidationException::withMessages([
                'mapel_id' => 'Mapel tidak valid atau bukan mapel yang kamu ampu.',
            ]);
        }

        if (! $mapel->tingkat) {
            throw ValidationException::withMessages([
                'mapel_id' => 'Mapel ini belum punya tingkat. Hubungi admin.',
            ]);
        }

        $rules = [
            'judul'          => 'required|string|max:255',
            'jadwal_mulai'   => 'required|date',
            'jadwal_selesai' => 'required|date|after:jadwal_mulai',
            'durasi_menit'   => 'required|integer|min:1',
        ];

        if ($denganStatus) {
            $rules['status'] = 'required|in:draft,aktif,selesai';
        }

        $validated = $request->validate($rules);
        $validated['mapel_id'] = $mapel->id;
        $validated['tampilkan_nilai'] = $request->boolean('tampilkan_nilai');
        $validated['kelas'] = $mapel->tingkat; // diisi server-side

        if ($mapel->jenis === 'pilihan') {
            // Rombel wajib, harus milik mapel ini DAN dipegang guru ini
            $rombelId = (int) $request->rombel_id;

            $valid = $rombelId
                && Rombel::where('id', $rombelId)->where('mapel_id', $mapel->id)->exists()
                && $user->rombelAktif()->where('rombel.id', $rombelId)->exists();

            if (! $valid) {
                throw ValidationException::withMessages([
                    'rombel_id' => 'Pilih rombel yang kamu pegang untuk mapel ini.',
                ]);
            }

            $validated['rombel_id'] = $rombelId;
        } else {
            $validated['rombel_id'] = null;
        }

        return $validated;
    }
}