<?php
require_once __DIR__ . '/../configs/helpers.php';
require_once __DIR__ . '/../configs/db_connect.php';
header('Content-Type: application/json; charset=utf-8');

if (!csrfValid($_POST['csrf_token'] ?? null)) {
    http_response_code(419);
    echo json_encode(['ok' => false, 'message' => 'Session expired. Please refresh the page.']);
    exit;
}

if (!isLoggedIn()) {
    echo json_encode(['ok' => false, 'message' => 'Guest cart is stored in localStorage.']);
    exit;
}

$userId = currentUserId();
$productId = (int)($_POST['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);
$size = trim((string)($_POST['size'] ?? ''));
$action = (string)($_POST['action'] ?? 'add');

if ($productId <= 0) {
    echo json_encode(['ok' => false, 'message' => 'Invalid product.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, stock_quantity, sizes FROM products WHERE id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();
if (!$product) {
    echo json_encode(['ok' => false, 'message' => 'Product not found.']);
    exit;
}
if (!productHasSize($product, $size)) {
    echo json_encode(['ok' => false, 'message' => 'Please choose a valid size.']);
    exit;
}

$stock = (int)$product['stock_quantity'];

if ($action === 'remove') {
    $stmt = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ? AND product_id = ? AND size = ?');
    $stmt->execute([$userId, $productId, $size]);
} else {
    if ($stock < 1) {
        echo json_encode(['ok' => false, 'message' => 'This product is out of stock.']);
        exit;
    }
    $quantity = max(1, min(99, $quantity));

    $stmt = $pdo->prepare('SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ? AND size = ?');
    $stmt->execute([$userId, $productId, $size]);
    $current = (int)($stmt->fetchColumn() ?: 0);
    $newQuantity = min($stock, $current + $quantity);

    $stmt = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, size, quantity) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE quantity = VALUES(quantity)');
    $stmt->execute([$userId, $productId, $size, $newQuantity]);
}

$stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity),0) FROM cart_items WHERE user_id = ?');
$stmt->execute([$userId]);
$count = (int)$stmt->fetchColumn();

echo json_encode(['ok' => true, 'cart_count' => $count]);
