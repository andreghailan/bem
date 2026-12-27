<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstagramPost extends Model
{
    use HasFactory;

    protected $table = 'instagram_posts';

    public static function fullSizeMediaUrl(?string $postUrl): ?string
    {
        if (!$postUrl || !preg_match('#^https?://(?:www\.)?instagram\.com/p/([A-Za-z0-9_-]+)(?:/|\?|$)#i', trim($postUrl), $matches)) {
            return null;
        }

        return 'https://www.instagram.com/p/' . $matches[1] . '/media/?size=l';
    }

    public function getDisplayThumbnailUrlAttribute(): ?string
    {
        $thumbnailUrl = $this->thumbnail_url;
        if (!$thumbnailUrl) {
            return null;
        }

        $host = strtolower((string) parse_url($thumbnailUrl, PHP_URL_HOST));
        if (str_ends_with($host, 'cdninstagram.com')) {
            return static::fullSizeMediaUrl($this->link_post) ?? $thumbnailUrl;
        }

        return $thumbnailUrl;
    }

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
