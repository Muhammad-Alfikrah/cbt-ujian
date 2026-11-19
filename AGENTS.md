# AGENTS.md — CBT Radiata

CBT ujian online ber-fitur anti-cheating (Tab Locker, kick, token) untuk TA. Laravel 10 + Breeze v1.29 (Blade + Alpine + Tailwind), PHP 8.4, MySQL 8.0.30, Laragon (`D:\laragon\www\cbt-ujian`, DB `db_cbt_ujian`). Komentar, identifier, dan semua string user-facing pakai bahasa Indonesia. README.md hanya boilerplate Laravel — abaikan.

Konteks proyek lengkap (status tahap, detail desain, batasan sistem): baca `docs/konteks-proyek.md` sebelum perubahan besar. Aturan kerja tambahan di bagian akhir file ini.

## Menjalankan & build (DUA MODE)
- Ngoding: `php artisan serve` + `npm run dev` bersamaan; buka via localhost/127.0.0.1 (BUKAN IP LAN — aset dimuat dari server Vite localhost).
- Demo di HP/kelas: hentikan `npm run dev`, hapus `public/hot` jika ada, `npm run build`, `APP_DEBUG=false`, `config:clear` + `view:clear`, lalu `php artisan serve --host=0.0.0.0 --port=8000`; siswa akses `http://<IP-laptop>:8000`. Kembali ngoding: serve + `npm run dev` lagi (`public/hot` dibuat ulang otomatis), `APP_DEBUG=true`, config:clear.
- `npm run build` WAJIB diulang tiap ubah CSS/JS — kecuali blade `siswa/ujian/kerjakan.blade.php` (JS-nya inline, tidak perlu build).
- `vite.config.js`: blok `server{...}` memang dikomentari — JANGAN diubah. CSS tidak termuat? cek isi `public/hot`.
- Composer: versi ber-tanda `^` wajib dibungkus kutip di terminal.
- View tidak berubah: `php artisan view:clear` lalu Ctrl+F5.

## Test (HATI-HATI)
- `phpunit.xml` konfigurasi sqlite DIKOMENTARI → feature test (`RefreshDatabase` → `migrate:fresh`) menimpa DB nyata dari `.env`. Backup/DB scratch dulu sebelum `php artisan test`.
- Test Auth adalah kode asli Breeze; `RegistrationTest` menarget `/register` yang sengaja dihapus (akun dibuat admin/impor) — failure-nya wajar, bukan regresi. Tidak ada test coverage domain CBT.
- Formatting: `vendor/bin/pint` (default rules, tanpa pint.json). Tidak ada CI config.

## Role & routing
- `users.role` string: `super_admin` | `guru` | `siswa` (role Waka Kurikulum digabung ke `super_admin`). Dijaga middleware `role:` (`CheckRole`, 403 "Akses ditolak."), bukan gate/policy.
- `/dashboard` redirect per role. Admin: prefix `admin.`, resource `guru`/`siswa` di-bound ke model `User` (parameters guru/siswa => user); endpoint status-massal/status SEBELUM resource siswa. Guru: `ujian.*` (except index), `ujian.soal` shallow, `bank-soal.*`, `mapel-saya.*`. Siswa: `siswa.ujian.*` — `jawab` throttle 120/menit, `lapor` 60/menit (jangan diperketat; dipakai burst antrean jawaban offline).
- `profile.destroy` (hapus akun sendiri) sengaja dihapus — JANGAN diaktifkan ulang (cascadeOnDelete bisa menghapus data sesi/jawaban).

## Gotcha data model
- `jawaban` berelasi via `soal_id`, BUKAN `ujian_id` (hapus jawaban satu ujian: lewat `$ujian->soal()->pluck('id')`).
- `User::mapelAktif()`/`rombelAktif()` mengembalikan query builder: cek pakai `->where('mapel.id', $id)->exists()` (bukan `->contains()`), JANGAN pakai `->pivot` dari hasilnya.
- `Ujian::token` sengaja tidak di `$fillable`; diisi otomatis di `booted()` creating via `buatToken()` (6 char tanpa 0/O/1/I, dicek unik).
- Soal di Bank Soal dan soal di ujian adalah SALINAN TERPISAH; soal yang sama boleh disalin dua kali ke ujian yang sama (sengaja).
- `log_pelanggaran.sudah_direset` ada tapi tidak dipakai (selalu false). LogPelanggaran dan SesiUjian tidak berelasi langsung — nyambung via pasangan `siswa_id` + `ujian_id`.

## Keputusan desain yang terasa bug tapi SENGAGA — jangan "perbaiki"
- Kick threshold 1x: satu lapor langsung menutup sesi. Keluar dari halaman ujian (termasuk tombol Dashboard) = pelanggaran dan kick.
- "Izinkan lanjut" tanpa kompensasi waktu; kalau jadwal sudah lewat, sesi langsung ditutup lagi oleh `kerjakan()`.
- Ganti token tidak menendang siswa yang sedang mengerjakan; token hanya dicek saat masuk/lanjut setelah keputusan (`perlu_token`).
- Status akun (aktif/lulus/nonaktif) hanya dicek saat login.
- Riwayat Keputusan Admin (`audit_keputusan`) sengaja tanpa tombol hapus di UI demi jejak audit.
- `jawab()` belum validasi status sesi/batas waktu/kepemilikan soal/token — celah dikenal, ditunda ke pengembangan lanjutan.
- Reset password guru/siswa hanya via super admin (form Edit Kelola Akun); halaman "Lupa password?" sengaja tidak mengirim email.

## Mekanisme ujian
- `SesiUjian.urutan_soal` = array ID soal teracak per siswa (JSON); halaman kerjakan mengikuti urutan ini.
- Kick aktif = ada `log_pelanggaran` dengan `waktu_kejadian >= sesi_ujian.waktu_mulai` sesi sekarang; log lebih lama = riwayat sesi sebelumnya (tanpa kolom baru).
- PG kompleks (Opsi A): jumlah centang siswa dibatasi SAMA dengan jumlah kunci; skor = benar / jumlah kunci; server menolak centang berlebih (422). Teks wajib "Pilih N jawaban yang benar." via `data-maks` di container `#opsi-jawaban`.
- DILARANG pakai `alert()`/`confirm()` di halaman ujian siswa — popup memicu `blur_window` dan siswa langsung di-kick. Konfirmasi `onsubmit="return confirm(...)"` hanya untuk halaman guru/admin.

## Pola "mapel terkunci"
- Bank Soal, impor soal, dan Buat/Edit Ujian selalu berkonteks satu mapel: mapel tampil teks + hidden mapel_id; `edit()`/`update()` memaksa mapel_id tetap; tanpa konteks mapel, redirect ke `mapel-saya.index` dengan flash `error`.

## UI
- Warna brand `brand-50..900` di `tailwind.config.js` (utama `brand-700 #AA0F17`) — jangan pakai `red-700/red-800/teal/purple` lama; pakai `brand-*`. Card: `bg-white rounded-2xl border border-gray-100 shadow-sm p-5` (tabel dibungkus `overflow-x-auto`); tombol utama `bg-brand-700 text-white hover:bg-brand-800`; badge rounded-full hijau/amber/abu/biru per status; wrapper halaman `py-6` > `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4`.
- JANGAN menaruh elemen yang dibutuhkan script (mis. timer) di dalam `<x-slot name="header">` — script ujian mencari elemen di dalam isi halaman (blok `$header` sudah dihapus dari layout).

## Struktur folder
- Controller admin (`Admin*.php`) di `app/Http/Controllers/Admin/` (namespace `App\Http\Controllers\Admin`); controller guru/siswa dan MapelController/RombelController/SuperAdminDashboardController langsung di `app/Http/Controllers/`.
- View bank soal guru di `resources/views/guru/Bank-soal/` — kapital "B" meskipun route `bank-soal` (lowercase). View import siswa masih di `admin/users/import.blade.php` — jangan dihapus foldernya.
- Impor: `app/Imports/SiswaImport.php`, `app/Exports/TemplateSiswaExport.php`, `app/Exports/TemplateSoalExport.php`; `app/Imports/BankSoalImport.php` (ToCollection + WithHeadingRow, kolom `tipe`,`pertanyaan`,`opsi_a..opsi_e`,`kunci`; baris diawali "Contoh:" dilewati; baris salah jadi peringatan).

## Cara kerja dengan Fuki (owner)
- Jawab ringkas, langsung ke inti, tanpa emoji. Penjelasan pecah bertahap; jangan asumsikan familiar istilah teknis dasar.
- Selalu sebut path file secara lengkap. Baca isi file dulu sebelum edit — jangan menebak isinya.
- Tambah file baru jangan menimpa file lain. Revisi kecil file lama: potongan "cari -> ganti" persis, sebut batas awal/akhir.
- Kriteria tes mengikuti tahap yang sedang dikerjakan; kalau Fuki bilang "lolos", lanjut ke langkah berikutnya.
