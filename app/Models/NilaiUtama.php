<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiUtama extends Model
{
    use HasFactory;

    protected $table = 'nilai_utama';

    protected $fillable = [
        'judul',
        'deskripsi',
        'icon',
        'urutan',
    ];
}
