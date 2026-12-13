<?php

session_start();

require_once __DIR__ . '/../assignment/AssignmentService.php';
require_once __DIR__ . '/../task_list/TaskListService.php';

$passed = 0;
$failed = 0;

function runTest(string $testName, callable $test): void
{
    global $passed, $failed;

    $_SESSION = [];

    try {
        $test();
        $passed++;
        echo "[PASS] $testName\n";
    } catch (Throwable $e) {
        $failed++;
        echo "[FAIL] $testName: " . $e->getMessage() . "\n";
    }
}

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

runTest("Assignment starts incomplete", function () {
    $assignment = new Assignment(
        "Homework 1",
        "CS 2450",
        "2026-12-15"
    );

    check($assignment->getName() === "Homework 1", "Name is incorrect.");
    check($assignment->getCourse() === "CS 2450", "Course is incorrect.");
    check($assignment->getDueDate() === "2026-12-15", "Due date is incorrect.");
    check(!$assignment->isCompleted(), "Assignment should start incomplete.");
});

runTest("Valid assignment is created and stored", function () {
    $repository = new AssignmentRepository();
    $service = new AssignmentService($repository);

    $service->addAssignment(
        "  Homework 2  ",
        "  CS 2450  ",
        "2026-12-16"
    );

    $assignments = $service->getAllAssignments();

    check(count($assignments) === 1, "Assignment was not stored.");
    check($assignments[0]->getName() === "Homework 2", "Name was not trimmed.");
    check($assignments[0]->getCourse() === "CS 2450", "Course was not trimmed.");
});

runTest("Empty assignment name is rejected", function () {
    $repository = new AssignmentRepository();
    $service = new AssignmentService($repository);

    try {
        $service->addAssignment("", "CS 2450", "2026-12-16");
    } catch (InvalidArgumentException $e) {
        check(
            $e->getMessage() === "Please enter an assignment name.",
            "Unexpected validation message."
        );
        return;
    }

    throw new RuntimeException("Empty name was accepted.");
});

runTest("Invalid due date is rejected", function () {
    $repository = new AssignmentRepository();
    $service = new AssignmentService($repository);

    try {
        $service->addAssignment("Homework", "CS 2450", "2026-02-30");
    } catch (InvalidArgumentException $e) {
        check(
            $e->getMessage() === "Please enter a valid due date.",
            "Unexpected validation message."
        );
        return;
    }

    throw new RuntimeException("Invalid date was accepted.");
});

runTest("Assignment can be marked completed", function () {
    $repository = new AssignmentRepository();
    $service = new AssignmentService($repository);

    $service->addAssignment("Homework", "CS 2450", "2026-12-16");

    $result = $service->markAssignmentCompleted(0);
    $assignments = $service->getAllAssignments();

    check($result === true, "Mark completed returned false.");
    check($assignments[0]->isCompleted(), "Assignment is not completed.");
});

runTest("Invalid completion index is rejected", function () {
    $repository = new AssignmentRepository();
    $service = new AssignmentService($repository);

    $result = $service->markAssignmentCompleted(99);

    check($result === false, "Invalid index should return false.");
});

runTest("Assignments can be retrieved by course", function () {
    $repository = new AssignmentRepository();
    $service = new AssignmentService($repository);
    $taskListService = new TaskListService($repository);

    $service->addAssignment("Homework 1", "CS 2450", "2026-12-16");
    $service->addAssignment("Homework 2", "MATH 1190", "2026-12-17");

    $results = $taskListService->getAssignmentsByCourse("CS 2450");

    check(count($results) === 1, "Incorrect number of course assignments.");
    check(
        reset($results)->getCourse() === "CS 2450",
        "Retrieved assignment has the wrong course."
    );
});

runTest("Incomplete assignments can be retrieved", function () {
    $repository = new AssignmentRepository();
    $service = new AssignmentService($repository);
    $taskListService = new TaskListService($repository);

    $service->addAssignment("Homework 1", "CS 2450", "2026-12-16");
    $service->addAssignment("Homework 2", "CS 2450", "2026-12-17");

    $service->markAssignmentCompleted(0);

    $incomplete = $taskListService->getIncompleteAssignments();

    check(count($incomplete) === 1, "Incorrect number of incomplete assignments.");
    check(
        reset($incomplete)->getName() === "Homework 2",
        "Wrong incomplete assignment was returned."
    );
});

echo "\n";
echo "==============================\n";
echo "Tests passed: $passed\n";
echo "Tests failed: $failed\n";
echo "==============================\n";

if ($failed > 0) {
    exit(1);
}

exit(0);
