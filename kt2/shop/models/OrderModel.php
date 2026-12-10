<?php

require_once __DIR__ . '/../config/db.php';

class OrderModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function createOrder(string $customerName, float $totalAmount): int
    {
        $sql = 'INSERT INTO orders (customer_name, total_amount) VALUES (:customer_name, :total_amount)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'customer_name' => $customerName,
            'total_amount'  => $totalAmount,
        ]);

        return (int) $this->db->lastInsertId();
    }
}