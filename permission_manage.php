<?php
require_once __DIR__ . '/permission.php';
requireAdmin();

$roles = $pdo->query("SELECT code, name FROM roles WHERE code <> 'admin' ORDER BY code")->fetchAll();
$selected = $_GET['role'] ?? 'customer';
if (!is_string($selected) || !in_array($selected, array_column($roles, 'code'), true)) {
    http_response_code(400);
    exit('Vai trò không hợp lệ!');
}

$list = $pdo->query('SELECT * FROM permissions ORDER BY code')->fetchAll();
$stmt = $pdo->prepare('SELECT permission_code FROM role_permissions WHERE role_code = ?');
$stmt->execute([$selected]);
$granted = $stmt->fetchAll(PDO::FETCH_COLUMN);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

$pageTitle = 'Quản lý phân quyền';
require __DIR__ . '/components/header.php';
?>
<div class="workspace">
    <?php require __DIR__ . '/components/left.php'; ?>
    <main class="main-content fk-container fk-inner-main">
        <section class="panel rococo-panel">
            <span class="eyebrow">ADMIN · RBAC PERMISSIONS</span>
            <h1>Quản lý phân quyền</h1>
            <?php if (isset($_GET['saved'])): ?>
                <p class="menu-success" role="status">Lưu quyền thành công!</p>
            <?php endif; ?>
            <form method="get" class="form-actions" style="margin-bottom: 18px;">
                <label>Vai trò:
                    <select name="role" onchange="this.form.submit()" style="padding: 9px 12px; border-radius: 8px; border: 1px solid #d7bec4;">
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= h($r['code']) ?>" <?= $selected === $r['code'] ? 'selected' : '' ?>>
                                <?= h($r['name']) ?> (<?= h($r['code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button class="button-link" type="submit">Chọn</button>
            </form>

            <form method="post" action="permission_save.php">
                <input type="hidden" name="role" value="<?= h($selected) ?>">
                <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
                <?php foreach ($list as $item): ?>
                    <p>
                        <label>
                            <input style="width:auto" type="checkbox" name="permissions[]" value="<?= h($item['code']) ?>"
                                <?= in_array($item['code'], $granted, true) ? 'checked' : '' ?>>
                            <strong><?= h($item['name']) ?></strong> (<code><?= h($item['code']) ?></code>)
                        </label>
                    </p>
                <?php endforeach; ?>
                <button class="fk-btn-rose" type="submit">LƯU QUYỀN</button>
            </form>
        </section>
    </main>
</div>
<?php require __DIR__ . '/components/footer.php'; ?>
