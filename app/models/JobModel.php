<?php
declare(strict_types=1);

class JobModel extends Model
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function allOpen(): array
    {
        $stmt = $this->db->query("SELECT * FROM Job_Details WHERE Status = 'Open' ORDER BY Created_At DESC");

        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM Job_Details WHERE Job_ID = :id LIMIT 1');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function byRecruiter(int $recruiterId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM Job_Details WHERE Recruiter_ID = :id ORDER BY Created_At DESC');
        $stmt->execute(['id' => $recruiterId]);

        return $stmt->fetchAll();
    }

    public function countOpen(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS c FROM Job_Details WHERE Status = 'Open'");

        return (int) $stmt->fetch()['c'];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function search(string $keyword, string $location, string $qualification, int $limit, int $offset): array
    {
        [$where, $params] = $this->buildSearchWhere($keyword, $location, $qualification);

        $sql = "SELECT * FROM Job_Details WHERE Status = 'Open' {$where} ORDER BY Created_At DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function searchCount(string $keyword, string $location, string $qualification): int
    {
        [$where, $params] = $this->buildSearchWhere($keyword, $location, $qualification);

        $sql = "SELECT COUNT(*) AS c FROM Job_Details WHERE Status = 'Open' {$where}";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return (int) $stmt->fetch()['c'];
    }

    /**
     * @return array{0: string, 1: array<string, string>}
     */
    private function buildSearchWhere(string $keyword, string $location, string $qualification): array
    {
        $clauses = [];
        $params = [];

        if ($keyword !== '') {
            $clauses[] = '(Job_Title LIKE :keyword OR Required_Skills LIKE :keyword)';
            $params[':keyword'] = '%' . $keyword . '%';
        }

        if ($location !== '') {
            $clauses[] = 'Location LIKE :location';
            $params[':location'] = '%' . $location . '%';
        }

        if ($qualification !== '') {
            $clauses[] = 'Qualification LIKE :qualification';
            $params[':qualification'] = '%' . $qualification . '%';
        }

        $where = $clauses === [] ? '' : ' AND ' . implode(' AND ', $clauses);

        return [$where, $params];
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO Job_Details
                    (Recruiter_ID, Job_Title, Required_Skills, Qualification, Experience, Salary, Location, Description)
                VALUES
                    (:recruiter_id, :title, :skills, :qualification, :experience, :salary, :location, :description)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'recruiter_id'  => $data['recruiter_id'],
            'title'         => $data['title'],
            'skills'        => $data['skills'],
            'qualification' => $data['qualification'],
            'experience'    => $data['experience'],
            'salary'        => $data['salary'],
            'location'      => $data['location'],
            'description'   => $data['description'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE Job_Details SET
                    Job_Title = :title,
                    Required_Skills = :skills,
                    Qualification = :qualification,
                    Experience = :experience,
                    Salary = :salary,
                    Location = :location,
                    Description = :description
                WHERE Job_ID = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'title'         => $data['title'],
            'skills'        => $data['skills'],
            'qualification' => $data['qualification'],
            'experience'    => $data['experience'],
            'salary'        => $data['salary'],
            'location'      => $data['location'],
            'description'   => $data['description'],
            'id'            => $id,
        ]);
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE Job_Details SET Status = :status WHERE Job_ID = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listAllForAdmin(): array
    {
        $sql = 'SELECT j.*, r.Company_Name
                FROM Job_Details j
                JOIN Recruiter r ON r.Recruiter_ID = j.Recruiter_ID
                ORDER BY j.Created_At DESC';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }
}
