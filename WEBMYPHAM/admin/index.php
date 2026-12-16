<?php
require_once __DIR__ . '/auth.php';
requireAdmin();

require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Quản trị hệ thống Mỹ phẩm';
$view = $_GET['view'] ?? 'dashboard';
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$error = '';
$products = [];
$collections = [];
$orders = [];
$editProduct = null;
$totalProducts = 0;
$totalOrders = 0;
$totalRevenue = 0;

try {
    $pdo = getConnection();
    $collections = $pdo->query("SELECT id, name FROM collections ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

    // Xử lý thêm sản phẩm
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
        checkCsrf();
        $sku = trim($_POST['sku'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $collectionId = (int)($_POST['collection_id'] ?? 1);
        $category = trim($_POST['category'] ?? '');
        $shade = trim($_POST['shade'] ?? '');
        $price = (int)($_POST['price'] ?? 0);
        $oldPrice = (int)($_POST['old_price'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $badge = trim($_POST['badge'] ?? '');
        $imagePath = trim($_POST['image_path'] ?? 'assets/images/swan-ballet.jpg');
        $description = trim($_POST['description'] ?? '');

        if ($sku === '' || $name === '' || $category === '' || $price <= 0 || $description === '') {
            $error = 'Vui lòng nhập đầy đủ mã SKU, tên sản phẩm, danh mục, giá bán và mô tả.';
        } else {
            $sql = "INSERT INTO products (collection_id, sku, name, category, shade, price, old_price, badge, image_path, description, stock, created_at)
                    VALUES (:collection_id, :sku, :name, :category, :shade, :price, :old_price, :badge, :image_path, :description, :stock, NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'collection_id' => $collectionId,
                'sku' => $sku,
                'name' => $name,
                'category' => $category,
                'shade' => $shade === '' ? '01 Rose Petal' : $shade,
                'price' => $price,
                'old_price' => $oldPrice > 0 ? $oldPrice : null,
                'badge' => $badge === '' ? null : $badge,
                'image_path' => $imagePath === '' ? 'assets/images/swan-ballet.jpg' : $imagePath,
                'description' => $description,
                'stock' => max(0, $stock)
            ]);

            header('Location: index.php?view=products');
            exit;
        }
    }

    // Xử lý sửa sản phẩm
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
        checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $collectionId = (int)($_POST['collection_id'] ?? 1);
        $category = trim($_POST['category'] ?? '');
        $shade = trim($_POST['shade'] ?? '');
        $price = (int)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if ($id <= 0 || $name === '' || $price <= 0 || $description === '') {
            $error = 'Vui lòng nhập đầy đủ thông tin sản phẩm hợp lệ.';
        } else {
            $sql = "UPDATE products
                    SET collection_id = :collection_id, name = :name, category = :category, shade = :shade, price = :price, stock = :stock, description = :description
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'collection_id' => $collectionId,
                'name' => $name,
                'category' => $category,
                'shade' => $shade,
                'price' => $price,
                'stock' => max(0, $stock),
                'description' => $description,
                'id' => $id
            ]);

            header('Location: index.php?view=products');
            exit;
        }
    }

    // Xử lý xóa sản phẩm
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
        checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);

        header('Location: index.php?view=products');
        exit;
    }

    // Cập nhật trạng thái đơn hàng
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order_status'])) {
        checkCsrf();
        $orderId = (int)($_POST['order_id'] ?? 0);
        $status = trim($_POST['status'] ?? 'Chờ xác nhận');
        $allowedStatus = ['Chờ xác nhận', 'Đang đóng gói', 'Đang giao hàng', 'Hoàn tất', 'Đã hủy'];
        if ($orderId > 0 && in_array($status, $allowedStatus, true)) {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $orderId]);
        }
        header('Location: index.php?view=orders');
        exit;
    }

    $totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $totalOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $totalRevenue = (int)$pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders")->fetchColumn();

    if ($view === 'products') {
        $sql = "SELECT p.*, c.name AS collection_name
                FROM products p
                INNER JOIN collections c ON p.collection_id = c.id
                ORDER BY p.id ASC";
        $products = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        if ($editId > 0) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
            $stmt->execute(['id' => $editId]);
            $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    if ($view === 'orders') {
        $orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    $error = 'Không thể kết nối hoặc thao tác với cơ sở dữ liệu.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Fleur Knows Atelier</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="admin-app">

    <header class="admin-header">
        <strong>✿ ADMIN FLEUR KNOWS</strong>
        <span>Khu vực quản trị mỹ phẩm · <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?></span>
    </header>

    <div class="admin-workspace">
        <aside class="admin-sidebar">
            <h2>QUẢN TRỊ</h2>

            <a class="<?= $view === 'dashboard' ? 'active' : '' ?>" href="index.php">Tổng quan</a>
            <a class="<?= $view === 'products' ? 'active' : '' ?>" href="index.php?view=products">Quản lý mỹ phẩm</a>
            <a class="<?= $view === 'orders' ? 'active' : '' ?>" href="index.php?view=orders">Quản lý đơn hàng</a>
            <a class="<?= $view === 'users' ? 'active' : '' ?>" href="index.php?view=users">Quản lý người dùng</a>
            <a href="../permission_manage.php">Phân quyền RBAC</a>
            <a href="../index.php?page=products">Cửa hàng (giao diện)</a>
            <a href="../index.php?page=home">Về trang chính</a>
            <a href="logout.php">Đăng xuất Admin</a>
        </aside>

        <main class="admin-main">
            <?php if ($view === 'users'): ?>
                <?php require __DIR__ . '/users.php'; ?>

            <?php elseif ($view === 'orders'): ?>
                <div class="admin-heading">
                    <span class="eyebrow">ORDER MANAGEMENT</span>
                    <h1>Quản lý đơn hàng</h1>
                    <p>Theo dõi và cập nhật trạng thái đơn hàng từ khách hàng.</p>
                </div>

                <section class="admin-panel course-table-panel">
                    <div class="course-table-wrap">
                        <table class="course-admin-table">
                            <thead>
                                <tr>
                                    <th>Mã ĐH</th>
                                    <th>Khách hàng</th>
                                    <th>SĐT / Địa chỉ</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($orders)): ?>
                                    <tr><td colspan="5" class="empty-course">Chưa có đơn hàng nào trong cơ sở dữ liệu.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>#<?= (int)$order['id'] ?></td>
                                            <td><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>
                                                <?= htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8') ?><br>
                                                <small><?= htmlspecialchars($order['address'], ENT_QUOTES, 'UTF-8') ?></small>
                                            </td>
                                            <td><strong><?= number_format((int)$order['total_amount'], 0, ',', '.') ?>₫</strong></td>
                                            <td>
                                                <form method="POST" action="index.php?view=orders" style="display:flex;gap:6px;align-items:center;">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
                                                    <select name="status">
                                                        <?php foreach (['Chờ xác nhận', 'Đang đóng gói', 'Đang giao hàng', 'Hoàn tất', 'Đã hủy'] as $st): ?>
                                                            <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="submit" name="update_order_status" class="admin-btn save-btn">Lưu</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

            <?php elseif ($view === 'products'): ?>
                <div class="admin-heading">
                    <span class="eyebrow">COSMETICS MANAGEMENT</span>
                    <h1>Quản lý mỹ phẩm</h1>
                    <p>Thêm, sửa, xóa sản phẩm trong bảng <code>products</code>.</p>
                </div>

                <?php if ($error !== ''): ?>
                    <div class="admin-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <?php if (isset($_GET['add'])): ?>
                    <section class="admin-panel edit-panel">
                        <h2>Thêm mỹ phẩm mới</h2>
                        <form method="POST" action="index.php?view=products" class="course-edit-form">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                            <label>Mã SKU</label>
                            <input type="text" name="sku" placeholder="FK-SB-009" required>
                            <label>Tên sản phẩm</label>
                            <input type="text" name="name" placeholder="Son Thỏi Swan Ballet..." required>
                            <label>Bộ sưu tập</label>
                            <select name="collection_id">
                                <?php foreach ($collections as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label>Danh mục</label>
                            <input type="text" name="category" placeholder="Son môi / Phấn má / Phấn mắt" required>
                            <label>Tông màu</label>
                            <input type="text" name="shade" placeholder="01 Rose Petal">
                            <label>Giá bán (VNĐ)</label>
                            <input type="number" name="price" min="1000" required value="480000">
                            <label>Giá niêm yết cũ (VNĐ - tùy chọn)</label>
                            <input type="number" name="old_price" min="0" value="550000">
                            <label>Tồn kho</label>
                            <input type="number" name="stock" min="0" value="20" required>
                            <label>Nhãn nổi bật</label>
                            <input type="text" name="badge" placeholder="NEW / BESTSELLER / LIMITED">
                            <label>Đường dẫn ảnh</label>
                            <select name="image_path">
                                <option value="assets/images/swan-ballet.jpg">Swan Ballet (assets/images/swan-ballet.jpg)</option>
                                <option value="assets/images/strawberry-rococo.jpg">Strawberry Rococo (assets/images/strawberry-rococo.jpg)</option>
                                <option value="assets/images/moonlight-mermaid.jpg">Moonlight Mermaid (assets/images/moonlight-mermaid.jpg)</option>
                                <option value="assets/images/hero-banner.jpg">All-In Collection (assets/images/hero-banner.jpg)</option>
                            </select>
                            <label>Mô tả sản phẩm</label>
                            <textarea name="description" rows="4" required></textarea>
                            <div class="course-form-actions">
                                <button type="submit" name="add_product" class="admin-btn save-btn">Thêm sản phẩm</button>
                                <a href="index.php?view=products" class="admin-btn cancel-btn">Hủy</a>
                            </div>
                        </form>
                    </section>
                <?php endif; ?>

                <?php if ($editProduct): ?>
                    <section class="admin-panel edit-panel">
                        <h2>Sửa sản phẩm #<?= (int)$editProduct['id'] ?></h2>
                        <form method="POST" action="index.php?view=products" class="course-edit-form">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="id" value="<?= (int)$editProduct['id'] ?>">
                            <label>Tên sản phẩm</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($editProduct['name'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <label>Bộ sưu tập</label>
                            <select name="collection_id">
                                <?php foreach ($collections as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>" <?= (int)$editProduct['collection_id'] === (int)$c['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label>Danh mục</label>
                            <input type="text" name="category" value="<?= htmlspecialchars($editProduct['category'], ENT_QUOTES, 'UTF-8') ?>" required>
                            <label>Tông màu</label>
                            <input type="text" name="shade" value="<?= htmlspecialchars($editProduct['shade'], ENT_QUOTES, 'UTF-8') ?>">
                            <label>Giá bán (VNĐ)</label>
                            <input type="number" name="price" value="<?= (int)$editProduct['price'] ?>" required>
                            <label>Tồn kho</label>
                            <input type="number" name="stock" value="<?= (int)$editProduct['stock'] ?>" required>
                            <label>Mô tả</label>
                            <textarea name="description" rows="4" required><?= htmlspecialchars($editProduct['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            <div class="course-form-actions">
                                <button type="submit" name="update_product" class="admin-btn save-btn">Lưu thay đổi</button>
                                <a href="index.php?view=products" class="admin-btn cancel-btn">Hủy</a>
                            </div>
                        </form>
                    </section>
                <?php endif; ?>

                <div class="course-table-heading">
                    <a href="index.php?view=products&add=1" class="admin-btn add-btn">+ Thêm sản phẩm mới</a>
                </div>

                <section class="admin-panel course-table-panel">
                    <div class="course-table-wrap">
                        <table class="course-admin-table">
                            <thead>
                                <tr>
                                    <th>SKU</th>
                                    <th>Tên mỹ phẩm</th>
                                    <th>Bộ sưu tập</th>
                                    <th>Giá</th>
                                    <th>Kho</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="course-name"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($p['collection_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= number_format((int)$p['price'], 0, ',', '.') ?>₫</td>
                                        <td><?= (int)$p['stock'] ?></td>
                                        <td>
                                            <div class="course-action-buttons">
                                                <a class="admin-btn edit-btn" href="index.php?view=products&edit=<?= (int)$p['id'] ?>">Sửa</a>
                                                <form method="POST" action="index.php?view=products" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                                    <button type="submit" name="delete_product" class="admin-btn delete-btn">Xóa</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="course-table-count">Tổng số mỹ phẩm hiển thị: <?= count($products) ?></p>
                </section>

            <?php else: ?>
                <div class="admin-heading">
                    <span class="eyebrow">ADMIN DASHBOARD</span>
                    <h1>Tổng quan cửa hàng Fleur Knows</h1>
                    <p>Hệ thống quản trị bán mỹ phẩm lấy cảm hứng từ Flower Knows.</p>
                </div>

                <div class="admin-stats">
                    <article>
                        <b><?= str_pad((string)$totalProducts, 2, '0', STR_PAD_LEFT) ?></b>
                        <span>Mỹ phẩm</span>
                    </article>
                    <article>
                        <b><?= str_pad((string)$totalOrders, 2, '0', STR_PAD_LEFT) ?></b>
                        <span>Đơn hàng</span>
                    </article>
                    <article>
                        <b><?= number_format($totalRevenue, 0, ',', '.') ?>₫</b>
                        <span>Doanh thu</span>
                    </article>
                </div>

                <section class="admin-panel">
                    <h2>Thông tin hệ thống</h2>
                    <p>Cửa hàng: <strong>Fleur Knows Fairytale Cosmetics</strong></p>
                    <p>Cơ sở dữ liệu: <strong>webmypham</strong> (PDO Prepared Statements)</p>
                    <p>Giao diện Admin lưu riêng tại <code>admin/css/style.css</code>.</p>
                </section>
            <?php endif; ?>
        </main>
    </div>

    <footer class="admin-footer">ADMIN | FLEUR KNOWS ATELIER | PHP &amp; MYSQL</footer>
</div>
</body>
</html>
