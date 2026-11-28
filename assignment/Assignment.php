
<?php

class Assignment
{
    private string $name;
    private string $course;
    private string $dueDate;
    private bool $completed;

    public function __construct(
        string $name,
        string $course,
        string $dueDate
    ) {
        $this->name = $name;
        $this->course = $course;
        $this->dueDate = $dueDate;
        $this->completed = false;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCourse(): string
    {
        return $this->course;
    }

    public function getDueDate(): string
    {
        return $this->dueDate;
    }

    public function isCompleted(): bool
    {
        return $this->completed;
    }

    public function markCompleted(): void
    {
        $this->completed = true;
    }
}
