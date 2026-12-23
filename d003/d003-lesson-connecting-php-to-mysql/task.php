<?php

$tasks = [];
$message = '';
$taskId = 3;

try {
    $db = new PDO(
        'mysql:host=127.0.0.1;dbname=club_tasks;charset=utf8mb4',
        'root',
        '0193'
    );
    $statement = $db->prepare('SELECT id, title, is_complete FROM tasks WHERE id = :task_id');
    $statement->execute(['task_id' => $taskId]);
    $tasks = $statement->fetchAll(PDO::FETCH_ASSOC);
    // fetch also works for single statement
} catch (PDOException $error) {
    error_log($error->getMessage());
    $message = 'The task list is not available right now. Try again later.';
}

?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task <?= $taskId ?></title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.9/css/bootstrap.min.css">
</head>

<body>
    <main class="container py-4">
        <?php if ($message !== ''): ?>
            <!-- No database error message -->
            <p class="alert alert-danger"><?= $message ?></p>
        <?php else: ?>
            <!-- If there is database -->
            <?php if ($tasks === []): ?>
                <p>No task with the id <?= $taskId ?>.</p>
            <?php else: ?>
                <!-- To define the array variable from fetchAll -->
                <?php $task = $tasks[0]; ?>
                <h1><?= htmlspecialchars($task['title']) ?></h1>
                <?php if ($task['is_complete'] === 1): ?>
                    <p>Done</p>
                <?php else: ?>
                    <p>Not done</p>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>

</html>