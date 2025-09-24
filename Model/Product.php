<?php
namespace App\Model;

class Product {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT id, name, price FROM products");
        return $stmt->fetchAll();
    }

    public function create($name, $price) {
        if (empty($name) || !is_numeric($price)) {
            return ["error" => "Invalid input"];
        }

        $stmt = $this->db->prepare("INSERT INTO products (name, price) VALUES (:name, :price)");
        $stmt->execute([
            ":name" => $name,
            ":price" => $price
        ]);
        return ["message" => "Product created", "id" => $this->db->lastInsertId()];
    }
}