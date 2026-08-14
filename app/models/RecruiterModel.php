<?php
declare(strict_types=1);

class RecruiterModel extends Model
{
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM Recruiter WHERE Email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM Recruiter WHERE Recruiter_ID = :id LIMIT 1');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function allPending(): array
    {
        $stmt = $this->db->query("SELECT * FROM Recruiter WHERE Status = 'Pending' ORDER BY Created_At ASC");

        return $stmt->fetchAll();
    }

    public function countApproved(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS c FROM Recruiter WHERE Status = 'Approved'");

        return (int) $stmt->fetch()['c'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM Recruiter ORDER BY Company_Name ASC');

        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE Recruiter SET Status = :status WHERE Recruiter_ID = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO Recruiter (Company_Name, HR_Name, Email, Password, Mobile, Address)
                VALUES (:company_name, :hr_name, :email, :password, :mobile, :address)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'company_name' => $data['company_name'],
            'hr_name'      => $data['hr_name'],
            'email'        => $data['email'],
            'password'     => $data['password'],
            'mobile'       => $data['mobile'],
            'address'      => $data['address'],
        ]);

        return (int) $this->db->lastInsertId();
    }
}
