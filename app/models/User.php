<?php
class User extends Model
{
    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password_hash, role, address, phone) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['role'],
            $data['address'],
            $data['phone'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function updateProfile(int $id, array $data): bool
    {
        $fields = 'name = ?, email = ?, address = ?, phone = ?';
        $params = [$data['name'], $data['email'], $data['address'], $data['phone']];
        if (!empty($data['profile_picture'])) {
            $fields .= ', profile_picture = ?';
            $params[] = $data['profile_picture'];
        }
        $params[] = $id;
        $stmt = $this->db->prepare("UPDATE users SET {$fields} WHERE id = ?");
        return $stmt->execute($params);
    }

    public function updatePassword(int $id, string $password): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        return $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public function allMembers(): array
    {
        return $this->db->query("SELECT id, name, email, phone, address, created_at FROM users WHERE role = 'member' ORDER BY created_at DESC")->fetchAll();
    }

    public function countMembers(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
    }

    public function deleteMember(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ? AND role = 'member'");
        return $stmt->execute([$id]);
    }

    public function storeRememberToken(int $userId, string $hash): void
    {
        $stmt = $this->db->prepare('INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 DAY))');
        $stmt->execute([$userId, $hash]);
    }

    public function findByRememberHash(string $hash): ?array
    {
        $stmt = $this->db->prepare('SELECT u.* FROM remember_tokens rt JOIN users u ON u.id = rt.user_id WHERE rt.token_hash = ? AND rt.expires_at > NOW() LIMIT 1');
        $stmt->execute([$hash]);
        return $stmt->fetch() ?: null;
    }

    public function deleteRememberToken(string $hash): void
    {
        $stmt = $this->db->prepare('DELETE FROM remember_tokens WHERE token_hash = ?');
        $stmt->execute([$hash]);
    }
}
