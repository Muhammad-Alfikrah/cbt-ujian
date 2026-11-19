<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Exports\TemplateSiswaExport;
use App\Imports\SiswaImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AdminImportSiswaController extends Controller
{
    public function form()
    {
        return view('admin.users.import');
    }

    public function template()
    {
        return Excel::download(new TemplateSiswaExport, 'template_import_siswa.xlsx');
    }

    public function proses(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:2048',
        ], [
            'file.required' => 'Pilih file Excel dulu.',
            'file.mimes' => 'File harus berformat .xlsx atau .xls.',
            'file.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $import = new SiswaImport();

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            return back()->withErrors([
                'file' => 'File tidak bisa dibaca. Pastikan memakai template yang disediakan.',
            ]);
        }

        if ($import->jumlahBerhasil === 0 && empty($import->errors)) {
            return back()->withErrors([
                'file' => 'Tidak ada data siswa di file. Isi template lalu coba lagi.',
            ]);
        }

        if (!empty($import->errors)) {
            return back()
                ->with('import_berhasil', $import->jumlahBerhasil)
                ->with('import_errors', $import->errors);
        }
            return redirect()->route('admin.siswa.index')
            ->with('success', $import->jumlahBerhasil . ' akun siswa berhasil diimport.');
    }
}