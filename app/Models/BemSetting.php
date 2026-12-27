<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BemSetting extends Model
{
    use HasFactory;

    protected $table = 'bem_settings';

    protected $fillable = [
        'nama_bem',
        'universitas',
        'fakultas',
        'periode',
        'visi',
        'misi',
        'logo',
        'foto_presma',
        'nama_presma',
        'nim_presma',
        'prodi_presma',
        'foto_wapresma',
        'nama_wapresma',
        'nim_wapresma',
        'prodi_wapresma',
        'link_youtube_profile',
        'instagram_username',
        'warna_primer',
        'warna_sekunder',
    ];
}
