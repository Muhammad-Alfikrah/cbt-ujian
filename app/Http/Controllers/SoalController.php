<?php

namespace App\Http\Controllers;

use App\Models\Soal;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\BankSoal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Ujian $ujian)
    {
        $this->authorizeUjian($ujian);
        

        $soals = $ujian->soal;

        return view('guru.soal.index', compact('ujian', 'soals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Ujian $ujian)
    {
        $this->authorizeUjian($ujian);
        $terkunci = $this->tolakJikaTerkunci($ujian);
        if ($terkunci) {
            return $terkunci;
        }

        return view('guru.soal.create', compact('ujian'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Ujian $ujian)
    {
        $this->authorizeUjian($ujian);
        $terkunci = $this->tolakJikaTerkunci($ujian);
        if ($terkunci) {
            return $terkunci;
        }

        $this->siapkanKunci($request);
        $validated = $request->validate($this->aturan($request), $this->pesan());

        if ($request->hasFile('gambar_soal')) {
            $validated['gambar_soal'] = $request->file('gambar_soal')->store('soal', 'public');
        }

        $ujian->soal()->create($validated);

        return redirect()
            ->route('ujian.soal.index', $ujian)
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Soal $soal)
    {
        $this->authorizeUjian($soal->ujian);
        $terkunci = $this->tolakJikaTerkunci($soal->ujian);
        if ($terkunci) {
            return $terkunci;
        }

        return view('guru.soal.edit', compact('soal'));
    }

    public function update(Request $request, Soal $soal)
    {
        $this->authorizeUjian($soal->ujian);
        $terkunci = $this->tolakJikaTerkunci($soal->ujian);
        if ($terkunci) {
            return $terkunci;
        }

        $this->siapkanKunci($request);
        $validated = $request->validate($this->aturan($request), $this->pesan());

        if ($request->hasFile('gambar_soal')) {
            if ($soal->gambar_soal) {
                Storage::disk('public')->delete($soal->gambar_soal);
            }
            $validated['gambar_soal'] = $request->file('gambar_soal')->store('soal', 'public');
        }

        $soal->update($validated);

        return redirect()
            ->route('ujian.soal.index', $soal->ujian)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Soal $soal)
    {
        $this->authorizeUjian($soal->ujian);
        $terkunci = $this->tolakJikaTerkunci($soal->ujian);
        if ($terkunci) {
            return $terkunci;
        }

        if ($soal->gambar_soal) {
            Storage::disk('public')->delete($soal->gambar_soal);
        }

        $soal->delete();

        return redirect()
            ->route('ujian.soal.index', $soal->ujian)
            ->with('success', 'Soal berhasil dihapus.');
    }
        /**
     * Halaman pilih soal dari bank (hanya bank milik guru untuk mapel ujian ini).
     */
    public function bank(Ujian $ujian)
    {
        $this->authorizeUjian($ujian);

        $terkunci = $this->tolakJikaTerkunci($ujian);
        if ($terkunci) {
            return $terkunci;
        }

        $banks = BankSoal::where('guru_id', auth()->id())
            ->where('mapel_id', $ujian->mapel_id)
            ->latest()
            ->get();

        return view('guru.soal.bank', compact('ujian', 'banks'));
    }

        /**
     * Salin soal terpilih dari bank ke ujian ini.
     * Soal hasil salinan berdiri sendiri; file gambar disalin jadi file baru.
     */
    public function salinDariBank(Request $request, Ujian $ujian)
    {
        $this->authorizeUjian($ujian);

        $terkunci = $this->tolakJikaTerkunci($ujian);
        if ($terkunci) {
            return $terkunci;
        }

        $request->validate([
            'soal_ids'   => 'required|array|min:1',
            'soal_ids.*' => 'integer',
        ]);

        // Hanya soal bank milik guru ini untuk mapel ujian ini yang boleh disalin
        $banks = BankSoal::where('guru_id', auth()->id())
            ->where('mapel_id', $ujian->mapel_id)
            ->whereIn('id', $request->input('soal_ids'))
            ->orderBy('id')
            ->get();

        if ($banks->isEmpty()) {
            return redirect()
                ->route('ujian.bank', $ujian)
                ->with('error', 'Soal yang dipilih tidak ditemukan di bank soal.');
        }

        $fileBaru = [];

        try {
            DB::transaction(function () use ($banks, $ujian, &$fileBaru) {
                foreach ($banks as $b) {
                    $gambar = null;

                    if ($b->gambar_soal && Storage::disk('public')->exists($b->gambar_soal)) {
                        $ext    = pathinfo($b->gambar_soal, PATHINFO_EXTENSION);
                        $gambar = 'soal/' . Str::random(40) . '.' . $ext;
                        Storage::disk('public')->copy($b->gambar_soal, $gambar);
                        $fileBaru[] = $gambar;
                    }

                    $ujian->soal()->create([
                        'tipe'          => $b->tipe,
                        'pertanyaan'    => $b->pertanyaan,
                        'gambar_soal'   => $gambar,
                        'opsi_jawaban'  => $b->opsi_jawaban,
                        'kunci_jawaban' => $b->kunci_jawaban,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            // Gagal di tengah jalan: hapus file gambar baru yang sempat tersalin
            foreach ($fileBaru as $f) {
                Storage::disk('public')->delete($f);
            }
            report($e);

            return redirect()
                ->route('ujian.bank', $ujian)
                ->with('error', 'Gagal menyalin soal. Tidak ada soal yang ditambahkan, silakan coba lagi.');
        }

        return redirect()
            ->route('ujian.soal.index', $ujian)
            ->with('success', $banks->count() . ' soal berhasil disalin dari bank soal.');
    }

        /**
     * Gabungkan kunci checkbox (array) jadi teks urut, misal ["D","B"] -> "B,D".
     */
    private function siapkanKunci(Request $request): void
    {
        $kunci = $request->input('kunci_jawaban');

        if (is_array($kunci)) {
            $kunci = array_unique($kunci);
            sort($kunci);
            $request->merge(['kunci_jawaban' => implode(',', $kunci)]);
        }
    }

    /**
     * Aturan validasi bersama untuk store() dan update().
     */
    private function aturan(Request $request): array
    {
        $kompleks = $request->input('tipe') === 'pilihan_ganda_kompleks';

        return [
            'tipe'            => 'required|in:pilihan_ganda,pilihan_ganda_kompleks',
            'pertanyaan'      => 'required|string',
            'gambar_soal'     => 'nullable|image|max:2048',
            'opsi_jawaban'    => 'required|array',
            'opsi_jawaban.A'  => 'required|string',
            'opsi_jawaban.B'  => 'required|string',
            'opsi_jawaban.C'  => 'required|string',
            'opsi_jawaban.D'  => 'required|string',
            'opsi_jawaban.E'  => 'required|string',
            'kunci_jawaban'   => [
                'required',
                'string',
                $kompleks ? 'regex:/^[A-E](,[A-E])+$/' : 'regex:/^[A-E]$/',
            ],
        ];
    }

    private function pesan(): array
    {
        return [
            'kunci_jawaban.regex' => 'Kunci jawaban tidak sesuai tipe soal (soal biasa: tepat 1 jawaban, soal kompleks: minimal 2 jawaban).',
        ];
    }

    /**
     * Pastikan ujian ini milik guru yang sedang login.
     */
    private function authorizeUjian(Ujian $ujian): void
    {
        if ($ujian->guru_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }
    }
        /**
     * Kalau ujian sudah punya sesi siswa, tolak perubahan soal.
     * Mengembalikan redirect kalau terkunci, null kalau boleh lanjut.
     */
    private function tolakJikaTerkunci(Ujian $ujian)
    {
        if ($ujian->punyaSesi()) {
            return redirect()
                ->route('ujian.soal.index', $ujian)
                ->with('error', 'Ujian sudah dikerjakan siswa, soal tidak bisa diubah.');
        }

        return null;
    }
}