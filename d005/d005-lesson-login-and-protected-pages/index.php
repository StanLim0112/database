<?php

session_name('club_session');
session_start();

if (!isset($_SESSION['account_id'])) {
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
  $result = $db->query('SELECT id, title, is_complete FROM tasks ORDER BY id');
  $tasks = $result->fetchAll(PDO::FETCH_ASSOC);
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
  <title>Club tasks</title>
  <link rel="stylesheet" href="vendor/bootstrap-5.3.9/css/bootstrap.min.css">
</head>

<body>
  <main class="container py-4">
    <h1>Club tasks</h1>
    <p>
      Logged in as
      <?= htmlspecialchars($_SESSION['username']) ?>.
    </p>
    <form method="post" action="logout.php" class="mb-3">
      <button type="submit" class="btn btn-outline-secondary btn-sm">Log out</button>
    </form>


    <?php if ($message !== ''): ?>
      <p class="alert alert-danger"><?= $message ?></p>
    <?php elseif ($tasks === []): ?>
      <p>No tasks yet.</p>
    <?php else: ?>
      <ul class="list-group">
        <?php foreach ($tasks as $task): ?>
          <li class="list-group-item">
            <?= htmlspecialchars($task['title']) ?>
            <?php if ($task['is_complete'] === 1): ?>
              <span class="badge text-bg-success">Done</span>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="mt-3">
      <a href="done.php" class="btn btn-dark btn-sm rounded-1">Back to completed task</a>
    </div>
  </main>
</body>

</html>