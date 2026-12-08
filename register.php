<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($username === '' || $fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Vui lòng nhập đầy đủ tên đăng nhập, họ tên và email hợp lệ.';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
    } elseif ($password !== $confirm) {
        $error = 'Mật khẩu nhập lại không khớp.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Tên đăng nhập hoặc email đã tồn tại.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO users (username, full_name, email, password_hash, role_code)
                 VALUES (?, ?, ?, ?, 'customer')"
            );
            $stmt->execute([$username, $fullName, $email, $hash]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}

$pageTitle = 'Đăng ký thành viên';
require __DIR__ . '/components/header.php';
?>
<main class="main-content auth-main">
    <section class="panel auth-panel rococo-panel">
        <span class="eyebrow">FLEUR KNOWS · THÀNH VIÊN MỚI</span>
        <h1>Đăng ký tài khoản</h1>
        <?php if ($error !== ''): ?>
            <p class="auth-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label for="username">Tên đăng nhập</label>
                <input id="username" name="username" required maxlength="100">
            </div>
            <div class="form-group">
                <label for="full_name">Họ và tên</label>
                <input id="full_name" name="full_name" required maxlength="150">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required maxlength="190">
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Nhập lại mật khẩu</label>
                <input id="confirm_password" type="password" name="confirm_password" required>
            </div>
            <button class="btn-rococo-primary" type="submit">Đăng ký ngay</button>
            <a class="button-link" href="login.php">Đã có tài khoản?</a>
        </form>
    </section>
</main>
<?php require __DIR__ . '/components/footer.php'; ?>
