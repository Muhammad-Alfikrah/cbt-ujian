<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Rombel;
use Illuminate\Support\Facades\DB;

class Ujian extends Model
{
    use HasFactory;

    protected $table = 'ujian';

    protected $fillable = [
        'guru_id',
        'mapel_id',
        'judul',
        'jadwal_mulai',
        'jadwal_selesai',
        'durasi_menit',
        'status',
        'rombel_id',
        'kelas',
        'tampilkan_nilai',
    ];

    protected $casts = [
        'jadwal_mulai' => 'datetime',
        'jadwal_selesai' => 'datetime',
        'tampilkan_nilai' => 'boolean',
    ];

    public function soal()
    {
        return $this->hasMany(Soal::class);
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }
        public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }
        protected static function booted(): void
    {
        // Setiap ujian baru otomatis dapat token kalau belum punya
        static::creating(function (Ujian $ujian) {
            if (empty($ujian->token)) {
                $ujian->token = static::buatToken();
            }
        });
    }

    public static function buatToken(): string
    {
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $token = '';
            for ($i = 0; $i < 6; $i++) {
                $token .= $huruf[random_int(0, strlen($huruf) - 1)];
            }
        } while (static::where('token', $token)->exists());

        return $token;
    }
    public function punyaSesi(): bool
    {
        return DB::table('sesi_ujian')->where('ujian_id', $this->id)->exists();
    }
}