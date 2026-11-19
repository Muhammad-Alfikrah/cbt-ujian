<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapel';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'tingkat',
        'jenis',
        'deskripsi',
    ];

    public function ujian()
    {
        return $this->hasMany(Ujian::class);
    }

    public function rombel()
    {
        return $this->hasMany(Rombel::class);
    }

    public function guru()
    {
        return $this->belongsToMany(User::class, 'guru_mapel', 'mapel_id', 'guru_id')
            ->withPivot('status')
            ->withTimestamps();
    }
}