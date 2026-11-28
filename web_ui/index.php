
<?php

// Load the Assignment class before starting the session.
require_once __DIR__ . '/../assignment/Assignment.php';

session_start();

require_once __DIR__ . '/../data/AssignmentRepository.php';
require_once __DIR__ . '/../assignment/AssignmentService.php';
require_once __DIR__ . '/../task_list/TaskListService.php';

// Create the application services.
$repository = new AssignmentRepository();
$assignmentService = new AssignmentService($repository);
$taskListService = new TaskListService($repository);

$message = '';
$messageType = '';

// Handle form submissions.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Handle marking an assignment as completed.
    if (($_POST['action'] ?? '') === 'markCompleted') {

        $index = filter_var(
            $_POST['assignmentIndex'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($index !== false && $index !== null && $index >= 0
            && $assignmentService->markAssignmentCompleted($index)) {
            $message = 'Assignment marked as completed!';
            $messageType = 'success';
        } else {
            $message = 'Unable to find that assignment.';
            $messageType = 'error';
        }

    } else {

        // Handle adding a new assignment.
        try {
            $name = $_POST['assignmentName'] ?? '';
            $course = $_POST['course'] ?? '';
            $dueDate = $_POST['dueDate'] ?? '';

            $assignmentService->addAssignment(
                $name,
                $course,
                $dueDate
            );

            $message = 'Assignment successfully added!';
            $messageType = 'success';

        } catch (InvalidArgumentException $error) {
            $message = $error->getMessage();
            $messageType = 'error';
        }
    }
}

// Retrieve assignments.
$assignments = $taskListService->getAllAssignments();

// Safely display text.
function escapeHTML(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Task Manager</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Student Task Manager</h1>
        <p>Organize your assignments and stay on track.</p>
    </header>

    <main>

        <section class="form-section">

            <h2>Add a New Assignment</h2>

            <?php if ($message !== ''): ?>
                <div class="message <?= escapeHTML($messageType) ?>">
                    <?= escapeHTML($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php">

                <label for="assignmentName">Assignment Name</label>

                <input
                    type="text"
                    id="assignmentName"
                    name="assignmentName"
                    placeholder="Enter assignment name"
                    value="<?= escapeHTML($_POST['assignmentName'] ?? '') ?>"
                >

                <label for="course">Class</label>

                <input
                    type="text"
                    id="course"
                    name="course"
                    placeholder="Enter class name"
                    value="<?= escapeHTML($_POST['course'] ?? '') ?>"
                >

                <label for="dueDate">Due Date</label>

                <input
                    type="date"
                    id="dueDate"
                    name="dueDate"
                    value="<?= escapeHTML($_POST['dueDate'] ?? '') ?>"
                >

                <button type="submit">Add Assignment</button>

            </form>

        </section>

        <section class="task-section">

            <h2>My Assignments</h2>

            <?php if (empty($assignments)): ?>

                <p>No assignments have been added yet.</p>

            <?php else: ?>

                <table>
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Class</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($assignments as $index => $assignment): ?>

                            <tr>
                                <td>
                                    <?= escapeHTML($assignment->getName()) ?>
                                </td>

                                <td>
                                    <?= escapeHTML($assignment->getCourse()) ?>
                                </td>

                                <td>
                                    <?= escapeHTML($assignment->getDueDate()) ?>
                                </td>

                                <td>
                                    <?= $assignment->isCompleted()
                                        ? 'Completed'
                                        : 'Incomplete' ?>
                                </td>

                                <td>
                                    <?php if (!$assignment->isCompleted()): ?>
                                        <form method="POST" action="index.php">
                                            <input
                                                type="hidden"
                                                name="action"
                                                value="markCompleted"
                                            >

                                            <input
                                                type="hidden"
                                                name="assignmentIndex"
                                                value="<?= (int) $index ?>"
                                            >

                                            <button type="submit">
                                                Mark Complete
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        Completed
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>

        </section>

    </main>

    <footer>
        <p>CS 2450 - Software Engineering | Student Task Manager</p>
    </footer>

</body>
</html>
