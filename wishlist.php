<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';
requireLogin();

$stmt = $pdo->prepare('SELECT p.* FROM wishlist w JOIN products p ON p.id = w.product_id WHERE w.user_id = ? ORDER BY w.created_at DESC');
$stmt->execute([currentUserId()]);
$products = $stmt->fetchAll();
$productsForJs = array_map(fn($p) => ['id' => (int)$p['id'], 'title' => $p['name'], 'description' => $p['description'], 'price' => (float)$p['price'], 'image' => productImageUrl($p['image_url']), 'category' => $p['category'], 'stock_quantity' => (int)$p['stock_quantity'], 'sizes' => $p['sizes'] ?? ''], $products);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist - SYRIA STORE</title>
    <?php renderMeta(['title' => "Wishlist - SYRIA STORE"]); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="bg-[#F8FAFC] text-slate-900">
    <?php include __DIR__ . '/configs/header.php'; ?>
    <main class="max-w-7xl mx-auto px-6 py-10">
        <div class="mb-8"><span class="text-xs font-black tracking-widest text-[#E76F51]">FAVORITES</span>
            <h1 class="text-4xl font-black mt-2">My Wishlist</h1>
            <p class="text-slate-500 mt-2">Your saved favorite products.</p>
        </div>
        <?php if (!$products): ?><div class="empty-cart-card max-w-lg mx-auto">
                <div class="mx-auto mb-4 w-24 h-24 rounded-full bg-[#F4A261]/10 flex items-center justify-center"><i class="fa-regular fa-heart text-4xl text-[#E76F51]"></i></div>
                <h2 class="text-2xl font-black">No favorites yet</h2>
                <p class="text-slate-500 mt-2">Save items you love and come back later.</p><a href="index.php#featured" class="mt-6 inline-flex rounded-full bg-[#F4A261] px-6 py-3 text-white font-bold hover:bg-[#E76F51]">Start Shopping</a>
            </div><?php else: ?><div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5" id="products-grid"></div><?php endif; ?>
    </main>
    <script>
        window.SYRIA_PRODUCTS = <?= json_encode($productsForJs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="js/main.js" defer></script>
    <script src="assets/js/store-interactions.js" defer></script>
</body>

</html>