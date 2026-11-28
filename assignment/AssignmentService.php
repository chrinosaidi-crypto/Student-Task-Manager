
<?php

require_once __DIR__ . '/Assignment.php';
require_once __DIR__ . '/../data/AssignmentRepository.php';

class AssignmentService
{
    private AssignmentRepository $repository;

    public function __construct(AssignmentRepository $repository)
    {
        $this->repository = $repository;
    }

    public function addAssignment(
        string $name,
        string $course,
        string $dueDate
    ): void {
        $name = trim($name);
        $course = trim($course);
        $dueDate = trim($dueDate);

        // Validate required information.
        if ($name === '') {
            throw new InvalidArgumentException(
                'Please enter an assignment name.'
            );
        }

        if ($course === '') {
            throw new InvalidArgumentException(
                'Please enter a class.'
            );
        }

        if ($dueDate === '') {
            throw new InvalidArgumentException(
                'Please enter a due date.'
            );
        }

        // Validate the date format.
        $date = DateTime::createFromFormat('!Y-m-d', $dueDate);

        if (!$date || $date->format('Y-m-d') !== $dueDate) {
            throw new InvalidArgumentException(
                'Please enter a valid due date.'
            );
        }

        // Create and save the assignment.
        $assignment = new Assignment(
            $name,
            $course,
            $dueDate
        );

        $this->repository->save($assignment);
    }

    public function getAllAssignments(): array
    {
        return $this->repository->getAll();
    }

    public function markAssignmentCompleted(int $index): bool
    {
        return $this->repository->markCompleted($index);
    }
}
