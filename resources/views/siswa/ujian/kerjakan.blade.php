<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-5">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $ujian->judul }} Soal {{ $nomor }} / {{ $totalSoal }}
            </h2>
            <div id="timer" class="text-lg font-mono font-bold text-brand-700" data-sisa-detik="{{ $sisaDetik }}">
                --:--
            </div>
        </div>
    </div>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 flex flex-col-reverse lg:flex-row gap-6 items-start">

            <!-- KOLOM UTAMA: SOAL & OPSI JAWABAN -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex-1 w-full">

                <div class="mb-6 select-none" oncontextmenu="return false;">
                    <p class="text-gray-800 whitespace-pre-line">{{ $soal->pertanyaan }}</p>

                    @if ($soal->gambar_soal)
                        <img src="{{ asset('storage/' . $soal->gambar_soal) }}" class="mt-3 max-h-64 rounded border">
                    @endif
                </div>

                @php
                    $kompleks = ($soal->tipe ?? 'pilihan_ganda') === 'pilihan_ganda_kompleks';
                    $jawabanDipilih = $jawabanTersimpan ? explode(',', $jawabanTersimpan) : [];
                    $jumlahKunci = max(1, count(array_unique(explode(',', (string) $soal->kunci_jawaban))));
                @endphp

                @if ($kompleks)
                    <p class="text-sm text-gray-500 mb-2 select-none">Pilih {{ $jumlahKunci }} jawaban yang benar.</p>
                @endif

                <div id="opsi-jawaban" class="space-y-2 mb-6 select-none" data-soal-id="{{ $soal->id }}"
                    data-tipe="{{ $kompleks ? 'kompleks' : 'biasa' }}"
                    data-maks="{{ $kompleks ? $jumlahKunci : 1 }}">
                    @foreach (['A', 'B', 'C', 'D', 'E'] as $huruf)
                        @if (!empty($soal->opsi_jawaban[$huruf]))
                            <label class="flex items-center gap-2 p-2 border rounded cursor-pointer hover:bg-red-50 hover:border-red-200 transition">
                                <input type="{{ $kompleks ? 'checkbox' : 'radio' }}" name="jawaban" value="{{ $huruf }}"
                                    class="pilihan-jawaban accent-red-700"
                                    {{ in_array($huruf, $jawabanDipilih) ? 'checked' : '' }}>
                                <span>{{ $huruf }}. {{ $soal->opsi_jawaban[$huruf] }}</span>
                            </label>
                        @endif
                    @endforeach
                </div>

                <div class="flex justify-between">
                    @if ($nomor > 1)
                        <a href="{{ route('siswa.ujian.kerjakan', ['ujian' => $ujian, 'nomor' => $nomor - 1]) }}"
                            id="link-sebelumnya"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                            &larr; Sebelumnya
                        </a>
                    @else
                        <span></span>
                    @endif

                    @if ($nomor < $totalSoal)
                        <a href="{{ route('siswa.ujian.kerjakan', ['ujian' => $ujian, 'nomor' => $nomor + 1]) }}"
                            id="link-selanjutnya"
                            class="px-4 py-2 bg-red-700 text-white rounded hover:bg-red-800">
                            Selanjutnya &rarr;
                        </a>
                    @else
                        <form id="form-selesai" action="{{ route('siswa.ujian.selesai', $ujian) }}" method="POST">
                            @csrf
                            <button type="button" id="btn-selesai" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Selesai & Kumpulkan
                            </button>
                        </form>
                    @endif
                </div>

            </div>

            <!-- KOLOM SAMPING: NAVIGASI GRID SOAL -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 w-full lg:w-64 shrink-0 lg:sticky lg:top-6">
                <p class="text-sm font-medium text-gray-700 mb-3">Navigasi Soal</p>
                <div id="grid-navigasi" class="flex flex-wrap gap-2 select-none" oncontextmenu="return false;">
                    @foreach ($daftarSoal as $item)
                        <a href="{{ route('siswa.ujian.kerjakan', ['ujian' => $ujian, 'nomor' => $item['nomor']]) }}"
                            class="kotak-grid w-9 h-9 flex items-center justify-center rounded text-sm font-semibold border
                                {{ $item['nomor'] == $nomor ? 'ring-2 ring-offset-1 ring-red-700' : '' }}
                                {{ $item['sudah_dijawab'] ? 'bg-green-500 text-white border-green-600' : 'bg-blue-100 text-blue-800 border-blue-300' }}"
                            data-soal-id="{{ $item['soal_id'] }}">
                            {{ $item['nomor'] }}
                        </a>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t text-xs text-gray-500 space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded bg-blue-100 border border-blue-300 inline-block"></span>
                        Belum dijawab
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded bg-green-500 inline-block"></span>
                        Sudah dijawab
                    </div>
                </div>
            </div>

        </div>
    </div>

    <form id="form-selesai-otomatis" action="{{ route('siswa.ujian.selesai', $ujian) }}" method="POST" class="hidden">
        @csrf
    </form>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            let sedangSubmitResmi = false;
            let sedangNavigasiResmi = false;
            const ujianId = {{ $ujian->id }};

            // ===== INDEXEDDB QUEUE UNTUK AUTO-SAVE JAWABAN =====
            const DB_NAME = 'cbt_queue_db';
            const STORE_NAME = 'jawaban_pending';
            const DB_VERSION = 1;

            function bukaQueueDB() {
                return new Promise((resolve, reject) => {
                    const request = indexedDB.open(DB_NAME, DB_VERSION);
                    request.onupgradeneeded = function (event) {
                        const db = event.target.result;
                        if (!db.objectStoreNames.contains(STORE_NAME)) {
                            db.createObjectStore(STORE_NAME, { keyPath: 'key' });
                        }
                    };
                    request.onsuccess = () => resolve(request.result);
                    request.onerror = () => reject(request.error);
                });
            }

            // simpan/replace jawaban terbaru untuk 1 soal (key gabungan ujian+soal biar gak nyasar antar ujian)
            async function simpanKeQueue(soalId, jawaban) {
                const db = await bukaQueueDB();
                return new Promise((resolve, reject) => {
                    const tx = db.transaction(STORE_NAME, 'readwrite');
                    tx.objectStore(STORE_NAME).put({
                        key: ujianId + '_' + soalId,
                        ujian_id: ujianId,
                        soal_id: soalId,
                        jawaban_siswa: jawaban,
                        waktu_disimpan: Date.now(),
                    });
                    tx.oncomplete = () => resolve();
                    tx.onerror = () => reject(tx.error);
                });
            }

            async function ambilSemuaQueue() {
                const db = await bukaQueueDB();
                return new Promise((resolve, reject) => {
                    const tx = db.transaction(STORE_NAME, 'readonly');
                    const req = tx.objectStore(STORE_NAME).getAll();
                    req.onsuccess = () => resolve(req.result);
                    req.onerror = () => reject(req.error);
                });
            }

            async function hapusDariQueue(key) {
                const db = await bukaQueueDB();
                return new Promise((resolve, reject) => {
                    const tx = db.transaction(STORE_NAME, 'readwrite');
                    tx.objectStore(STORE_NAME).delete(key);
                    tx.oncomplete = () => resolve();
                    tx.onerror = () => reject(tx.error);
                });
            }

                        // hapus dari queue hanya kalau isinya masih sama dengan yang barusan terkirim
            async function hapusKalauMasihSama(item) {
                const db = await bukaQueueDB();
                return new Promise((resolve, reject) => {
                    const tx = db.transaction(STORE_NAME, 'readwrite');
                    const store = tx.objectStore(STORE_NAME);
                    const req = store.get(item.key);
                    req.onsuccess = function () {
                        const saatIni = req.result;
                        if (saatIni
                            && saatIni.waktu_disimpan === item.waktu_disimpan
                            && saatIni.jawaban_siswa === item.jawaban_siswa) {
                            store.delete(item.key);
                        }
                    };
                    tx.oncomplete = () => resolve();
                    tx.onerror = () => reject(tx.error);
                });
            }

            function jitterMs(min, max) {
                return Math.floor(Math.random() * (max - min + 1)) + min;
            }

            let sedangMemproses = false;

            // proses semua item queue milik ujian ini, kirim satu-satu dengan jeda kecil (staggered)
            async function prosesQueue() {
                if (sedangMemproses) return;
                sedangMemproses = true;

                try {
                    const semuaItem = await ambilSemuaQueue();
                    const milikUjianIni = semuaItem.filter(item => item.ujian_id === ujianId);

                    for (const item of milikUjianIni) {
                        await new Promise(r => setTimeout(r, jitterMs(100, 500)));

                        try {
                            const res = await fetch('{{ route('siswa.ujian.jawab', $ujian) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                },
                                body: JSON.stringify({
                                    soal_id: item.soal_id,
                                    jawaban_siswa: item.jawaban_siswa,
                                }),
                            });

                            if (res.ok) {
                                await hapusKalauMasihSama(item);
                            }
                            // kalau gagal (500/timeout), biarkan tetap di queue untuk dicoba lagi
                        } catch (err) {
                            // network error, biarkan di queue
                        }
                    }
                } finally {
                    sedangMemproses = false;
                }
            }

            // retry berkala tiap 5 detik + retry pas koneksi balik online + flush sisa queue saat halaman dibuka
            setInterval(prosesQueue, 5000);
            window.addEventListener('online', prosesQueue);
            prosesQueue();

            // ===== TIMER MUNDUR =====
            let sisaDetik = parseInt(document.getElementById('timer').dataset.sisaDetik, 10);
            const timerEl = document.getElementById('timer');

            function formatWaktu(detik) {
                const menit = Math.floor(detik / 60);
                const sisa = detik % 60;
                return String(menit).padStart(2, '0') + ':' + String(sisa).padStart(2, '0');
            }

            timerEl.textContent = formatWaktu(sisaDetik);

            const intervalTimer = setInterval(function () {
                sisaDetik--;

                if (sisaDetik <= 0) {
                    clearInterval(intervalTimer);
                    timerEl.textContent = '00:00';
                    finalisasiWaktuHabis();
                    return;
                }

                timerEl.textContent = formatWaktu(sisaDetik);
            }, 1000);

            // dipanggil saat waktu ujian habis: jeda acak dulu, flush queue, baru submit
            async function finalisasiWaktuHabis() {
                sedangSubmitResmi = true;
                const jedaAwal = jitterMs(500, 4000); // 0.5 - 4 detik, cegah submit bareng ratusan siswa
                await new Promise(r => setTimeout(r, jedaAwal));

                const batasWaktuFlush = Date.now() + 8000; // maksimal 8 detik nyoba flush queue
                while (Date.now() < batasWaktuFlush) {
                    await prosesQueue();
                    const sisaQueue = (await ambilSemuaQueue()).filter(item => item.ujian_id === ujianId);
                    if (sisaQueue.length === 0) break;
                    await new Promise(r => setTimeout(r, 500));
                }

                document.getElementById('form-selesai-otomatis').submit();
            }

                // ===== AUTO-SAVE JAWABAN (sekarang lewat queue, bukan fetch langsung) =====
                const opsiContainer = document.getElementById('opsi-jawaban');
                const soalId = opsiContainer.dataset.soalId;
                const radios = document.querySelectorAll('.pilihan-jawaban');

                function tandaiKotakHijau(idSoal) {
                    const kotak = document.querySelector('.kotak-grid[data-soal-id="' + idSoal + '"]');
                    if (kotak) {
                        kotak.classList.remove('bg-blue-100', 'text-blue-800', 'border-blue-300');
                        kotak.classList.add('bg-green-500', 'text-white', 'border-green-600');
                    }
                }

                radios.forEach(function (radio) {
                    radio.addEventListener('change', async function () {
                        const kompleks = opsiContainer.dataset.tipe === 'kompleks';
                        let jawaban;

                        if (kompleks) {
                            // kumpulkan semua centangan, urutkan: "B,D"
                            const dipilih = Array.from(radios)
                                .filter(r => r.checked)
                                .map(r => r.value)
                                .sort();

                            // kalau semua centang dibatalkan, kembalikan centangan ini
                            // (minimal 1 pilihan tetap ada, sama seperti radio)
                            if (dipilih.length === 0) {
                                radio.checked = true;
                                return;
                            }

                            // Opsi A: tidak boleh centang lebih dari jumlah kunci
                            const maks = parseInt(opsiContainer.dataset.maks, 10);
                            if (dipilih.length > maks) {
                                radio.checked = false;
                                return;
                            }
                            jawaban = dipilih.join(',');
                        } else {
                            jawaban = radio.value;
                        }

                        await simpanKeQueue(soalId, jawaban);
                        tandaiKotakHijau(soalId); // langsung hijau, gak nunggu server
                        prosesQueue();
                    });
                });

                (async function tandaiKotakDariQueue() {
                    const semuaItem = await ambilSemuaQueue();
                    semuaItem
                        .filter(item => item.ujian_id === ujianId)
                        .forEach(item => tandaiKotakHijau(item.soal_id));
                })();

            // ===== TOMBOL SELESAI & KUMPULKAN =====
            const btnSelesai = document.getElementById('btn-selesai');
            if (btnSelesai) {
                btnSelesai.addEventListener('click', async function () {
                    if (confirm('Yakin selesaikan ujian? Jawaban tidak bisa diubah lagi.')) {
                        sedangSubmitResmi = true;
                        await prosesQueue(); // pastikan semua jawaban tersimpan sebelum submit manual
                        document.getElementById('form-selesai').submit();
                    }
                });
            }

            // ===== TOMBOL NAVIGASI SEBELUMNYA/SELANJUTNYA =====
            const linkSebelumnya = document.getElementById('link-sebelumnya');
            const linkSelanjutnya = document.getElementById('link-selanjutnya');

            if (linkSebelumnya) {
                linkSebelumnya.addEventListener('click', function () {
                    sedangNavigasiResmi = true;
                });
            }
            if (linkSelanjutnya) {
                linkSelanjutnya.addEventListener('click', function () {
                    sedangNavigasiResmi = true;
                });
            }

            // ===== KOTAK GRID NAVIGASI SOAL =====
            document.querySelectorAll('.kotak-grid').forEach(function (kotak) {
                kotak.addEventListener('click', function () {
                    sedangNavigasiResmi = true;
                });
            });

            // ===== TAB LOCKER: disable copy/paste/klik-kanan =====
            document.addEventListener('copy', e => e.preventDefault());
            document.addEventListener('cut', e => e.preventDefault());
            document.addEventListener('paste', e => e.preventDefault());
            document.addEventListener('contextmenu', e => e.preventDefault());

            // ===== AUDIO ALARM (unlock permission dulu) =====
            const audioAlarm = new Audio('{{ asset('sounds/alarm.mp3') }}');
            let audioUnlocked = false;

            opsiContainer.addEventListener('click', function unlockAudio() {
                if (!audioUnlocked) {
                    audioAlarm.volume = 0;
                    audioAlarm.play().then(() => {
                        audioAlarm.pause();
                        audioAlarm.currentTime = 0;
                        audioAlarm.volume = 1;
                        audioUnlocked = true;
                    }).catch(() => {});
                }
            }, { once: true });

            // ===== OVERLAY SAAT KENA KICK =====
            function tampilkanOverlayKick(jenis) {
                const overlay = document.createElement('div');
                overlay.style.cssText = `
                    position: fixed; inset: 0; background: rgba(0,0,0,0.9);
                    color: white; display: flex; flex-direction: column;
                    align-items: center; justify-content: center; z-index: 9999;
                    font-size: 1.25rem; text-align: center; padding: 2rem;
                `;
                overlay.innerHTML = `
                    <p>Pelanggaran terdeteksi: ${jenis}</p>
                    <p>Kamu dikeluarkan dari ujian. Mengalihkan...</p>
                `;
                document.body.appendChild(overlay);
            }

            // ===== DETEKSI PELANGGARAN =====
            let sudahDikick = false;
            const DURASI_ALARM_MS = 7000;

            function laporPelanggaran(jenis) {
                if (sudahDikick) return;
                sudahDikick = true;

                tampilkanOverlayKick(jenis);

                let sudahRedirect = false;
                let tujuanRedirect = '{{ route('siswa.dashboard') }}';

                function eksekusiRedirect() {
                    if (sudahRedirect) return;
                    sudahRedirect = true;
                    audioAlarm.pause();
                    window.location.href = tujuanRedirect;
                }

                audioAlarm.currentTime = 0;
                audioAlarm.play().catch(() => {});
                setTimeout(eksekusiRedirect, DURASI_ALARM_MS);

                fetch('{{ route('siswa.ujian.lapor', $ujian) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ jenis_pelanggaran: jenis }),
                })
                .then(res => res.json())
                .then(data => {
                    if (data.redirect) tujuanRedirect = data.redirect;
                })
                .catch(() => {});
            }

            document.addEventListener('visibilitychange', function () {
                if (sedangSubmitResmi || sedangNavigasiResmi) return;
                if (document.hidden) {
                    laporPelanggaran('pindah_tab');
                }
            });

            window.addEventListener('blur', function () {
                if (sedangSubmitResmi || sedangNavigasiResmi) return;
                laporPelanggaran('blur_window');
            });
        });
        </script>
</x-app-layout>