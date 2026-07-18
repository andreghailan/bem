<?php
// Test script untuk Instagram auto-fetch

$baseUrl = 'http://localhost:8000';

// Step 1: Get CSRF token by visiting the create page
echo "🔍 Step 1: Fetching CSRF token from dashboard...\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "{$baseUrl}/dashboard/instagram-posts/create");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIE, 'XSRF-TOKEN=; laravel_session=');
curl_setopt($ch, CURLOPT_COOKIEJAR, tempnam(sys_get_temp_dir(), 'cookie_'));
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($httpCode !== 200) {
    echo "❌ Failed to load create page: HTTP $httpCode\n";
    exit(1);
}

// Extract CSRF token
if (preg_match('/<meta name="csrf-token" content="([^"]+)"/i', $response, $matches)) {
    $csrfToken = $matches[1];
    echo "✅ CSRF Token found: {$csrfToken}\n";
} else {
    echo "❌ Could not find CSRF token in page content\n";
    
    // Debug: Show first 2000 chars of response
    echo "\n📄 First 2000 chars of response:\n";
    echo substr($response, 0, 2000) . "\n";
    echo "...\n\n";
    exit(1);
}

// Step 2: Test the Instagram OG fetch endpoint
echo "\n🔍 Step 2: Testing Instagram OG fetch endpoint...\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "{$baseUrl}/dashboard/instagram-posts/fetch-og");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-CSRF-TOKEN: ' . $csrfToken,
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'link_post' => 'https://www.instagram.com/p/DVLni7oEh-2/'
]));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

echo "📊 Response Status: HTTP $httpCode\n";
echo "📊 Content-Type: $contentType\n\n";

if ($response) {
    $data = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "📄 Response JSON:\n";
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
        
        if ($httpCode === 200) {
            echo "\n✅ SUCCESS! Got data:\n";
            echo "  - Thumbnail: " . ($data['thumbnail_url'] ? "✅ " . substr($data['thumbnail_url'], 0, 60) . "..." : "❌ Empty") . "\n";
            echo "  - Caption: " . ($data['caption'] ? "✅ " . substr($data['caption'], 0, 60) . "..." : "❌ Empty") . "\n";
            echo "  - Author: {$data['author_name']}\n";
        } elseif ($httpCode >= 400) {
            echo "\n⚠️  Error: {$data['error']}\n";
            if (!empty($data['fallback'])) {
                echo "💡 Fallback message: {$data['error']}\n";
            }
        }
    } else {
        echo "❌ Invalid JSON response:\n";
        echo substr($response, 0, 500) . "\n";
    }
} else {
    echo "❌ No response from server: " . curl_error($ch) . "\n";
}

curl_close($ch);

echo "\n✨ Test complete!\n";
?>
