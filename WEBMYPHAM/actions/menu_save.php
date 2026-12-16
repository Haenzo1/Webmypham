<?php

require_once __DIR__ . '/../permission.php';
requirePermission('menu.manage');

$pdo = getConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Phương thức không hợp lệ.');
}

$ten_menu = trim($_POST['ten_menu'] ?? '');
$idcha = filter_var(
    $_POST['idcha'] ?? null,
    FILTER_VALIDATE_INT
);
$mo_ta = trim($_POST['mo_ta'] ?? '');
$url = trim($_POST['url'] ?? '');

// Kiểm tra tên menu
if ($ten_menu === '') {
    exit('Tên danh mục không được để trống.');
}

// Kiểm tra ID menu cha
if ($idcha === false || $idcha === null || $idcha < 0) {
    exit('Mã danh mục cha không hợp lệ.');
}

// Kiểm tra URL
if (
    $url !== '' &&
    !preg_match('/^(?:index\.php)?\?page=[A-Za-z0-9_]+(?:&[A-Za-z0-9_=%-]+)*$/D', $url)
) {
    exit('URL không hợp lệ.');
}

// Kiểm tra menu cha có tồn tại
if ($idcha > 0) {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM menu WHERE id = ?"
    );

    $stmt->execute([$idcha]);

    if ((int)$stmt->fetchColumn() === 0) {
        exit('Danh mục cha không tồn tại.');
    }
}

// Thêm menu vào database
$sql = "INSERT INTO menu (idcha, ten_menu, mo_ta, url)
        VALUES (?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $idcha,
    $ten_menu,
    $mo_ta === '' ? null : $mo_ta,
    $url === '' ? null : $url
]);

header('Location: ../index.php?page=menu_add&ok=1');
exit;
