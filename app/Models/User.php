<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Rombel;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'kelas',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

        public function scopeGuru($query)
    {
        return $query->where('role', 'guru');
    }

    public function scopeSiswa($query)
    {
        return $query->where('role', 'siswa');
    }

    public function scopeStatus($query, ?string $status)
    {
        return $status ? $query->where('status', $status) : $query;
    }
        public function rombel()
    {
        return $this->belongsToMany(Rombel::class, 'rombel_siswa', 'siswa_id', 'rombel_id');
    }

    public function mapelDiampu()
    {
        return $this->belongsToMany(Mapel::class, 'guru_mapel', 'guru_id', 'mapel_id')
            ->withPivot('status', 'rombel_id')
            ->withTimestamps();
    }

    // Mapel yang sudah dikonfirmasi, tiap mapel muncul sekali
    // (tetap mengembalikan query builder, bukan collection: pakai ->get() / ->exists())
    public function mapelAktif()
    {
        return Mapel::whereIn('id', function ($q) {
            $q->select('mapel_id')
                ->from('guru_mapel')
                ->where('guru_id', $this->id)
                ->where('status', 'dikonfirmasi');
        });
    }

    // Rombel (mapel pilihan) yang dipegang guru dan sudah dikonfirmasi
    public function rombelAktif()
    {
        return Rombel::whereIn('id', function ($q) {
            $q->select('rombel_id')
                ->from('guru_mapel')
                ->where('guru_id', $this->id)
                ->where('status', 'dikonfirmasi')
                ->whereNotNull('rombel_id');
        });
    }
}
