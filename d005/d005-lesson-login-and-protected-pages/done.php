<?php
session_name("club_session");
session_start();

if (!isset($_SESSION["account_id"])) {
    header('Location: login.php');
    exit;
}

$tasks = [];
$message = '';

try {
    $db = new PDO(
        'mysql:host=127.0.0.1;dbname=club_tasks;charset=utf8mb4',
        'root',
        '0193'
    );
    $statement = $db->query('SELECT * FROM tasks WHERE is_complete = 1 ORDER BY id  ASC');
    $tasks = $statement->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    error_log($error->getMessage());
    $message = 'The task list is not available right now. Try again later.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs Done</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.9/css/bootstrap.min.css">
</head>

<body>
    <main class="container py-4">
        <h1>Completed tasks</h1>
        <p>Logged in as <?= htmlspecialchars($_SESSION['username']) ?>.</p>
        <form method="post" action="logout.php" class="mb-3">
            <button type="submit" class="btn btn-outline-secondary btn-sm">Log out</button>
        </form>

        <?php if ($message !== ''): ?>
            <p class="alert alert-danger"><?= htmlspecialchars($message) ?></p>
        <?php elseif ($tasks === []): ?>
            <p>No job is done yet.</p>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($tasks as $task): ?>
                    <li class="list-group-item">
                        <?= htmlspecialchars($task['title']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <div class="mt-3">
            <a href="index.php" class="btn btn-dark btn-sm rounded-1">Back to tasks</a>
        </div>
    </main>
</body>

</html>