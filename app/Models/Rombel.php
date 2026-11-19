<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    use HasFactory;

    protected $table = 'rombel';

    protected $fillable = [
        'mapel_id',
        'nama_rombel',
    ];

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function siswa()
    {
        return $this->belongsToMany(User::class, 'rombel_siswa', 'rombel_id', 'siswa_id')
            ->withTimestamps();
    }
}