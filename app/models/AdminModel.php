<?php
declare(strict_types=1);

class AdminModel extends Model
{
    public function findByUsername(string $username): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM Admin WHERE Username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);

        return $stmt->fetch();
    }
}
