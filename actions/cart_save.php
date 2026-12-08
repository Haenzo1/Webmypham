<?php
require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=cart');
    exit;
}

$_SESSION['cart'] ??= [];
$action = $_POST['action'] ?? '';
$productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

if ($action === 'add' && $productId) {
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    $stmt = $pdo->prepare("SELECT id, stock FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if ($product) {
        $current = (int)($_SESSION['cart'][$productId] ?? 0);
        $_SESSION['cart'][$productId] = min((int)$product['stock'], $current + $qty);
    }

    $redirect = $_POST['redirect'] ?? 'index.php?page=cart';
    if (!preg_match('/^index\.php(\?[A-Za-z0-9_=&%-]+)?$/D', $redirect)) {
        $redirect = 'index.php?page=cart';
    }
    header('Location: ../' . $redirect);
    exit;
}

if ($action === 'update' && $productId) {
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] = $qty;
    }
    header('Location: ../index.php?page=cart');
    exit;
}

if ($action === 'remove' && $productId) {
    unset($_SESSION['cart'][$productId]);
    header('Location: ../index.php?page=cart');
    exit;
}

if ($action === 'checkout') {
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) {
        header('Location: ../index.php?page=cart');
        exit;
    }

    $customerName = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $note = trim($_POST['note'] ?? '');

    if ($customerName === '' || $phone === '' || $address === '') {
        exit('Vui lòng nhập đầy đủ họ tên, số điện thoại và địa chỉ giao hàng.');
    }

    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    if (empty($products)) {
        header('Location: ../index.php?page=cart');
        exit;
    }

    $subtotal = 0;
    $itemsToSave = [];
    foreach ($products as $p) {
        $qty = max(1, min((int)$p['stock'], (int)($cart[$p['id']] ?? 1)));
        $subtotal += $qty * (int)$p['price'];
        $itemsToSave[] = [
            'id' => (int)$p['id'],
            'name' => $p['name'],
            'price' => (int)$p['price'],
            'qty' => $qty
        ];
    }

    $shipping = $subtotal >= 699000 ? 0 : 30000;
    $totalAmount = $subtotal + $shipping;
    $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;

    $pdo->beginTransaction();
    try {
        $stmtOrder = $pdo->prepare(
            "INSERT INTO orders (user_id, customer_name, phone, address, note, total_amount, status)
             VALUES (?, ?, ?, ?, ?, ?, 'Chờ xác nhận')"
        );
        $stmtOrder->execute([$userId, $customerName, $phone, $address, $note === '' ? null : $note, $totalAmount]);
        $orderId = (int)$pdo->lastInsertId();

        $stmtItem = $pdo->prepare(
            "INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmtStock = $pdo->prepare("UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?");

        foreach ($itemsToSave as $it) {
            $stmtItem->execute([$orderId, $it['id'], $it['name'], $it['price'], $it['qty']]);
            $stmtStock->execute([$it['qty'], $it['id']]);
        }

        $pdo->commit();
        $_SESSION['cart'] = [];
        header('Location: ../index.php?page=cart&ordered=' . $orderId);
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        http_response_code(500);
        exit('Không thể lưu đơn hàng lúc này.');
    }
}

header('Location: ../index.php?page=cart');
exit;
