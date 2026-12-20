<?php
// configs/helpers.php

/* ── Store-wide settings (single place to change them) ── */
const STORE_NAME = 'SYRIA STORE';
const STORE_CURRENCY = 'EGP';          // 'EGP' for local prices, 'USD' to show dollars
const STORE_CURRENCY_SYMBOL = 'E£';    // how the currency is written in front of prices
const STORE_SHIPPING_FEE = 50.00;      // flat delivery fee added at checkout
const STORE_SUPPORT_PHONE = '201000000000';        // digits only, used for the wa.me link
const STORE_SUPPORT_PHONE_DISPLAY = '+20 100 000 0000';
const STORE_SOCIAL_LINKS = [           // leave a value empty to hide that link
    'facebook' => '',
    'instagram' => '',
    'x' => '',
];

/* ── Session ── */
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $isHttps,
    ]);
    session_start();
}

/* ── Auth ── */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] > 0;
}

function currentUserId(): ?int {
    return isLoggedIn() ? (int)$_SESSION['user_id'] : null;
}

function currentUserRole(): string {
    return $_SESSION['role'] ?? 'guest';
}

function isAdmin(): bool {
    return isLoggedIn() && currentUserRole() === 'admin';
}

function requireAdmin(): void {
    if (!isAdmin()) {
        http_response_code(403);
        echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Access denied</title><link rel="stylesheet" href="css/tailwind.css"></head><body class="bg-slate-50"><main class="min-h-screen flex items-center justify-center px-6"><section class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-8 max-w-md text-center"><h1 class="text-3xl font-black text-slate-900">403</h1><p class="mt-2 text-slate-500">Admin access only.</p><a href="index.php" class="mt-6 inline-flex rounded-full bg-[#F4A261] px-6 py-3 text-white font-bold">Back to Store</a></section></main></body></html>';
        exit;
    }
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        redirect('login.php?redirect=' . rawurlencode(currentRequestPath()));
    }
}

/* Only allow redirects that stay inside this site. */
function safeRedirectPath(?string $path, string $fallback = 'index.php'): string {
    $path = trim((string)$path);
    if ($path === '') return $fallback;
    if (preg_match('~^[a-z][a-z0-9+.-]*:~i', $path)) return $fallback; // http:, javascript:, etc.
    if (str_starts_with($path, '//') || str_starts_with($path, '\\\\')) return $fallback;
    if (str_contains($path, "\n") || str_contains($path, "\r")) return $fallback;
    return ltrim($path, '/');
}

function currentRequestPath(): string {
    $uri = (string)($_SERVER['REQUEST_URI'] ?? 'index.php');
    $path = ltrim((string)parse_url($uri, PHP_URL_PATH), '/');
    if ($path === '') $path = 'index.php';
    $query = parse_url($uri, PHP_URL_QUERY);
    return $query ? $path . '?' . $query : $path;
}

/* ── CSRF ── */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function csrfValid($token): bool {
    return is_string($token) && $token !== '' && !empty($_SESSION['csrf_token'])
        && hash_equals((string)$_SESSION['csrf_token'], $token);
}

/* Stop a POST that did not come from one of our own forms. */
function csrfRequire(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') return;
    if (csrfValid($_POST['csrf_token'] ?? null)) return;
    http_response_code(419);
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Session expired</title><link rel="stylesheet" href="css/tailwind.css"></head><body class="bg-slate-50"><main class="min-h-screen flex items-center justify-center px-6"><section class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-8 max-w-md text-center"><h1 class="text-2xl font-black text-slate-900">Session expired</h1><p class="mt-2 text-slate-500">Please go back, refresh the page and try again.</p><a href="index.php" class="mt-6 inline-flex rounded-full bg-[#F4A261] px-6 py-3 text-white font-bold">Back to Store</a></section></main></body></html>';
    exit;
}

/* ── Output helpers ── */
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never {
    header("Location: {$path}");
    exit;
}

function money($value): string {
    return STORE_CURRENCY_SYMBOL . ' ' . number_format((float)$value, 2);
}

function statusBadgeClass(string $status): string {
    return match ($status) {
        'Processing' => 'bg-amber-100 text-amber-700',
        'Shipped' => 'bg-blue-100 text-blue-700',
        'Delivered' => 'bg-emerald-100 text-emerald-700',
        'Cancelled' => 'bg-red-100 text-red-700',
        default => 'bg-slate-100 text-slate-600',
    };
}

function validProductCategories(): array {
    return ['Boys', 'Girls', 'Newborn', 'Accessories', 'Shoes'];
}

/* "S, M, L" → ['S','M','L'] */
function splitSizes(?string $sizes): array {
    $out = [];
    foreach (preg_split('/[,،]/u', (string)$sizes) as $size) {
        $size = trim($size);
        if ($size !== '') $out[] = $size;
    }
    return array_values(array_unique($out));
}

function productHasSize(array $product, string $size): bool {
    $list = splitSizes($product['sizes'] ?? '');
    return $list === [] || in_array($size, $list, true);
}

function productImageUrl(string $url): string {
    $url = trim($url);
    if ($url === '') return 'assets/img/category-boys.webp';
    return $url;
}

/* ── <head> meta: title/description/OG/favicon ── */
function renderMeta(array $overrides = []): void
{
    $defaults = [
        'title' => STORE_NAME . ' • Kids Fashion',
        'description' => 'SYRIA STORE — comfortable, stylish kids clothing for boys, girls and newborns. Cash on delivery and a 14-day exchange.',
        'image' => 'assets/img/og-cover.jpg',
        'type' => 'website',
        'robots' => 'index,follow',
    ];
    $meta = array_merge($defaults, array_filter($overrides, fn($v) => $v !== null && $v !== ''));

    $scheme = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $abs = fn(string $p): string => $host === '' ? $p : $scheme . '://' . $host . '/' . ltrim($p, '/');

    echo '<meta name="description" content="' . e($meta['description']) . '">' . "\n";
    echo '    <meta name="robots" content="' . e($meta['robots']) . '">' . "\n";
    echo '    <meta property="og:site_name" content="' . e(STORE_NAME) . '">' . "\n";
    echo '    <meta property="og:type" content="' . e($meta['type']) . '">' . "\n";
    echo '    <meta property="og:title" content="' . e($meta['title']) . '">' . "\n";
    echo '    <meta property="og:description" content="' . e($meta['description']) . '">' . "\n";
    echo '    <meta property="og:image" content="' . e($abs($meta['image'])) . '">' . "\n";
    echo '    <meta property="og:url" content="' . e($abs(currentRequestPath())) . '">' . "\n";
    echo '    <meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '    <meta name="theme-color" content="#F4A261">' . "\n";
    echo '    <link rel="icon" type="image/png" sizes="32x32" href="' . e('assets/img/favicon-32.png') . '">' . "\n";
    echo '    <link rel="apple-touch-icon" href="' . e('assets/img/favicon-180.png') . '">' . "\n";
}
