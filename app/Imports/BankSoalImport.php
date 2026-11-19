<?php

namespace App\Imports;

use App\Models\BankSoal;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BankSoalImport implements ToCollection, WithHeadingRow
{
    public array $errors = [];
    public int $jumlahBerhasil = 0;

    public function __construct(
        private int $guruId,
        private int $mapelId
    ) {
    }

    public function collection(Collection $rows)
    {
        $dataSiap = [];
        $hurufOpsi = ['A', 'B', 'C', 'D', 'E'];

        foreach ($rows as $index => $row) {
            $baris = $index + 2; // baris 1 = header

            // lewati baris kosong total
            if ($row->filter(fn ($v) => trim((string) $v) !== '')->isEmpty()) {
                continue;
            }

            $pertanyaan = trim((string) ($row['pertanyaan'] ?? ''));

            // lewati baris contoh bawaan template (kalau lupa dihapus guru)
            if (str_starts_with($pertanyaan, 'Contoh:')) {
                continue;
            }

            $galat = [];

            // --- Tipe ---
            $tipe = strtolower(trim((string) ($row['tipe'] ?? '')));
            if (!in_array($tipe, ['pilihan_ganda', 'pilihan_ganda_kompleks'], true)) {
                $galat[] = 'tipe harus pilihan_ganda atau pilihan_ganda_kompleks';
            }

            // --- Pertanyaan ---
            if ($pertanyaan === '') {
                $galat[] = 'pertanyaan kosong';
            }

            // --- Opsi A sampai E (semua wajib) ---
            $opsi = [];
            foreach ($hurufOpsi as $huruf) {
                $isi = trim((string) ($row['opsi_' . strtolower($huruf)] ?? ''));
                if ($isi === '') {
                    $galat[] = 'opsi_' . strtolower($huruf) . ' kosong';
                }
                $opsi[$huruf] = $isi;
            }

            // --- Kunci ---
            $kunciMentah = strtoupper(str_replace(' ', '', (string) ($row['kunci'] ?? '')));
            $kunci = null;

            if ($kunciMentah === '') {
                $galat[] = 'kunci kosong';
            } else {
                $daftar = explode(',', $kunciMentah);
                $valid = count($daftar) === count(array_unique($daftar))
                    && count(array_diff($daftar, $hurufOpsi)) === 0;

                if (!$valid) {
                    $galat[] = 'kunci hanya boleh huruf A-E tanpa dobel (contoh B atau A,C,E)';
                } elseif ($tipe === 'pilihan_ganda' && count($daftar) !== 1) {
                    $galat[] = 'tipe pilihan_ganda kuncinya harus 1 huruf';
                } elseif ($tipe === 'pilihan_ganda_kompleks' && count($daftar) < 2) {
                    $galat[] = 'tipe pilihan_ganda_kompleks kuncinya minimal 2 huruf';
                } else {
                    sort($daftar);
                    $kunci = implode(',', $daftar);
                }
            }

            if (!empty($galat)) {
                $this->errors[] = "Baris $baris: " . implode('; ', $galat);
            } else {
                $dataSiap[] = [
                    'guru_id'        => $this->guruId,
                    'mapel_id'       => $this->mapelId,
                    'tipe'           => $tipe,
                    'pertanyaan'     => $pertanyaan,
                    'opsi_jawaban'   => $opsi,
                    'kunci_jawaban'  => $kunci,
                ];
            }
        }

        DB::transaction(function () use ($dataSiap) {
            foreach ($dataSiap as $d) {
                BankSoal::create($d);
            }
        });

        $this->jumlahBerhasil = count($dataSiap);
    }
}