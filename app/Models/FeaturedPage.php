<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class FeaturedPage
{
    private $conn;
    private $table = 'featured_pages';

    public $id;
    public $page_name;
    public $background_image;
    public $title;
    public $subtitle;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function readAll()
    {
        $query = 'SELECT * FROM ' . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readSingle($id)
    {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = ? LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByPageName($page_name)
    {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE page_name = ? LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $page_name);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update()
    {
        $query = 'UPDATE ' . $this->table . '
                  SET background_image = :background_image,
                      title = :title,
                      subtitle = :subtitle
                  WHERE id = :id';

        $stmt = $this->conn->prepare($query);

        $this->background_image = htmlspecialchars(strip_tags($this->background_image));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->subtitle = htmlspecialchars(strip_tags($this->subtitle));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':background_image', $this->background_image);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':subtitle', $this->subtitle);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
