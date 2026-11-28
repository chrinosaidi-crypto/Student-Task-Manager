
<?php

require_once __DIR__ . '/../assignment/Assignment.php';

class TaskList
{
    private array $assignments = [];

    public function addAssignment(Assignment $assignment): void
    {
        $this->assignments[] = $assignment;
    }

    public function getAssignments(): array
    {
        return $this->assignments;
    }

    public function getAssignmentsByCourse(string $course): array
    {
        return array_filter(
            $this->assignments,
            function ($assignment) use ($course) {
                return $assignment->getCourse() === $course;
            }
        );
    }

    public function getIncompleteAssignments(): array
    {
        return array_filter(
            $this->assignments,
            function ($assignment) {
                return !$assignment->isCompleted();
            }
        );
    }
}
