
<?php

/**
 * TaskListService retrieves assignments from the repository.
 * It supports displaying all assignments, filtering by class,
 * and retrieving incomplete assignments.
 */

require_once __DIR__ . '/../data/AssignmentRepository.php';

class TaskListService
{
    private AssignmentRepository $repository;

    public function __construct(AssignmentRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllAssignments(): array
    {
        return $this->repository->getAll();
    }

    public function getAssignmentsByCourse(string $course): array
    {
        return $this->repository->getByCourse($course);
    }

    public function getIncompleteAssignments(): array
    {
        return $this->repository->getIncomplete();
    }
}
