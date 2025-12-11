<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class News
{
    private $conn;
    private $table = 'news';

    public $id;
    public $title;
    public $category;
    public $content;
    public $image_url;
    public $gallery;
    public $published_at;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create()
    {
        $query = 'INSERT INTO ' . $this->table . ' (title, category, content, image_url, gallery) VALUES (:title, :category, :content, :image_url, :gallery)';
        $stmt = $this->conn->prepare($query);

        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->content = htmlspecialchars(strip_tags($this->content));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        // Gallery is already a JSON string, no need to strip tags if we trust the controller
        
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':content', $this->content);
        $stmt->bindParam(':image_url', $this->image_url);
        $stmt->bindParam(':gallery', $this->gallery);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function readAll($category = null)
    {
        // Select fields with aliases to match what views expect
        $query = 'SELECT id, title, category, content, image_url, gallery, published_at, published_at AS created_at, 
                  SUBSTRING(content, 1, 200) AS summary 
                  FROM ' . $this->table;
        
        if ($category) {
            $query .= ' WHERE category = :category';
        }
        
        $query .= ' ORDER BY published_at DESC';
        
        $stmt = $this->conn->prepare($query);
        
        if ($category) {
            $stmt->bindParam(':category', $category);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = :id LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
