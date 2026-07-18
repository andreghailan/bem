<?php

// Test different URL transformations for Instagram portrait
$url = "https://scontent.cdninstagram.com/v/t51.82787-15/640132701_18451448785100798_6443062850002064294_n.jpg?stp=c288.0.864.864a_dst-jpg_e35_s640x640_tt6&_nc_cat=111&ccb=7-5";

echo "Original URL:\n";
echo $url . "\n\n";

// Method 1: Just remove the stp parameter (let Instagram decide)
$method1 = preg_replace('/\?stp=.*?(&|$)/', '?', $url);
$method1 = preg_replace('/\?&/', '?', $method1);
$method1 = rtrim($method1, '?');
echo "Method 1 (remove stp, keep others):\n";
echo $method1 . "\n\n";

// Method 2: Replace c288.0.864.864a with c0.0.1080.1350 (crop params)
$method2 = preg_replace('/c288\.0\.864\.864a/', 'c0.0.1080.1350', $url);
echo "Method 2 (replace crop to 1080x1350):\n";
echo $method2 . "\n\n";

// Method 3: Remove ALL crop and size params, keep only basic params
$method3 = preg_replace('/[?&](stp|_nc_.*?)=[^&]*/i', '', $url);
$method3 = str_replace('?&', '?', $method3);
echo "Method 3 (remove all crop/tracking params):\n" ;
echo $method3 . "\n\n";

echo "Testing which URL actually loads...\n";

// Try each URL
$urls = [
    'Original' => $url,
    'Method 1 (no stp)' => $method1,
    'Method 2 (1080x1350 crop)' => $method2,
    'Method 3 (minimal params)' => $method3,
];

foreach ($urls as $name => $testUrl) {
    $headers = @get_headers($testUrl, 1);
    if ($headers && isset($headers[0])) {
        $status = $headers[0];
        echo "$name: $status\n";
    } else {
        echo "$name: Could not reach URL\n";
    }
}
?>
