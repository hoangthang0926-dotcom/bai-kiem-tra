<?php

require_once __DIR__ . '/../config/db.php';

class ProductModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAllProducts(): array
    {
        $stmt = $this->db->query('SELECT id, name, price, quantity, image FROM products ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    public function getProductById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, price, quantity, image FROM products WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product ?: null;
    }
}