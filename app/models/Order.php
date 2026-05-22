<?php
class Order extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'cancelled'];
    public const PAYMENT_METHODS = ['credit_card', 'bkash', 'nagad', 'bank_transfer', 'cash_on_delivery'];

    public static function daysBetween(string $start, string $end): int
    {
        $s = new DateTime($start);
        $e = new DateTime($end);
        return max(1, (int)$s->diff($e)->format('%a'));
    }

    public function createPending(int $userId, int $carId, string $start, string $end, float $total): int
    {
        $stmt = $this->db->prepare("INSERT INTO orders (user_id, car_id, start_date, end_date, total_cost, status, order_date) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$userId, $carId, $start, $end, $total]);
        return (int)$this->db->lastInsertId();
    }

    public function findWithDetails(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT o.*, u.name AS member_name, u.email AS member_email, c.name AS car_name, c.model AS car_model, c.type AS car_type, c.image_path, c.price_per_day FROM orders o JOIN users u ON u.id = o.user_id JOIN cars c ON c.id = o.car_id WHERE o.id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function userOwns(int $orderId, int $userId): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM orders WHERE id = ? AND user_id = ?');
        $stmt->execute([$orderId, $userId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function cancel(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND status = 'pending'");
        return $stmt->execute([$id]);
    }

    public function confirm(int $id, string $paymentMethod): bool
    {
        $stmt = $this->db->prepare("UPDATE orders SET status = 'confirmed', payment_method = ? WHERE id = ? AND status = 'pending'");
        return $stmt->execute([$paymentMethod, $id]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE orders SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    public function historyByUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT o.*, c.name AS car_name, c.model AS car_model, c.image_path FROM orders o JOIN cars c ON c.id = o.car_id WHERE o.user_id = ? ORDER BY o.order_date DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function allWithDetails(?string $status = null, ?string $from = null, ?string $to = null): array
    {
        $sql = 'SELECT o.*, u.name AS member_name, u.email AS member_email, c.name AS car_name, c.model AS car_model, c.type AS car_type FROM orders o JOIN users u ON u.id = o.user_id JOIN cars c ON c.id = o.car_id WHERE 1=1';
        $params = [];
        if ($status) { $sql .= ' AND o.status = ?'; $params[] = $status; }
        if ($from) { $sql .= ' AND o.start_date >= ?'; $params[] = $from; }
        if ($to) { $sql .= ' AND o.end_date <= ?'; $params[] = $to; }
        $sql .= ' ORDER BY o.order_date DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    }

    public function totalRevenue(): float
    {
        return (float)$this->db->query("SELECT COALESCE(SUM(total_cost),0) FROM orders WHERE status = 'confirmed'")->fetchColumn();
    }

    public function statusCounts(): array
    {
        $rows = $this->db->query('SELECT status, COUNT(*) AS total FROM orders GROUP BY status')->fetchAll();
        $result = ['pending' => 0, 'confirmed' => 0, 'cancelled' => 0];
        foreach ($rows as $row) {
            $result[$row['status']] = (int)$row['total'];
        }
        return $result;
    }
}
