<?php

$username = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($username === '' || $email === '') {
        $message = 'Fill in the username and the email.';
    } elseif ($password !== $confirmPassword) {
        $message = 'The two passwords are not the same.';
    } elseif (strlen($password) < 8) {
        $message = 'The password needs at least 8 characters.';
    }

    if ($message === '') {
        try {
            $db = new PDO(
                'mysql:host=127.0.0.1;dbname=club_tasks;charset=utf8mb4',
                'root',
                '0193'
            );

            $statement = $db->prepare('SELECT id FROM users WHERE username = :username');
            $statement->execute(['username' => $username]);
            if ($statement->fetchAll(PDO::FETCH_ASSOC) !== []) {
                $message = 'This username is already taken.';
            }

            if ($message === '') {
                $statement = $db->prepare('SELECT id FROM users WHERE email = :email');
                $statement->execute(['email' => $email]);
                if ($statement->fetchAll(PDO::FETCH_ASSOC) !== []) {
                    $message = 'This email already has an account.';
                }
            }

            if ($message === '') {
                $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
                $statement = $db->prepare(
                    'INSERT INTO users (username, email, password_hash)
                     VALUES (:username, :email, :password_hash)'
                );
                $statement->execute([
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => $passwordHash,
                ]);
                $message = 'Your account is ready. You are not logged in yet.';
                $username = '';
                $email = '';
            }
        } catch (PDOException $error) {
            error_log($error->getMessage());
            $message = 'Registration is not available right now. Try again later.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create an account</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.9/css/bootstrap.min.css">
  </head>
  <body>
    <main class="container py-4">
      <h1>Create an account</h1>
      <?php if ($message !== ''): ?>
        <p class="alert alert-info"><?= $message ?></p>
      <?php endif; ?>
      <form method="post" action="register.php">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" id="username" name="username" maxlength="30" required
                 class="form-control" value="<?= htmlspecialchars($username) ?>">
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" maxlength="254" required
                 class="form-control" value="<?= htmlspecialchars($email) ?>">
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" required class="form-control">
        </div>
        <div class="mb-3">
          <label for="confirm_password" class="form-label">Password again</label>
          <input type="password" id="confirm_password" name="confirm_password" required
                 class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Create account</button>
      </form>
    </main>
  </body>
</html>
