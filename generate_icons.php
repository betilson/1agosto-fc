<?php
/**
 * PWA Icon Generator
 * Run this script once to generate all required PWA icons from the base logo
 * Usage: php generate_icons.php
 */

$baseLogo = __DIR__ . '/assets/img/logo.png';
$outputDir = __DIR__ . '/public/icons/';

$sizes = [72, 96, 128, 144, 152, 192, 384, 512];

// Create output directory if not exists
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

if (!file_exists($baseLogo)) {
    echo "Error: Base logo not found at $baseLogo\n";
    exit(1);
}

// Check if GD library is available
if (!extension_loaded('gd')) {
    echo "Warning: GD library not available. Creating placeholder icons.\n";
    
    // Create simple placeholder icons
    foreach ($sizes as $size) {
        $outputFile = $outputDir . "icon-{$size}x{$size}.png";
        
        // Copy the original logo as placeholder
        copy($baseLogo, $outputFile);
        echo "Created placeholder: $outputFile\n";
    }
    
    echo "\nNote: For proper resizing, install GD library or use an online tool.\n";
    exit(0);
}

// Load base image
$sourceImage = imagecreatefrompng($baseLogo);
if (!$sourceImage) {
    echo "Error: Could not load logo image\n";
    exit(1);
}

$sourceWidth = imagesx($sourceImage);
$sourceHeight = imagesy($sourceImage);

echo "Source image: {$sourceWidth}x{$sourceHeight}\n";
echo "Generating icons...\n\n";

foreach ($sizes as $size) {
    $outputFile = $outputDir . "icon-{$size}x{$size}.png";
    
    // Create new image with transparency
    $newImage = imagecreatetruecolor($size, $size);
    
    // Enable alpha blending
    imagealphablending($newImage, false);
    imagesavealpha($newImage, true);
    
    // Fill with transparent background
    $transparent = imagecolorallocatealpha($newImage, 0, 0, 0, 127);
    imagefilledrectangle($newImage, 0, 0, $size, $size, $transparent);
    
    // Calculate dimensions to maintain aspect ratio and center
    $ratio = min($size / $sourceWidth, $size / $sourceHeight);
    $newWidth = $sourceWidth * $ratio;
    $newHeight = $sourceHeight * $ratio;
    $offsetX = ($size - $newWidth) / 2;
    $offsetY = ($size - $newHeight) / 2;
    
    // Resample (high quality resize)
    imagecopyresampled(
        $newImage, $sourceImage,
        $offsetX, $offsetY, 0, 0,
        $newWidth, $newHeight,
        $sourceWidth, $sourceHeight
    );
    
    // Save PNG
    imagepng($newImage, $outputFile, 9);
    imagedestroy($newImage);
    
    echo "Created: icon-{$size}x{$size}.png\n";
}

imagedestroy($sourceImage);

echo "\nAll icons generated successfully!\n";
echo "Icons are in: $outputDir\n";
