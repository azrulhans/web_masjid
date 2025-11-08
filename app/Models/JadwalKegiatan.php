<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKegiatan extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_kegiatan',
        'deskripsi',
        'ustadz_id',
        'waktu',
    ];

     public function ustadz()
    {
        return $this->belongsTo(Ustadz::class);
    }
}