<?php
$cart = $_SESSION['cart'] ?? [];
$cartItems = [];
$subtotal = 0;

if (!empty($cart)) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, sku, name, shade, price, image_path, stock FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();
    foreach ($rows as $row) {
        $qty = max(1, (int)($cart[$row['id']] ?? 1));
        $lineTotal = $qty * (int)$row['price'];
        $subtotal += $lineTotal;
        $row['qty'] = $qty;
        $row['line_total'] = $lineTotal;
        $cartItems[] = $row;
    }
}

$shipping = ($subtotal === 0 || $subtotal >= 699000) ? 0 : 30000;
$grandTotal = $subtotal + $shipping;
?>

<section class="page-intro">
    <span class="eyebrow">FAIRYTALE SHOPPING BAG</span>
    <h1>❀ Giỏ hàng của bạn</h1>
    <p>Miễn phí vận chuyển toàn quốc cho đơn hàng từ 699.000₫.</p>
</section>

<?php if (isset($_GET['ordered'])): ?>
    <p class="menu-success">
        Đặt hàng thành công! Mã đơn hàng của bạn là <strong>#<?= (int)$_GET['ordered'] ?></strong>.
        Cảm ơn bạn đã lựa chọn mỹ phẩm Fleur Knows.
    </p>
<?php endif; ?>

<?php if (empty($cartItems)): ?>
    <section class="panel rococo-panel">
        <p>Giỏ hàng của bạn hiện đang trống.</p>
        <a class="button-link" href="index.php?page=products">Khám phá sản phẩm ngay →</a>
    </section>
<?php else: ?>
    <section class="panel rbac-panel">
        <div class="rbac-scroll">
            <table class="rbac-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td>
                                <strong><?= h($item['name']) ?></strong><br>
                                <small><?= h($item['sku']) ?> · <?= h($item['shade']) ?></small>
                            </td>
                            <td><?= formatPrice($item['price']) ?></td>
                            <td>
                                <form method="POST" action="actions/cart_save.php" style="display:flex;gap:6px;align-items:center;">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <input type="number" name="quantity" value="<?= (int)$item['qty'] ?>" min="1" max="<?= max(1, (int)$item['stock']) ?>" style="width:66px;padding:6px;border-radius:6px;border:1px solid #d7bec4;">
                                    <button type="submit" class="detail-button">Cập nhật</button>
                                </form>
                            </td>
                            <td><strong><?= formatPrice($item['line_total']) ?></strong></td>
                            <td>
                                <form method="POST" action="actions/cart_save.php">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <button type="submit" class="reset-button">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary-box">
            <p>Tạm tính: <strong><?= formatPrice($subtotal) ?></strong></p>
            <p>Phí vận chuyển: <strong><?= $shipping === 0 ? 'Miễn phí' : formatPrice($shipping) ?></strong></p>
            <p class="cart-total-line">Tổng thanh toán: <strong><?= formatPrice($grandTotal) ?></strong></p>
        </div>
    </section>

    <section class="panel menu-form-panel" style="margin-top: 20px;">
        <h2>Thông tin giao hàng</h2>
        <form method="POST" action="actions/cart_save.php">
            <input type="hidden" name="action" value="checkout">
            <div class="form-group">
                <label for="customer_name">Họ tên người nhận</label>
                <input id="customer_name" name="customer_name" required maxlength="150"
                       value="<?= isset($_SESSION['ho_ten']) ? h($_SESSION['ho_ten']) : '' ?>"
                       placeholder="Nhập họ tên người nhận">
            </div>
            <div class="form-group">
                <label for="phone">Số điện thoại</label>
                <input id="phone" name="phone" required maxlength="30" placeholder="09xx xxx xxx">
            </div>
            <div class="form-group">
                <label for="address">Địa chỉ nhận hàng</label>
                <input id="address" name="address" required maxlength="255" placeholder="Số nhà, đường, quận/huyện, tỉnh/thành">
            </div>
            <div class="form-group">
                <label for="note">Ghi chú đơn hàng / Lời chúc hộp quà</label>
                <textarea id="note" name="note" rows="3" maxlength="255" placeholder="Ví dụ: Gói quà nơ hồng, giao giờ hành chính..."></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-rococo-primary">♛ Đặt hàng ngay (<?= formatPrice($grandTotal) ?>)</button>
                <a class="button-link" href="index.php?page=products">Tiếp tục mua sắm</a>
            </div>
        </form>
    </section>
<?php endif; ?>
