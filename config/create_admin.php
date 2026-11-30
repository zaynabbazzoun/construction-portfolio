<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found.');
}

require __DIR__ . '/../config/db.php';

function read_input(string $prompt): string {
    echo $prompt;
    $line = fgets(STDIN);
    if ($line === false) {
        fwrite(STDERR, "Input cancelled.\n");
        exit(1);
    }
    return rtrim($line, "\r\n");
}

try {
    $table = $pdo->query("SHOW TABLES LIKE 'admins'")->fetchColumn();
    if (!$table) {
        fwrite(STDERR, "Missing admins table. Import database/upgrade_existing_db.sql first.\n");
        exit(1);
    }

    $username = trim(read_input('New admin username: '));
    if (!preg_match('/^[A-Za-z0-9_.-]{3,80}$/', $username)) {
        fwrite(STDERR, "Username must be 3–80 characters: letters, numbers, underscores, dots or hyphens.\n");
        exit(1);
    }

    $stmt = $pdo->prepare('SELECT id FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetchColumn()) {
        fwrite(STDERR, "This username already exists. No changes made.\n");
        exit(1);
    }

    echo "Note: password input may be visible in this terminal.\n";
    $password = read_input('New admin password (at least 12 characters): ');
    $confirm  = read_input('Confirm password: ');
    if (strlen($password) < 12 || strlen($password) > 72 || $password !== $confirm) {
        fwrite(STDERR, "Passwords must match and contain 12–72 bytes. No changes made.\n");
        exit(1);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    unset($password, $confirm);

    $insert = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
    $insert->execute([$username, $hash]);
    echo "Admin account created. You can now sign in at admin/login.php.\n";
} catch (PDOException $e) {
    error_log($e->getMessage());
    fwrite(STDERR, "Database operation failed. Check the database configuration and table.\n");
    exit(1);
}
