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
    echo json_encode(['ok' => false, 'message' => 'Please login first.']);
    exit;
}

$productId = (int)($_POST['product_id'] ?? 0);
if ($productId <= 0) {
    echo json_encode(['ok' => false, 'message' => 'Invalid product.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM products WHERE id = ?');
$stmt->execute([$productId]);
if (!$stmt->fetch()) {
    echo json_encode(['ok' => false, 'message' => 'Product not found.']);
    exit;
}

$userId = currentUserId();
$stmt = $pdo->prepare('SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?');
$stmt->execute([$userId, $productId]);
$existing = $stmt->fetch();

if ($existing) {
    $stmt = $pdo->prepare('DELETE FROM wishlist WHERE id = ?');
    $stmt->execute([$existing['id']]);
    $message = 'Removed from wishlist.';
    $active = false;
} else {
    $stmt = $pdo->prepare('INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)');
    $stmt->execute([$userId, $productId]);
    $message = 'Added to wishlist.';
    $active = true;
}

$stmt = $pdo->prepare('SELECT COUNT(*) FROM wishlist WHERE user_id = ?');
$stmt->execute([$userId]);
$count = (int)$stmt->fetchColumn();

echo json_encode(['ok' => true, 'message' => $message, 'active' => $active, 'wishlist_count' => $count]);
