<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstagramPost extends Model
{
    use HasFactory;

    protected $table = 'instagram_posts';

    protected $fillable = [
        'link_post',
        'thumbnail_url',
        'caption',
        'author_name',
        'description',
        'oembed_html',
        'urutan',
        'last_fetched_at',
    ];

    protected $casts = [
        'last_fetched_at' => 'datetime',
    ];
}
