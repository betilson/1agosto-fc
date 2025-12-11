<?php
// Restore the missing parts of home.php
$file = __DIR__ . '/app/Views/home.php';
$content = file_get_contents($file);

// Check if the file is missing the products section
if (strpos($content, 'Product 1') === false) {
    echo "ERROR: File is too corrupted. Please restore from a proper backup.\n";
    echo "The file is missing the entire products section.\n";
    exit(1);
}

// Check if "Ver Catálogo Completo" button exists
if (strpos($content, 'Ver Catálogo Completo') === false) {
    echo "ERROR: Button is missing. File needs full restoration.\n";
    exit(1);
}

// If button exists, just update the link
$pattern = '/<a\s+href="#"([^>]*Ver Catálogo Completo[^<]*<\/a>)/is';
$replacement = '<a href="<?= url(\'shop\') ?>"$1';

$newContent = preg_replace($pattern, $replacement, $content, 1);

if ($newContent !== $content && $newContent !== null) {
    file_put_contents($file, $newContent);
    echo "Successfully updated button link to shop page!\n";
} else {
    echo "Could not find or update the button.\n";
}
?>
