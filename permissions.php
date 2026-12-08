<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';
$pageTitle = 'Vai trò và phân quyền';

$roles = $pdo->query('SELECT code, name FROM roles ORDER BY code')->fetchAll();
$permissions = $pdo->query('SELECT code, name, description FROM permissions ORDER BY code')->fetchAll();
$rolePermissions = $pdo->query('SELECT role_code, permission_code FROM role_permissions ORDER BY role_code, permission_code')->fetchAll();

function showTable(string $name, array $columns, array $rows): void
{
    echo '<section class="panel rbac-panel"><h2>' . htmlspecialchars($name) . '</h2>';
    echo '<p>Số bản ghi: ' . count($rows) . '</p><div class="rbac-scroll"><table class="rbac-table"><thead><tr>';
    foreach ($columns as $column) {
        echo '<th scope="col">' . htmlspecialchars($column) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($columns as $column) {
            echo '<td>' . htmlspecialchars((string)$row[$column], ENT_QUOTES, 'UTF-8') . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div></section>';
}

require __DIR__ . '/components/header.php';
?>
<main class="main-content rbac-content">
    <span class="eyebrow">DỮ LIỆU TỪ MYSQL</span>
    <h1>Vai trò và phân quyền</h1>
    <p>Ba bảng phân quyền RBAC trong cơ sở dữ liệu <code>webmypham</code></p>
    <a class="button-link" href="index.php">Trang chủ</a>
    <?php
    showTable('1. roles – Vai trò', ['code', 'name'], $roles);
    showTable('2. permissions – Quyền', ['code', 'name', 'description'], $permissions);
    showTable('3. role_permissions – Quyền theo vai trò', ['role_code', 'permission_code'], $rolePermissions);
    ?>
</main>
<?php require __DIR__ . '/components/footer.php'; ?>
