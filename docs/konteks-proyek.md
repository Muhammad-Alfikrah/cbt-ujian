# Konteks Proyek — CBT Radiata (ringkasan panjang, untuk konteks chat/agent baru)

> Disimpan otomatis dari ringkasan owner (Fuki). Update terakhir isi: 26 Okt 2026.
> Status T1-T6, T7A, T7B, T8, dan perbaikan soal pilihan ganda kompleks (Opsi A) SELESAI & DITES. Berikutnya: tanya dosen soal QA/QC, sisa bersih-bersih data tes (akun dan soal), lalu T9. Metodologi: RAD.

## STACK & SETUP

- Laravel 10.50.3 (hasil composer update patch, kompatibel) + PHP 8.4.27 (diupdate 23 Okt 2026 karena isu kerentanan) + Laragon (local dev) + MySQL 8.0.30, dikelola via phpMyAdmin 5.2.0 bawaan Laragon
- Project di D:/laragon/www/cbt-ujian, database db_cbt_ujian
- Laravel Breeze v1.29.0 (stack Blade, Alpine bawaan)
- Terminal: Git Bash/cmder (BUKAN CMD murni), sintaks bash. Constraint composer yang pakai tanda ^ harus dibungkus kutip
- Judul TA: "Rancang Bangun Sistem Ujian Online (CBT) Berbasis Web Terintegrasi Fitur Anti-Cheating (Tab Locker, Audio Alarm, dan AutoKick) dan Client-Side Queueing"
- DUA MODE JALAN: (1) Ngoding di laptop: php artisan serve + npm run dev bareng, buka lewat localhost/127.0.0.1 (JANGAN lewat IP laptop, karena CSS/JS dimuat dari localhost server Vite). (2) Tes di HP / demo kelas: matikan npm run dev, hapus public/hot kalau ada, npm run build (ulangi tiap ubah JS/CSS), APP_DEBUG=false, php artisan config:clear dan view:clear, lalu php artisan serve --host=0.0.0.0 --port=8000; siswa buka http://IP-LAPTOP:8000 (IP dari ipconfig, IPv4 WiFi; laptop dan HP satu WiFi). Balik ngoding: Ctrl+C serve, jalankan lagi serve + npm run dev (public/hot dibuat ulang otomatis), kembalikan APP_DEBUG=true, config:clear. public/build boleh dibiarkan. (JS ujian siswa ada INLINE di kerjakan.blade.php, jadi ubah blade saja tidak perlu npm run build)
- Firewall Windows: popup php.exe sudah di-Allow; sebaiknya hanya centang jaringan Private. Kalau HP tidak bisa buka: cek firewall, client isolation di WiFi (solusi: hotspot HP/router sendiri), dan IP laptop yang berubah. Laptop jangan sleep saat tes
- Tes anti-cheating di laptop sering memicu pelanggaran sendiri, jadi tes alur siswa lebih nyaman di HP
- RENCANA TES KELAS: laptop user jadi server, sekitar 20 siswa (diminta ke mitra), di ruang lab komputer mitra ber-AC. Persiapan: charger tercolok, Power & Sleep "Never", tutup aplikasi berat, mode demo (npm run build, APP_DEBUG=false, config:clear, view:clear), jaringan yang dikontrol (hotspot/router sendiri), catat IP sebelum mulai, backup database dulu, gladi dengan 3-5 HP bersamaan. Alternatif lebih kuat (dibahas di T9): jalankan lewat Apache/Nginx bawaan Laragon, bukan php artisan serve
- Timezone config/app.php Asia/Makassar; APP_NAME="CBT Radiata"
- vite.config.js: blok server{...} SUDAH DIKOMENTARI pakai //, jangan diubah. Kalau tampilan aneh (CSS tidak termuat), cek isi public/hot
- Kalau perubahan view tidak kelihatan: php artisan view:clear lalu Ctrl+F5
- phpMyAdmin: tabel/kolom baru kadang tidak kelihatan sampai di-refresh (F5) dan pastikan database db_cbt_ujian yang dipilih
- Paket tambahan: maatwebsite/excel 3.1.70 TERPASANG (versi 4.x tidak cocok karena butuh Laravel 12/13)
- [PHP 8.4.27, 23 Okt 2026] Sudah dicek: php -v, php artisan about normal, import akun siswa + download template + import soal Excel LOLOS di PHP baru. Peringatan "Deprecated" panjang di Composer (Composer 2.4.1 lama; opsional composer self-update) dan di phpMyAdmin Laragon (versi lama) BUKAN error project, hanya berisik. [26 Okt 2026] php.ini error_reporting SUDAH diatur menyembunyikan Deprecated (supaya ekspor phpMyAdmin bersih). Kalau muncul lagi, cek php --ini. Opsional sebelum T9: update phpMyAdmin ke versi yang mendukung PHP 8.4 (backup folder dan config.inc.php dulu)
- BACKUP: ekspor .sql dari phpMyAdmin tanggal 23 Okt 2026 sudah dibuat dan DICEK UTUH (header bersih tanpa teks Deprecated, ada SET NAMES utf8mb4, berakhir COMMIT; dan SET @OLD_...). Simpan, jangan ditimpa (nama saran: backup_cbt_23okt2026.sql). Backup sebelum T1 juga masih disimpan sampai semua tahap selesai
- Soal huruf Jepang (hiragana/katakana/kanji) sebagai soal/opsi: didukung karena utf8mb4 (belum dites tampil di halaman siswa; saran tes: buat 1 soal di Bank Soal, salin ke ujian tes, lihat di halaman siswa). Import Excel pakai .xlsx; kalau CSV simpan "CSV UTF-8". Font Figtree tidak punya huruf Jepang, browser pakai font cadangan sistem
- STRUKTUR FOLDER CONTROLLER: AdminGuruController, AdminSiswaController, AdminUjianController, AdminImportSiswaController, AdminGuruMapelController, AdminPelanggaranController, AdminKeputusanController ada di app/Http/Controllers/Admin/ (namespace App\Http\Controllers\Admin, wajib "use App\Http\Controllers\Controller;"). MapelController, RombelController, SuperAdminDashboardController ada LANGSUNG di app/Http/Controllers/. Controller guru/siswa (BankSoalController, BankSoalImportController, SoalController, GuruMapelController, GuruDashboardController, UjianController, SiswaUjianController, SiswaDashboardController) juga langsung di app/Http/Controllers
- ROUTE AKUN ADMIN (T5): Route::resource('guru', AdminGuruController) dan Route::resource('siswa', AdminSiswaController) except show, parameters guru/siswa => 'user' (admin.guru.*, admin.siswa.*); plus PATCH admin.siswa.status dan POST admin.siswa.status-massal (didaftarkan SEBELUM resource siswa)
- VIEW AKUN (T5): resources/views/admin/guru/{index,create,edit}.blade.php dan admin/siswa/{index,create,edit}.blade.php. View import siswa MASIH di resources/views/admin/users/import.blade.php (jangan dihapus foldernya). Folder resources/views/admin/ berisi: guru, guru-mapel, mapel, pelanggaran, rombel, siswa, ujian, users
- Import siswa: app/Imports/SiswaImport.php, app/Exports/TemplateSiswaExport.php, route admin.import-siswa.form / .template / .proses
- Import soal (bank soal): app/Imports/BankSoalImport.php (ToCollection, WithHeadingRow; kolom tipe, pertanyaan, opsi_a..opsi_e, kunci; baris yang valid tetap masuk, baris salah jadi peringatan; baris diawali "Contoh:" dilewati)
- LOGIN (T5): app/Http/Requests/Auth/LoginRequest.php, Auth::attempt ditambah syarat status 'aktif'
- User model: fillable ditambah 'status'; scope guru(), siswa(), status($s)
- AKUN SUPER ADMIN: sudah ada dan bisa login
- Reset password akun guru/siswa: dilakukan super admin lewat form Edit di Kelola Guru/Siswa (sudah ada)
- [CATATAN PENTING] User::mapelAktif() mengembalikan QUERY BUILDER (bukan collection), tidak join ke pivot, tiap mapel muncul sekali. Untuk daftar pakai ->get(); cek pakai ->where('mapel.id', $id)->exists() (jangan ->contains()); ambil satu pakai ->where('mapel.id', $id)->first(). JANGAN pakai ->pivot dari hasil mapelAktif(). User::rombelAktif() juga query builder; cek pakai ->where('rombel.id', $id)->exists(); untuk filter per mapel pakai ->where('rombel.mapel_id', $id)

## ROUTE ADMIN (grup auth + role:super_admin, prefix admin, name admin.)

- dashboard, resource mapel, resource rombel + rombel.salin, guru, siswa (+status, status-massal), ujian.index, import-siswa.*, guru-mapel.* (index, simpan, rombel, semua-rombel)
- T8: GET /pelanggaran -> AdminPelanggaranController@index (admin.pelanggaran.index)
- T8: GET dan POST /pelanggaran/{siswa}/{ujian}/keputusan -> AdminKeputusanController@form / @simpan (admin.pelanggaran.keputusan.form / .simpan). {siswa} dan {ujian} id biasa, dicari manual di controller
- T8: PATCH /ujian/{ujian}/token -> AdminUjianController@gantiToken (admin.ujian.token), di bawah baris route ujian.index di routes/web.php

## ROUTE GURU (grup auth + role:guru)

- guru.dashboard; Route::resource('ujian', UjianController) except index; Route::resource('ujian.soal', SoalController)->shallow()
- ujian.rekap, ujian.rekap.detail, ujian.duplikasi
- GET/POST ujian/{ujian}/bank-soal -> SoalController@bank / @salinDariBank (ujian.bank, ujian.bank.salin)
- Route::resource('bank-soal', BankSoalController) parameters bank-soal => bankSoal, except show; bank-soal.import.form / .template / .proses (didaftarkan SETELAH resource; aman karena except show)
- mapel-saya.index, mapel-saya.konfirmasi, mapel-saya.ujian

## ROUTE SISWA

- siswa.dashboard; prefix siswa/ujian name siswa.ujian.: mulai, kerjakan/{nomor?}, jawab (throttle 120,1), selesai, lapor (throttle 60,1)

## ROUTE PROFIL

- T7B: profile.edit dan profile.update tetap; route profile.destroy (hapus akun sendiri) SENGAJA DIMATIKAN/DIHAPUS. Route password.update (ganti password) tetap. Route password.email/password.request (lupa password) masih ada di server tapi tidak berfungsi kirim email

## STRUKTUR DATABASE (kondisi TERKINI)

- users (role ENUM super_admin/guru/siswa, default siswa; kelas ENUM X/XI/XII nullable; status ENUM aktif/lulus/nonaktif default aktif). Relasi rombel(), mapelDiampu(), mapelAktif(), rombelAktif()
- mapel (kode_mapel unique max20, nama_mapel max100, tingkat ENUM X/XI/XII nullable, jenis ENUM umum/pilihan default umum, deskripsi nullable); relasi guru(), rombel(), ujian()
- rombel (mapel_id FK cascadeOnDelete, nama_rombel max100, unique(mapel_id,nama_rombel)); rombel_siswa (rombel_id, siswa_id, unique)
- guru_mapel (guru_id, mapel_id, rombel_id nullable FK cascadeOnDelete, status menunggu/dikonfirmasi). Unique mapel_id sudah dilepas. Aturan tidak-dobel dijaga controller. Model GuruMapel
- ujian (guru_id, mapel_id nullable, rombel_id nullable, kelas ENUM X/XI/XII nullable, judul, jadwal_mulai, jadwal_selesai, durasi_menit, status draft/aktif/selesai, tampilkan_nilai BOOLEAN default true, token VARCHAR(6) nullable UNIQUE). Model Ujian: fillable termasuk 'tampilkan_nilai' tetapi 'token' SENGAJA TIDAK di fillable; cast tampilkan_nilai boolean; relasi soal(), guru(), mapel(), rombel(); punyaSesi(): bool; booted() creating otomatis mengisi token kalau kosong; static buatToken() (6 karakter dari ABCDEFGHJKLMNPQRSTUVWXYZ23456789 tanpa 0/O/1/I, dicek unik). Ujian lama sudah diberi token lewat migration
- soal (ujian_id, tipe VARCHAR(30) default 'pilihan_ganda', pertanyaan, gambar_soal, opsi_jawaban JSON A-E, kunci_jawaban VARCHAR NULLABLE)
- bank_soal (guru_id, mapel_id, tipe, pertanyaan, gambar_soal, opsi_jawaban JSON, kunci_jawaban, timestamps). Model BankSoal
- jawaban (siswa_id, soal_id, jawaban_siswa, is_benar, skor decimal(3,2), waktu_submit). BERELASI LEWAT soal_id, BUKAN ujian_id (hapus jawaban satu ujian = lewat $ujian->soal()->pluck('id'))
- log_pelanggaran (siswa_id, ujian_id, jenis_pelanggaran ENUM, waktu_kejadian, sudah_direset, timestamps=false). Kolom sudah_direset ADA tapi TIDAK DIPAKAI (selalu false)
- sesi_ujian (siswa_id, ujian_id, waktu_mulai, waktu_selesai nullable, status berlangsung/selesai, urutan_soal JSON nullable, perlu_token BOOLEAN default false, unique(siswa_id,ujian_id)). Model SesiUjian: fillable dan cast boolean untuk perlu_token
- audit_keputusan: id, admin_id FK users, siswa_id FK users, ujian_id FK ujian (semua cascadeOnDelete), keputusan ENUM izinkan_lanjut/mulai_ulang, alasan_admin text, salinan_pelanggaran JSON (array of {jenis_pelanggaran, waktu_kejadian}), waktu_keputusan timestamp, timestamps. Model AuditKeputusan (relasi admin(), siswa(), ujian())
- Tidak ada relasi langsung LogPelanggaran-SesiUjian; keduanya nyambung lewat pasangan siswa_id + ujian_id
- ERD lama (9 tabel, 12 relasi) PERLU DIPERBARUI di akhir (T9): tambah bank_soal, guru_mapel (+rombel_id, tanpa unique), audit_keputusan, kolom tipe, mapel.tingkat, users.kelas, users.status, ujian.kelas, ujian.tampilkan_nilai, ujian.token, sesi_ujian.perlu_token, jawaban.skor, dst.

## KONDISI DATA MAPEL & ROMBEL

- Total 100 baris mapel lama: 33 mapel x 3 tingkat + 1 baris Pendidikan Agama (ID 5, kode A, tingkat NULL). SUDAH DIBUAT ULANG: mapel Agama per agama per tingkat (21 Okt 2026)
- Mapel lama jadi tingkat X berakhiran -X; salinan XI/XII berakhiran -XI/-XII. Semua data sekarang HANYA DATA TES
- Nama mapel "(U)" dan "(PL)" SUDAH DIRAPIKAN lewat form admin (26 Okt 2026). Kode final mapel menunggu data mitra

## POLA "MAPEL TERKUNCI" (T7A, SELESAI & DITES)

Aturan: guru yang membuka satu mapel (mis. BINDO) hanya melihat/mengerjakan mapel itu di Bank Soal, Import, Buat Ujian, dan Edit Ujian, meskipun ia mengampu mapel lain. Mapel tampil sebagai TEKS (bukan dropdown) + input hidden mapel_id. Tanpa konteks mapel, dilempar ke route mapel-saya.index dengan flash 'error' (view Mapel Saya sudah menampilkan flash 'error').

- BankSoalController::index(): mapelTerkunci ditentukan urutan: dari_mapel -> mapel dari ujian asal (ujian_id) -> mapel_id di URL (semuanya dicek lewat mapelAktif()). Soal difilter where mapel_id. Variabel $mapels tetap dikirim sebagai collect([$mapelTerkunci]) dan $mapelId supaya view tetap jalan
- BankSoalController: private mapelTerkunci(Request) (urutan sama) dipakai create(); create() mengirim $mapelTerkunci; edit() mengunci ke mapel soal itu sendiri; update() memaksa $validated['mapel_id'] = $bankSoal->mapel_id
- BankSoalImportController::form(): urutan sama, kirim $mapelTerkunci; proses() redirect sukses memakai 'dari_mapel' => (int) $request->mapel_id
- UjianController::create(): mapel dari request('mapel_id') dicek lewat mapelAktif(), rombels difilter where rombel.mapel_id; view create mengirim $mapelTerkunci dan $rombels. edit(): mapel dikunci ke mapel ujian itu. update(): $request->merge(['mapel_id' => $ujian->mapel_id]) sebelum validasiUjian. validasiUjian() tidak diubah (kelas diisi server dari tingkat mapel; rombel wajib hanya untuk mapel jenis 'pilihan')
- View guru/ujian/create dan edit: mapel teks + hidden; kolom Rombel hanya muncul untuk mapel jenis 'pilihan'; kolom Kelas terisi dari $mapelTerkunci->tingkat
- Konsekuensi desain: Bank Soal tidak bisa dibuka tanpa konteks mapel (menu Bank Soal di dashboard guru sudah dihapus sejak T6)

## SOAL PILIHAN GANDA KOMPLEKS, OPSI A (SELESAI & DITES, 26 Okt 2026)

Latar: rumus lama (benar - salah)/jumlah kunci membuat kunci B,C dengan jawaban B,D bernilai 0 padahal seharusnya 0,5. Rumus lama dulu dibuat supaya siswa tidak bisa centang semua opsi. KEPUTUSAN: soal kompleks DIPERTAHANKAN, memakai Opsi A.

- Aturan: jumlah centang siswa dibatasi SAMA DENGAN jumlah kunci; skor = benar / jumlah kunci. Contoh kunci B,C: B,C = 1; B saja = 0,5; B,D = 0,5; D,E = 0. Centang semua mustahil
- Server: SiswaUjianController::jawab() menolak (422, status error) kalau jumlah pilihan > jumlah kunci; skor = $benar / max(count($kunci), 1); is_benar = (skor == 1)
- Tampilan siswa (siswa/ujian/kerjakan.blade.php): variabel $jumlahKunci = max(1, jumlah kunci unik); teks "Pilih N jawaban yang benar."; container #opsi-jawaban punya data-maks (N untuk kompleks, 1 untuk biasa); JS di handler change menolak centang berlebih dengan radio.checked = false (TANPA alert/confirm)
- PELAJARAN: jangan pakai alert()/popup di halaman ujian siswa, karena bisa memicu blur_window lalu siswa langsung di-kick
- Validasi kunci kompleks minimal 2 huruf (A-E, tanpa dobel) sudah ada di tiga jalur masuk soal: SoalController (regex), BankSoalController (array min:2), BankSoalImport (minimal 2 huruf); tidak ada celah di server
- Teks petunjuk guru diperjelas ("jumlah yang dicentang menentukan Pilih N dan batas centang siswa") di guru/soal/create, guru/soal/edit, guru/bank-soal/_form (dipakai Tambah dan Edit bank), dan guru/bank-soal/import (cara import, baris kunci)
- Soal yang sudah dijawab siswa dengan rumus lama: tidak ada data riil (semua data tes)

## MEKANISME KICK (hasil cek kode SiswaUjianController)

- laporPelanggaran(): validasi jenis_pelanggaran hanya required|string|max:255; kalau sesi tidak ada/bukan berlangsung -> diabaikan. Satu laporan = buat 1 baris log_pelanggaran + sesi_ujian.status='selesai' + waktu_selesai=now(). Threshold 1x, TIDAK menghitung jumlah log. Tidak ada kolom penanda "di-kick" khusus
- Jadi log selalu berarti kick. Kick AKTIF = ada log dengan waktu_kejadian >= sesi_ujian.waktu_mulai (sesi saat ini). Log lebih lama dari waktu_mulai sesi = riwayat sesi sebelumnya. Aturan ini tanpa kolom baru
- kerjakan(): batas waktu = waktu_mulai + durasi_menit; kalau lewat, sesi langsung diselesaikan. Kalau sesi->perlu_token true, redirect ke dashboard dengan error "Masukkan token ujian dulu untuk melanjutkan." (penjaga akses lewat URL langsung)
- mulai(Request $request, Ujian $ujian): cek status aktif, cekAksesUjian (kelas + rombel), cari sesi; CEK TOKEN: butuhToken = !sesi || (sesi berlangsung && perlu_token); token input di-trim + uppercase, dibandingkan hash_equals dengan ujian->token; salah -> redirect dashboard dengan error "Token salah. Minta token yang benar ke pengawas."; benar dan sesi ada -> perlu_token di-set false dan disimpan; kalau tidak ada sesi cek jadwal lalu buat sesi (urutan_soal diacak); kalau sesi selesai -> redirect dashboard dengan error; selain itu redirect ke kerjakan nomor 1
- selesai(): menandai sesi selesai, menjumlahkan skor; kalau ujian->tampilkan_nilai false, redirect dashboard dengan pesan "Ujian selesai! Jawabanmu sudah tersimpan." tanpa skor; kalau true, pesan "Skor kamu: X / total"
- Pada Mulai ulang, siswa TIDAK langsung ter-kick lagi karena kick tidak menghitung log lama (aman)

## BATASAN SISTEM (untuk laporan, sudah diputuskan)

1. Pindah soal butuh koneksi; saat offline siswa hanya bisa jawab 1 soal yang terbuka, jawaban aman di antrean IndexedDB.
2. Endpoint jawab() belum validasi status sesi/batas waktu/kepemilikan soal/token (sudah ada validasi jumlah centang kompleks), selesai() belum dicek lebih jauh, laporPelanggaran() belum validasi ENUM (nilai di luar daftar = error 500). Hanya bisa dieksploitasi lewat request manual. Ditunda jadi pengembangan lanjutan.
3. Keamanan jaringan bukan pengganti keamanan aplikasi; ancaman utama tetap siswa dari dalam.
4. Kurva Gambar 3 (Hukum Little, 140 EP vs 14 EP) masih proyeksi teoritis; tes 1 kelas hanya memvalidasi model, bukan menjamin 700 siswa lancar.
5. Password siswa dari tanggal lahir mudah ditebak teman sekelas; catat sebagai batasan (tetap di-hash). Mitigasi: siswa bisa ganti password sendiri lewat halaman Profil.
6. Soal di Bank Soal dan soal di ujian adalah SALINAN TERPISAH. Soal yang sama boleh disalin dua kali ke ujian yang sama (sengaja).
7. Penugasan guru per mapel-tingkat (umum/agama) dan per rombel (pilihan).
8. Rumus penilaian pilihan ganda kompleks (Opsi A): skor = benar / jumlah kunci, jumlah centang siswa dibatasi sama dengan jumlah kunci (teks "Pilih N jawaban"). Catat rumus ini di laporan.
9. Pembatasan akses ujian Pendidikan Agama per siswa belum ada (data mitra tidak memuat kolom agama). Ditangani lewat judul ujian jelas, jadwal per agama, pengawas. Pengembangan lanjutan: kolom agama.
10. Status akun (lulus/nonaktif) hanya dicek saat login. Pengembangan lanjutan: middleware cek status di tiap request.
11. Soal ujian terkunci SEPENUHNYA begitu ujian punya sesi siswa. Kalau typo saat ujian berjalan, guru minta super admin hapus sesi (fitur T8, Mulai ulang).
12. Import soal Excel hanya teks; soal bergambar: import teks dulu, tambah gambar lewat Edit (maks 2 MB).
13. Pada "Izinkan lanjut", waktu ujian siswa TETAP BERJALAN seperti biasa (tanpa kompensasi). Kalau batas waktu sudah lewat saat admin membuka sesi, siswa langsung diselesaikan lagi oleh kerjakan(). Pengembangan lanjutan: kolom tambahan_menit di sesi_ujian.
14. Menyembunyikan nilai hanya menghilangkan skor dari pesan setelah siswa mengumpulkan; skor tetap tersimpan dan tetap terlihat di rekap guru. Dashboard siswa memang tidak menampilkan nilai.
15. Token hanya dicek saat siswa masuk (Kerjakan) atau lanjut setelah Izinkan lanjut. Mengganti token tidak menendang siswa yang sedang mengerjakan (SUDAH DITES). Token tidak dicek ulang di jawab(). Token dipegang super admin/pengawas; guru tidak melihat token.
16. Meninggalkan halaman ujian, termasuk lewat tombol "Dashboard" di halaman ujian siswa, dihitung pelanggaran dan langsung kick (threshold 1x). Sesuai desain, DIPUTUSKAN DIBIARKAN.
17. Riwayat Keputusan Admin (audit_keputusan) SENGAJA tanpa tombol hapus di UI supaya jejak audit tidak bisa dimanipulasi; dipaginasi 10 baris per halaman. Satu-satunya cara baris hilang: hapus ujian/akun lewat cascadeOnDelete. Pengembangan lanjutan: filter per ujian/tanggal.
18. Reset password hanya lewat super admin (form Edit Kelola Guru/Siswa); halaman "Lupa password?" hanya menampilkan informasi "hubungi admin" karena email siswa (NIS@cbt.local) bukan email asli dan pengiriman email tidak diatur.
19. Guru dan siswa tidak bisa menghapus akun sendiri (fitur Hapus Akun bawaan Breeze dimatikan, route profile.destroy dihapus) supaya data sesi/jawaban tidak hilang lewat cascadeOnDelete.

Bug prioritas rendah: tombol dashboard siswa kadang perlu diklik 2x. Ide belum diputuskan: confirm() submit diganti modal custom atau tidak. Pertanyaan kecil belum diputuskan: email siswa di halaman Profil boleh diubah sendiri atau dikunci (kalau diubah, login berikutnya pakai email baru).

JAWABAN KE MITRA soal "700 siswa submit bersamaan": (1) jawaban dikirim per soal saat dijawab, saat Kumpulkan hanya kirim penanda selesai; (2) auto-submit waktu habis pakai jeda acak 0,5-4 detik; (3) kalau kiriman gagal, jawaban disimpan di IndexedDB lalu dikirim ulang tiap 5 detik. Jangan klaim "pasti kuat untuk 700 siswa", yang bisa diklaim adalah rancangannya. php artisan serve cukup untuk tes satu kelas; untuk banyak siswa butuh server yang lebih layak (bagian T9, load testing).

## STATUS FITUR (SELESAI & DITES)

- Fitur inti anti-cheating, rate limiting, akses per rombel/kelas, tes HP fisik: SELESAI
- Pilihan ganda + kompleks Opsi A (lihat bagian Soal Pilihan Ganda Kompleks); rekap nilai guru: SELESAI
- Duplikasi ujian (replicate ujian + soal, ikut menyalin tampilkan_nilai; token salinan di-set null sehingga otomatis dibuatkan token baru), card dashboard guru per mapel: SELESAI
- T1 mapel per tingkat, T2 penugasan guru, T3 ujian dan akses, T4 import akun siswa, T5 Kelola Akun Guru/Siswa + status akun, T6 Bank Soal scope mapel-tingkat + salin + pengunci soal + tambahan: SELESAI & DITES
- T7A mapel terkunci: SELESAI & DITES (17-19 Okt 2026)
- Role Waka Kurikulum digabung ke super_admin
- T8 SELESAI & DITES: 8A Pantau Pelanggaran admin (admin.pelanggaran.index, filter ujian/kelas/tanggal, pagination 25, satu baris per siswa+ujian+jenis, badge "(Nx)"); 8B kolom Total pelanggaran admin + kolom Pelanggaran di rekap guru (guru hanya melihat); dashboard admin card-based dengan array $menu di atas file; 8C keputusan super admin untuk siswa di-kick (Izinkan lanjut = sesi berlangsung + perlu_token true + semua log siswa+ujian dihapus + salinan ke audit_keputusan; Mulai ulang = jawaban dan sesi dihapus, log TIDAK dihapus; alasan wajib, DB::transaction; Riwayat Keputusan Admin di bawah tabel, paginate 10, page name riwayat_page); 8E tampil/sembunyikan nilai (ujian.tampilkan_nilai); 8E token per ujian (token 6 karakter otomatis, wajib untuk semua ujian, hanya tampil di admin, tombol Ganti Token di admin/ujian/index)
- T7B UI refresh: SELESAI & LOLOS TES (23 Okt 2026), lihat bagian berikut

## T7B UI REFRESH (SELESAI & LOLOS TES, 23 Okt 2026)

Latar: umpan balik dospem 14 Okt: "UI nya dibagusin, kelihatan banget Laravel-nya". Referensi dospem: portal Edlink POLNES versi mahasiswa (top bar berwarna, dua kolom, card dengan tab dan pencarian, badge status, sudut membulat). KEPUTUSAN: warna utama TETAP sesuai logo CBT Radiata; tidak meniru logo/branding Edlink dan fitur belajar-mengajar; UI tetap sederhana.

DESAIN SISTEM (dipakai di SEMUA view, juga untuk view baru ke depan):

- Warna brand didaftarkan di tailwind.config.js: brand-50 #FDF2F2, 100 #FBE4E5, 200 #F5C2C5, 500 #C4262E, 600 #B81820, 700 #AA0F17 (warna logo persis), 800 #8A0C12, 900 #6B090E. Jangan pakai red-700/red-800/teal/purple lama, pakai brand-*
- Latar halaman bg-gray-50; wrapper halaman: <div class="py-6"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4"> (form sempit pakai max-w-3xl); judul halaman h1 "text-xl font-semibold text-gray-800" DI DALAM ISI HALAMAN (bukan slot header); subjudul "text-sm text-gray-500"; baris judul + tombol aksi utama: <div class="flex flex-wrap items-center justify-between gap-3">
- Card: "bg-white rounded-2xl border border-gray-100 shadow-sm p-5" (tabel: overflow-hidden + pembungkus overflow-x-auto, thead bg-gray-50 text-left text-gray-600, th py-3 px-4 font-semibold, baris border-t border-gray-100 hover:bg-gray-50, sel py-3 px-4)
- Tombol (ukuran seragam px-3 py-1.5 text-sm font-medium rounded-lg): aksi UTAMA = bg-brand-700 text-white hover:bg-brand-800; aksi biasa = bg-white border border-gray-300 text-gray-700 hover:bg-gray-50; Hapus = bg-brand-50 text-brand-700 hover:bg-brand-100. Form lebar: tombol Simpan/Batal px-4 py-2 (Simpan = utama, Batal = aksi biasa). Aksi Edit/Hapus di tabel dibungkus <div class="flex items-center gap-2">
- Badge: rounded-full px-2 py-0.5 text-xs (hijau selesai/dikonfirmasi/aktif/umum, amber menunggu/berlangsung, abu berakhir/nonaktif, biru akan datang/pilihan, brand-50 untuk kunci/jumlah/kick/jenis pelanggaran)
- Flash (success, error, dan $errors->first() bila perlu): success bg-green-100 text-green-800, error bg-red-100 text-red-700, rounded-xl p-3 text-sm; peringatan terkunci/amber bg-amber-50 border-amber-200 text-amber-800. Blok flash 'error' ada di setiap halaman index admin
- Input form: rounded-lg shadow-sm border-gray-300, focus:border-brand-500 focus:ring-brand-500; checkbox/radio text-brand-700 atau accent-brand-700; kotak info: p-3 rounded-xl bg-gray-50 border border-gray-100 text-sm text-gray-600; pesan error field text-sm text-red-600 mt-1
- Link kembali kecil di atas judul (text-sm text-gray-500 hover:text-gray-800, format "&larr; Kembali ke Kelola X") hanya di halaman create/edit/form; di halaman index tidak ada link "Kembali ke Dashboard" (top bar sudah ada menu Dashboard)
- Tab: aktif = gaya aksi utama, tidak aktif = gaya aksi biasa
- Konfirmasi hapus yang memuat nama dari database pakai onsubmit="return confirm(@js('Yakin hapus akun ' . $x->name . '?'))"
- Halaman tamu (guest layout): panel gradasi "rounded-xl bg-gradient-to-br from-brand-700 to-brand-900 p-5 text-center" berisi judul putih dan subjudul text-brand-100 di dalam card putih; form di bawah panel tetap di area putih
- Logika Blade/PHP (route, nama field, old(), @error, Alpine) TIDAK diubah saat merapikan view
- Warna hijau/amber/merah pada kartu detail jawaban (benar/sebagian/salah) SENGAJA dipertahankan

YANG SELESAI & LOLOS TES:

- T7B-1: layouts/navigation.blade.php (top bar bg-brand-700, logo public/images/logo.png dalam kotak putih rounded, menu per role lewat array $menu dengan dropdown untuk admin: Data Master (Mapel, Rombel, Penugasan Guru), Akun (Kelola Guru, Kelola Siswa, Import Siswa), Ujian (Daftar Ujian, Pantau Pelanggaran); guru: Dashboard, Mapel Saya; siswa: Dashboard; profil kanan dengan inisial, dropdown Profil/Keluar; hamburger di HP). layouts/app.blade.php: meta theme-color #AA0F17, font Figtree 400-700, bg-gray-50, BLOK $header DIHAPUS
- T7B-2: siswa/dashboard.blade.php dua kolom + SiswaDashboardController
- T7B-3: semua view guru (dashboard, mapel-saya, soal, bank soal, ujian create/edit/rekap/rekap-detail)
- T7B-4 (admin): admin/dashboard, mapel, rombel, guru-mapel, guru, siswa, users/import, ujian/index, pelanggaran/index (tag <tr> dobel dihapus, colspan 8, paginasi $logs dengan pengaman instanceof Paginator), dan view form keputusan pelanggaran (LOLOS)
- Profil: profile/edit.blade.php (judul "Profil", dua card, wrapper max-w-3xl), partials update-profile-information-form (tag button dobel diperbaiki) dan update-password-form (error bag updatePassword dijaga) ditulis ulang, teks Indonesia. Hapus Akun DIHILANGKAN: @include delete-user-form dihapus dari edit.blade.php, route profile.destroy dimatikan; file delete-user-form.blade.php dibiarkan tidak terpakai
- Halaman tamu: layouts/guest.blade.php (latar bg-gray-50, logo gambar, card rounded-2xl), welcome.blade.php, auth/login.blade.php, auth/forgot-password.blade.php (jadi halaman informasi "hubungi admin" dengan tombol kembali ke login), auth/confirm-password.blade.php: semua pakai desain baru. reset-password dan verify-email tidak dipakai, dilewati

PELAJARAN PENTING (insiden 21 Okt 2026): setelah header di layout dihapus, timer di siswa/ujian/kerjakan.blade.php (yang ada di dalam <x-slot name="header">) ikut hilang, dan script ujian berhenti total. Sudah DIPERBAIKI (judul + timer dipindah ke isi halaman). ATURAN: jangan taruh elemen yang dibutuhkan script di dalam slot header.

## LANGKAH SELANJUTNYA (urut)

1. Tanya dosen soal dokumen QA dan QC (format/contoh, dan apakah bagian laporan TA atau dokumen terpisah). Dosen hanya menyinggung sekilas; bahan mentahnya ada di hasil tes tiap tahap dan T9
2. Sisa bersih-bersih data tes (TODO kecil di bawah)
3. T9: perbarui ERD, tes 1 kelas (20 siswa, lab mitra), UAT mitra, load testing (termasuk opsi Apache/Nginx Laragon), update phpMyAdmin (opsional); tipe soal lain (essay/isian/gambar) hanya kalau diputuskan lanjut. Catat rumus kompleks Opsi A di laporan

TODO kecil (yang belum):

- Hapus akun sisa tes (NIS 1234567890, 0123, 0124, akun tes per-case, akun tes T4, T5; siswa tes "upin"; akun tes import 23 Okt) lewat Kelola Akun
- Hapus soal tes di Bank Soal dan soal tes hasil salin di ujian tes (termasuk soal kompleks tes 26 Okt)

(SUDAH SELESAI: mapel Agama dibuat ulang per agama per tingkat, view Mapel Saya menampilkan flash 'error', spasi enctype di guru/soal/create.blade.php, nama mapel "(U)"/"(PL)" dirapikan, sisa mapel tes TES-X/XI/XII dan mapel/rombel/guru tes T7B-4 dibersihkan, baris tes di log_pelanggaran/audit_keputusan/sesi_ujian dan ujian tes duplikasi dibersihkan, php.ini error_reporting sudah menyembunyikan Deprecated)

## CARA KERJA DENGAN FUKI (owner)

- Penjelasan dipecah bertahap satu langkah per satu; masih belajar, jangan asumsikan familiar istilah teknis dasar (jelaskan dengan analogi sederhana)
- Jawaban jangan terlalu panjang; langsung ke inti, tanpa emoji
- Kode dikirim sebagai blok inline siap salin (bukan file); selalu sebutkan path file dengan jelas
- FILE BARU: isi lengkap siap tempel, dan tekankan "buat file BARU, jangan menimpa file lain" (pernah terjadi view baru tertempel menimpa guru/bank-soal/index.blade.php, sudah dipulihkan). FILE YANG SUDAH ADA: revisi kecil kasih potongan (cari bagian -> ganti, sebutkan baris mana, pastikan teks yang dicari memang ada di file; jangan memberi teks hasil-ubah sebagai teks yang dicari); revisi besar boleh isi lengkap. Kalau user bingung potongan "tambah atau ganti", kasih satu method/blok utuh pengganti
- Saat meminta ganti method, sebutkan batas awal dan akhir yang persis (method di atas dan di bawahnya), lalu minta user cek method lain di file tetap ada (pernah terjadi method store ikut terhapus). Kalau error "method does not exist", minta isi file controller hasil edit
- JANGAN menebak isi file yang belum dikirim: baca isi file asli dulu sebelum memberi potongan atau menulis ulang. Chat baru TIDAK melihat kode yang ditulis di chat lama. Kalau ada error Blade/PHP setelah tempel, baca file hasil edit dulu sebelum memperbaiki
- Kalau user kirim file, cek dulu apakah itu file yang diminta (user pernah salah kirim file atau lupa melampirkan isinya). Sebut dengan jelas file mana yang SUDAH dibahas supaya tidak diminta ulang
- Kriteria tes harus sesuai tahap yang sedang dikerjakan (jangan mencampur tes tahap lain). Kalau user bilang tes berhasil / "lolos" / "anggap tesnya berhasil kalau tidak ada keluhan" atau langsung mengirim file berikutnya, lanjut ke langkah berikutnya
- User kadang pakai paket data (wifi bermasalah): hemat token, jawaban ringkas
