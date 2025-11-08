<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ustadz extends Model
{
    use HasFactory;
     protected $fillable = [
        'nama_ustadz',
        'foto_ustadz',
        'keahlian',
    ];

    /**
     * Mendefinisikan relasi bahwa satu Ustadz bisa memiliki banyak JadwalKegiatan.
     */
    public function jadwalKegiatans()
    {
        return $this->hasMany(JadwalKegiatan::class);
    }
}