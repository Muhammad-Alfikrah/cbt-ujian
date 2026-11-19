<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditKeputusan extends Model
{
    protected $table = 'audit_keputusan';

    protected $fillable = [
        'admin_id',
        'siswa_id',
        'ujian_id',
        'keputusan',
        'alasan_admin',
        'salinan_pelanggaran',
        'waktu_keputusan',
    ];

    protected $casts = [
        'salinan_pelanggaran' => 'array',
        'waktu_keputusan'     => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function ujian()
    {
        return $this->belongsTo(Ujian::class);
    }
}