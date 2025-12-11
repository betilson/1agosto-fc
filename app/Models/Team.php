<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Team
{
    private $conn;
    private $table = 'team_members';

    public $id;
    public $name;
    public $position;
    public $number;
    public $image;
    public $nationality;
    public $birth_date;
    public $height;
    public $weight;
    public $created_at;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function readAll()
    {
        $query = 'SELECT * FROM ' . $this->table . ' ORDER BY position, number';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create()
    {
        $query = 'INSERT INTO ' . $this->table . ' 
                (name, position, number, image, nationality, birth_date, height, weight) 
                VALUES (:name, :position, :number, :image, :nationality, :birth_date, :height, :weight)';

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->position = htmlspecialchars(strip_tags($this->position));
        $this->number = htmlspecialchars(strip_tags($this->number));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->nationality = htmlspecialchars(strip_tags($this->nationality));
        $this->birth_date = htmlspecialchars(strip_tags($this->birth_date));
        $this->height = htmlspecialchars(strip_tags($this->height));
        $this->weight = htmlspecialchars(strip_tags($this->weight));

        // Bind
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':position', $this->position);
        $stmt->bindParam(':number', $this->number);
        $stmt->bindParam(':image', $this->image);
        $stmt->bindParam(':nationality', $this->nationality);
        $stmt->bindParam(':birth_date', $this->birth_date);
        $stmt->bindParam(':height', $this->height);
        $stmt->bindParam(':weight', $this->weight);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function find($id)
    {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = :id LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update()
    {
        $query = 'UPDATE ' . $this->table . '
                SET name = :name,
                    position = :position,
                    number = :number,
                    image = :image,
                    nationality = :nationality,
                    birth_date = :birth_date,
                    height = :height,
                    weight = :weight
                WHERE id = :id';

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->position = htmlspecialchars(strip_tags($this->position));
        $this->number = htmlspecialchars(strip_tags($this->number));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->nationality = htmlspecialchars(strip_tags($this->nationality));
        $this->birth_date = htmlspecialchars(strip_tags($this->birth_date));
        $this->height = htmlspecialchars(strip_tags($this->height));
        $this->weight = htmlspecialchars(strip_tags($this->weight));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':position', $this->position);
        $stmt->bindParam(':number', $this->number);
        $stmt->bindParam(':image', $this->image);
        $stmt->bindParam(':nationality', $this->nationality);
        $stmt->bindParam(':birth_date', $this->birth_date);
        $stmt->bindParam(':height', $this->height);
        $stmt->bindParam(':weight', $this->weight);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function delete()
    {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
