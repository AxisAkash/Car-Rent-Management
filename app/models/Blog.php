<?php
class Blog extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT b.*, u.name AS author_name, u.role AS author_role FROM blogs b JOIN users u ON u.id = b.user_id ORDER BY b.created_at DESC')->fetchAll();
    }

    public function create(int $userId, string $title, string $content): int
    {
        $stmt = $this->db->prepare('INSERT INTO blogs (user_id, title, content) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $title, $content]);
        return (int)$this->db->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM blogs WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM blogs WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM blogs')->fetchColumn();
    }
}
