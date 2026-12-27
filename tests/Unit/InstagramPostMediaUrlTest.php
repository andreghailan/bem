<?php

namespace Tests\Unit;

use App\Models\InstagramPost;
use PHPUnit\Framework\TestCase;

class InstagramPostMediaUrlTest extends TestCase
{
    public function test_it_builds_a_full_size_url_for_public_instagram_posts(): void
    {
        $this->assertSame(
            'https://www.instagram.com/p/DeoV0E3yQOK/media/?size=l',
            InstagramPost::fullSizeMediaUrl('https://www.instagram.com/p/DeoV0E3yQOK/')
        );
    }

    public function test_it_uses_the_full_size_url_for_instagram_cdn_thumbnails(): void
    {
        $post = new InstagramPost([
            'link_post' => 'https://www.instagram.com/p/DeoV0E3yQOK/',
            'thumbnail_url' => 'https://scontent.cdninstagram.com/image.jpg',
        ]);

        $this->assertSame(
            'https://www.instagram.com/p/DeoV0E3yQOK/media/?size=l',
            $post->display_thumbnail_url
        );
    }

    public function test_it_preserves_custom_thumbnail_urls(): void
    {
        $post = new InstagramPost([
            'link_post' => 'https://www.instagram.com/p/DeoV0E3yQOK/',
            'thumbnail_url' => 'https://example.com/poster.jpg',
        ]);

        $this->assertSame('https://example.com/poster.jpg', $post->display_thumbnail_url);
    }
}
