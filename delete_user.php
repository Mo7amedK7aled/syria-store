<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin_dashboard.php');
csrfRequire();
$id = (int)($_POST['id'] ?? 0);
if ($id > 0 && $id !== currentUserId()) {
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);
}
redirect('admin_dashboard.php');
