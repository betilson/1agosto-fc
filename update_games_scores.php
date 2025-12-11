<?php

require_once __DIR__ . '/app/Core/Database.php';

$db = new \App\Core\Database();
$conn = $db->connect();

try {
    // Add score_home column
    try {
        $conn->exec("ALTER TABLE games ADD COLUMN score_home INT NULL DEFAULT NULL");
        echo "Added score_home column to games table.<br>";
    } catch (PDOException $e) {
        // Ignore if column already exists
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            echo "Column score_home already exists.<br>";
        } else {
            throw $e;
        }
    }

    // Add score_away column
    try {
        $conn->exec("ALTER TABLE games ADD COLUMN score_away INT NULL DEFAULT NULL");
        echo "Added score_away column to games table.<br>";
    } catch (PDOException $e) {
        // Ignore if column already exists
        if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
            echo "Column score_away already exists.<br>";
        } else {
            throw $e;
        }
    }

    echo "Database update completed successfully.";

} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
