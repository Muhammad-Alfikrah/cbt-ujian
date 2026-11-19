<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogPelanggaran extends Model
{
    use HasFactory;

    protected $table = 'log_pelanggaran';
    public $timestamps = false;

    protected $fillable = [
        'siswa_id',
        'ujian_id',
        'jenis_pelanggaran',
        'waktu_kejadian',
        'sudah_direset',
    ];

    protected $casts = [
        'waktu_kejadian' => 'datetime',
        'sudah_direset'  => 'boolean',
    ];

    public function ujian()
    {
        return $this->belongsTo(Ujian::class);
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}