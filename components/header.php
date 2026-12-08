<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Fleur Knows Cosmetics';
}
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cartCount += (int)$qty;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Fleur Knows · Mỹ phẩm Cổ Tích</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app">
    <div class="fairytale-ribbon">
        <span>✦ LIVE YOUR FAIRYTALE · MIỄN PHÍ VẬN CHUYỂN ĐƠN TỪ 699.000₫ · TẶNG GƯƠNG SWAN BALLET CHO SET ALL-IN ✦</span>
    </div>

    <header class="site-header">
        <div class="brand">
            <span class="brand-icon" aria-hidden="true">✿</span>
            <div>
                <span class="brand-title">FLEUR KNOWS</span>
                <small>| Fairytale Atelier</small>
            </div>
        </div>
        <div class="student-label">
            <span class="student-icon" aria-hidden="true">♛</span>
            <span>Mỹ Phẩm Rococo · <strong>Cảm hứng Flower Knows</strong></span>
        </div>
    </header>

    <nav class="auth-nav" aria-label="Tài khoản">
        <a class="cart-pill" href="index.php?page=cart">❀ Giỏ hàng (<?= (int)$cartCount ?>)</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <span class="welcome-tag">Xin chào, <strong><?= htmlspecialchars($_SESSION['ho_ten'], ENT_QUOTES, 'UTF-8') ?></strong></span>
            <a href="permissions.php">Phân quyền</a>
            <a href="profile.php">Thông tin cá nhân</a>
            <a href="logout.php">Đăng xuất</a>
        <?php else: ?>
            <a href="permissions.php">Phân quyền</a>
            <a href="register.php">Đăng ký</a>
            <a href="login.php">Đăng nhập</a>
        <?php endif; ?>
    </nav>

<?php require __DIR__ . '/../navbar.php'; ?>
