<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MapelController extends Controller
{
    public function index()
    {
        $mapels = Mapel::orderBy('nama_mapel')->orderBy('tingkat')->get();

        return view('admin.mapel.index', compact('mapels'));
    }

    public function create()
    {
        return view('admin.mapel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_mapel' => 'required|string|max:15',
            'nama_mapel' => 'required|string|max:100',
            'jenis'      => 'required|in:umum,pilihan',
            'tingkat'    => 'required_without:semua_tingkat|nullable|in:X,XI,XII',
            'deskripsi'  => 'nullable|string',
        ]);

        // Kalau centang "Buat untuk semua tingkat" -> 3 baris, kalau tidak -> 1 baris
        $daftarTingkat = $request->boolean('semua_tingkat')
            ? ['X', 'XI', 'XII']
            : [$data['tingkat']];

        // Kode final = kode dasar + akhiran tingkat, mis. BIN -> BIN-X
        $kodeBentrok = [];
        foreach ($daftarTingkat as $tingkat) {
            $kode = strtoupper($data['kode_mapel']) . '-' . $tingkat;
            if (Mapel::where('kode_mapel', $kode)->exists()) {
                $kodeBentrok[] = $kode;
            }
        }

        if (!empty($kodeBentrok)) {
            return back()->withInput()->withErrors([
                'kode_mapel' => 'Kode sudah dipakai: ' . implode(', ', $kodeBentrok),
            ]);
        }

        DB::transaction(function () use ($daftarTingkat, $data) {
            foreach ($daftarTingkat as $tingkat) {
                Mapel::create([
                    'kode_mapel' => strtoupper($data['kode_mapel']) . '-' . $tingkat,
                    'nama_mapel' => $data['nama_mapel'],
                    'tingkat'    => $tingkat,
                    'jenis'      => $data['jenis'],
                    'deskripsi'  => $data['deskripsi'] ?? null,
                ]);
            }
        });

        return redirect()->route('admin.mapel.index')
            ->with('success', count($daftarTingkat) . ' mapel berhasil ditambahkan.');
    }

    public function edit(Mapel $mapel)
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, Mapel $mapel)
    {
        // Tingkat sengaja tidak bisa diubah di sini, supaya ujian/rombel yang
        // sudah terhubung tidak berantakan.
        $data = $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mapel,kode_mapel,' . $mapel->id,
            'nama_mapel' => 'required|string|max:100',
            'jenis'      => 'required|in:umum,pilihan',
            'deskripsi'  => 'nullable|string',
        ]);

        $mapel->update($data);

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Mapel berhasil diperbarui.');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Mapel berhasil dihapus.');
    }
}