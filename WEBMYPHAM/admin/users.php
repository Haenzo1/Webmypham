<?php
require_once __DIR__ . '/auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();

try {
    $sql = "SELECT u.id, u.full_name, u.email,
                   r.name AS role_name
            FROM users u
            INNER JOIN roles r ON u.role_code = r.code
            ORDER BY u.id ASC";

    $users = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo '<div class="admin-error">Lỗi truy vấn: ' . htmlspecialchars($e->getMessage()) . '</div>';
    return;
}
?>

<div class="admin-heading">
    <span class="eyebrow">USER MANAGEMENT</span>
    <h1>Quản lý người dùng</h1>
    <p>Danh sách tài khoản trong hệ thống Fleur Knows.</p>
</div>

<?php if (isset($_GET['success'])): ?>
    <p class="admin-success">Thao tác thành công!</p>
<?php endif; ?>

<section class="admin-panel">
    <a href="user_register.php" class="admin-btn add-btn">+ Đăng ký tài khoản</a>

    <div class="course-table-wrap">
        <table class="course-admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= (int)$user['id'] ?></td>
                    <td><?= htmlspecialchars($user['full_name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role_name']) ?></td>
                    <td>
                        <a class="admin-btn edit-btn" href="user_edit.php?id=<?= (int)$user['id'] ?>">Sửa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?>
                <tr><td colspan="5">Chưa có tài khoản nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
