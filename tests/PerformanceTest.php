<?php

require_once __DIR__ . '/../assignment/Assignment.php';
require_once __DIR__ . '/../data/AssignmentRepository.php';
require_once __DIR__ . '/../task_list/TaskListService.php';

// Use a separate session name for this performance test.

$repository = new AssignmentRepository();
$taskListService = new TaskListService($repository);

// Create 500 test assignments across 5 courses.
$_SESSION['student_assignments'] = [];

$courses = ['CS2450', 'CS4350', 'CS4150', 'CS4550', 'MATH1190'];

for ($i = 1; $i <= 500; $i++) {
    $course = $courses[($i - 1) % count($courses)];

    $repository->save(
        new Assignment(
            "Performance Test Assignment $i",
            $course,
            '2026-12-20'
        )
    );
}

// Measure 20 assignment-list retrieval requests.
$times = [];

for ($i = 1; $i <= 20; $i++) {
    $start = microtime(true);

    $assignments = $taskListService->getAllAssignments();

    $end = microtime(true);

    $elapsed = ($end - $start) * 1000;
    $times[] = $elapsed;

    printf(
        "Request %02d: %.3f ms | Assignments: %d\n",
        $i,
        $elapsed,
        count($assignments)
    );
}

$maxTime = max($times);
$averageTime = array_sum($times) / count($times);

echo "\nAverage time: " . number_format($averageTime, 3) . " ms\n";
echo "Maximum time: " . number_format($maxTime, 3) . " ms\n";

if ($maxTime <= 2000) {
    echo "NFR-2 RESULT: PASS\n";
} else {
    echo "NFR-2 RESULT: FAIL\n";
}
