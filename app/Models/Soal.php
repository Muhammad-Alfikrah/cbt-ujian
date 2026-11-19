<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    use HasFactory;

    protected $table = 'soal';

    protected $fillable = [
        'ujian_id',
        'pertanyaan',
        'gambar_soal',
        'opsi_jawaban',
        'kunci_jawaban',
        'tipe',
    ];

    protected $casts = [
        'opsi_jawaban' => 'array',
    ];

    public function ujian()
    {
        return $this->belongsTo(Ujian::class);
    }
}