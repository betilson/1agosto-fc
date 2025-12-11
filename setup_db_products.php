<?php
require_once __DIR__ . '/app/Config/config.php';
require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

try {
    $db = new Database();
    $conn = $db->connect();

    $sql = "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        category VARCHAR(100) NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        old_price DECIMAL(10, 2) NULL,
        image VARCHAR(255) NOT NULL,
        badge VARCHAR(50) NULL,
        badge_color VARCHAR(50) NULL,
        description TEXT,
        features JSON,
        sizes JSON,
        colors JSON,
        stock INT DEFAULT 0,
        images JSON,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    $conn->exec($sql);
    echo "Table 'products' created successfully.\n";

} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage() . "\n";
}
