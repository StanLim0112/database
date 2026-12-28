<?php

session_name('club_session');
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$_SESSION = [];
setcookie('club_session', '', time() - 3600, '/');
session_destroy();

header('Location: login.php');
exit;
