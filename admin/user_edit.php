<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    exit('ID không hợp lệ.');
}

$stmt = $pdo->prepare("SELECT id, full_name, email, role_code FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    exit('Không tìm thấy người dùng.');
}

$roles = $pdo->query("SELECT code, name FROM roles ORDER BY code")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật tài khoản | Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="admin-app">
    <main class="admin-main">
        <section class="admin-panel" style="max-width:520px;margin:0 auto;">
            <h1>Cập nhật tài khoản</h1>
            <form method="POST" action="user_update.php" class="course-edit-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">

                <label>Họ tên</label>
                <input name="full_name" required value="<?= htmlspecialchars($user['full_name']) ?>">

                <label>Email</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>">

                <label>Vai trò</label>
                <select name="role_code" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= htmlspecialchars($role['code']) ?>" <?= $user['role_code'] === $role['code'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($role['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Mật khẩu mới</label>
                <input type="password" name="password" placeholder="Để trống nếu không đổi">

                <label>Nhập lại mật khẩu mới</label>
                <input type="password" name="confirm_password">

                <div class="course-form-actions">
                    <button class="admin-btn save-btn" type="submit">Lưu thay đổi</button>
                    <a class="admin-btn cancel-btn" href="index.php?view=users">Hủy</a>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
