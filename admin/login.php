<?php
require __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('index.php');
}

const MAX_ATTEMPTS = 5;
const LOCK_MINUTES = 10;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    $locked = $admin && $admin['locked_until'] && strtotime($admin['locked_until']) > time();

    if ($locked) {
        $error = 'Too many attempts. Please try again in a few minutes.';
    } else {
        // Verify even when the user doesn't exist, so timing doesn't reveal valid usernames
        $hash = $admin['password_hash'] ?? password_hash('x', PASSWORD_DEFAULT);
        $ok   = password_verify($password, $hash);

        if ($admin && $ok) {
            session_regenerate_id(true);
            $_SESSION['admin_id']      = (int) $admin['id'];
            $_SESSION['admin_name']    = $admin['username'];
            $_SESSION['last_activity'] = time();

            $pdo->prepare(
                'UPDATE admins SET failed_attempts = 0, locked_until = NULL, last_login = NOW() WHERE id = ?'
            )->execute([$admin['id']]);

            redirect('index.php');
        }

        if ($admin) {
            $attempts  = (int) $admin['failed_attempts'] + 1;
            $lockUntil = $attempts >= MAX_ATTEMPTS
                ? date('Y-m-d H:i:s', time() + LOCK_MINUTES * 60)
                : null;
            $pdo->prepare('UPDATE admins SET failed_attempts = ?, locked_until = ? WHERE id = ?')
                ->execute([$lockUntil ? 0 : $attempts, $lockUntil, $admin['id']]);
        }

        $error = 'Wrong username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="styles/admin.css" rel="stylesheet">
</head>
<body class="login-body">
  <main class="login-card">
    <div class="login-icon"><i class="bi bi-shield-lock"></i></div>
    <h1 class="h4 fw-bold text-center mb-1">Admin Login</h1>
    <p class="text-center text-muted small mb-4">Sign in to manage the portfolio</p>

    <?php if ($error): ?>
      <div class="alert alert-danger py-2"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" id="username" name="username" type="text"
               autocomplete="username" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
      </div>
      <div class="mb-4">
        <label class="form-label" for="password">Password</label>
        <input class="form-control" id="password" name="password" type="password"
               autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn btn-orange w-100">Log in</button>
    </form>
  </main>
</body>
</html>