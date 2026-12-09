<?php
class Product {
    private $conn;
    private $table = "products";

    public function __construct($db) {
        $this->conn = $db;
    }


    public function getAll($categoryId = null) {
        $sql = "SELECT p.id, p.name, p.price, p.quantity, p.category_id, c.name AS category_name 
                FROM " . $this->table . " p
                INNER JOIN categories c ON p.category_id = c.id";

        if (!empty($categoryId)) {
            $sql .= " WHERE p.category_id = :category_id";
        }

        $sql .= " ORDER BY p.id DESC";

        $stmt = $this->conn->prepare($sql);

        if (!empty($categoryId)) {
            $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }


    public function create($name, $price, $quantity, $categoryId) {
        $sql = "INSERT INTO " . $this->table . " (name, price, quantity, category_id) 
                VALUES (:name, :price, :quantity, :category_id)";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
