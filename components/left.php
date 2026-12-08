<?php
if (!function_exists('inMenu')) {
    require_once __DIR__ . '/../functions/menu_functions.php';
}
if (!isset($menus) && isset($pdo)) {
    $menus = $pdo->query("SELECT id, idcha, ten_menu, mo_ta, url FROM menu ORDER BY id ASC")->fetchAll();
}
$menus = $menus ?? [];
$page = $page ?? '';
?>
<aside class="sidebar">

    <div class="sidebar-heading">CHỨC NĂNG</div>

    <nav class="side-nav" aria-label="Điều hướng chính">

        <a class="<?= $page === 'home' ? 'active' : '' ?>"
           href="index.php?page=home">
            <span>✿</span> Trang chủ
        </a>

        <a class="<?= $page === 'products' ? 'active' : '' ?>"
           href="index.php?page=products">
            <span>◈</span> Mỹ phẩm
        </a>

        <a class="<?= $page === 'collections' ? 'active' : '' ?>"
           href="index.php?page=collections">
            <span>♛</span> Bộ sưu tập
        </a>

        <a class="<?= $page === 'gift_sets' ? 'active' : '' ?>"
           href="index.php?page=gift_sets">
            <span>❖</span> Set Quà All-In
        </a>

        <a class="<?= $page === 'cart' ? 'active' : '' ?>"
           href="index.php?page=cart">
            <span>❀</span> Giỏ hàng
        </a>

    </nav>

    <div class="sidebar-heading dynamic-heading">
        DANH MỤC MENU
    </div>

    <div class="db-menu">
        <?php inMenu($menus); ?>
    </div>

    <a class="button-link menu-add-link"
       href="index.php?page=menu_add">
        + Thêm menu
    </a>

    <div class="sidebar-note">
        Fleur Knows Atelier<br>
        <strong>Fairytale Cosmetics</strong>
    </div>

</aside>
