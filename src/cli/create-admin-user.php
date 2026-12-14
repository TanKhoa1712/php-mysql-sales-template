<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once '/var/www/src/config/database.php';

function readHiddenPassword(string $prompt): string
{
    fwrite(STDOUT, $prompt);
    if (!function_exists('exec')) {
        throw new RuntimeException('Cannot disable terminal password echo.');
    }

    exec('stty -echo 2>&1', $output, $status);
    if ($status !== 0) {
        throw new RuntimeException('Cannot disable terminal password echo.');
    }

    try {
        $password = fgets(STDIN);
    } finally {
        exec('stty echo 2>&1', $output, $status);
        fwrite(STDOUT, PHP_EOL);
        if ($status !== 0) {
            throw new RuntimeException('Cannot restore terminal echo.');
        }
    }

    return rtrim($password === false ? '' : $password, "\r\n");
}

function readRequiredInput(string $prompt): string
{
    fwrite(STDOUT, $prompt);
    $value = fgets(STDIN);

    return trim($value === false ? '' : $value);
}

if (!stream_isatty(STDIN)) {
    fwrite(STDERR, "Run this command interactively with docker compose exec -it.\n");
    exit(1);
}

$email = strtolower(readRequiredInput('Admin email: '));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Invalid email address.\n");
    exit(1);
}

$displayName = readRequiredInput('Display name: ');
if ($displayName === '' || strlen($displayName) > 100) {
    fwrite(STDERR, "Display name is required and must be at most 100 characters.\n");
    exit(1);
}

fwrite(STDOUT, "Role (1 = admin, 2 = staff) [1]: ");
$roleChoice = trim((string) fgets(STDIN));
$role = $roleChoice === '2' ? 'staff' : 'admin';
if ($roleChoice !== '' && !in_array($roleChoice, ['1', '2'], true)) {
    fwrite(STDERR, "Choose 1 for admin or 2 for staff.\n");
    exit(1);
}

$password = readHiddenPassword('Password (minimum 12 characters): ');
$confirmation = readHiddenPassword('Confirm password: ');
if (strlen($password) < 12) {
    fwrite(STDERR, "Password must contain at least 12 characters.\n");
    exit(1);
}

if (!hash_equals($password, $confirmation)) {
    fwrite(STDERR, "Passwords do not match.\n");
    exit(1);
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare(
    'INSERT INTO admin_users (Email, DisplayName, PasswordHash, Role)
     VALUES (?, ?, ?, ?)'
);
$stmt->bind_param('ssss', $email, $displayName, $passwordHash, $role);

try {
    $stmt->execute();
    fwrite(STDOUT, "Created {$role} account for {$email}.\n");
} catch (mysqli_sql_exception $e) {
    if ((int) $e->getCode() === 1062) {
        fwrite(STDERR, "An account with that email already exists.\n");
        exit(1);
    }

    throw $e;
} finally {
    $stmt->close();
    $conn->close();
}
