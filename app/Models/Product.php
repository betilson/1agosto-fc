<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Product
{
    public $id;
    public $name;
    public $category;
    public $price;
    public $old_price;
    public $image;
    public $badge;
    public $badge_color;
    public $description;
    public $features;
    public $sizes;
    public $colors;
    public $stock;
    public $images;
    public $created_at;

    protected $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function readAll()
    {
        $query = "SELECT * FROM products ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Decode JSON fields
        foreach ($products as &$product) {
            $product['features'] = json_decode($product['features'], true);
            $product['sizes'] = json_decode($product['sizes'], true);
            $product['colors'] = json_decode($product['colors'], true);
            $product['images'] = json_decode($product['images'], true);
        }
        
        return $products;
    }

    public function find($id)
    {
        $query = "SELECT * FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            $product['features'] = json_decode($product['features'], true);
            $product['sizes'] = json_decode($product['sizes'], true);
            $product['colors'] = json_decode($product['colors'], true);
            $product['images'] = json_decode($product['images'], true);
        }
        
        return $product;
    }

    public function create()
    {
        $query = "INSERT INTO products (name, category, price, old_price, image, badge, badge_color, description, features, sizes, colors, stock, images) 
                  VALUES (:name, :category, :price, :old_price, :image, :badge, :badge_color, :description, :features, :sizes, :colors, :stock, :images)";

        $stmt = $this->conn->prepare($query);

        // Sanitize and bind
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->category = htmlspecialchars(strip_tags($this->category));
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':old_price', $this->old_price);
        $stmt->bindParam(':image', $this->image);
        $stmt->bindParam(':badge', $this->badge);
        $stmt->bindParam(':badge_color', $this->badge_color);
        $stmt->bindParam(':description', $this->description);
        
        $featuresJson = json_encode($this->features);
        $sizesJson = json_encode($this->sizes);
        $colorsJson = json_encode($this->colors);
        $imagesJson = json_encode($this->images);
        
        $stmt->bindParam(':features', $featuresJson);
        $stmt->bindParam(':sizes', $sizesJson);
        $stmt->bindParam(':colors', $colorsJson);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':images', $imagesJson);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update()
    {
        $query = "UPDATE products 
                  SET name = :name, 
                      category = :category, 
                      price = :price, 
                      old_price = :old_price, 
                      image = :image, 
                      badge = :badge, 
                      badge_color = :badge_color, 
                      description = :description, 
                      features = :features, 
                      sizes = :sizes, 
                      colors = :colors, 
                      stock = :stock, 
                      images = :images
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->category = htmlspecialchars(strip_tags($this->category));
        
        // Bind
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':old_price', $this->old_price);
        $stmt->bindParam(':image', $this->image);
        $stmt->bindParam(':badge', $this->badge);
        $stmt->bindParam(':badge_color', $this->badge_color);
        $stmt->bindParam(':description', $this->description);
        
        $featuresJson = json_encode($this->features);
        $sizesJson = json_encode($this->sizes);
        $colorsJson = json_encode($this->colors);
        $imagesJson = json_encode($this->images);
        
        $stmt->bindParam(':features', $featuresJson);
        $stmt->bindParam(':sizes', $sizesJson);
        $stmt->bindParam(':colors', $colorsJson);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':images', $imagesJson);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete()
    {
        $query = "DELETE FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
