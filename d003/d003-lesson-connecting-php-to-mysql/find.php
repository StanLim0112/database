<?php

$db = new PDO(
    'mysql:host=127.0.0.1;dbname=club_tasks;charset=utf8mb4',
    'root',
    '0193'
);
$title = 'Book the room';
$statement = $db->prepare('SELECT id, title FROM tasks WHERE title = :title');
$statement->execute(['title' => $title]);
$tasks = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
<pre><?php print_r($tasks); ?></pre>
