<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ujian;

class AdminUjianController extends Controller
{
    public function index()
    {
        $ujians = Ujian::with(['guru', 'mapel'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.ujian.index', compact('ujians'));
    }

    public function gantiToken(Ujian $ujian)
    {
        $ujian->token = Ujian::buatToken();
        $ujian->save();

        return back()->with('success', 'Token ujian "' . $ujian->judul . '" diganti menjadi ' . $ujian->token . '.');
    }
}