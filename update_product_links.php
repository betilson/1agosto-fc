<?php
// Script to update product links in home.php
$file = __DIR__ . '/app/Views/home.php';
$content = file_get_contents($file);

// Replace all button elements with anchor tags
$replacements = [
    1 => 'shop/product/1',
    2 => 'shop/product/2',
    3 => 'shop/product/3',
    4 => 'shop/product/4',
    5 => 'shop/product/5'
];

$pattern = '/<button class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">\s*Ver Detalhes\s*<i class="fas fa-arrow-right text-xs"><\/i>\s*<\/button>/';

$count = 0;
$content = preg_replace_callback($pattern, function($matches) use (&$count, $replacements) {
    $count++;
    $url = $replacements[$count] ?? 'shop';
    return '<a href="<?= url(\'' . $url . '\') ?>" class="text-sm font-bold text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                                    Ver Detalhes <i class="fas fa-arrow-right text-xs"></i>
                                </a>';
}, $content);

file_put_contents($file, $content);
echo "Updated $count product links\n";
?>
