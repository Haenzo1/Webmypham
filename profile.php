<?php
require_once __DIR__ . '/session.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/permission.php';
$pageTitle = 'Thông tin cá nhân';
require __DIR__ . '/components/header.php';
?>
<div class="workspace">
    <?php require __DIR__ . '/components/left.php'; ?>
    <main class="main-content fk-container fk-inner-main">
        <section class="panel rococo-panel auth-panel">
            <span class="eyebrow">FLEUR KNOWS · HỒ SƠ CÁ NHÂN</span>
            <h1>Thông tin cá nhân</h1>
            <p>Tài khoản: <strong><?= h($_SESSION['username']) ?></strong></p>
            <p>Họ tên: <?= h($_SESSION['ho_ten']) ?></p>
            <p>Email: <?= h($_SESSION['email']) ?></p>
            <p>Vai trò: <strong><?= h($role) ?></strong></p>
            <a class="button-link" href="index.php">Quay về trang chủ</a>
        </section>
    </main>
</div>
<?php require __DIR__ . '/components/footer.php'; ?>
