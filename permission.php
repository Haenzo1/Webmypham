<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';

$role = isset($_SESSION['user_id']) ? ($_SESSION['role_code'] ?? 'guest') : 'guest';
$stmt = $pdo->prepare('SELECT permission_code FROM role_permissions WHERE role_code = ?');
$stmt->execute([$role]);
$currentPermissions = $stmt->fetchAll(PDO::FETCH_COLUMN);

function h($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function formatPrice($price): string
{
    return number_format((int)$price, 0, ',', '.') . '₫';
}

function hasPermission(string $code): bool
{
    global $role, $currentPermissions;
    return $role === 'admin' || in_array($code, $currentPermissions, true);
}

function deny(string $message): void
{
    http_response_code(403);
    $pageTitle = '403 - Từ chối truy cập';
    require __DIR__ . '/components/header.php';
    echo '<div class="workspace">';
    require __DIR__ . '/components/left.php';
    echo '<main class="main-content fk-container fk-inner-main"><section class="panel"><span class="eyebrow">LỖI PHÂN QUYỀN · 403</span><h1>403 - Từ chối truy cập</h1><p>' . h($message) . '</p><a class="fk-btn-rose" href="index.php">Quay về trang chủ</a></section></main></div>';
    require __DIR__ . '/components/footer.php';
    exit;
}

function requirePermission(string $code): void
{
    if (!hasPermission($code)) {
        deny('Bạn không có quyền thực hiện thao tác này! (' . $code . ')');
    }
}

function requireAdmin(): void
{
    global $role;
    if ($role !== 'admin') {
        deny('Chỉ Admin mới có quyền quản lý phân quyền!');
    }
}
