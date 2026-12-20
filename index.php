<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';

$stmt = $pdo->query('SELECT id, name, description, price, image_url, category, stock_quantity, sizes FROM products ORDER BY created_at DESC, id DESC');
$dbProducts = $stmt->fetchAll();
$productsForJs = array_map(fn($p) => [
    'id' => (int) $p['id'],
    'title' => $p['name'],
    'description' => $p['description'],
    'price' => (float) $p['price'],
    'image' => productImageUrl($p['image_url']),
    'category' => $p['category'],
    'stock_quantity' => (int) $p['stock_quantity'],
    'sizes' => $p['sizes'] ?? '',
], $dbProducts);

$categoryCounts = ['Boys' => 0, 'Girls' => 0, 'Newborn' => 0, 'Accessories' => 0, 'Shoes' => 0];
foreach ($pdo->query('SELECT category, COUNT(*) AS total FROM products GROUP BY category') as $row) {
    $categoryCounts[$row['category']] = (int) $row['total'];
}
$countLabel = fn(int $n): string => $n . ' ' . ($n === 1 ? 'item' : 'items');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SYRIA STORE • Kids Fashion</title>
    <?php renderMeta(); ?>
    <link rel="preload" as="image" href="assets/img/hero-1.webp">
    <link rel="stylesheet" href="css/tailwind.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
    <link rel="stylesheet" href="css/store-database.css">
</head>

<body class="bg-[#F8FAFC] text-slate-800 font-['Nunito']">
    <?php include __DIR__ . '/configs/header.php'; ?>

    <section class="max-w-screen-2xl mx-auto px-4 sm:px-6 pt-6">
        <div id="hero-slider" class="relative h-[620px] md:h-[560px] rounded-[3rem] overflow-hidden shadow-xl border border-slate-100">
            <?php $slides = [
                [
                    'img' => 'assets/img/hero-1.webp',
                    'tag' => 'NEW COLLECTION 2026',
                    'title' => 'Trendy Outfits<br>for Your<br>Little Stars',
                    'text' => 'Discover comfortable, stylish kids fashion for school days, playtime, and family outings.',
                ],
                [
                    'img' => 'assets/img/hero-2.webp',
                    'tag' => 'BESTSELLER',
                    'title' => 'Playful Styles<br>for Every Day',
                    'text' => 'Premium quality fabrics that feel soft, move easily, and look beautiful.',
                ],
                [
                    'img' => 'assets/img/hero-3.webp',
                    'tag' => 'SOFT & COZY',
                    'title' => 'Newborn<br>Essentials',
                    'text' => 'Gentle colors and cozy materials for the most precious first moments.',
                ],
            ]; ?>
            <?php foreach ($slides as $i => $slide): ?>
                <div class="hero-slide absolute inset-0 bg-cover bg-center <?= $i ? 'opacity-0' : 'opacity-100' ?>" style="background-image:url('<?= e($slide['img']) ?>')" data-slide-index="<?= $i ?>">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/45 to-transparent"></div>
                    <div class="absolute inset-0 flex items-center px-6 md:px-12">
                        <div class="max-w-lg">
                            <div class="inline-flex items-center px-4 py-1.5 rounded-3xl bg-white/90 backdrop-blur-md mb-5">
                                <span class="text-xs font-extrabold tracking-widest text-[#E76F51]"><?= e($slide['tag']) ?></span>
                            </div>
                            <h1 class="text-white text-4xl sm:text-5xl md:text-6xl font-black leading-[1.05] tracking-tighter"><?= $slide['title'] ?></h1>
                            <p class="mt-3 text-white/90 max-w-sm text-base sm:text-lg"><?= e($slide['text']) ?></p>
                            <button onclick="document.getElementById('featured').scrollIntoView({behavior:'smooth'})" class="mt-8 px-8 py-3.5 bg-white text-slate-900 font-extrabold rounded-3xl hover:bg-[#F4A261] hover:text-white transition modern-btn">Shop Now <i class="fa-solid fa-arrow-right ml-2 text-xs"></i></button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="slider-controls absolute bottom-6 right-6 flex items-center gap-2">
                <button type="button" data-slider-prev onclick="prevSlide()" class="slider-arrow" aria-label="Previous slide"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" data-slider-next onclick="nextSlide()" class="slider-arrow" aria-label="Next slide"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
            <div class="slider-pagination absolute bottom-6 left-6 flex items-center gap-2" role="tablist" aria-label="Hero slider pagination">
                <?php for ($i = 0; $i < count($slides); $i++): ?>
                    <button type="button" data-slide-to="<?= $i ?>" onclick="goToSlide(<?= $i ?>)" class="slide-dot <?= $i ? '' : 'active' ?>" aria-label="Go to slide <?= $i + 1 ?>"></button>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <section class="max-w-screen-2xl mx-auto px-4 sm:px-6 pt-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white px-6 py-5 rounded-3xl flex items-center gap-x-4 border border-slate-100 soft-shadow">
                <div class="w-12 h-12 bg-[#F4A261]/10 rounded-2xl flex items-center justify-center"><i class="fa-solid fa-truck text-[#F4A261] text-2xl"></i></div>
                <div>
                    <h4 class="font-extrabold">Fast Delivery</h4>
                    <p class="text-sm text-slate-500">Reliable shipping for families</p>
                </div>
            </div>
            <div class="bg-white px-6 py-5 rounded-3xl flex items-center gap-x-4 border border-slate-100 soft-shadow">
                <div class="w-12 h-12 bg-[#F4A261]/10 rounded-2xl flex items-center justify-center"><i class="fa-solid fa-shield-halved text-[#F4A261] text-2xl"></i></div>
                <div>
                    <h4 class="font-extrabold">Cash on Delivery</h4>
                    <p class="text-sm text-slate-500">Pay when your order arrives</p>
                </div>
            </div>
            <div class="bg-white px-6 py-5 rounded-3xl flex items-center gap-x-4 border border-slate-100 soft-shadow">
                <div class="w-12 h-12 bg-[#F4A261]/10 rounded-2xl flex items-center justify-center"><i class="fa-solid fa-ruler text-[#F4A261] text-2xl"></i></div>
                <div>
                    <h4 class="font-extrabold">Size Guide</h4>
                    <p class="text-sm text-slate-500"><a href="size-guide.php" class="hover:text-[#E76F51]">Pick the right fit</a></p>
                </div>
            </div>
        </div>
    </section>

    <section id="categories" class="max-w-screen-2xl mx-auto px-4 sm:px-6 pt-12">
        <div class="flex items-end justify-between mb-6">
            <div>
                <span class="text-xs font-bold tracking-widest text-[#E76F51]">EXPLORE</span>
                <h2 class="section-header">Shop by Category</h2>
            </div>
            <a href="#featured" class="hidden md:flex items-center text-sm font-extrabold text-[#E76F51]">
                View all products <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>

        <?php
        $categoryCards = [
            [
                'filter' => 'Boys',
                'label' => 'Boys',
                'title' => 'Boys',
                'details' => 'Ages 2-12',
                'count' => $countLabel($categoryCounts['Boys']),
                'image' => 'assets/img/category-boys.webp',
            ],
            [
                'filter' => 'Girls',
                'label' => 'Girls',
                'title' => 'Girls',
                'details' => 'Ages 2-12',
                'count' => $countLabel($categoryCounts['Girls']),
                'image' => 'assets/img/category-girls.webp',
            ],
            [
                'filter' => 'Newborn',
                'label' => 'Newborns',
                'title' => 'Newborns',
                'details' => 'Soft essentials for 0-24 months',
                'count' => $countLabel($categoryCounts['Newborn']),
                'image' => 'assets/img/category-newborn.webp',
            ],
            [
                'filter' => 'accessories-shoes',
                'label' => 'Accessories & Shoes',
                'title' => 'Accessories & Shoes',
                'details' => 'Hats, socks, bags, and footwear',
                'count' => $countLabel($categoryCounts['Accessories'] + $categoryCounts['Shoes']),
                'image' => 'assets/img/category-accessories-shoes.webp',
            ],
        ];
        ?>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            <?php foreach ($categoryCards as $cat): ?>
                <button onclick="filterByCategory('<?= e($cat['filter']) ?>')" class="category-card group relative h-60 rounded-3xl overflow-hidden cursor-pointer border border-slate-100 shadow-sm text-left">
                    <img src="<?= e($cat['image']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="<?= e($cat['title']) ?> category" loading="lazy" decoding="async" width="600" height="600">
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/10 to-black/60"></div>
                    <div class="absolute bottom-0 left-0 p-5 md:p-6">
                        <span class="px-3 py-1 text-xs font-extrabold bg-white text-slate-900 rounded-2xl"><?= e($cat['label']) ?></span>
                        <h3 class="text-white text-2xl md:text-3xl font-black mt-2"><?= e($cat['title']) ?></h3>
                        <p class="text-white/80 text-sm mt-1"><?= e($cat['details']) ?></p>
                    </div>
                    <div class="absolute top-5 right-5 px-4 py-1 bg-white/90 text-xs font-extrabold rounded-full flex items-center gap-x-1">
                        <span class="text-[#E76F51]"><?= e($cat['count']) ?></span>
                    </div>
                </button>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="featured" class="max-w-screen-2xl mx-auto px-4 sm:px-6 pt-12 pb-10">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-6 gap-y-3">
            <div><span class="text-xs font-bold tracking-widest text-[#E76F51]">OUR COLLECTION</span>
                <h2 class="section-header">Featured Products</h2>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-3"><label for="category-select" class="text-sm font-black text-slate-500">Category</label><select id="category-select" onchange="filterProducts(this.value)" class="w-full sm:min-w-[260px] rounded-3xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm focus:border-[#F4A261] focus:outline-none">
                    <option value="all">All Categories</option>
                    <option value="Boys">Boys</option>
                    <option value="Girls">Girls</option>
                    <option value="Newborn">Newborns / Infants</option>
                    <option value="accessories-shoes">Accessories & Shoes</option>
                </select></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5" id="products-grid"></div>
    </section>

    <footer class="bg-white border-t border-slate-100">
        <div class="max-w-screen-2xl mx-auto px-6 py-10 grid grid-cols-2 md:grid-cols-5 gap-8">
            <div><strong class="text-2xl">SYRIA STORE</strong>
                <p class="text-sm text-slate-500 mt-2">Premium kids clothing designed for comfort and style.</p>
            </div>
            <div>
                <h5 class="font-bold mb-3">Shop</h5><a href="index.php#featured" class="block text-sm text-slate-500 hover:text-[#E76F51]">Products</a><a href="size-guide.php" class="block text-sm text-slate-500 hover:text-[#E76F51] mt-2">Size Guide</a>
            </div>
            <div>
                <h5 class="font-bold mb-3">Support</h5><a href="contact.php" class="block text-sm text-slate-500 hover:text-[#E76F51]">Contact Us</a><a href="contact.php#policies" class="block text-sm text-slate-500 hover:text-[#E76F51] mt-2">Shipping & Exchange</a><a href="about.php" class="block text-sm text-slate-500 hover:text-[#E76F51] mt-2">About</a><a href="profile.php" class="block text-sm text-slate-500 hover:text-[#E76F51] mt-2">My Account</a>
            </div>
            <div>
                <h5 class="font-bold mb-3">Social</h5>
                <?php $socialMeta = ['facebook' => ['fa-facebook', 'Facebook'], 'instagram' => ['fa-instagram', 'Instagram'], 'x' => ['fa-x-twitter', 'Twitter (X)']]; ?>
                <?php $firstSocial = true; foreach ($socialMeta as $key => [$icon, $label]): ?>
                    <?php if (empty(STORE_SOCIAL_LINKS[$key])) continue; ?>
                    <a href="<?= e(STORE_SOCIAL_LINKS[$key]) ?>" target="_blank" rel="noopener" class="<?= $firstSocial ? '' : 'mt-2 ' ?>flex items-center gap-2 text-sm text-slate-500 hover:text-[#E76F51]"><i class="fa-brands <?= e($icon) ?>"></i> <?= e($label) ?></a>
                    <?php $firstSocial = false; ?>
                <?php endforeach; ?>
                <?php if ($firstSocial): ?>
                    <p class="text-sm text-slate-500">Follow us soon.</p>
                <?php endif; ?>
            </div><?php if (isAdmin()): ?>
                <div>
                    <h5 class="font-bold mb-3">Admin</h5><a href="admin_dashboard.php" class="block text-sm text-slate-500 hover:text-[#E76F51]">Dashboard</a>
                </div><?php endif; ?>
        </div>
        <div class="border-t border-slate-100">
            <div class="max-w-screen-2xl mx-auto px-6 py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-sm text-slate-500">
                <span>© <?= date('Y') ?> SYRIA STORE. All rights reserved.</span>
                <span class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-extrabold tracking-widest text-slate-700 uppercase">
                        Fullstack Developer
                    </span>
                    <span class="relative font-black text-transparent bg-clip-text bg-gradient-to-r from-[#F4A261] to-[#E76F51]">
                        Yousef Osama & Mohamed Khaled
                        <span class="pointer-events-none absolute left-0 -bottom-1 h-[3px] w-full rounded-full bg-gradient-to-r from-[#F4A261]/40 to-[#E76F51]/40"></span>
                    </span>
                </span>
            </div>
        </div>
    </footer>

    <script>
        window.SYRIA_PRODUCTS = <?= json_encode($productsForJs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="js/main.js" defer></script>
    <script src="assets/js/store-interactions.js" defer></script>
</body>

</html>
