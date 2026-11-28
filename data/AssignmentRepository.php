
<?php

require_once __DIR__ . '/../assignment/Assignment.php';

class AssignmentRepository
{
    private string $sessionKey = 'student_assignments';

    public function save(Assignment $assignment): void
    {
        if (!isset($_SESSION[$this->sessionKey])) {
            $_SESSION[$this->sessionKey] = [];
        }

        $_SESSION[$this->sessionKey][] = $assignment;
    }

    public function getAll(): array
    {
        if (!isset($_SESSION[$this->sessionKey])) {
            return [];
        }

        return $_SESSION[$this->sessionKey];
    }

    public function getByCourse(string $course): array
    {
        return array_filter(
            $this->getAll(),
            function ($assignment) use ($course) {
                return $assignment->getCourse() === $course;
            }
        );
    }

    public function getIncomplete(): array
    {
        return array_filter(
            $this->getAll(),
            function ($assignment) {
                return !$assignment->isCompleted();
            }
        );
    }

    public function markCompleted(int $index): bool
    {
        if (!isset($_SESSION[$this->sessionKey][$index])) {
            return false;
        }

        $_SESSION[$this->sessionKey][$index]->markCompleted();

        return true;
    }
}
