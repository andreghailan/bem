<?php

// Test URL manipulation for Instagram portrait conversion
$url = "https://scontent.cdninstagram.com/v/t51.82787-15/640132701_18451448785100798_6443062850002064294_n.jpg?stp=c288.0.864.864a_dst-jpg_e35_s640x640_tt6&_nc_cat=111&ccb=7-5";

echo "Original URL:\n";
echo $url . "\n\n";

// Try to replace s640x640 with portrait format
$result = preg_replace(
    '/s640x640/',
    'c1080.0.1350.1350a_',
    $url
);

echo "After replacement (s640x640 → c1080.0.1350.1350a_):\n";
echo $result . "\n\n";

echo "URL changed: " . ($result !== $url ? "YES" : "NO") . "\n";
?>
