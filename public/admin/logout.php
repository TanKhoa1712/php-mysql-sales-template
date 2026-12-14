<?php

require_once '/var/www/src/includes/admin/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/');
    exit;
}

requireValidAdminCsrfToken();

unset(
    $_SESSION['admin_user_id'],
    $_SESSION['admin_name'],
    $_SESSION['admin_role'],
    $_SESSION['admin_csrf_token']
);

session_regenerate_id(true);

header('Location: /login.php');
exit;
