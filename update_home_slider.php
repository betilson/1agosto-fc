<?php
// Script to update home.php slider images

$homeFile = __DIR__ . '/app/Views/home.php';
$content = file_get_contents($homeFile);

// Update image paths
$replacements = [
    "img('camisa1.webp')" => "url('assets/images/products/camisa1.webp')",
    "img('kit2.webp')" => "url('assets/images/products/kit2.webp')",
    "img('3.webp')" => "url('assets/images/products/3.webp')",
    "img('kit1.webp')" => "url('assets/images/products/kit1.webp')",
    "img('1.webp')" => "url('assets/images/products/1.webp')",
];

foreach ($replacements as $search => $replace) {
    $content = str_replace($search, $replace, $content);
}

file_put_contents($homeFile, $content);

echo "✅ Home slider images updated successfully!\n";
echo "Updated paths:\n";
foreach ($replacements as $search => $replace) {
    echo "  - $search → $replace\n";
}
