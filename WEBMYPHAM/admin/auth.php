<?php
require_once __DIR__ . '/../session.php';

function requireAdmin(): void
{
    if (
        empty($_SESSION['admin_id']) ||
        ($_SESSION['admin_role'] ?? '') !== 'admin'
    ) {
        header('Location: login.php');
        exit;
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function checkCsrf(): void
{
    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])
    ) {
        exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang.');
    }
}
