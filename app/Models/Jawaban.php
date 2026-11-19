<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jawaban extends Model
{
    use HasFactory;

    protected $table = 'jawaban';

    protected $fillable = [
        'siswa_id',
        'soal_id',
        'jawaban_siswa',
        'is_benar',
        'skor',
        'waktu_submit',
    ];

    protected $casts = [
        'is_benar'     => 'boolean',
        'waktu_submit' => 'datetime',
        'skor' => 'float',
    ];

    public function soal()
    {
        return $this->belongsTo(Soal::class);
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}