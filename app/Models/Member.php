<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Member
{
    private $conn;
    private $table = 'members';

    public $id;
    public $user_id;
    public $category;
    public $card_type;
    public $phone;
    public $card_number;
    public $province;
    public $municipality;
    public $address;
    public $bi;
    public $nip;
    public $military_rank;
    public $unit;
    public $status;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create()
    {
        $query = 'INSERT INTO ' . $this->table . ' (user_id, category, card_type, phone, province, municipality, address, bi, nip, military_rank, unit) VALUES (:user_id, :category, :card_type, :phone, :province, :municipality, :address, :bi, :nip, :military_rank, :unit)';
        $stmt = $this->conn->prepare($query);

        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->card_type = htmlspecialchars(strip_tags($this->card_type));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->province = htmlspecialchars(strip_tags($this->province));
        $this->municipality = htmlspecialchars(strip_tags($this->municipality));
        $this->address = htmlspecialchars(strip_tags($this->address));
        
        // Optional fields
        $this->bi = !empty($this->bi) ? htmlspecialchars(strip_tags($this->bi)) : null;
        $this->nip = !empty($this->nip) ? htmlspecialchars(strip_tags($this->nip)) : null;
        $this->military_rank = !empty($this->military_rank) ? htmlspecialchars(strip_tags($this->military_rank)) : null;
        $this->unit = !empty($this->unit) ? htmlspecialchars(strip_tags($this->unit)) : null;

        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':card_type', $this->card_type);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':province', $this->province);
        $stmt->bindParam(':municipality', $this->municipality);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':bi', $this->bi);
        $stmt->bindParam(':nip', $this->nip);
        $stmt->bindParam(':military_rank', $this->military_rank);
        $stmt->bindParam(':unit', $this->unit);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
