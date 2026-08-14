<?php
declare(strict_types=1);

class JobSeekerModel extends Model
{
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM Job_Seeker WHERE Email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM Job_Seeker WHERE User_ID = :id LIMIT 1');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM Job_Seeker WHERE Status = 'Active'");

        return $stmt->fetchAll();
    }

    public function count(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) AS c FROM Job_Seeker');

        return (int) $stmt->fetch()['c'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM Job_Seeker ORDER BY Name ASC');

        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE Job_Seeker SET Status = :status WHERE User_ID = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO Job_Seeker
                    (Name, Email, Mobile, Password, Qualification, Experience, Skills, Preferred_Location)
                VALUES
                    (:name, :email, :mobile, :password, :qualification, :experience, :skills, :location)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'mobile'        => $data['mobile'],
            'password'      => $data['password'],
            'qualification' => $data['qualification'],
            'experience'    => $data['experience'],
            'skills'        => $data['skills'],
            'location'      => $data['location'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE Job_Seeker SET
                    Name = :name,
                    Mobile = :mobile,
                    Qualification = :qualification,
                    Experience = :experience,
                    Skills = :skills,
                    Preferred_Location = :location
                WHERE User_ID = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name'          => $data['name'],
            'mobile'        => $data['mobile'],
            'qualification' => $data['qualification'],
            'experience'    => $data['experience'],
            'skills'        => $data['skills'],
            'location'      => $data['location'],
            'id'            => $id,
        ]);
    }

    public function updateResumePath(int $id, string $path): void
    {
        $stmt = $this->db->prepare('UPDATE Job_Seeker SET Resume_Path = :path WHERE User_ID = :id');
        $stmt->execute(['path' => $path, 'id' => $id]);
    }
}
