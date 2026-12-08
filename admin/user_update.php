<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
checkCsrf();

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Yêu cầu không hợp lệ.');
}

$pdo = getConnection();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = $_POST['role_code'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (!$id || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Thông tin không hợp lệ.');
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    exit('Không tìm thấy tài khoản.');
}

if ((int)$user['id'] === (int)$_SESSION['admin_id'] && $role !== 'admin') {
    exit('Không thể tự thay đổi vai trò Admin của tài khoản đang đăng nhập.');
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt->execute([$email, $id]);
if ($stmt->fetch()) {
    exit('Email đã được sử dụng bởi tài khoản khác.');
}

$stmt = $pdo->prepare("SELECT code FROM roles WHERE code = ?");
$stmt->execute([$role]);
if (!$stmt->fetch()) {
    exit('Vai trò không hợp lệ.');
}

if ($password !== '') {
    if (strlen($password) < 6) {
        exit('Mật khẩu mới phải có ít nhất 6 ký tự.');
    }
    if ($password !== $confirm) {
        exit('Mật khẩu nhập lại không khớp.');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, role_code = ?, password_hash = ? WHERE id = ?");
    $stmt->execute([$name, $email, $role, $hash, $id]);
} else {
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, role_code = ? WHERE id = ?");
    $stmt->execute([$name, $email, $role, $id]);
}

header('Location: index.php?view=users&success=1');
exit;
