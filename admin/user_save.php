<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
checkCsrf();

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Yêu cầu không hợp lệ.');
}

$pdo = getConnection();

$name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';
$role = $_POST['role_code'] ?? '';

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Họ tên hoặc email không hợp lệ.');
}
if (strlen($password) < 6) {
    exit('Mật khẩu phải có ít nhất 6 ký tự.');
}
if ($password !== $confirm) {
    exit('Mật khẩu nhập lại không khớp.');
}

$stmt = $pdo->prepare("SELECT code FROM roles WHERE code = ? AND code != 'admin'");
$stmt->execute([$role]);
if (!$stmt->fetch()) {
    exit('Vai trò không hợp lệ.');
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    exit('Email đã tồn tại.');
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role_code) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $email, $hash, $role]);

header('Location: index.php?view=users&success=1');
exit;
