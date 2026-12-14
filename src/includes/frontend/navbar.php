<?php

if (isset($_SESSION['admin_user_id'])) {
    require_once '/var/www/src/includes/admin/auth.php';
}

$cartCount = array_sum($_SESSION['cart'] ?? []);
$isLoggedIn = isset($_SESSION['customer_id']);
$customerName = $_SESSION['customer_name'] ?? '';
$isAdminLoggedIn = isset($_SESSION['admin_user_id']);
$adminName = $_SESSION['admin_name'] ?? '';

?>

<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container store-navbar-wrap">
        <a class="navbar-brand store-brand" href="/" aria-label="KhoaMart - Trang chủ">
            <span class="brand-mark" aria-hidden="true">K</span>
            <span class="brand-name">Khoa<span>Mart</span><small>MUA SẮM THÔNG MINH</small></span>
        </a>

        <div class="store-account-shortcuts">
            <?php if ($isAdminLoggedIn): ?>
                <span class="store-customer">Xin chào, <?= htmlspecialchars($adminName) ?></span>
                <a class="store-login-shortcut" href="/admin/">Quản trị</a>
                <form action="/admin/logout.php" method="post" class="d-inline">
                    <?= adminCsrfField() ?>
                    <button type="submit" class="store-login-shortcut">
                        Đăng xuất
                    </button>
                </form>
            <?php elseif ($isLoggedIn): ?>
                <span class="store-customer">Xin chào, <?= htmlspecialchars($customerName) ?></span>
                <a class="store-login-shortcut" href="/logout.php">Đăng xuất</a>
            <?php else: ?>
                <a class="store-login-shortcut" href="/login.php">Đăng nhập</a>
                <a class="store-register-shortcut" href="/register.php">Đăng ký</a>
            <?php endif; ?>

            <a
                class="store-cart-link"
                href="/cart.php"
                aria-label="Giỏ hàng<?= $cartCount > 0 ? ', ' . (int) $cartCount . ' sản phẩm' : '' ?>"
            >
                Giỏ hàng
                <?php if ($cartCount > 0): ?>
                    <span class="store-cart-dot" aria-hidden="true"></span>
                <?php endif; ?>
            </a>
        </div>

    </div>
    <div class="store-category-nav">
        <div class="container d-flex align-items-center gap-4">
            <a href="/">Trang chủ</a>
            <a href="/products.php">Tất cả sản phẩm</a>
            <span class="ms-auto d-none d-lg-inline">Giá tốt · Chọn nhanh · Đặt hàng tiện lợi</span>
        </div>
    </div>
</nav>
