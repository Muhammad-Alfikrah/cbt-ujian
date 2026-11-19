<?php

namespace App\Exports;

use App\Models\Rombel;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Illuminate\Support\Str;

class TemplateSiswaExport implements FromArray, WithHeadings, ShouldAutoSize, WithEvents
{
    private const BARIS_MAKS = 1000;

    public function headings(): array
    {
        return [
            'nis', 'nama', 'tanggal_lahir', 'kelas',
            'rombel_1', 'rombel_2', 'rombel_3', 'rombel_4',
        ];
    }

    public function array(): array
    {
        // Contoh dari mapel tingkat X saja (cocok dengan contoh siswa kelas X),
        // memakai kode dasar tanpa akhiran tingkat (C1-X menjadi C1)
        $contohRombel = Rombel::with('mapel')
            ->whereHas('mapel', fn ($q) => $q->where('tingkat', 'X'))
            ->orderBy('mapel_id')
            ->orderBy('nama_rombel')
            ->get()
            ->unique('mapel_id')
            ->take(4)
            ->map(fn ($r) => Str::beforeLast($r->mapel->kode_mapel, '-') . '|' . $r->nama_rombel)
            ->values()
            ->all();

        // Lengkapi sampai 4 kolom supaya jumlah kolom selalu sama
        $contohRombel = array_pad($contohRombel, 4, '');

        return [
            ['1234567890', 'Budi Santoso', '2008-04-15', 'X', ...$contohRombel],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                for ($baris = 2; $baris <= 1000; $baris++) {
                    $validasi = $sheet->getCell('D' . $baris)->getDataValidation();
                    $validasi->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
                    $validasi->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
                    $validasi->setAllowBlank(true);
                    $validasi->setShowInputMessage(true);
                    $validasi->setShowErrorMessage(true);
                    $validasi->setShowDropDown(true);
                    $validasi->setErrorTitle('Kelas tidak valid');
                    $validasi->setError('Pilih salah satu: X, XI, atau XII');
                    $validasi->setFormula1('"X,XI,XII"');
                }
            },
        ];
    }
}