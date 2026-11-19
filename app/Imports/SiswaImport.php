<?php

namespace App\Imports;

use App\Models\Mapel;
use App\Models\Rombel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class SiswaImport implements ToCollection, WithHeadingRow
{
    public array $errors = [];
    public int $jumlahBerhasil = 0;

    public function collection(Collection $rows)
    {
        // Peta rombel: "KODE|NAMA ROMBEL" (huruf kecil) => data rombel
        $petaRombel = [];
        foreach (Rombel::with('mapel')->get() as $r) {
            if ($r->mapel) {
                $kunci = strtolower($r->mapel->kode_mapel) . '|' . strtolower(trim($r->nama_rombel));
                $petaRombel[$kunci] = ['id' => $r->id, 'mapel_id' => $r->mapel_id];
            }
        }

        // Kode mapel umum (tidak boleh muncul di kolom rombel)
        $kodeUmum = Mapel::where('jenis', 'umum')->pluck('kode_mapel')
            ->map(fn ($k) => strtolower($k))->all();

        // Email yang sudah terdaftar di database
        $emailAda = User::pluck('email')->map(fn ($e) => strtolower($e))->flip()->all();

        $nisDalamFile = [];
        $dataSiap = [];

        foreach ($rows as $index => $row) {
            $baris = $index + 2; // baris 1 = header

            // lewati baris kosong total
            if ($row->filter(fn ($v) => trim((string) $v) !== '')->isEmpty()) {
                continue;
            }

            $galat = [];
            $email = null;

            // --- NIS ---
            $nisMentah = $row['nis'] ?? '';
            if (is_string($nisMentah)) {
                $nis = trim($nisMentah);
            } elseif (is_numeric($nisMentah)) {
                $nis = sprintf('%.0f', $nisMentah);
            } else {
                $nis = '';
            }

            if ($nis === '') {
                $galat[] = 'NIS kosong';
            } elseif (!preg_match('/^[A-Za-z0-9]+$/', $nis)) {
                $galat[] = 'NIS hanya boleh huruf dan angka';
            } else {
                $email = strtolower($nis) . '@cbt.local';
                if (isset($emailAda[$email])) {
                    $galat[] = "NIS $nis sudah terdaftar di sistem";
                }elseif (isset($nisDalamFile[$nis])) {
                    $galat[] = "NIS $nis dobel dengan baris {$nisDalamFile[$nis]}";
                }
            }

            // --- Nama ---
            $nama = trim((string) ($row['nama'] ?? ''));
            if ($nama === '') {
                $galat[] = 'nama kosong';
            }

            // --- Tanggal lahir (teks 2008-04-15 atau serial number Excel) ---
            $tanggal = null;
            $tglMentah = $row['tanggal_lahir'] ?? '';
            if (is_numeric($tglMentah)) {
                try {
                    $tanggal = Carbon::instance(ExcelDate::excelToDateTimeObject($tglMentah));
                } catch (\Throwable $e) {
                    $tanggal = null;
                }
            } else {
                $teks = trim((string) $tglMentah);
                if ($teks !== '') {
                    try {
                        $parsed = Carbon::createFromFormat('Y-m-d', $teks);
                        if ($parsed && $parsed->format('Y-m-d') === $teks) {
                            $tanggal = $parsed;
                        }
                    } catch (\Throwable $e) {
                        $tanggal = null;
                    }
                }
            }
            if (!$tanggal) {
                $galat[] = 'tanggal_lahir tidak valid (format 2008-04-15)';
            }

            // --- Kelas ---
            $kelas = strtoupper(trim((string) ($row['kelas'] ?? '')));
            if (!in_array($kelas, ['X', 'XI', 'XII'], true)) {
                $galat[] = 'kelas tidak valid (isi X, XI, atau XII)';
            }

            // --- Rombel 1 sampai 4 ---
            $rombelIds = [];
            $mapelIds = [];
            for ($i = 1; $i <= 4; $i++) {
                // Tanpa kelas valid, rombel tidak bisa dicocokkan (error kelas sudah dicatat di atas)
                if (!in_array($kelas, ['X', 'XI', 'XII'], true)) {
                    break;
                }

                $sel = trim((string) ($row["rombel_$i"] ?? ''));
                if ($sel === '') {
                    continue;
                }

                $bagian = explode('|', $sel);
                if (count($bagian) !== 2) {
                    $galat[] = "rombel_$i salah format (harus KODE_MAPEL|NAMA_ROMBEL)";
                    continue;
                }

                $kode = strtolower(trim($bagian[0]));
                $namaRombel = strtolower(trim($bagian[1]));

                // Kode di file = kode dasar (mis. C1); akhiran tingkat ditambah dari kolom kelas
                $akhiran = '-' . strtolower($kelas);
                if (!str_ends_with($kode, $akhiran)) {
                    $kode .= $akhiran;
                }

                if (in_array($kode, $kodeUmum, true)) {
                    $galat[] = "rombel_$i: mapel umum tidak boleh diisi di kolom rombel";
                    continue;
                }

                $kunci = $kode . '|' . $namaRombel;
                if (!isset($petaRombel[$kunci])) {
                    $galat[] = "rombel_$i '$sel' tidak ditemukan untuk kelas $kelas (dicari: $kunci)";
                    continue;
                }

                $rombelIds[] = $petaRombel[$kunci]['id'];
                $mapelIds[] = $petaRombel[$kunci]['mapel_id'];
            }

            if (count($mapelIds) !== count(array_unique($mapelIds))) {
                $galat[] = 'tiap rombel harus dari mapel yang berbeda';
            }

            // --- Kumpulkan hasil baris ini ---
            if (!empty($galat)) {
                $this->errors[] = "Baris $baris: " . implode('; ', $galat);
            } else {
                $nisDalamFile[$nis] = $baris;
                $dataSiap[] = [
                    'name' => $nis . '_' . $nama,
                    'email' => $email,
                    'password' => $tanggal->format('Ymd'),
                    'kelas' => $kelas,
                    'rombel_ids' => $rombelIds,
                ];
            }
        }


        DB::transaction(function () use ($dataSiap) {
            foreach ($dataSiap as $d) {
                $user = new User();
                $user->name = $d['name'];
                $user->email = $d['email'];
                $user->password = Hash::make($d['password']);
                $user->role = 'siswa';
                $user->kelas = $d['kelas'];
                $user->email_verified_at = now();
                $user->save();

                $user->rombel()->sync($d['rombel_ids']);
            }
        });

        $this->jumlahBerhasil = count($dataSiap);
    }
}