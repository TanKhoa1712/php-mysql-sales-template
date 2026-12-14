<?php

require_once '/var/www/src/config/session.php';
require_once '/var/www/src/config/database.php';

function adminCsrfToken(): string
{
    if (!isset($_SESSION['admin_csrf_token'])) {
        $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['admin_csrf_token'];
}

function adminCsrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(adminCsrfToken(), ENT_QUOTES, 'UTF-8')
        . '">';
}

function requireValidAdminCsrfToken(): void
{
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['admin_csrf_token'] ?? '';

    if (!is_string($submittedToken)
        || !is_string($sessionToken)
        || $sessionToken === ''
        || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(403);
        exit('Phiên biểu mẫu không hợp lệ. Vui lòng tải lại trang và thử lại.');
    }
}

function requireAdminRole(array $allowedRoles): array
{
    if (!isset($_SESSION['admin_user_id'])) {
        header('Location: /login.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        requireValidAdminCsrfToken();
    }

    $adminID = (int) $_SESSION['admin_user_id'];
    $stmt = $GLOBALS['conn']->prepare(
        'SELECT DisplayName, Role, IsActive FROM admin_users WHERE AdminID = ?'
    );
    $stmt->bind_param('i', $adminID);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$admin || (int) $admin['IsActive'] !== 1) {
        unset(
            $_SESSION['admin_user_id'],
            $_SESSION['admin_name'],
            $_SESSION['admin_role']
        );
        session_regenerate_id(true);
        header('Location: /login.php?disabled=1');
        exit;
    }

    $_SESSION['admin_name'] = $admin['DisplayName'];
    $_SESSION['admin_role'] = $admin['Role'];

    if (!in_array($admin['Role'], $allowedRoles, true)) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập chức năng này.');
    }

    return $admin;
}
