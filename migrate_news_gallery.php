<?php
require_once __DIR__ . '/app/Config/config.php';
require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

$db = new Database();
$conn = $db->connect();

try {
    // Add gallery column
    $sql = "ALTER TABLE news ADD COLUMN gallery TEXT DEFAULT NULL AFTER image_url";
    $conn->exec($sql);
    echo "Column 'gallery' added successfully.\n";
} catch (PDOException $e) {
    echo "Error adding column (might already exist): " . $e->getMessage() . "\n";
}
