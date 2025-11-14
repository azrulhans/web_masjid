<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kalender extends Model
{
    use HasFactory;
    protected $fillable = [
        'waktu',
        'tema',
        'pemateri',
        'kegiatan',
        'status',
        'clicked_date',
        'id',
    ];
}