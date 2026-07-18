<?php

$url = 'https://www.instagram.com/p/DVLni7oEh-2/';

echo "🔍 Testing Instagram Open Graph fetch for: $url\n\n";

// Test 1: Normalize URL
echo "Step 1: Normalize URL\n";
$pattern = '#^https?://(www\.)?instagram\.com/(p|reel)/([A-Za-z0-9_-]+)#i';
if (preg_match($pattern, $url, $matches)) {
    $type = $matches[2];
    $code = $matches[3];
    $normalized = "https://www.instagram.com/{$type}/{$code}/";
    echo "✅ Normalized: $normalized\n\n";
} else {
    echo "❌ URL tidak valid\n";
    exit(1);
}

// Test 2: Try Microlink API
echo "Step 2: Call Microlink API\n";
$microlinkUrl = 'https://api.microlink.io/?url=' . urlencode($normalized) . '&meta=true';
echo "URL: $microlinkUrl\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $microlinkUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "Status: HTTP $httpCode\n";

if ($error) {
    echo "❌ Error: $error\n\n";
} else if ($response) {
    $data = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "✅ Full Response JSON:\n";
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";
        
        // Check status field
        $status = $data['status'] ?? null;
        echo "  Status field value: '$status'\n";
        
        if ($status === 'success' && isset($data['data'])) {
            $metadata = $data['data'];
            echo "  - Title: " . ($metadata['title'] ?? 'N/A') . "\n";
            echo "  - Description: " . (isset($metadata['description']) ? substr($metadata['description'], 0, 60) . "..." : 'N/A') . "\n";
            if (isset($metadata['image']['url'])) {
                echo "  - Image URL: " . substr($metadata['image']['url'], 0, 80) . "...\n";
            } else {
                echo "  - Image: NO IMAGE FOUND\n";
            }
            echo "  - Author: " . ($metadata['author'] ?? 'N/A') . "\n";
        }
    } else {
        echo "❌ Invalid JSON:\n";
        echo substr($response, 0, 300) . "\n";
    }
}

// Test 3: Try Instagram oEmbed fallback
echo "\n\nStep 3: Call Instagram oEmbed API (fallback)\n";
$oembedUrl = 'https://www.instagram.com/oembed/?url=' . urlencode($normalized);
echo "URL: $oembedUrl\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $oembedUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Status: HTTP $httpCode\n";

if ($response) {
    $data = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "✅ Response received:\n";
        echo "  - Title: " . ($data['title'] ?? 'N/A') . "\n";
        echo "  - Author: " . ($data['author_name'] ?? 'N/A') . "\n";
        if (isset($data['html'])) {
            echo "  - Has HTML embed: YES\n";
        }
    } else {
        echo "❌ Invalid JSON, first 500 chars:\n";
        echo substr($response, 0, 500) . "\n";
    }
} else {
    echo "❌ No response\n";
}

echo "\n✨ Test complete\n";
?>
