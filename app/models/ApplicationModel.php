<?php
declare(strict_types=1);

class ApplicationModel extends Model
{
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM Job_Applications WHERE Application_ID = :id LIMIT 1');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function findByUserAndJob(int $userId, int $jobId): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM Job_Applications WHERE User_ID = :user_id AND Job_ID = :job_id LIMIT 1');
        $stmt->execute(['user_id' => $userId, 'job_id' => $jobId]);

        return $stmt->fetch();
    }

    public function create(int $userId, int $jobId): int
    {
        $stmt = $this->db->prepare('INSERT INTO Job_Applications (User_ID, Job_ID) VALUES (:user_id, :job_id)');
        $stmt->execute(['user_id' => $userId, 'job_id' => $jobId]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function byUser(int $userId): array
    {
        $sql = 'SELECT a.*, j.Job_Title, j.Location, j.Salary
                FROM Job_Applications a
                JOIN Job_Details j ON j.Job_ID = a.Job_ID
                WHERE a.User_ID = :user_id
                ORDER BY a.Apply_Date DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function byJob(int $jobId): array
    {
        $sql = 'SELECT a.*, s.Name, s.Email, s.Mobile, s.Resume_Path
                FROM Job_Applications a
                JOIN Job_Seeker s ON s.User_ID = a.User_ID
                WHERE a.Job_ID = :job_id
                ORDER BY a.Apply_Date DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['job_id' => $jobId]);

        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE Job_Applications SET Status = :status WHERE Application_ID = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }
}
