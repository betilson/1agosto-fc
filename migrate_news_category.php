<?php
require_once __DIR__ . '/app/Config/config.php';
require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

$db = new Database();
$conn = $db->connect();

try {
    // Add category column
    $sql = "ALTER TABLE news ADD COLUMN category VARCHAR(50) DEFAULT 'club' AFTER title";
    $conn->exec($sql);
    echo "Column 'category' added successfully.\n";
} catch (PDOException $e) {
    echo "Error adding column (might already exist): " . $e->getMessage() . "\n";
}
