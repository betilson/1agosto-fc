<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Game
{
    private $conn;
    private $table = 'games';

    public $id;
    public $sport_category;
    public $opponent;
    public $date_time;
    public $location;
    public $image_url;
    public $description;

    public $score_home;
    public $score_away;
    public $is_featured;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create()
    {
        $query = 'INSERT INTO ' . $this->table . ' (sport_category, opponent, date_time, location, image_url, description, is_featured, score_home, score_away) VALUES (:sport_category, :opponent, :date_time, :location, :image_url, :description, :is_featured, :score_home, :score_away)';
        $stmt = $this->conn->prepare($query);

        $this->sport_category = htmlspecialchars(strip_tags($this->sport_category));
        $this->opponent = htmlspecialchars(strip_tags($this->opponent));
        $this->date_time = htmlspecialchars(strip_tags($this->date_time));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        $this->is_featured = htmlspecialchars(strip_tags($this->is_featured));
        
        // Handle scores (allow 0 as valid value)
        if ($this->score_home !== null && $this->score_home !== '') {
            $this->score_home = htmlspecialchars(strip_tags($this->score_home));
        } else {
            $this->score_home = null;
        }

        if ($this->score_away !== null && $this->score_away !== '') {
            $this->score_away = htmlspecialchars(strip_tags($this->score_away));
        } else {
            $this->score_away = null;
        }

        $stmt->bindParam(':sport_category', $this->sport_category);
        $stmt->bindParam(':opponent', $this->opponent);
        $stmt->bindParam(':date_time', $this->date_time);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':image_url', $this->image_url);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':is_featured', $this->is_featured);
        $stmt->bindParam(':score_home', $this->score_home);
        $stmt->bindParam(':score_away', $this->score_away);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function readAll()
    {
        // Sort by ID DESC so the most recently created games appear first in Admin
        $query = 'SELECT * FROM ' . $this->table . ' ORDER BY id DESC';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function readSingle()
    {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = ? LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->sport_category = $row['sport_category'];
            $this->opponent = $row['opponent'];
            $this->date_time = $row['date_time'];
            $this->location = $row['location'];
            $this->image_url = $row['image_url'];
            $this->description = $row['description'];
            $this->is_featured = $row['is_featured'];
            $this->score_home = $row['score_home'];
            $this->score_away = $row['score_away'];
            return $row;
        }

        return null;
    }

    public function update()
    {
        $query = 'UPDATE ' . $this->table . '
                SET sport_category = :sport_category,
                    opponent = :opponent,
                    date_time = :date_time,
                    location = :location,
                    image_url = :image_url,
                    description = :description,
                    is_featured = :is_featured,
                    score_home = :score_home,
                    score_away = :score_away
                WHERE id = :id';

        $stmt = $this->conn->prepare($query);

        $this->sport_category = htmlspecialchars(strip_tags($this->sport_category));
        $this->opponent = htmlspecialchars(strip_tags($this->opponent));
        $this->date_time = htmlspecialchars(strip_tags($this->date_time));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->is_featured = htmlspecialchars(strip_tags($this->is_featured));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Handle scores (allow 0 as valid value)
        if ($this->score_home !== null && $this->score_home !== '') {
            $this->score_home = htmlspecialchars(strip_tags($this->score_home));
        } else {
            $this->score_home = null;
        }

        if ($this->score_away !== null && $this->score_away !== '') {
            $this->score_away = htmlspecialchars(strip_tags($this->score_away));
        } else {
            $this->score_away = null;
        }

        $stmt->bindParam(':sport_category', $this->sport_category);
        $stmt->bindParam(':opponent', $this->opponent);
        $stmt->bindParam(':date_time', $this->date_time);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':image_url', $this->image_url);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':is_featured', $this->is_featured);
        $stmt->bindParam(':score_home', $this->score_home);
        $stmt->bindParam(':score_away', $this->score_away);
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

    public function getFeatured()
    {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE is_featured = 1 ORDER BY date_time ASC LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
