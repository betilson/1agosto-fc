<?php
require_once __DIR__ . '/app/Core/Database.php';

$db = new \App\Core\Database();
$conn = $db->connect();

try {
    $conn->exec("ALTER TABLE users ADD COLUMN is_blocked TINYINT(1) DEFAULT 0");
    echo "Added is_blocked column to users table.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Column is_blocked already exists.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
