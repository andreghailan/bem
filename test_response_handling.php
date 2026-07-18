<?php

// Simulate what controller returns

$mockMicrolinkResponse = [
    "status" => "success",
    "data" => [
        "author" => "BEM STT NURUL FIKRI 2025",
        "title" => "BEM STT NURUL FIKRI 2025 (@bemsttnf) • Instagram photo",
        "description" => "53 likes, 0 comments - bemsttnf on February 25, 2026...",
        "image" => [
            "url" => "https://scontent.cdninstagram.com/v/t51.82787-15/640132701_18451448785100798_6443062850002064294_n.jpg?stp=c288.0.864.864a_dst-jpg_e35_s640x640_tt6&_nc_cat=111&ccb=7-5&_nc_sid=18de74&efg=eyJlZmdfdGFnIjoiRkVFRC5iZXN0X2ltYWdlX3VybGdlbi5DMyJ9&_nc_ohc=DpQaBMGkNhUQ7kNvwGquOID&_nc_oc=Adp2KwAqMzTCc-PX5ms7mwWgKGUrWIt_ZRlY4I7jhjftJFEEOFEs-xiQw8VpzdMKCd4&_nc_zt=23&_nc_ht=scontent.cdninstagram.com&_nc_gid=BaPeh0W5wm5E3LHYSbOLiw&_nc_ss=7a30f&oh=00_AfyyOSvrks4yptWttUHDSVyOAx0DIitCZUoEDgSpeU-C0w&oe=69C357C5"
        ],
        "publisher" => "Instagram",
        "lang" => "id"
    ],
    "statusCode" => 200
];

echo "🧪 Simulating controller fetchOpenGraph response:\n\n";

// Simulate the controller logic
$status = $mockMicrolinkResponse['status'] ?? null;
$data = $mockMicrolinkResponse['data'] ?? [];

echo "Step 1: Check status\n";
echo "  Status: '$status'\n";
$isValid = in_array($status, ['success', 'ok']);
echo "  Valid: " . ($isValid ? "✅ YES" : "❌ NO") . "\n\n";

if ($isValid) {
    echo "Step 2: Extract image URL\n";
    $image = $data['image']['url'] ?? null;
    echo "  Raw image URL length: " . strlen($image) . "\n";
    echo "  URL: " . substr($image, 0, 80) . "...\n\n";
    
    echo "Step 3: Clean image URL\n";
    // Clean function
    $cleanedImage = null;
    if ($image) {
        if (strpos($image, '?') !== false) {
            $cleanedImage = substr($image, 0, strpos($image, '?'));
        } else {
            $cleanedImage = $image;
        }
        
        if (strlen($cleanedImage) > 255) {
            $cleanedImage = substr($cleanedImage, 0, 255);
        }
    }
    
    echo "  Cleaned length: " . strlen($cleanedImage) . "\n";
    echo "  Within 255? " . (strlen($cleanedImage) <= 255 ? "✅ YES" : "❌ NO") . "\n";
    echo "  URL: $cleanedImage\n\n";
    
    echo "Step 4: Extract other fields\n";
    $title = $data['title'] ?? '';
    $description = $data['description'] ?? '';
    $author = $data['author'] ?? 'Instagram';
    
    echo "  Title: " . substr($title, 0, 60) . "...\n";
    echo "  Description: " . substr($description, 0, 60) . "...\n";
    echo "  Author: $author\n\n";
    
    echo "Step 5: Build response JSON\n";
    $response = [
        'normalized_url' => 'https://www.instagram.com/p/DVLni7oEh-2/',
        'thumbnail_url' => $cleanedImage,
        'caption' => $title,
        'author_name' => $author,
        'description' => $description,
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";
    
    echo "✅ This is what gets sent to frontend!\n";
    echo "  thumbnail_url: " . (isset($response['thumbnail_url']) && $response['thumbnail_url'] ? "✅ SET" : "❌ EMPTY") . "\n";
}

?>
