<?php

require_once '/var/www/src/includes/admin/auth.php';
requireAdminRole(['admin']);
require_once '/var/www/src/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/suppliers/');
    exit;
}

$supplierID = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($supplierID <= 0) {
    header('Location: /admin/suppliers/');
    exit;
}

$stmt = $conn->prepare('DELETE FROM suppliers WHERE SupplierID = ?');
$stmt->bind_param('i', $supplierID);

try {
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: /admin/suppliers/');
    exit;
} catch (mysqli_sql_exception $e) {
    $stmt->close();
    $conn->close();

    if ((int) $e->getCode() === 1451) {
        header('Location: /admin/suppliers/?error=in_use');
        exit;
    }

    throw $e;
}
