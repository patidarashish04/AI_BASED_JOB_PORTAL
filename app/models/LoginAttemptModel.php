<?php
declare(strict_types=1);

class LoginAttemptModel extends Model
{
    public function countRecent(string $ip, int $windowSeconds): int
    {
        $sql = 'SELECT COUNT(*) AS c FROM Login_Attempts
                WHERE Ip_Address = :ip AND Attempted_At >= (NOW() - INTERVAL :seconds SECOND)';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':ip', $ip);
        $stmt->bindValue(':seconds', $windowSeconds, PDO::PARAM_INT);
        $stmt->execute();

        return (int) $stmt->fetch()['c'];
    }

    public function recordFailure(string $ip): void
    {
        $stmt = $this->db->prepare('INSERT INTO Login_Attempts (Ip_Address) VALUES (:ip)');
        $stmt->execute(['ip' => $ip]);
    }

    public function clear(string $ip): void
    {
        $stmt = $this->db->prepare('DELETE FROM Login_Attempts WHERE Ip_Address = :ip');
        $stmt->execute(['ip' => $ip]);
    }
}
