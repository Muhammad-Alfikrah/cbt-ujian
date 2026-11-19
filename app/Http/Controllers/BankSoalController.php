<?php

namespace App\Http\Controllers;

use App\Models\BankSoal;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Ujian;

class BankSoalController extends Controller
{
    // Daftar soal bank untuk SATU mapel (terkunci dari penanda dari_mapel, ujian asal, atau mapel_id)
    public function index(Request $request)
    {
        $ujian = $this->ujianAsal($request);
        $mapelAsal = $this->mapelAsal($request);

        $mapelTerkunci = $mapelAsal;
        if (! $mapelTerkunci && $ujian && $ujian->mapel_id) {
            $mapelTerkunci = auth()->user()->mapelAktif()
                ->where('mapel.id', $ujian->mapel_id)
                ->first();
        }


        if (! $mapelTerkunci && $request->filled('mapel_id')) {
            $mapelTerkunci = auth()->user()->mapelAktif()
                ->where('mapel.id', (int) $request->query('mapel_id'))
                ->first();
        }


        if (! $mapelTerkunci) {
            return redirect()
                ->route('mapel-saya.index')
                ->with('error', 'Buka Bank Soal lewat salah satu mapel kamu.');
        }

        $mapelId = $mapelTerkunci->id;
        $mapels = collect([$mapelTerkunci]);

        $soals = BankSoal::with('mapel')
            ->where('guru_id', auth()->id())
            ->where('mapel_id', $mapelId)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('guru.bank-soal.index', compact('mapels', 'soals', 'mapelId', 'ujian', 'mapelAsal'));
    }

    public function destroy(BankSoal $bankSoal)
    {
        abort_if($bankSoal->guru_id !== auth()->id(), 403);


        if ($bankSoal->gambar_soal) {
            Storage::disk('public')->delete($bankSoal->gambar_soal);
        }

        $bankSoal->delete();

        return redirect()->back()->with('success', 'Soal dihapus dari bank soal.');
    }

    public function create(Request $request)
    {
        $mapelTerkunci = $this->mapelTerkunci($request);

        if (! $mapelTerkunci) {
            return redirect()
                ->route('mapel-saya.index')
                ->with('error', 'Buka Bank Soal lewat salah satu mapel kamu.');
        }

        $ujian = $this->ujianAsal($request);
        $mapelAsal = $this->mapelAsal($request);

        return view('guru.bank-soal.create', compact('mapelTerkunci', 'ujian', 'mapelAsal'));
    }

    public function store(Request $request)
    {
        $validated = $this->siapkanKunci(
            $request->validate($this->aturan($request), $this->pesan())
        );

        if ($request->hasFile('gambar_soal')) {
            $validated['gambar_soal'] = $request->file('gambar_soal')->store('soal', 'public');
        }

        $validated['guru_id'] = auth()->id();

        BankSoal::create($validated);

        return redirect()
            ->route('bank-soal.index', array_filter([
                'mapel_id'   => $validated['mapel_id'],
                'ujian_id'   => $this->ujianAsal($request)?->id,
                'dari_mapel' => $this->mapelAsal($request)?->id,
            ]))
            ->with('success', 'Soal berhasil ditambahkan ke bank soal.');
    }

    public function edit(Request $request, BankSoal $bankSoal)
    {
        abort_if($bankSoal->guru_id !== auth()->id(), 403);

        // Mapel dikunci ke mapel soal itu sendiri
        $mapelTerkunci = auth()->user()->mapelAktif()
            ->where('mapel.id', $bankSoal->mapel_id)
            ->first();

        if (! $mapelTerkunci) {
            return redirect()
                ->route('mapel-saya.index')
                ->with('error', 'Mapel soal ini tidak lagi kamu ampu.');
        }

        $ujian = $this->ujianAsal($request);
        $mapelAsal = $this->mapelAsal($request);

        return view('guru.bank-soal.edit', compact('bankSoal', 'mapelTerkunci', 'ujian', 'mapelAsal'));
    }

    public function update(Request $request, BankSoal $bankSoal)
    {
        abort_if($bankSoal->guru_id !== auth()->id(), 403);

        $validated = $this->siapkanKunci($request->validate($this->aturan($request), $this->pesan()));

        if ($request->hasFile('gambar_soal')) {
            if ($bankSoal->gambar_soal) {
                Storage::disk('public')->delete($bankSoal->gambar_soal);
            }
            $validated['gambar_soal'] = $request->file('gambar_soal')->store('soal', 'public');
        }

        $validated['mapel_id'] = $bankSoal->mapel_id;

        $bankSoal->update($validated);

        return redirect()
            ->route('bank-soal.index', array_filter([
                'mapel_id'   => $bankSoal->mapel_id,
                'ujian_id'   => $this->ujianAsal($request)?->id,
                'dari_mapel' => $this->mapelAsal($request)?->id,
            ]))
            ->with('success', 'Soal bank berhasil diperbarui.');
    }

    private function ujianAsal(Request $request): ?Ujian
    {
        if (! $request->filled('ujian_id')) {
            return null;
        }

        return Ujian::where('id', $request->input('ujian_id'))
            ->where('guru_id', auth()->id())
            ->first();
    }

    private function mapelAsal(Request $request): ?Mapel
    {
        if (! $request->filled('dari_mapel')) {
            return null;
        }

        return auth()->user()->mapelAktif()
            ->where('mapel.id', (int) $request->input('dari_mapel'))
            ->first();
    }

    private function mapelTerkunci(Request $request): ?Mapel
    {
        $mapel = $this->mapelAsal($request);
        if ($mapel) {
            return $mapel;
        }

        $ujian = $this->ujianAsal($request);
        if ($ujian && $ujian->mapel_id) {
            $mapel = auth()->user()->mapelAktif()
                ->where('mapel.id', $ujian->mapel_id)
                ->first();
            if ($mapel) {
                return $mapel;
            }
        }

        if ($request->filled('mapel_id')) {
            return auth()->user()->mapelAktif()
                ->where('mapel.id', (int) $request->input('mapel_id'))
                ->first();
        }

        return null;
    }

    private function aturan(Request $request): array
    {
        $kompleks = $request->input('tipe') === 'pilihan_ganda_kompleks';

        $aturan = [
            'mapel_id' => [
                'required',
                'exists:mapel,id',
                Rule::exists('guru_mapel', 'mapel_id')
                    ->where('guru_id', auth()->id())
                    ->where('status', 'dikonfirmasi'),
            ],
            'tipe'             => ['required', Rule::in(['pilihan_ganda', 'pilihan_ganda_kompleks'])],
            'pertanyaan'       => 'required|string',
            'gambar_soal'      => 'nullable|image|max:2048',
            'opsi_jawaban'     => 'required|array',
            'opsi_jawaban.A'   => 'required|string',
            'opsi_jawaban.B'   => 'required|string',
            'opsi_jawaban.C'   => 'required|string',
            'opsi_jawaban.D'   => 'required|string',
            'opsi_jawaban.E'   => 'required|string',
        ];

        if ($kompleks) {
            // Kompleks: kunci berupa array huruf, minimal 2, tidak boleh dobel
            $aturan['kunci_jawaban']   = ['required', 'array', 'min:2'];
            $aturan['kunci_jawaban.*'] = ['in:A,B,C,D,E', 'distinct'];
        } else {
            $aturan['kunci_jawaban'] = ['required', 'in:A,B,C,D,E'];
        }

        return $aturan;
    }

    private function pesan(): array
    {
        return [
            'kunci_jawaban.required' => 'Kunci jawaban wajib dipilih.',
            'kunci_jawaban.min'      => 'Centang minimal 2 jawaban yang benar.',
        ];
    }

    // Kunci kompleks diurutkan lalu disimpan sebagai teks, misal "B,D"
    private function siapkanKunci(array $validated): array
    {
        if ($validated['tipe'] === 'pilihan_ganda_kompleks') {
            $kunci = $validated['kunci_jawaban'];
            sort($kunci);
            $validated['kunci_jawaban'] = implode(',', $kunci);
        }

        return $validated;
    }
}