<?php
// Script to update product links in shop.php with correct IDs
$file = __DIR__ . '/app/Views/shop.php';
$content = file_get_contents($file);

// Correct product IDs for all 8 products
$productIds = [1, 2, 3, 4, 5, 6, 7, 8];

$pattern = '/<a href="<\?= url\(\'shop\/product\/\d+\'\) \?>" class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">\s*Ver Detalhes\s*<i class="fas fa-arrow-right text-xs"><\/i>\s*<\/a>/';

$count = 0;
$content = preg_replace_callback($pattern, function($matches) use (&$count, $productIds) {
    $productId = $productIds[$count] ?? 1;
    $count++;
    return '<a href="<?= url(\'shop/product/' . $productId . '\') ?>" class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                            Ver Detalhes <i class="fas fa-arrow-right text-xs"></i>
                        </a>';
}, $content);

file_put_contents($file, $content);
echo "Updated $count product links in shop.php with correct IDs\n";
?>
