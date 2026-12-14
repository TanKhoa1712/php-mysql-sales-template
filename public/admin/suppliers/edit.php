<?php

$pageTitle = 'Sửa nhà cung cấp';

require_once '/var/www/src/includes/admin/auth.php';
requireAdminRole(['admin']);
require_once '/var/www/src/config/database.php';

$supplierID = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($supplierID <= 0) {
    header('Location: /admin/suppliers/');
    exit;
}

$stmt = $conn->prepare(
    'SELECT SupplierID, SupplierName, ContactName, Address, City,
            PostalCode, Country, Phone
     FROM suppliers
     WHERE SupplierID = ?'
);
$stmt->bind_param('i', $supplierID);
$stmt->execute();
$supplier = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$supplier) {
    header('Location: /admin/suppliers/');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplierName = trim($_POST['supplier_name'] ?? '');
    $contactName = trim($_POST['contact_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $postalCode = trim($_POST['postal_code'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($supplierName === '') {
        $error = 'Tên nhà cung cấp không được để trống.';
    } else {
        $stmt = $conn->prepare(
            'UPDATE suppliers
             SET SupplierName = ?, ContactName = ?, Address = ?, City = ?,
                 PostalCode = ?, Country = ?, Phone = ?
             WHERE SupplierID = ?'
        );
        $stmt->bind_param(
            'sssssssi',
            $supplierName,
            $contactName,
            $address,
            $city,
            $postalCode,
            $country,
            $phone,
            $supplierID
        );

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header('Location: /admin/suppliers/');
            exit;
        }

        $error = 'Không thể cập nhật nhà cung cấp.';
        $stmt->close();
    }
}

require_once '/var/www/src/includes/admin/header.php';
require_once '/var/www/src/includes/admin/navbar.php';
?>

<div class="container mt-4">
    <h2 class="mb-4">Sửa nhà cung cấp</h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <?= adminCsrfField() ?>
        <?php
        $fields = [
            'supplier_name' => ['Tên nhà cung cấp', 'supplierName', true],
            'contact_name' => ['Người liên hệ', 'contactName', false],
            'address' => ['Địa chỉ', 'address', false],
            'city' => ['Thành phố', 'city', false],
            'postal_code' => ['Mã bưu chính', 'postalCode', false],
            'country' => ['Quốc gia', 'country', false],
            'phone' => ['Số điện thoại', 'phone', false],
        ];
        ?>
        <?php foreach ($fields as $name => [$label, $id, $required]): ?>
            <div class="mb-3">
                <label for="<?= $id ?>" class="form-label"><?= $label ?></label>
                <input
                    type="text"
                    class="form-control"
                    id="<?= $id ?>"
                    name="<?= $name ?>"
                    value="<?= htmlspecialchars(
                        $_POST[$name] ?? $supplier[
                            [
                                'supplier_name' => 'SupplierName',
                                'contact_name' => 'ContactName',
                                'address' => 'Address',
                                'city' => 'City',
                                'postal_code' => 'PostalCode',
                                'country' => 'Country',
                                'phone' => 'Phone',
                            ][$name]
                        ] ?? ''
                    ) ?>"
                    <?= $required ? 'required' : '' ?>
                >
            </div>
        <?php endforeach; ?>

        <button type="submit" class="btn btn-warning">Cập nhật</button>
        <a href="/admin/suppliers/" class="btn btn-secondary">Hủy</a>
    </form>
</div>

<?php
require_once '/var/www/src/includes/admin/footer.php';
$conn->close();
