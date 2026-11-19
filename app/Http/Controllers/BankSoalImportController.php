<?php

namespace App\Http\Controllers;

use App\Exports\TemplateSoalExport;
use App\Imports\BankSoalImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Ujian;
use App\Models\Mapel;

class BankSoalImportController extends Controller
{
    public function form(Request $request)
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
                ->with('error', 'Buka Import lewat Bank Soal salah satu mapel kamu.');
        }

        return view('guru.bank-soal.import', compact('mapelTerkunci', 'ujian', 'mapelAsal'));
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

    public function template()
    {
        return Excel::download(new TemplateSoalExport, 'template_import_soal.xlsx');
    }

    public function proses(Request $request)
    {
        $request->validate([
            'mapel_id' => 'required|integer',
            'file'     => 'required|file|mimes:xlsx,xls|max:2048',
        ], [
            'mapel_id.required' => 'Pilih mapel dulu.',
            'file.required'     => 'Pilih file Excel dulu.',
            'file.mimes'        => 'File harus berformat .xlsx atau .xls.',
            'file.max'          => 'Ukuran file maksimal 2 MB.',
        ]);

        // Pengaman server: mapel harus yang diampu dan sudah dikonfirmasi guru ini
        $mapelValid = auth()->user()->mapelAktif()
            ->where('mapel.id', (int) $request->mapel_id)
            ->exists();

        if (!$mapelValid) {
            return back()->withErrors([
                'mapel_id' => 'Mapel tidak valid atau belum kamu konfirmasi.',
            ])->withInput($request->only('mapel_id'));
        }

        $import = new BankSoalImport(auth()->id(), (int) $request->mapel_id);

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            return back()->withErrors([
                'file' => 'File tidak bisa dibaca. Pastikan memakai template yang disediakan.',
            ])->withInput($request->only('mapel_id'));
        }

        if ($import->jumlahBerhasil === 0 && empty($import->errors)) {
            return back()->withErrors([
                'file' => 'Tidak ada soal di file. Isi template lalu coba lagi.',
            ])->withInput($request->only('mapel_id'));
        }

        if (!empty($import->errors)) {
            return back()
                ->with('import_berhasil', $import->jumlahBerhasil)
                ->with('import_errors', $import->errors)
                ->withInput($request->only('mapel_id'));
        }

        return redirect()
            ->route('bank-soal.index', array_filter([
                'mapel_id'   => (int) $request->mapel_id,
                'ujian_id'   => $this->ujianAsal($request)?->id,
                'dari_mapel' => (int) $request->mapel_id,
            ]))
            ->with('success', $import->jumlahBerhasil . ' soal berhasil diimport ke Bank Soal.');
    }
}