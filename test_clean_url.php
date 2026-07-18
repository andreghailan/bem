<?php

// Test cleanThumbnailUrl logic

$testUrls = [
    'https://scontent.cdninstagram.com/v/t51.82787-15/640132701_18451448785100798_6443062850002064294_n.jpg?stp=c288.0.864.864a_dst-jpg_e35_s640x640_tt6&_nc_cat=111&ccb=7-5&_nc_sid=18de74&efg=eyJlZmdfdGFnIjoiRkVFRC5iZXN0X2ltYWdlX3VybGdlbi5DMyJ9&_nc_ohc=DpQaBMGkNhUQ7kNvwGquOID&_nc_oc=Adp2KwAqMzTCc-PX5ms7mwWgKGUrWIt_ZRlY4I7jhjftJFEEOFEs-xiQw8VpzdMKCd4&_nc_zt=23&_nc_ht=scontent.cdninstagram.com&_nc_gid=BaPeh0W5wm5E3LHYSbOLiw&_nc_ss=7a30f&oh=00_AfyyOSvrks4yptWttUHDSVyOAx0DIitCZUoEDgSpeU-C0w&oe=69C357C5',
    'https://example.com/image.jpg',
    'https://example.com/very-long-url-that-is-already-shorter-than-255-characters.jpg',
];

function cleanThumbnailUrl(?string $url): ?string
{
    if (!$url) {
        return null;
    }

    // Remove query parameters to reduce URL length
    if (strpos($url, '?') !== false) {
        $url = substr($url, 0, strpos($url, '?'));
    }

    // Truncate to max 255 characters if still too long
    if (strlen($url) > 255) {
        $url = substr($url, 0, 255);
    }

    return $url;
}

echo "🧪 Testing cleanThumbnailUrl function:\n\n";

foreach ($testUrls as $i => $originalUrl) {
    $cleaned = cleanThumbnailUrl($originalUrl);
    $originalLen = strlen($originalUrl);
    $cleanedLen = strlen($cleaned);
    
    echo "Test " . ($i + 1) . ":\n";
    echo "  Original length: $originalLen chars\n";
    echo "  Cleaned length: $cleanedLen chars\n";
    echo "  Within 255? " . ($cleanedLen <= 255 ? "✅ YES" : "❌ NO") . "\n";
    echo "  Original: " . substr($originalUrl, 0, 80) . "...\n";
    echo "  Cleaned: " . substr($cleaned, 0, 80) . "...\n";
    echo "\n";
}

?>
