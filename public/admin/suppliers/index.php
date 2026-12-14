<?php

$pageTitle = 'Quản lý nhà cung cấp';

require_once '/var/www/src/includes/admin/auth.php';
requireAdminRole(['admin']);
require_once '/var/www/src/config/database.php';

$result = $conn->query(
    'SELECT SupplierID, SupplierName, ContactName, Address, City,
            PostalCode, Country, Phone
     FROM suppliers
     ORDER BY SupplierID'
);

require_once '/var/www/src/includes/admin/header.php';
require_once '/var/www/src/includes/admin/navbar.php';

$deleteError = ($_GET['error'] ?? '') === 'in_use'
    ? 'Nhà cung cấp đang có sản phẩm liên kết nên không thể xóa.'
    : '';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Quản lý nhà cung cấp</h2>
        <a href="/admin/suppliers/create.php" class="btn btn-primary">
            Thêm nhà cung cấp
        </a>
    </div>

    <?php if ($deleteError !== ''): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($deleteError) ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên nhà cung cấp</th>
                    <th>Người liên hệ</th>
                    <th>Điện thoại</th>
                    <th>Thành phố</th>
                    <th>Quốc gia</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($supplier = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int) $supplier['SupplierID'] ?></td>
                        <td><?= htmlspecialchars($supplier['SupplierName']) ?></td>
                        <td><?= htmlspecialchars($supplier['ContactName'] ?? '') ?></td>
                        <td><?= htmlspecialchars($supplier['Phone'] ?? '') ?></td>
                        <td><?= htmlspecialchars($supplier['City'] ?? '') ?></td>
                        <td><?= htmlspecialchars($supplier['Country'] ?? '') ?></td>
                        <td>
                            <a
                                href="/admin/suppliers/edit.php?id=<?= (int) $supplier['SupplierID'] ?>"
                                class="btn btn-sm btn-warning"
                            >
                                Sửa
                            </a>
                            <form
                                action="/admin/suppliers/delete.php"
                                method="post"
                                class="d-inline"
                                onsubmit="return confirm('Bạn có chắc muốn xóa nhà cung cấp này?');"
                            >
                                <?= adminCsrfField() ?>
                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $supplier['SupplierID'] ?>"
                                >
                                <button type="submit" class="btn btn-sm btn-danger">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
require_once '/var/www/src/includes/admin/footer.php';
$conn->close();
