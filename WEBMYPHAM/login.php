<?php
require_once __DIR__ . '/session.php';
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$pageTitle = 'Đăng nhập';
require __DIR__ . '/components/header.php';
?>
<main class="main-content auth-main">
    <section class="panel auth-panel rococo-panel">
        <span class="eyebrow">FLEUR KNOWS · TÀI KHOẢN</span>
        <h1>Đăng nhập</h1>
        <?php if (isset($_GET['error'])): ?>
            <p class="auth-error" role="alert">Sai tài khoản hoặc mật khẩu</p>
        <?php endif; ?>
        <?php if (isset($_GET['registered'])): ?>
            <p class="menu-success" role="status">Đăng ký thành công! Bạn có thể đăng nhập ngay.</p>
        <?php endif; ?>
        <form action="login_check.php" method="post">
            <div class="form-group">
                <label for="username">Tên đăng nhập hoặc email</label>
                <input id="username" name="username" autocomplete="username" required placeholder="admin / khachhang / nhanvien / quanly">
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required placeholder="Mật khẩu mẫu: 123456">
            </div>
            <button class="btn-rococo-primary" type="submit">Đăng nhập</button>
            <a class="button-link" href="index.php">Trang chủ</a>
        </form>
        <p style="margin-top: 16px; font-size: 13px; color: var(--muted);">
            Tài khoản mẫu (mật khẩu <code>123456</code>): <code>admin</code>, <code>khachhang</code>, <code>nhanvien</code>, <code>quanly</code>.
        </p>
    </section>
</main>
<?php require __DIR__ . '/components/footer.php'; ?>
