<?php
/**
 * Update members table with new fields
 */
require_once __DIR__ . '/app/Config/config.php';
require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

try {
    $db = new Database();
    $conn = $db->connect();
    
    echo "Updating database schema...\n";
    
    // Add bi column
    try {
        $conn->exec("ALTER TABLE members ADD COLUMN bi VARCHAR(20) DEFAULT NULL AFTER phone");
        echo "✅ Added 'bi' column\n";
    } catch (PDOException $e) {
        echo "ℹ️ Column 'bi' might already exist\n";
    }
    
    // Add nip column
    try {
        $conn->exec("ALTER TABLE members ADD COLUMN nip VARCHAR(20) DEFAULT NULL AFTER bi");
        echo "✅ Added 'nip' column\n";
    } catch (PDOException $e) {
        echo "ℹ️ Column 'nip' might already exist\n";
    }
    
    // Add rank column (renamed from patente to rank to avoid conflict/encoding issues)
    try {
        $conn->exec("ALTER TABLE members ADD COLUMN military_rank VARCHAR(50) DEFAULT NULL AFTER nip");
        echo "✅ Added 'military_rank' column\n";
    } catch (PDOException $e) {
        echo "ℹ️ Column 'military_rank' might already exist\n";
    }
    
    // Add unit column
    try {
        $conn->exec("ALTER TABLE members ADD COLUMN unit VARCHAR(100) DEFAULT NULL AFTER military_rank");
        echo "✅ Added 'unit' column\n";
    } catch (PDOException $e) {
        echo "ℹ️ Column 'unit' might already exist\n";
    }
    
    echo "\nSchema update completed successfully!";
    
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage();
}
