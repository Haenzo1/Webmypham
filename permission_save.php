<?php
require_once __DIR__ . '/permission.php';
requireAdmin();

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !is_string($_POST['csrf'] ?? null) ||
    empty($_SESSION['csrf']) ||
    !hash_equals($_SESSION['csrf'], $_POST['csrf'])
) {
    http_response_code(400);
    exit('Yêu cầu không hợp lệ!');
}

$selected = $_POST['role'] ?? '';
if (!is_string($selected) || $selected === 'admin') {
    http_response_code(400);
    exit('Vai trò sai!');
}

$stmt = $pdo->prepare('SELECT code FROM roles WHERE code = ?');
$stmt->execute([$selected]);
if (!$stmt->fetchColumn()) {
    http_response_code(400);
    exit('Vai trò sai!');
}

$valid = $pdo->query('SELECT code FROM permissions')->fetchAll(PDO::FETCH_COLUMN);
$posted = $_POST['permissions'] ?? [];
if (!is_array($posted)) {
    http_response_code(400);
    exit('Quyền sai!');
}

$granted = array_intersect($valid, array_filter($posted, 'is_string'));
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('DELETE FROM role_permissions WHERE role_code = ?');
    $stmt->execute([$selected]);
    $stmt = $pdo->prepare('INSERT INTO role_permissions (role_code, permission_code) VALUES (?, ?)');
    foreach ($granted as $code) {
        $stmt->execute([$selected, $code]);
    }
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    exit('Không lưu được quyền!');
}

header('Location: permission_manage.php?role=' . urlencode($selected) . '&saved=1');
exit;
