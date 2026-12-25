<?php

$members = [];
$message = '';
$memberCount = 0;

try {
    $db = new PDO(
        'mysql:host=127.0.0.1;dbname=club_tasks;charset=utf8mb4',
        'root',
        '0193'
    );
    $result = $db->query('SELECT username FROM users ORDER BY username ASC');
    $members = $result->fetchAll(PDO::FETCH_ASSOC);
    $memberCount = count($members);
} catch (PDOException $error) {
    error_log($error->getMessage());
    $message = 'The member list is currently unavailable.';
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Member List</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.9/css/bootstrap.min.css">
</head>

<body>
    <main class="container py-4">
        <?php if ($message !== ''): ?>
            <p class="alert alert-danger"><?= $message ?></p>
        <?php elseif ($members === []): ?>
            <p>No members yet.</p>
        <?php else: ?>
            <!-- MemberCount comparison suggested by AI when I did my checking, left it here so I can remember -->
            <p><?= htmlspecialchars((string) $memberCount) ?> <?= $memberCount === 1 ? 'member' : 'members' ?></p>
            <ul class="list-group">
                <?php foreach ($members as $member): ?>
                    <li class="list-group-item">
                        <?= htmlspecialchars($member['username']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
</body>

</html>