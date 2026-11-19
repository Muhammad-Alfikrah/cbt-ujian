<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TemplateSoalExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'tipe',
            'pertanyaan',
            'opsi_a',
            'opsi_b',
            'opsi_c',
            'opsi_d',
            'opsi_e',
            'kunci',
        ];
    }

    public function array(): array
    {
        return [
            [
                'pilihan_ganda',
                'Contoh: Ibu kota Indonesia adalah...',
                'Bandung',
                'Jakarta',
                'Surabaya',
                'Medan',
                'Makassar',
                'B',
            ],
            [
                'pilihan_ganda_kompleks',
                'Contoh: Manakah yang termasuk bilangan prima?',
                '2',
                '4',
                '5',
                '9',
                '7',
                'A,C,E',
            ],
        ];
    }
}