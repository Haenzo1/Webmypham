<?php
require_once __DIR__ . '/session.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/config.php';

$username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

$stmt = $pdo->prepare('SELECT id, username, full_name, email, password_hash, role_code FROM users WHERE username = :username OR email = :email');
$stmt->execute(['username' => $username, 'email' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['role_code'] = $user['role_code'];
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'] ?? $user['email'];
    $_SESSION['ho_ten'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];
    header('Location: index.php');
    exit;
}

header('Location: login.php?error=1');
exit;
