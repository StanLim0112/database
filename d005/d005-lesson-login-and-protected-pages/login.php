<?php

session_name('club_session');
session_start();

$username = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    try {
        $db = new PDO(
            'mysql:host=127.0.0.1;dbname=club_tasks;charset=utf8mb4',
            'root',
            '0193'
        );
        $statement = $db->prepare(
            'SELECT id, username, password_hash FROM users WHERE username = :username'
        );
        $statement->execute(['username' => $username]);
        $account = $statement->fetch(PDO::FETCH_ASSOC);

        if ($account === false || !password_verify($password, $account['password_hash'])) {
            $message = 'The username or the password is wrong.';
        } else {
            session_regenerate_id(true);
            $_SESSION['account_id'] = $account['id'];
            $_SESSION['username'] = $account['username'];
            header('Location: index.php');
            exit;
        }

    } catch (PDOException $error) {
        error_log($error->getMessage());
        $message = 'Logging in is not available right now. Try again later.';
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.9/css/bootstrap.min.css">
</head>

<body>
    <main class="container py-4">
        <h1>Log in</h1>
        <?php if ($message !== ''): ?>
            <p class="alert alert-info"><?= $message ?></p>
        <?php endif; ?>
        <form method="post" action="login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" maxlength="30" required class="form-control"
                    value="<?= htmlspecialchars($username) ?>">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" required class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Log in</button>
        </form>
        <p class="mt-3">No account yet? <a href="register.php">Create an account</a>.</p>
    </main>
</body>

</html>