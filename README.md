# CBT Radiata

Sistem ujian online (Computer Based Test) berbasis web dengan fitur anti-cheating dan antrean jawaban di sisi klien. Dibuat sebagai bagian dari Tugas Akhir:

**Rancang Bangun Sistem Ujian Online (CBT) Berbasis Web Terintegrasi Fitur Anti-Cheating (Tab Locker, Audio Alarm, dan AutoKick) dan Client-Side Queueing**

## Fitur

**Super Admin**
- Kelola mapel, rombel, guru, dan siswa (termasuk import siswa dari Excel)
- Kelola penugasan guru ke mapel
- Pantau pelanggaran dan beri keputusan (Izinkan lanjut / Mulai ulang) dengan riwayat audit
- Kelola token ujian

**Guru**
- Buat ujian dan soal (pilihan ganda, soal kompleks), bank soal, import soal
- Duplikasi ujian
- Rekap nilai dan detail jawaban siswa

**Siswa**
- Masuk ujian dengan token
- Mengerjakan soal dengan urutan acak
- Jawaban tersimpan lewat antrean lokal (IndexedDB), dikirim ulang otomatis jika koneksi bermasalah

**Anti-cheating**
- Tab Locker: meninggalkan halaman ujian terdeteksi
- Audio Alarm
- AutoKick: pelanggaran langsung menyelesaikan sesi siswa

## Teknologi

- Laravel 10, PHP 8.4
- MySQL 8
- Blade, Alpine.js, Tailwind CSS, Vite
- Laravel Breeze (autentikasi)
- maatwebsite/excel

## Instalasi

```bash
git clone https://github.com/Muhammad-Alfikrah/cbt-ujian.git
cd cbt-ujian
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `db_cbt_ujian`, lalu atur koneksi database di file `.env`. Setelah itu:

```bash
php artisan migrate
npm run build
php artisan serve
```

Untuk pengembangan, jalankan `npm run dev` bersama `php artisan serve`.

## Catatan

- Aplikasi sudah diuji lapangan pada satu kelas (22 siswa). Hasil ini tidak menjamin performa pada jumlah pengguna yang jauh lebih besar.
- Daftar batasan sistem ada di dokumen laporan Tugas Akhir.
- File `.env`, backup database, dan data siswa tidak disertakan di repositori ini.