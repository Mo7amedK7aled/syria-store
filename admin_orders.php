<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';
requireAdmin();

/* ── Update order status ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    csrfRequire();
    $allowed = ['Processing', 'Shipped', 'Delivered', 'Cancelled'];
    $newStatus = (string)$_POST['status'];
    if (in_array($newStatus, $allowed, true)) {
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$newStatus, (int)$_POST['order_id']]);
    }
    header('Location: admin_orders.php' . (isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
    exit;
}

/* ── Filters ── */
$filterStatus = (string)($_GET['status'] ?? '');
if (!in_array($filterStatus, ['Processing', 'Shipped', 'Delivered', 'Cancelled'], true)) $filterStatus = '';
$filterSearch = trim($_GET['q'] ?? '');
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 15;
$offset       = ($page - 1) * $perPage;

$where  = [];
$params = [];

if ($filterStatus !== '' && $filterStatus !== 'all') {
    $where[]  = 'o.status = ?';
    $params[] = $filterStatus;
}
if ($filterSearch !== '') {
    $where[]  = '(o.customer_name LIKE ? OR o.customer_phone LIKE ? OR CAST(o.id AS CHAR) LIKE ?)';
    $like     = '%' . $filterSearch . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

/* ── Count for pagination ── */
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o $whereSQL");
$countStmt->execute($params);
$totalOrders = (int)$countStmt->fetchColumn();
$totalPages  = max(1, (int)ceil($totalOrders / $perPage));

/* ── Fetch orders ── */
$orderStmt = $pdo->prepare(
    "SELECT o.id, o.customer_name, o.customer_phone, o.customer_address,
            o.total_price, o.status, o.payment_method, o.created_at,
            u.email AS user_email
     FROM orders o
     LEFT JOIN users u ON u.id = o.user_id
     $whereSQL
     ORDER BY o.id DESC
     LIMIT $perPage OFFSET $offset"
);
$orderStmt->execute($params);
$orders = $orderStmt->fetchAll();

/* ── Fetch all order-item counts in one query ── */
$orderIds = array_column($orders, 'id');
$itemCounts = [];
if ($orderIds) {
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $icStmt = $pdo->prepare(
        "SELECT order_id, SUM(quantity) AS total_qty, COUNT(*) AS line_count
         FROM order_items WHERE order_id IN ($placeholders) GROUP BY order_id"
    );
    $icStmt->execute($orderIds);
    foreach ($icStmt->fetchAll() as $row) {
        $itemCounts[$row['order_id']] = $row;
    }
}

/* ── Summary stats ── */
$stats = $pdo->query(
    "SELECT
        COUNT(*)                                               AS total,
        SUM(total_price)                                       AS revenue,
        SUM(status='Processing')                               AS processing,
        SUM(status='Shipped')                                  AS shipped,
        SUM(status='Delivered')                                AS delivered,
        SUM(status='Cancelled')                                AS cancelled
     FROM orders"
)->fetch();

/* ── Fetch items for expanded row (AJAX-style inline detail) ── */
$detailOrderId = isset($_GET['detail']) ? (int)$_GET['detail'] : 0;
$detailItems   = [];
if ($detailOrderId) {
    $diStmt = $pdo->prepare(
        'SELECT oi.product_name, oi.price, oi.quantity, oi.size,
                p.image_url
         FROM order_items oi
         LEFT JOIN products p ON p.id = oi.product_id
         WHERE oi.order_id = ?'
    );
    $diStmt->execute([$detailOrderId]);
    $detailItems = $diStmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders – Admin · SYRIA STORE</title>
    <?php renderMeta(['title' => "Orders – Admin · SYRIA STORE", 'robots' => 'noindex,nofollow']); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .stat-card {
            background: var(--card-bg, #fff);
            border: 1px solid var(--card-border, #e2e8f0);
            border-radius: 1.5rem;
            padding: 1.5rem;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--main-shadow);
        }

        .orders-table th {
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted-text, #64748b);
            padding: .75rem 1rem;
            white-space: nowrap;
        }

        .orders-table td {
            padding: .9rem 1rem;
            font-size: .875rem;
            border-bottom: 1px solid var(--card-border, #f1f5f9);
            color: var(--main-text, #0f172a);
        }

        .orders-table tr:last-child td {
            border-bottom: 0;
        }

        .orders-table tr:hover td {
            background: rgba(244, 162, 97, .04);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .25rem .8rem;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 800;
        }

        .badge-Processing {
            background: #fef3c7;
            color: #b45309;
        }

        .badge-Shipped {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-Delivered {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-Cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        html.dark .badge-Processing {
            background: rgba(245, 158, 11, .18);
            color: #fcd34d;
        }

        html.dark .badge-Shipped {
            background: rgba(59, 130, 246, .18);
            color: #93c5fd;
        }

        html.dark .badge-Delivered {
            background: rgba(16, 185, 129, .18);
            color: #6ee7b7;
        }

        html.dark .badge-Cancelled {
            background: rgba(239, 68, 68, .18);
            color: #fca5a5;
        }

        .filter-tab {
            padding: .45rem 1.1rem;
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s, color .15s;
            text-decoration: none;
            color: var(--muted-text, #64748b);
        }

        .filter-tab:hover,
        .filter-tab.active {
            background: #F4A261;
            color: #fff;
        }

        .detail-panel {
            background: var(--card-soft-bg, #f8fafc);
            border-top: 2px dashed var(--card-border, #e2e8f0);
        }

        html.dark .detail-panel {
            background: var(--card-soft-bg, #1e293b);
        }

        select.status-select {
            appearance: none;
            -webkit-appearance: none;
            background: var(--card-bg, #fff);
            border: 1px solid var(--card-border, #e2e8f0);
            border-radius: .75rem;
            padding: .35rem 2rem .35rem .7rem;
            font-size: .78rem;
            font-weight: 700;
            color: var(--main-text, #0f172a);
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%2364748b'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right .5rem center;
            background-size: 1.1rem;
        }

        select.status-select:focus {
            outline: 2px solid #F4A261;
            outline-offset: 2px;
        }

        .search-wrap {
            display: flex;
            align-items: center;
            gap: .6rem;
            background: var(--card-bg, #fff);
            border: 1px solid var(--card-border, #e2e8f0);
            border-radius: 999px;
            padding: .5rem 1.1rem;
        }

        .search-wrap input {
            border: 0;
            outline: 0;
            background: transparent;
            font-size: .875rem;
            color: var(--main-text, #0f172a);
            width: 200px;
        }

        .search-wrap input::placeholder {
            color: var(--muted-text, #94a3b8);
        }

        .pg-btn {
            width: 2.1rem;
            height: 2.1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: .6rem;
            font-size: .8rem;
            font-weight: 700;
            text-decoration: none;
            color: var(--main-text, #0f172a);
            border: 1px solid var(--card-border, #e2e8f0);
            transition: background .15s;
        }

        .pg-btn:hover {
            background: #F4A261;
            color: #fff;
            border-color: #F4A261;
        }

        .pg-btn.current {
            background: #E76F51;
            color: #fff;
            border-color: #E76F51;
        }

        .pg-btn.disabled {
            opacity: .4;
            pointer-events: none;
        }

        .table-wrap {
            background: var(--card-bg, #fff);
            border: 1px solid var(--card-border, #e2e8f0);
            border-radius: 1.75rem;
            overflow: hidden;
        }
    </style>
</head>

<body class="bg-[#F8FAFC]">
    <?php include __DIR__ . '/configs/header.php'; ?>

    <main class="max-w-screen-2xl mx-auto px-4 sm:px-6 py-10">

        <!-- ── Page Header ── -->
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-8">
            <div>
                <span class="text-xs font-black tracking-widest text-[#E76F51] uppercase">Admin Panel</span>
                <h1 class="text-4xl font-black mt-1" style="color:var(--main-text)">Orders</h1>
                <p class="text-sm mt-1" style="color:var(--muted-text)">All customer orders · <?= number_format($stats['total']) ?> total</p>
            </div>
            <a href="admin_dashboard.php" class="inline-flex items-center gap-2 rounded-full border px-5 py-2.5 text-sm font-bold transition hover:bg-[#F4A261] hover:text-white hover:border-[#F4A261]"
                style="border-color:var(--card-border);color:var(--main-text)">
                <i class="fa-solid fa-gauge-high text-xs"></i> Dashboard
            </a>
        </div>

        <!-- ── Stats ── -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
            <?php
            $statItems = [
                ['label' => 'Total Orders',  'value' => number_format($stats['total']),        'icon' => 'fa-box',            'color' => 'text-slate-500'],
                ['label' => 'Revenue',       'value' => money($stats['revenue'] ?? 0),          'icon' => 'fa-dollar-sign',   'color' => 'text-emerald-500'],
                ['label' => 'Processing',    'value' => number_format($stats['processing']),    'icon' => 'fa-clock',         'color' => 'text-amber-500'],
                ['label' => 'Shipped',       'value' => number_format($stats['shipped']),       'icon' => 'fa-truck',         'color' => 'text-blue-500'],
                ['label' => 'Delivered',     'value' => number_format($stats['delivered']),     'icon' => 'fa-circle-check',  'color' => 'text-emerald-500'],
            ];
            foreach ($statItems as $s): ?>
                <div class="stat-card">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid <?= $s['icon'] ?> text-sm <?= $s['color'] ?>"></i>
                        <span class="text-xs font-bold" style="color:var(--muted-text)"><?= $s['label'] ?></span>
                    </div>
                    <p class="text-2xl font-black" style="color:var(--main-text)"><?= $s['value'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- ── Filters Bar ── -->
        <?php
        $buildUrl = function (array $extra) use ($filterStatus, $filterSearch): string {
            $params = array_filter([
                'status' => $filterStatus ?: null,
                'q'      => $filterSearch ?: null,
            ]);
            return 'admin_orders.php?' . http_build_query(array_merge($params, $extra));
        };
        ?>
        <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-5">
            <!-- Status tabs -->
            <div class="flex items-center gap-1 flex-wrap">
                <?php
                $tabs = [
                    ''            => 'All',
                    'Processing'  => 'Processing',
                    'Shipped'     => 'Shipped',
                    'Delivered'   => 'Delivered',
                    'Cancelled'   => 'Cancelled',
                ];
                foreach ($tabs as $val => $label):
                    $isActive = ($filterStatus === $val) || ($filterStatus === '' && $val === '');
                ?>
                    <a href="<?= e($buildUrl(['status' => $val, 'page' => 1])) ?>"
                        class="filter-tab <?= $isActive ? 'active' : '' ?>"><?= $label ?></a>
                <?php endforeach; ?>
            </div>

            <!-- Search -->
            <form method="GET" class="sm:ml-auto">
                <?php if ($filterStatus): ?>
                    <input type="hidden" name="status" value="<?= e($filterStatus) ?>">
                <?php endif; ?>
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass text-xs" style="color:var(--muted-text)"></i>
                    <input type="text" name="q" placeholder="Search name, phone, #ID…" value="<?= e($filterSearch) ?>">
                    <?php if ($filterSearch): ?>
                        <a href="<?= e($buildUrl(['q' => '', 'page' => 1])) ?>" class="text-xs font-bold text-[#E76F51]">✕</a>
                    <?php else: ?>
                        <button type="submit" class="text-xs font-bold text-[#E76F51]">Go</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- ── Orders Table ── -->
        <?php if (empty($orders)): ?>
            <div class="table-wrap p-14 text-center">
                <i class="fa-solid fa-box-open text-4xl" style="color:var(--muted-text)"></i>
                <p class="mt-4 text-lg font-bold" style="color:var(--main-text)">No orders found</p>
                <p class="text-sm mt-1" style="color:var(--muted-text)">Try adjusting your filters or search term.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap mb-6">
                <div class="overflow-x-auto">
                    <table class="orders-table w-full">
                        <thead style="background:var(--card-soft-bg,#f8fafc); border-bottom:1px solid var(--card-border,#e2e8f0)">
                            <tr>
                                <th>#Order</th>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o):
                                $ic      = $itemCounts[$o['id']] ?? ['total_qty' => 0, 'line_count' => 0];
                                $isOpen  = ($detailOrderId === (int)$o['id']);
                                $toggleUrl = $isOpen
                                    ? e($buildUrl(['page' => $page]))
                                    : e($buildUrl(['detail' => $o['id'], 'page' => $page]));
                            ?>
                                <tr>
                                    <td>
                                        <span class="font-black text-[#E76F51]">#<?= (int)$o['id'] ?></span>
                                    </td>
                                    <td>
                                        <p class="font-bold"><?= e($o['customer_name']) ?></p>
                                        <?php if ($o['user_email']): ?>
                                            <p class="text-xs mt-0.5" style="color:var(--muted-text)"><?= e($o['user_email']) ?></p>
                                        <?php else: ?>
                                            <p class="text-xs mt-0.5" style="color:var(--muted-text)">Guest</p>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <p class="text-xs font-mono"><?= e($o['customer_phone']) ?></p>
                                        <p class="text-xs mt-0.5 truncate max-w-[160px]" style="color:var(--muted-text)" title="<?= e($o['customer_address']) ?>"><?= e($o['customer_address']) ?></p>
                                    </td>
                                    <td class="text-center">
                                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold"
                                            style="background:var(--card-soft-bg);color:var(--main-text)">
                                            <i class="fa-solid fa-shirt text-[10px]" style="color:var(--muted-text)"></i>
                                            <?= (int)$ic['total_qty'] ?> item<?= $ic['total_qty'] != 1 ? 's' : '' ?>
                                        </span>
                                    </td>
                                    <td class="font-black text-[#E76F51]"><?= money($o['total_price']) ?></td>
                                    <td>
                                        <span class="text-xs font-semibold" style="color:var(--muted-text)">
                                            <?php if (str_contains(strtolower($o['payment_method']), 'card')): ?>
                                                <i class="fa-solid fa-credit-card mr-1"></i>
                                            <?php else: ?>
                                                <i class="fa-solid fa-money-bill-wave mr-1"></i>
                                            <?php endif; ?>
                                            <?= e($o['payment_method']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" class="flex items-center gap-2">
                                            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                                            <?php if ($filterStatus): ?>
                                                <input type="hidden" name="status_filter" value="<?= e($filterStatus) ?>">
                                            <?php endif; ?>
                                            <span class="status-badge badge-<?= $o['status'] ?>">
                                                <?php
                                                $icons = ['Processing' => 'fa-clock', 'Shipped' => 'fa-truck', 'Delivered' => 'fa-circle-check', 'Cancelled' => 'fa-ban'];
                                                ?>
                                                <i class="fa-solid <?= $icons[$o['status']] ?? 'fa-circle' ?> text-[10px]"></i>
                                                <?= e($o['status']) ?>
                                            </span>
                                        </form>
                                    </td>
                                    <td>
                                        <p class="text-xs font-semibold"><?= date('M d, Y', strtotime($o['created_at'])) ?></p>
                                        <p class="text-xs" style="color:var(--muted-text)"><?= date('h:i A', strtotime($o['created_at'])) ?></p>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <!-- View items toggle -->
                                            <a href="<?= $toggleUrl ?>#order-<?= (int)$o['id'] ?>"
                                                class="rounded-full px-3 py-1.5 text-xs font-bold transition
                                      <?= $isOpen ? 'bg-[#E76F51] text-white' : 'hover:bg-[#F4A261] hover:text-white' ?>"
                                                style="<?= $isOpen ? '' : 'background:var(--card-soft-bg);color:var(--main-text)' ?>">
                                                <i class="fa-solid <?= $isOpen ? 'fa-chevron-up' : 'fa-eye' ?> text-[10px] mr-1"></i>
                                                <?= $isOpen ? 'Hide' : 'View' ?>
                                            </a>
                                            <!-- Status update form -->
                                            <form method="POST"><?= csrfField() ?>
                                                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                                                <?php if ($filterStatus): ?>
                                                    <input type="hidden" name="redirect_status" value="<?= e($filterStatus) ?>">
                                                <?php endif; ?>
                                                <select name="status" class="status-select"
                                                    onchange="this.form.submit()" title="Change status">
                                                    <?php foreach (['Processing', 'Shipped', 'Delivered', 'Cancelled'] as $st): ?>
                                                        <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- ── Expanded order items row ── -->
                                <?php if ($isOpen && $detailItems): ?>
                                    <tr id="order-<?= (int)$o['id'] ?>">
                                        <td colspan="9" class="p-0">
                                            <div class="detail-panel px-6 py-5">
                                                <p class="text-xs font-black uppercase tracking-widest mb-4" style="color:var(--muted-text)">
                                                    Order #<?= (int)$o['id'] ?> · Items breakdown
                                                </p>
                                                <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                                                    <?php foreach ($detailItems as $item): ?>
                                                        <div class="flex items-center gap-3 rounded-xl p-3"
                                                            style="background:var(--card-bg);border:1px solid var(--card-border)">
                                                            <?php if ($item['image_url']): ?>
                                                                <img src="<?= e($item['image_url']) ?>" alt=""
                                                                    class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                                                            <?php else: ?>
                                                                <div class="w-12 h-12 rounded-lg flex-shrink-0 flex items-center justify-center"
                                                                    style="background:var(--card-soft-bg)">
                                                                    <i class="fa-solid fa-shirt" style="color:var(--muted-text)"></i>
                                                                </div>
                                                            <?php endif; ?>
                                                            <div class="min-w-0">
                                                                <p class="text-sm font-bold truncate" style="color:var(--main-text)"><?= e($item['product_name']) ?></p>
                                                                <p class="text-xs mt-0.5" style="color:var(--muted-text)">
                                                                    <?= money($item['price']) ?> × <?= (int)$item['quantity'] ?><?= ($item['size'] ?? '') !== '' ? ' · Size ' . e($item['size']) : '' ?>
                                                                    <span class="ml-1 font-bold text-[#E76F51]">= <?= money($item['price'] * $item['quantity']) ?></span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <!-- Order summary -->
                                                <div class="mt-4 flex flex-wrap gap-4 text-sm" style="color:var(--muted-text)">
                                                    <span><i class="fa-solid fa-location-dot mr-1 text-[#F4A261]"></i><?= e($o['customer_address']) ?></span>
                                                    <span><i class="fa-solid fa-phone mr-1 text-[#F4A261]"></i><?= e($o['customer_phone']) ?></span>
                                                    <span><i class="fa-solid fa-credit-card mr-1 text-[#F4A261]"></i><?= e($o['payment_method']) ?></span>
                                                    <span class="ml-auto font-black text-lg" style="color:var(--main-text)">Total: <?= money($o['total_price']) ?></span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ── Pagination ── -->
            <?php if ($totalPages > 1): ?>
                <div class="flex items-center justify-center gap-2 flex-wrap">
                    <a href="<?= e($buildUrl(['page' => $page - 1])) ?>"
                        class="pg-btn <?= $page <= 1 ? 'disabled' : '' ?>">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </a>
                    <?php for ($i = 1; $i <= $totalPages; $i++):
                        if ($totalPages > 7 && abs($i - $page) > 2 && $i !== 1 && $i !== $totalPages) {
                            if ($i === 2 || $i === $totalPages - 1) echo '<span style="color:var(--muted-text)">…</span>';
                            continue;
                        }
                    ?>
                        <a href="<?= e($buildUrl(['page' => $i])) ?>"
                            class="pg-btn <?= $i === $page ? 'current' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    <a href="<?= e($buildUrl(['page' => $page + 1])) ?>"
                        class="pg-btn <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </a>
                    <span class="text-xs ml-2" style="color:var(--muted-text)">
                        Page <?= $page ?> of <?= $totalPages ?> · <?= number_format($totalOrders) ?> orders
                    </span>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </main>

    <script src="js/main.js" defer></script>
</body>

</html>