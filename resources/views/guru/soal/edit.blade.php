<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <div>
                <a href="{{ route('ujian.soal.index', $soal->ujian) }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali ke Daftar Soal</a>
                <h1 class="text-xl font-semibold text-gray-800 mt-1">Edit Soal</h1>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <form action="{{ route('soal.update', $soal) }}" method="POST" enctype="multipart/form-data"
                    x-data="{ tipe: '{{ old('tipe', $soal->tipe ?? 'pilihan_ganda') }}' }">
                    @csrf
                    @method('PUT')

                    {{-- Tipe Soal --}}
                    <div class="mb-4">
                        <x-input-label for="tipe" value="Tipe Soal" />
                        <select id="tipe" name="tipe" x-model="tipe"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-brand-500 focus:border-brand-500">
                            <option value="pilihan_ganda">Pilihan Ganda (1 jawaban benar)</option>
                            <option value="pilihan_ganda_kompleks">Pilihan Ganda Kompleks (lebih dari 1 jawaban benar)</option>
                        </select>
                        <x-input-error :messages="$errors->get('tipe')" class="mt-2" />
                    </div>

                    {{-- Pertanyaan --}}
                    <div class="mb-4">
                        <x-input-label for="pertanyaan" value="Pertanyaan" />
                        <textarea id="pertanyaan" name="pertanyaan" rows="4"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-brand-500 focus:border-brand-500">{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
                        <x-input-error :messages="$errors->get('pertanyaan')" class="mt-2" />
                    </div>

                    {{-- Gambar Soal (opsional) --}}
                    <div class="mb-4">
                        <x-input-label for="gambar_soal" value="Gambar Soal (opsional, kosongkan kalau tidak diganti)" />
                        @if ($soal->gambar_soal)
                            <div class="mt-1 mb-2">
                                <img src="{{ asset('storage/' . $soal->gambar_soal) }}" class="max-h-40 rounded-lg border border-gray-100">
                            </div>
                        @endif
                        <input id="gambar_soal" name="gambar_soal" type="file" accept="image/*"
                            class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-medium hover:file:bg-brand-100">
                        <x-input-error :messages="$errors->get('gambar_soal')" class="mt-2" />
                    </div>

                    {{-- Opsi Jawaban A-E --}}
                    <div class="mb-4">
                        <x-input-label value="Opsi Jawaban" />
                        @foreach (['A', 'B', 'C', 'D', 'E'] as $huruf)
                            <div class="mt-2">
                                <x-input-label for="opsi_{{ $huruf }}" value="Opsi {{ $huruf }}" />
                                <x-text-input id="opsi_{{ $huruf }}" name="opsi_jawaban[{{ $huruf }}]"
                                    type="text" class="mt-1 block w-full rounded-lg focus:border-brand-500 focus:ring-brand-500"
                                    value="{{ old('opsi_jawaban.' . $huruf, $soal->opsi_jawaban[$huruf] ?? '') }}" />
                            </div>
                        @endforeach
                        <x-input-error :messages="$errors->get('opsi_jawaban')" class="mt-2" />
                    </div>

                    {{-- Kunci Jawaban --}}
                    @php
                        $kunciLama = old('kunci_jawaban', $soal->kunci_jawaban);
                        $kunciLama = is_array($kunciLama) ? $kunciLama : explode(',', (string) $kunciLama);
                    @endphp
                    <div class="mb-6">
                        <x-input-label value="Kunci Jawaban" />

                        {{-- Soal biasa: pilih satu --}}
                        <div class="flex gap-4 mt-1" x-show="tipe === 'pilihan_ganda'">
                            @foreach (['A', 'B', 'C', 'D', 'E'] as $huruf)
                                <label class="flex items-center gap-1 text-sm text-gray-700">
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
                                    <label class="flex items-center gap-1 text-sm text-gray-700">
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
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium rounded-lg bg-brand-700 text-white hover:bg-brand-800">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('ujian.soal.index', $soal->ujian) }}"
                            class="px-4 py-2 text-sm font-medium rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>