<?php
declare(strict_types=1);

class RecommendationModel extends Model
{
    /**
     * Caches (or refreshes) a single seeker/job match score.
     */
    public function upsert(int $userId, int $jobId, float $score): void
    {
        $sql = 'INSERT INTO Recommendations (User_ID, Job_ID, Match_Score)
                VALUES (:user_id, :job_id, :score)
                ON DUPLICATE KEY UPDATE Match_Score = VALUES(Match_Score), Generated_At = CURRENT_TIMESTAMP';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'job_id'  => $jobId,
            'score'   => $score,
        ]);
    }

    /**
     * @return array<int, array<string, mixed>> Open jobs joined with their cached match score, best first.
     */
    public function topForUser(int $userId, int $limit = 10): array
    {
        $sql = "SELECT j.*, r.Match_Score
                FROM Recommendations r
                JOIN Job_Details j ON j.Job_ID = r.Job_ID
                WHERE r.User_ID = :user_id AND j.Status = 'Open'
                ORDER BY r.Match_Score DESC
                LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
