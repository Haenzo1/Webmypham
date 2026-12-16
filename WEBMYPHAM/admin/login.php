<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../session.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $pdo = getConnection();

    $stmt = $pdo->prepare(
        "SELECT id, full_name, email, password_hash, role_code
         FROM users
         WHERE email = ? AND role_code = 'admin'"
    );

    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        $_SESSION['admin_role'] = $admin['role_code'];

        header('Location: index.php');
        exit;
    }

    $error = 'Email hoặc mật khẩu Admin không chính xác.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin | Fleur Knows</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="admin-app">
    <main class="admin-main" style="display:flex;justify-content:center;align-items:flex-start;padding-top:48px;">
        <section class="admin-panel" style="width:100%;max-width:460px;">
            <span class="eyebrow">FLEUR KNOWS ATELIER</span>
            <h1>Đăng nhập Admin</h1>

            <?php if ($error): ?>
                <p class="admin-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="POST" class="course-edit-form">
                <label for="email">Email Admin</label>
                <input id="email" type="email" name="email" required placeholder="admin@fleurknows.local">

                <label for="password">Mật khẩu</label>
                <input id="password" type="password" name="password" required placeholder="123456">

                <div class="course-form-actions">
                    <button type="submit" class="admin-btn save-btn">Đăng nhập</button>
                    <a href="../index.php" class="admin-btn cancel-btn">Về cửa hàng</a>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
