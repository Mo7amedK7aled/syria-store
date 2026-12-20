<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/helpers.php';

// Build a stable base URL that always points to the project root (the folder
// that contains `configs/`, `css/`, `js/`), regardless of which subdirectory
// the current PHP page lives in (e.g. /pages/, /uploads/).
$scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));
$projectFolder = basename(dirname(__DIR__)); // e.g. "syria_store"
$baseUrl = '';
if ($projectFolder !== '' && preg_match('~/(?:' . preg_quote($projectFolder, '~') . ')(?:/|$)~', $scriptName, $m, PREG_OFFSET_CAPTURE)) {
    $pos = $m[0][1];
    $baseUrl = substr($scriptName, 0, $pos + 1 + strlen($projectFolder));
} else {
    $scriptDir = str_replace('\\', '/', dirname($scriptName));
    $baseUrl = rtrim($scriptDir, '/');
    if ($baseUrl === '' || $baseUrl === '.') $baseUrl = '';
}

$wishlistCount = 0;
$cartDbCount = 0;
if (isLoggedIn()) {
    require_once __DIR__ . '/db_connect.php';
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM wishlist WHERE user_id = ?');
    $stmt->execute([currentUserId()]);
    $wishlistCount = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?');
    $stmt->execute([currentUserId()]);
    $cartDbCount = (int)$stmt->fetchColumn();
}

function headerUrl(string $path): string
{
    global $baseUrl;
    return $baseUrl . '/' . ltrim($path, '/');
}

$headerSearchValue = trim((string)($_GET['q'] ?? ''));
?>
<nav class="bg-white/90 backdrop-blur-xl border-b border-slate-100 sticky top-0 z-50">
    <div class="max-w-screen-2xl mx-auto px-3 sm:px-6 py-3 md:py-4 flex items-center justify-between gap-2 sm:gap-4">
        <button id="mobile-menu-btn" type="button" class="lg:hidden shrink-0 w-10 h-10 flex items-center justify-center text-slate-600 hover:bg-slate-100 rounded-2xl transition-colors" aria-label="Open menu" aria-expanded="false">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>

        <a href="<?= e(headerUrl('index.php')) ?>" class="flex items-center gap-x-2 shrink-0 min-w-0">
            <div class="w-10 h-10 sm:w-11 sm:h-11 bg-gradient-to-br from-[#F4A261] to-[#E76F51] flex items-center justify-center rounded-2xl shadow-inner">
                <span class="text-white text-2xl sm:text-3xl font-black">S</span>
            </div>
            <div class="leading-none whitespace-nowrap">
                <span class="store-logo text-xl sm:text-2xl md:text-3xl font-black tracking-tighter">SYRIA</span>
                <span class="text-[#F4A261] text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tighter">STORE</span>
            </div>
        </a>

        <div class="hidden lg:flex items-center gap-x-7">
            <a href="<?= e(headerUrl('index.php#featured')) ?>" class="nav-link text-sm font-bold text-slate-600 hover:text-[#E76F51]">Shop</a>
            <a href="<?= e(headerUrl('size-guide.php')) ?>" class="nav-link text-sm font-bold text-slate-600 hover:text-[#E76F51]">Size Guide</a>
            <a href="<?= e(headerUrl('about.php')) ?>" class="nav-link text-sm font-bold text-slate-600 hover:text-[#E76F51]">About</a>
            <a href="<?= e(headerUrl('contact.php')) ?>" class="nav-link text-sm font-bold text-slate-600 hover:text-[#E76F51]">Support</a>
            <?php if (isAdmin()): ?>
                <a href="<?= e(headerUrl('admin_dashboard.php')) ?>" class="nav-link text-sm font-bold text-[#E76F51] hover:text-[#F4A261]">Admin Dashboard</a>
            <?php endif; ?>
        </div>

        <form action="<?= e(headerUrl('index.php')) ?>" method="GET" role="search" class="hidden md:flex items-center flex-1 max-w-sm mx-2">
            <div class="relative w-full">
                <input type="text" name="q" id="search-input" value="<?= e($headerSearchValue) ?>" autocomplete="off" class="w-full bg-white border border-slate-200 focus:border-[#F4A261] transition-colors text-sm pl-10 pr-4 py-2.5 rounded-3xl placeholder:text-slate-400 focus:outline-none" placeholder="Search products...">
                <i class="fa-solid fa-search absolute left-4 top-1/2 -mt-2 text-slate-400"></i>
            </div>
        </form>

        <div class="flex items-center gap-x-1 sm:gap-x-2 shrink-0">
            <button type="button" id="mobile-search-btn" class="md:hidden w-10 h-10 flex items-center justify-center hover:bg-slate-100 rounded-2xl transition-colors" aria-label="Search" aria-controls="mobile-search-panel" aria-expanded="false">
                <i class="fa-solid fa-search text-lg"></i>
            </button>

            <button type="button" data-wishlist-icon onclick="window.location.href='<?= e(headerUrl('wishlist.php')) ?>'" class="relative flex items-center justify-center w-10 h-10 sm:w-11 sm:h-11 hover:bg-slate-100 rounded-2xl transition-colors" aria-label="Wishlist">
                <i class="fa-regular fa-heart text-xl text-slate-700"></i>
                <span id="wishlist-count" class="absolute -top-1 -right-1 bg-[#E76F51] text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full"><?= $wishlistCount ?></span>
            </button>

            <button type="button" data-cart-icon onclick="showCart()" class="relative flex items-center justify-center w-10 h-10 sm:w-11 sm:h-11 hover:bg-slate-100 rounded-2xl transition-colors" aria-label="Cart">
                <i class="fa-solid fa-shopping-bag text-xl text-slate-700"></i>
                <span id="cart-count" data-db-count="<?= $cartDbCount ?>" class="absolute -top-1 -right-1 bg-[#F4A261] text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full">0</span>
            </button>

            <button id="theme-toggle" data-theme-toggle type="button" class="hidden sm:flex w-11 h-11 items-center justify-center hover:bg-slate-100 rounded-2xl transition-colors" aria-label="Toggle dark mode" aria-pressed="false">
                <i class="fa-solid fa-moon text-xl"></i>
            </button>

            <?php if (isLoggedIn()): ?>
                <a href="<?= e(headerUrl('profile.php')) ?>" class="hidden sm:inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-bold text-slate-700 hover:border-[#F4A261] hover:text-[#E76F51] transition">
                    <i class="fa-regular fa-user"></i>
                    Profile
                </a>
                <a href="<?= e(headerUrl('logout.php')) ?>" class="hidden sm:inline-flex rounded-full bg-slate-900 px-4 py-2 text-sm font-bold text-white hover:bg-[#E76F51] transition">Logout</a>
            <?php else: ?>
                <a href="<?= e(headerUrl('login.php')) ?>" class="hidden sm:inline-flex text-sm font-bold text-slate-700 hover:text-[#E76F51]">Login</a>
                <a href="<?= e(headerUrl('signin.php')) ?>" class="hidden sm:inline-flex bg-[#F4A261] text-white px-4 py-2 rounded-3xl text-sm font-bold hover:bg-[#E76F51] transition-colors">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div id="mobile-search-panel" class="hidden md:hidden border-t border-slate-100 px-4 py-3">
        <form action="<?= e(headerUrl('index.php')) ?>" method="GET" role="search" class="relative w-full">
            <input type="text" name="q" id="mobile-search-input" value="<?= e($headerSearchValue) ?>" autocomplete="off" class="w-full bg-white border border-slate-200 focus:border-[#F4A261] transition-colors text-sm pl-10 pr-4 py-2.5 rounded-3xl placeholder:text-slate-400 focus:outline-none" placeholder="Search products...">
            <i class="fa-solid fa-search absolute left-4 top-1/2 -mt-2 text-slate-400"></i>
        </form>
    </div>
</nav>

<script>
    /*
     * Global theme bootstrapper.
     * Runs immediately on every page so the saved dark/light preference is
     * applied before the UI finishes painting, preventing white flashes.
     */
    (function() {
        const savedTheme = localStorage.getItem('syriaTheme') || localStorage.getItem('syria_store_theme');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        const theme = savedTheme || (prefersDark ? 'dark' : 'light');
        const isDark = theme === 'dark';

        document.documentElement.classList.toggle('dark', isDark);
        document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');

        document.addEventListener('DOMContentLoaded', function() {
            document.body.classList.toggle('dark-mode', isDark);
            document.body.classList.toggle('light-mode', !isDark);
        });

        if (!document.querySelector('link[href="<?= e(headerUrl('assets/css/theme-animations.css')) ?>"]')) {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = '<?= e(headerUrl('assets/css/theme-animations.css')) ?>';
            document.head.appendChild(link);
        }
    })();
</script>

<div id="cart-modal" class="hidden fixed inset-0 bg-black-50 z-100 items-end md:items-center justify-center">
    <div onclick="event.target.id==='cart-modal'&&hideCart()" class="absolute inset-0"></div>
    <div class="bg-white w-full md:w-[420px] md:rounded-3xl md:m-4 rounded-t-3xl max-h-[85vh] flex flex-col relative">
        <div class="px-5 pt-5 pb-4 flex items-center justify-between border-b">
            <h3 class="font-black text-xl">Your Cart <span id="modal-cart-count" class="bg-[#F4A261] text-white px-3 py-px text-xs font-bold rounded-full">0</span></h3>
            <button type="button" onclick="hideCart()" class="text-2xl text-slate-400 hover:text-slate-700">×</button>
        </div>
        <div id="cart-items" class="flex-1 overflow-auto p-5 space-y-5"></div>
        <div class="p-5 border-t">
            <div class="flex justify-between mb-1"><span class="font-bold">Subtotal</span><span id="cart-subtotal" class="font-bold"><?= e(money(0)) ?></span></div>
            <div class="flex justify-between mb-3 text-sm text-slate-500"><span>Delivery</span><span id="cart-shipping"><?= e(money(STORE_SHIPPING_FEE)) ?></span></div>
            <div class="flex justify-between mb-4"><span class="font-bold">Total</span><span id="cart-total" class="font-black text-2xl"><?= e(money(0)) ?></span></div>
            <button type="button" onclick="checkout()" class="w-full py-3.5 bg-[#F4A261] text-white font-extrabold rounded-3xl hover:bg-[#E76F51] transition">Checkout</button>
        </div>
    </div>
</div>

<script>
    window.SYRIA_BASE_URL = <?= json_encode($baseUrl) ?>;
    window.SYRIA_CURRENCY = <?= json_encode(STORE_CURRENCY) ?>;
    window.SYRIA_CURRENCY_SYMBOL = <?= json_encode(STORE_CURRENCY_SYMBOL) ?>;
    window.SYRIA_SHIPPING_FEE = <?= json_encode((float)STORE_SHIPPING_FEE) ?>;
    window.SYRIA_CSRF = <?= json_encode(csrfToken()) ?>;
    window.SYRIA_STORE_AUTH = {
        loggedIn: <?= isLoggedIn() ? 'true' : 'false' ?>,
        role: <?= json_encode(currentUserRole()) ?>,
        isAdmin: <?= isAdmin() ? 'true' : 'false' ?>
    };
</script>
