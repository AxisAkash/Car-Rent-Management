<?php
class Payment extends Model
{
    public function create(int $orderId, float $amount, string $method, ?string $transactionId): int
    {
        $stmt = $this->db->prepare('INSERT INTO payments (order_id, amount, payment_method, transaction_id, payment_date) VALUES (?, ?, ?, ?, NOW())');
        $stmt->execute([$orderId, $amount, $method, $transactionId]);
        return (int)$this->db->lastInsertId();
    }
}
