<?php

class Order
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function byUser(int $userId, int $limit = 20): array
    {
        $limit = max(1, min($limit, 100));
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT {$limit}");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findForUser(int $orderId, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$orderId, $userId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        return $order ?: null;
    }

    public function items(int $orderId): array
    {
        $stmt = $this->db->prepare(
            'SELECT od.*, COALESCE(od.product_name,p.name) AS product_name
             FROM order_details od
             LEFT JOIN products p ON p.id = od.product_id
             WHERE od.order_id = ?
             ORDER BY od.id ASC'
        );
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
