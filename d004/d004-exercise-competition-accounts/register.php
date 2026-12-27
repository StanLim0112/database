<?php

$username = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Check for empty or unmatching password
    if ($username === '' || $email === '') {
        $message = 'Fill in the username and the email.';
    } elseif ($password !== $confirmPassword) {
        $message = 'The two passwords are not the same.';
    } elseif (strlen($password) < 8) {
        $message = 'The password needs to be at least 8 characters.';
    }

    // After checking all input is correct it will then move on to the database part
    if ($message === '') {
        try {
            $db = new PDO(
                'mysql:host=127.0.0.1;dbname=competition_results;charset=utf8mb4',
                'root',
                '0193'
            );
            // From here it is comparing username is taken or not
            $statement = $db->prepare('SELECT id FROM accounts WHERE username = :username');
            $statement->execute(['username' => $username]);
            if ($statement->fetchAll(PDO::FETCH_ASSOC) !== []) {
                $message = 'This username is already taken.';
            }
            // Now it is comparing email
            // Added a guard for email as well (not in lesson)
            if ($message === '') {
                $statement = $db->prepare('SELECT id FROM accounts WHERE email = :email');
                $statement->execute(['email' => $email]);
                if ($statement->fetchAll(PDO::FETCH_ASSOC) !== []) {
                    $message = 'This email already has an account.';
                }
            }

            // So once the checks are done, it will hash the password first and then proceed to INSERT the data into the database table
            if ($message === '') {
                $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
                $statement = $db->prepare('INSERT INTO accounts (username, email, password_hash) VALUES (:username, :email, :password_hash)');
                $statement->execute(['username' => $username, 'email' => $email, 'password_hash' => $passwordHash]);
                $message = 'Your account is ready. You are not logged in yet.';
                $username = '';
                $email = '';
            }
        } catch (PDOException $error) {
            error_log($error->getMessage());
            $message = 'Registration is not available right now. Please try again later.';

        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register member</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.9/css/bootstrap.min.css">
</head>

<!-- Note: Had AI to help me design the bootstrap for nice visuals only -->

<body>
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-sm-5">
                        <h1 class="h3 fw-semibold mb-4 text-center">Create an account</h1>

                        <?php if ($message !== ''): ?>
                            <div class="alert alert-secondary border-0 rounded-3" role="alert">
                                <?= htmlspecialchars($message) ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="register.php" class="vstack gap-3">
                            <div>
                                <label for="username" class="form-label small fw-medium text-secondary">Username</label>
                                <input type="text" id="username" name="username" maxlength="30" required
                                    class="form-control form-control-lg bg-light border-0"
                                    value="<?= htmlspecialchars($username) ?>">
                            </div>

                            <div>
                                <label for="email" class="form-label small fw-medium text-secondary">Email</label>
                                <input type="email" id="email" name="email" maxlength="254" required
                                    class="form-control form-control-lg bg-light border-0"
                                    value="<?= htmlspecialchars($email) ?>">
                            </div>

                            <div>
                                <label for="password" class="form-label small fw-medium text-secondary">Password</label>
                                <input type="password" id="password" name="password" required
                                    class="form-control form-control-lg bg-light border-0">
                            </div>

                            <div>
                                <label for="confirm_password" class="form-label small fw-medium text-secondary">Password
                                    again</label>
                                <input type="password" id="confirm_password" name="confirm_password" required
                                    class="form-control form-control-lg bg-light border-0">
                            </div>

                            <button type="submit" class="btn btn-dark btn-lg w-100 mt-2">Create account</button>
                        </form>
                        <hr class="my-4 text-secondary-emphasis opacity-25">
                        <p class="text-center small text-secondary mb-0">
                            Already registered?
                            <a href="index.php"
                                class="link-dark fw-medium text-decoration-none border-bottom border-dark pb-1">
                                Back to competition board
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </main>
</body>

</html>