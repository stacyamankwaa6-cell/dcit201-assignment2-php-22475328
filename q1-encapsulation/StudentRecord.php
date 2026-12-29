<?php
// Name: Stacy Amankwaa | ID: 22475328 | Question 1
declare(strict_types=1);

class StudentRecord
{
    // Course code => score. Private: only this class can touch it.
    private array $scores = [];

    // "public" / "private" here creates and fills the properties (promotion)
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/\A\d{8}\z/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }
        $this->setName($name); // reuse the name check
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // 4 capital letters, a space, 3 digits
        if (!preg_match('/\A[A-Z]{4} \d{3}\z/', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false; // already added
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    // ?float means a float, or null if the course isn't there
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0.0; // avoid dividing by zero
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        // match(true) picks the first line whose condition is true
        return match (true) {
            $score === null => "N/A",
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}
