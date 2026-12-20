<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) redirect('index.php#featured');

$sizes = splitSizes($product['sizes'] ?? '');
$stock = (int)$product['stock_quantity'];
$maxQty = max(1, min(10, $stock));

$stmt = $pdo->prepare('SELECT id, name, description, price, image_url, category, stock_quantity, sizes FROM products WHERE category = ? AND id <> ? ORDER BY id ASC LIMIT 4');
$stmt->execute([$product['category'], $id]);
$related = $stmt->fetchAll();

$toJs = fn(array $p): array => [
    'id' => (int)$p['id'],
    'title' => $p['name'],
    'description' => $p['description'],
    'price' => (float)$p['price'],
    'image' => productImageUrl($p['image_url']),
    'category' => $p['category'],
    'stock_quantity' => (int)$p['stock_quantity'],
    'sizes' => $p['sizes'] ?? '',
];
$productsForJs = array_map($toJs, array_merge([$product], $related));

$care = [
    'Boys' => ['Soft cotton-rich fabric that keeps its shape after washing.', 'Machine wash cold with similar colors. Do not bleach. Tumble dry low.'],
    'Girls' => ['Lightweight breathable cotton blend with a soft finish.', 'Machine wash cold on a gentle cycle. Warm iron on reverse.'],
    'Newborn' => ['Extra-soft cotton, gentle on newborn skin.', 'Machine wash at 30°C. Wash before first use. Do not use fabric softener.'],
    'Accessories' => ['Small, light pieces made to finish the outfit.', 'Hand wash cold. Dry flat away from direct heat.'],
    'Shoes' => ['Flexible sole with a padded insole for first steps.', 'Wipe clean with a damp cloth. Air dry away from direct heat.'],
];
[$fabricText, $careText] = $care[$product['category']] ?? $care['Boys'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($product['name']) ?> - SYRIA STORE</title>
    <?php renderMeta([
        'title' => $product['name'] . ' - ' . STORE_NAME,
        'description' => (function_exists('mb_substr') ? mb_substr(trim(strip_tags((string)$product['description'])), 0, 155) : substr(trim(strip_tags((string)$product['description'])), 0, 155)),
        'image' => productImageUrl($product['image_url']),
        'type' => 'product',
    ]); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="bg-[#F8FAFC] text-slate-900">
    <?php include __DIR__ . '/configs/header.php'; ?>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
        <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-sm text-slate-500">
            <a href="index.php" class="hover:text-[#E76F51]">Home</a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            <a href="index.php#featured" class="hover:text-[#E76F51]">Shop</a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            <a href="index.php?q=<?= e(urlencode($product['category'])) ?>#featured" class="hover:text-[#E76F51]"><?= e($product['category']) ?></a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            <span class="font-bold text-slate-700"><?= e($product['name']) ?></span>
        </nav>

        <section class="grid lg:grid-cols-2 gap-8 items-start">
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-4">
                <div class="zoom-card rounded-[1.5rem]" data-zoom-image><img src="<?= e(productImageUrl($product['image_url'])) ?>" class="w-full h-[380px] sm:h-[520px] object-cover rounded-[1.5rem]" alt="<?= e($product['name']) ?>" width="800" height="1000"></div>
            </div>
            <div data-product-info class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 md:p-8"><span class="inline-flex rounded-full bg-[#F4A261]/10 text-[#E76F51] px-4 py-1.5 text-xs font-black capitalize"><?= e($product['category']) ?></span>
                <h1 class="mt-4 text-3xl sm:text-4xl md:text-5xl font-black tracking-tight"><?= e($product['name']) ?></h1>
                <p class="mt-4 text-slate-500 leading-7"><?= e($product['description']) ?></p>
                <div class="mt-6 flex items-center justify-between gap-3"><span class="text-3xl sm:text-4xl font-black text-slate-900"><?= money($product['price']) ?></span><span class="rounded-full <?= $stock > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' ?> px-4 py-2 text-sm font-black"><?= $stock > 0 ? $stock . ' in stock' : 'Out of stock' ?></span></div>

                <?php if ($sizes): ?>
                    <div id="size-picker" class="mt-6">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-black">Size</p>
                            <a href="size-guide.php" class="text-xs font-bold text-[#E76F51] hover:underline">Size guide <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i></a>
                        </div>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <?php foreach ($sizes as $size): ?>
                                <label class="cursor-pointer">
                                    <input type="radio" name="size" value="<?= e($size) ?>" <?= count($sizes) === 1 ? 'checked' : '' ?> class="peer sr-only">
                                    <span class="size-chip inline-flex min-w-[3.25rem] items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 transition peer-checked:border-[#F4A261] peer-checked:bg-[#F4A261] peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-[#F4A261]/40"><?= e($size) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="mt-2 text-xs text-slate-500" id="size-hint"><?= count($sizes) === 1 ? 'One size available.' : 'Choose a size before adding to the cart.' ?></p>
                    </div>
                <?php endif; ?>

                <div class="mt-6 flex items-center gap-4">
                    <div class="flex items-center rounded-2xl border border-slate-200">
                        <button type="button" id="qty-minus" class="px-4 py-3 text-lg font-bold text-slate-500 hover:text-[#E76F51]" aria-label="Decrease quantity">-</button>
                        <input id="qty" type="number" min="1" max="<?= $maxQty ?>" value="1" class="w-14 border-0 bg-transparent text-center text-base font-bold focus:outline-none" aria-label="Quantity">
                        <button type="button" id="qty-plus" class="px-4 py-3 text-lg font-bold text-slate-500 hover:text-[#E76F51]" aria-label="Increase quantity">+</button>
                    </div>
                    <span class="text-sm text-slate-500">Quantity</span>
                </div>

                <div class="mt-5 grid sm:grid-cols-2 gap-3"><button type="button" data-product-add <?= $stock > 0 ? '' : 'disabled' ?> class="rounded-full bg-[#F4A261] px-6 py-4 text-white font-extrabold shadow-lg shadow-orange-200 hover:bg-[#E76F51] transition <?= $stock > 0 ? '' : 'opacity-50 cursor-not-allowed' ?>"><i class="fa-solid fa-bag-shopping mr-2"></i>Add to Cart</button><button type="button" onclick="toggleWishlist(<?= (int)$product['id'] ?>, event)" data-add-to-wishlist class="rounded-full border border-slate-200 px-6 py-4 font-extrabold hover:border-[#E76F51] hover:text-[#E76F51] transition"><i class="fa-regular fa-heart mr-2"></i>Wishlist</button></div>

                <div class="mt-6 rounded-3xl bg-slate-50 border border-slate-100 p-5">
                    <h2 class="text-sm font-black uppercase tracking-widest text-slate-500">Fabric & Care</h2>
                    <p class="mt-2 text-sm text-slate-600"><?= e($fabricText) ?></p>
                    <p class="mt-2 text-sm text-slate-600"><?= e($careText) ?></p>
                    <div class="mt-4 grid gap-2 text-sm text-slate-600">
                        <p><i class="fa-solid fa-truck text-[#F4A261] mr-2"></i>Delivery <?= money(STORE_SHIPPING_FEE) ?> · 2 to 5 business days</p>
                        <p><i class="fa-solid fa-money-bill-wave text-[#F4A261] mr-2"></i>Cash on delivery</p>
                        <p><i class="fa-solid fa-rotate-left text-[#F4A261] mr-2"></i>14-day exchange · <a href="contact.php#policies" class="font-bold text-[#E76F51] hover:underline">details</a></p>
                    </div>
                </div>

                <a href="size-guide.php" class="mt-6 flex items-center justify-between rounded-3xl bg-orange-50 border border-orange-100 p-4 text-sm text-slate-600 hover:border-[#F4A261]"><span><strong class="text-slate-900">Need help with size?</strong><br>Open the kids size guide before ordering.</span><i class="fa-solid fa-arrow-right text-[#E76F51]"></i></a>
            </div>
        </section>

        <?php if ($related): ?>
            <section class="mt-12">
                <div class="flex items-end justify-between mb-5">
                    <div><span class="text-xs font-bold tracking-widest text-[#E76F51]">YOU MAY ALSO LIKE</span>
                        <h2 class="text-2xl sm:text-3xl font-black">More in <?= e($product['category']) ?></h2>
                    </div>
                    <a href="index.php?q=<?= e(urlencode($product['category'])) ?>#featured" class="hidden sm:flex items-center text-sm font-extrabold text-[#E76F51]">View all <i class="fa-solid fa-arrow-right ml-2 text-xs"></i></a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                    <?php foreach ($related as $item): ?>
                        <a href="product.php?id=<?= (int)$item['id'] ?>" class="product-card bg-white border border-slate-100 rounded-3xl overflow-hidden flex flex-col shadow-sm">
                            <img src="<?= e(productImageUrl($item['image_url'])) ?>" class="w-full h-[210px] object-cover" alt="<?= e($item['name']) ?>" loading="lazy" decoding="async" width="400" height="500">
                            <div class="p-4">
                                <p class="font-semibold text-[15px] leading-tight"><?= e($item['name']) ?></p>
                                <p class="text-xs text-slate-400 mt-1 capitalize"><?= e($item['category']) ?></p>
                                <p class="mt-2 font-extrabold"><?= money($item['price']) ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>
    <div data-sticky-add-bar class="sticky-add-bar">
        <div class="flex items-center justify-between gap-3 max-w-7xl mx-auto">
            <div class="min-w-0">
                <p class="text-xs text-slate-500">Selected item</p>
                <h4 class="font-extrabold text-slate-900 text-sm truncate"><?= e($product['name']) ?></h4>
            </div><button type="button" data-product-add <?= $stock > 0 ? '' : 'disabled' ?> class="rounded-full bg-[#F4A261] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-orange-200 transition hover:bg-[#E76F51] <?= $stock > 0 ? '' : 'opacity-50' ?>">Add to Cart</button>
        </div>
    </div>
    <script>
        window.SYRIA_PRODUCTS = <?= json_encode($productsForJs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="js/main.js" defer></script>
    <script src="assets/js/store-interactions.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const qtyInput = document.getElementById('qty');
            const maxQty = <?= $maxQty ?>;
            const readQty = () => Math.min(maxQty, Math.max(1, parseInt(qtyInput?.value, 10) || 1));
            document.getElementById('qty-minus')?.addEventListener('click', () => {
                if (!qtyInput) return;
                qtyInput.value = Math.max(1, readQty() - 1);
            });
            document.getElementById('qty-plus')?.addEventListener('click', () => {
                if (!qtyInput) return;
                qtyInput.value = Math.min(maxQty, readQty() + 1);
            });
            const chips = document.querySelectorAll('#size-picker input[name="size"]');
            const paintChips = () => {
                chips.forEach(input => {
                    const chip = input.nextElementSibling;
                    if (chip) chip.classList.toggle('is-selected', input.checked);
                });
            };
            chips.forEach(input => input.addEventListener('change', paintChips));
            paintChips();

            document.querySelectorAll('[data-product-add]').forEach(btn => btn.addEventListener('click', (ev) => {
                const picked = document.querySelector('input[name="size"]:checked');
                addToCart(<?= (int)$product['id'] ?>, picked ? picked.value : null, ev, readQty());
            }));
        });
    </script>
</body>

</html>
