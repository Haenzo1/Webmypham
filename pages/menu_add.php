<?php
$menus = $pdo->query(
    "SELECT id, idcha, ten_menu, mo_ta, url
     FROM menu ORDER BY id ASC"
)->fetchAll();
?>

<section class="fk-page-header">
    <span class="fk-eyebrow-rose">QUẢN LÝ DANH MỤC</span>
    <h1>Thêm danh mục menu</h1>
    <p>Thêm danh mục mỹ phẩm hoặc bộ sưu tập mới vào thanh điều hướng động.</p>
</section>

<section class="panel menu-form-panel">

    <?php if (isset($_GET['ok'])): ?>
        <p class="menu-success">Thêm menu thành công!</p>
    <?php endif; ?>

    <form action="actions/menu_save.php" method="POST">

        <div class="form-group">
            <label>Tên danh mục</label>
            <input
                type="text"
                name="ten_menu"
                maxlength="150"
                required
                placeholder="Ví dụ: Nước hoa Little Angel"
            >
        </div>

        <div class="form-group">
            <label>Danh mục cha</label>
            <select name="idcha" required>
                <option value="0">-- Menu gốc --</option>
                <?php inTuyChonCha($menus); ?>
            </select>
        </div>

        <div class="form-group">
            <label>Mô tả</label>
            <input
                type="text"
                name="mo_ta"
                maxlength="255"
                placeholder="Nhập mô tả"
            >
        </div>

        <div class="form-group">
            <label>URL</label>
            <input
                type="text"
                name="url"
                maxlength="255"
                placeholder="index.php?page=products"
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="button-link">
                Thêm menu
            </button>

            <button type="reset" class="reset-button">
                Nhập lại
            </button>
        </div>

    </form>

</section>
