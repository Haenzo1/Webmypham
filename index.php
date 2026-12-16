<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . '/permission.php';
require_once __DIR__ . '/functions/menu_functions.php';

// Kết nối database
$pdo = getConnection();

// Lấy dữ liệu menu từ MySQL
$stmt = $pdo->query(
    "SELECT id, idcha, ten_menu, mo_ta, url
     FROM menu ORDER BY id ASC"
);
$menus = $stmt->fetchAll();

// Xác định trang hiện tại
$page = $_GET['page'] ?? 'home';

// Các trang được phép truy cập
$allowedPages = [
    'home',
    'products',
    'product_detail',
    'collections',
    'gift_sets',
    'cart',
    'menu_add'
];

if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy trang';

    require __DIR__ . '/components/header.php';
    echo '<div class="workspace">';
    require __DIR__ . '/components/left.php';

    echo '<main class="main-content fk-container" style="padding-top:48px;padding-bottom:64px;">
        <section class="panel">
            <span class="eyebrow">LỖI 404</span>
            <h1>Không tìm thấy trang</h1>
            <p>Đường dẫn bạn yêu cầu không hợp lệ.</p>
            <a class="fk-btn-rose" href="index.php?page=home">Quay về trang chủ</a>
        </section>
    </main></div>';

    require __DIR__ . '/components/footer.php';
    exit;
}

$pageTitles = [
    'home' => 'Flower Knows® Official Inspired',
    'products' => 'Shop All Cosmetics',
    'product_detail' => 'Chi tiết sản phẩm',
    'collections' => 'Collections',
    'gift_sets' => 'Gifting & All-In Sets',
    'cart' => 'Shopping Bag',
    'menu_add' => 'Thêm danh mục menu'
];

if (in_array($page, ['products', 'product_detail', 'collections', 'gift_sets'], true)) {
    requirePermission('product.view');
}
if ($page === 'menu_add') {
    requirePermission('menu.manage');
}

$pageTitle = $pageTitles[$page];

require __DIR__ . '/components/header.php';
?>

<div class="workspace">

    <?php require __DIR__ . '/components/left.php'; ?>

    <main class="main-content <?= $page === 'home' ? 'fk-home-main' : 'fk-container fk-inner-main' ?>">
        <?php require __DIR__ . '/pages/' . $page . '.php'; ?>
    </main>

</div>

<?php require __DIR__ . '/components/footer.php'; ?>
