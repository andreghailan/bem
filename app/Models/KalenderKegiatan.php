<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KalenderKegiatan extends Model
{
    use HasFactory;

    protected $table = 'kalender_kegiatan';

    protected $fillable = [
        'judul_event',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'warna',
        'tipe',
        'is_published',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_published' => 'boolean',
    ];
}
