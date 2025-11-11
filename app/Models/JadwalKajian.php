<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKajian extends Model
{
    use HasFactory;
     protected $fillable = [
        'pekan',
        'hari',
        'waktu',
        'tema_kajian',
        'pemateri',
        'tanggal',
    ];
}