<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private $conn;

    public function connect()
    {
        $this->conn = null;

        $host = defined('DB_HOST') ? DB_HOST : 'localhost';
        $db = defined('DB_NAME') ? DB_NAME : '1agosto';
        $user = defined('DB_USER') ? DB_USER : 'root';
        $pass = defined('DB_PASS') ? DB_PASS : '';

        try {
            $this->conn = new PDO("mysql:host={$host};dbname={$db}", $user, $pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('DB Connection Error: ' . $e->getMessage());
            throw $e;
        }

        return $this->conn;
    }
}
