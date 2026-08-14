<?php
declare(strict_types=1);

/**
 * Weighted job-fit scorer:
 *   Score = Skills*0.50 + Experience*0.25 + Qualification*0.15 + Location*0.10
 * Each component is scored 0-100; results are cached in Recommendations.
 */
final class MatchingEngine
{
    private const WEIGHT_SKILLS        = 0.50;
    private const WEIGHT_EXPERIENCE    = 0.25;
    private const WEIGHT_QUALIFICATION = 0.15;
    private const WEIGHT_LOCATION      = 0.10;

    private JobSeekerModel $seekerModel;
    private JobModel $jobModel;
    private RecommendationModel $recommendationModel;

    public function __construct()
    {
        $this->seekerModel = new JobSeekerModel();
        $this->jobModel = new JobModel();
        $this->recommendationModel = new RecommendationModel();
    }

    public function calculate(array $seeker, array $job): float
    {
        $skills        = $this->skillsMatch((string) ($seeker['Skills'] ?? ''), (string) ($job['Required_Skills'] ?? ''));
        $experience    = $this->experienceMatch((float) ($seeker['Experience'] ?? 0), (float) ($job['Experience'] ?? 0));
        $qualification = $this->qualificationMatch((string) ($seeker['Qualification'] ?? ''), (string) ($job['Qualification'] ?? ''));
        $location      = $this->locationMatch((string) ($seeker['Preferred_Location'] ?? ''), (string) ($job['Location'] ?? ''));

        $score = ($skills * self::WEIGHT_SKILLS)
            + ($experience * self::WEIGHT_EXPERIENCE)
            + ($qualification * self::WEIGHT_QUALIFICATION)
            + ($location * self::WEIGHT_LOCATION);

        return round(min(100.0, max(0.0, $score)), 2);
    }

    /**
     * Recomputes and caches scores for one seeker against every open job.
     *
     * @return array<int, float> Job_ID => score
     */
    public function generateForSeeker(int $userId): array
    {
        $seeker = $this->seekerModel->findById($userId);
        if ($seeker === false) {
            return [];
        }

        $results = [];
        foreach ($this->jobModel->allOpen() as $job) {
            $score = $this->calculate($seeker, $job);
            $this->recommendationModel->upsert($userId, (int) $job['Job_ID'], $score);
            $results[(int) $job['Job_ID']] = $score;
        }

        return $results;
    }

    /**
     * Recomputes and caches scores for one job against every active seeker.
     * Call this after a recruiter posts a new job.
     *
     * @return array<int, float> User_ID => score
     */
    public function generateForJob(int $jobId): array
    {
        $job = $this->jobModel->findById($jobId);
        if ($job === false) {
            return [];
        }

        $results = [];
        foreach ($this->seekerModel->all() as $seeker) {
            $score = $this->calculate($seeker, $job);
            $this->recommendationModel->upsert((int) $seeker['User_ID'], $jobId, $score);
            $results[(int) $seeker['User_ID']] = $score;
        }

        return $results;
    }

    private function skillsMatch(string $seekerSkills, string $requiredSkills): float
    {
        $required = $this->normalizeSkillList($requiredSkills);
        if ($required === []) {
            return 100.0;
        }

        $owned = $this->normalizeSkillList($seekerSkills);
        if ($owned === []) {
            return 0.0;
        }

        $matched = array_intersect($required, $owned);

        return (count($matched) / count($required)) * 100.0;
    }

    /**
     * @return array<int, string>
     */
    private function normalizeSkillList(string $skills): array
    {
        $items = array_map('trim', explode(',', strtolower($skills)));
        $items = array_filter($items, static fn (string $s): bool => $s !== '');

        return array_values(array_unique($items));
    }

    private function experienceMatch(float $seekerYears, float $requiredYears): float
    {
        if ($requiredYears <= 0.0 || $seekerYears >= $requiredYears) {
            return 100.0;
        }

        return max(0.0, ($seekerYears / $requiredYears) * 100.0);
    }

    private function qualificationMatch(string $seekerQualification, string $jobQualification): float
    {
        $seekerQualification = strtolower(trim($seekerQualification));
        $jobQualification = strtolower(trim($jobQualification));

        if ($jobQualification === '') {
            return 100.0;
        }

        if ($seekerQualification === $jobQualification) {
            return 100.0;
        }

        if ($seekerQualification !== ''
            && (str_contains($seekerQualification, $jobQualification) || str_contains($jobQualification, $seekerQualification))
        ) {
            return 70.0;
        }

        return 0.0;
    }

    private function locationMatch(string $seekerLocation, string $jobLocation): float
    {
        $seekerLocation = strtolower(trim($seekerLocation));
        $jobLocation = strtolower(trim($jobLocation));

        if ($jobLocation === '' || $jobLocation === 'remote') {
            return 100.0;
        }

        return $seekerLocation === $jobLocation ? 100.0 : 0.0;
    }
}
