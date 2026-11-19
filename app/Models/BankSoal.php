<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankSoal extends Model
{
    use HasFactory;

    protected $table = 'bank_soal';

    protected $fillable = [
        'guru_id',
        'mapel_id',
        'tipe',
        'pertanyaan',
        'gambar_soal',
        'opsi_jawaban',
        'kunci_jawaban',
    ];

    protected $casts = [
        'opsi_jawaban' => 'array',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }
}