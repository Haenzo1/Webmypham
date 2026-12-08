<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$roles = $pdo->query("SELECT code, name FROM roles WHERE code != 'admin' ORDER BY code")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản | Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="admin-app">
    <main class="admin-main">
        <section class="admin-panel" style="max-width:520px;margin:0 auto;">
            <h1>Đăng ký tài khoản</h1>
            <form method="POST" action="user_save.php" class="course-edit-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <label>Họ tên</label>
                <input name="full_name" required maxlength="150">
                <label>Email</label>
                <input type="email" name="email" required maxlength="150">
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
                <label>Nhập lại mật khẩu</label>
                <input type="password" name="confirm_password" required>
                <label>Vai trò</label>
                <select name="role_code" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= htmlspecialchars($role['code']) ?>"><?= htmlspecialchars($role['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="course-form-actions">
                    <button class="admin-btn save-btn" type="submit">Đăng ký</button>
                    <a class="admin-btn cancel-btn" href="index.php?view=users">Hủy</a>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
