@php
    $s = $bankSoal ?? null;
    $ujian = $ujian ?? null;
    $mapelAsal = $mapelAsal ?? null;

    // Kunci lama bisa berupa string "B,D" (dari DB) atau array (dari old() setelah gagal validasi)
    $kunciLama = old('kunci_jawaban', $s->kunci_jawaban ?? '');
    $kunciLama = is_array($kunciLama)
        ? $kunciLama
        : array_values(array_filter(explode(',', (string) $kunciLama)));
@endphp

<div x-data="{ tipe: '{{ old('tipe', $s->tipe ?? 'pilihan_ganda') }}' }">

    @if ($ujian)
        <input type="hidden" name="ujian_id" value="{{ $ujian->id }}">
    @endif
    @if ($mapelAsal)
        <input type="hidden" name="dari_mapel" value="{{ $mapelAsal->id }}">
    @endif

    {{-- Mapel (terkunci) --}}
    <div class="mb-5 p-3 rounded-xl bg-gray-50 border border-gray-100">
        <p class="text-xs text-gray-500">Mapel</p>
        <p class="text-base font-semibold text-gray-800">
            {{ $mapelTerkunci->nama_mapel }}{{ $mapelTerkunci->tingkat ? ' - Kelas ' . $mapelTerkunci->tingkat : '' }}
        </p>
        <input type="hidden" name="mapel_id" value="{{ $mapelTerkunci->id }}">
        <x-input-error :messages="$errors->get('mapel_id')" class="mt-2" />
    </div>

    {{-- Tipe Soal --}}
    <div class="mb-5">
        <x-input-label for="tipe" value="Tipe Soal" />
        <select id="tipe" name="tipe" x-model="tipe"
            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">
            <option value="pilihan_ganda">Pilihan Ganda (1 jawaban benar)</option>
            <option value="pilihan_ganda_kompleks">Pilihan Ganda Kompleks (lebih dari 1 jawaban benar)</option>
        </select>
        <x-input-error :messages="$errors->get('tipe')" class="mt-2" />
    </div>

    {{-- Pertanyaan --}}
    <div class="mb-5">
        <x-input-label for="pertanyaan" value="Pertanyaan" />
        <textarea id="pertanyaan" name="pertanyaan" rows="4"
            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('pertanyaan', $s->pertanyaan ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('pertanyaan')" class="mt-2" />
    </div>

    {{-- Gambar --}}
    <div class="mb-5">
        <x-input-label for="gambar_soal" value="Gambar Soal (opsional, maks 2 MB)" />
        @if (!empty($s?->gambar_soal))
            <img src="{{ asset('storage/' . $s->gambar_soal) }}" class="mt-2 mb-2 max-h-40 rounded-lg border">
            <p class="text-xs text-gray-500 mb-1">Pilih file baru hanya jika ingin mengganti gambar ini.</p>
        @endif
        <input id="gambar_soal" name="gambar_soal" type="file" accept="image/*"
            class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-lg">
        <x-input-error :messages="$errors->get('gambar_soal')" class="mt-2" />
    </div>

    {{-- Opsi Jawaban A-E --}}
    <div class="mb-5">
        <x-input-label value="Opsi Jawaban" />
        @foreach (['A', 'B', 'C', 'D', 'E'] as $huruf)
            <div class="mt-2">
                <x-input-label for="opsi_{{ $huruf }}" value="Opsi {{ $huruf }}" />
                <x-text-input id="opsi_{{ $huruf }}" name="opsi_jawaban[{{ $huruf }}]" type="text"
                    class="mt-1 block w-full focus:border-brand-500 focus:ring-brand-500"
                    value="{{ old('opsi_jawaban.' . $huruf, $s->opsi_jawaban[$huruf] ?? '') }}" />
                <x-input-error :messages="$errors->get('opsi_jawaban.' . $huruf)" class="mt-1" />
            </div>
        @endforeach
    </div>

    {{-- Kunci Jawaban --}}
    <div class="mb-6">
        <x-input-label value="Kunci Jawaban" />

        {{-- Soal biasa: pilih satu --}}
        <div class="flex gap-4 mt-1" x-show="tipe === 'pilihan_ganda'">
            @foreach (['A', 'B', 'C', 'D', 'E'] as $huruf)
                <label class="flex items-center gap-1">
                    <input type="radio" name="kunci_jawaban" value="{{ $huruf }}" class="accent-brand-700"
                        :disabled="tipe !== 'pilihan_ganda'"
                        {{ count($kunciLama) === 1 && $kunciLama[0] === $huruf ? 'checked' : '' }}>
                    {{ $huruf }}
                </label>
            @endforeach
        </div>

        {{-- Soal kompleks: centang beberapa --}}
        <div x-show="tipe === 'pilihan_ganda_kompleks'" style="display: none;">
            <div class="flex gap-4 mt-1">
                @foreach (['A', 'B', 'C', 'D', 'E'] as $huruf)
                    <label class="flex items-center gap-1">
                        <input type="checkbox" name="kunci_jawaban[]" value="{{ $huruf }}" class="accent-brand-700"
                            :disabled="tipe !== 'pilihan_ganda_kompleks'"
                            {{ in_array($huruf, $kunciLama) ? 'checked' : '' }}>
                        {{ $huruf }}
                    </label>
                @endforeach
            </div>
            <p class="text-xs text-gray-500 mt-1">Centang minimal 2 jawaban yang benar. Jumlah yang kamu centang menentukan petunjuk di layar siswa (misal 2 dicentang = "Pilih 2 jawaban") dan membatasi berapa opsi yang boleh dipilih siswa.</p>
        </div>

        <x-input-error :messages="$errors->get('kunci_jawaban')" class="mt-2" />
        <x-input-error :messages="$errors->get('kunci_jawaban.*')" class="mt-2" />
    </div>

    <div class="flex gap-2">
        <button type="submit"
            class="px-4 py-2 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 transition">Simpan</button>
        <a href="{{ route('bank-soal.index', ['mapel_id' => $mapelTerkunci->id, 'ujian_id' => $ujian?->id, 'dari_mapel' => $mapelAsal?->id]) }}"
            class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Batal</a>
    </div>

</div>