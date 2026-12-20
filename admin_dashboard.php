<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';
requireAdmin();

$productStmt = $pdo->query('SELECT id, name, price, category, stock_quantity, created_at FROM products ORDER BY id DESC');
$products = $productStmt->fetchAll();
$userStmt = $pdo->query('SELECT id, full_name, email, phone, role, created_at FROM users ORDER BY id DESC');
$users = $userStmt->fetchAll();
$orderStmt = $pdo->query('SELECT o.id, o.customer_name, o.customer_phone, o.total_price, o.status, o.created_at FROM orders o ORDER BY o.id DESC LIMIT 10');
$orders = $orderStmt->fetchAll();
$orderCount = (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$productCount = count($products);
$userCount = count($users);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SYRIA STORE</title>
    <?php renderMeta(['title' => "Admin Dashboard - SYRIA STORE", 'robots' => 'noindex,nofollow']); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="bg-[#F8FAFC] text-slate-900"><?php include __DIR__ . '/configs/header.php'; ?>
    <main class="max-w-screen-2xl mx-auto px-6 py-10">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
            <div><span class="text-xs font-black tracking-widest text-[#E76F51]">ADMIN PANEL</span>
                <h1 class="text-4xl font-black mt-2">Dashboard</h1>
                <p class="text-slate-500 mt-2">Manage products, users, and role-based access.</p>
            </div><a href="add_product.php" class="rounded-full bg-[#F4A261] px-6 py-3 text-white font-black hover:bg-[#E76F51] transition">Add Product</a>
        </div>
        <section class="grid md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500 font-bold">Products</p>
                <h2 class="text-4xl font-black mt-2"><?= $productCount ?></h2>
            </div>
            <div class="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500 font-bold">Users</p>
                <h2 class="text-4xl font-black mt-2"><?= $userCount ?></h2>
            </div>
            <div class="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500 font-bold">Orders</p>
                <h2 class="text-4xl font-black mt-2"><?= $orderCount ?></h2>
            </div>
        </section>
        <section class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 mb-8">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-2xl font-black">Product Management</h2><a href="add_product.php" class="text-sm font-black text-[#E76F51]">New Product</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs uppercase text-slate-400 border-b">
                            <th class="py-3 pr-4">ID</th>
                            <th class="py-3 pr-4">Name</th>
                            <th class="py-3 pr-4">Category</th>
                            <th class="py-3 pr-4">Price</th>
                            <th class="py-3 pr-4">Stock</th>
                            <th class="py-3 pr-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($products as $p): ?><tr class="border-b border-slate-50">
                                <td class="py-4 pr-4 font-bold">#<?= (int)$p['id'] ?></td>
                                <td class="py-4 pr-4 font-bold"><?= e($p['name']) ?></td>
                                <td class="py-4 pr-4"><span class="rounded-full bg-orange-50 text-[#E76F51] px-3 py-1 text-xs font-black"><?= e($p['category']) ?></span></td>
                                <td class="py-4 pr-4"><?= money($p['price']) ?></td>
                                <td class="py-4 pr-4"><?= (int)$p['stock_quantity'] ?></td>
                                <td class="py-4 pr-4">
                                    <div class="flex gap-2"><a href="edit_product.php?id=<?= (int)$p['id'] ?>" class="rounded-full bg-slate-100 px-4 py-2 text-xs font-black hover:bg-[#F4A261] hover:text-white">Edit</a>
                                        <form method="POST" action="delete_product.php" onsubmit="return confirm('Delete this product?');"><?= csrfField() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="rounded-full bg-red-50 text-red-600 px-4 py-2 text-xs font-black hover:bg-red-600 hover:text-white">Delete</button></form>
                                    </div>
                                </td>
                            </tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </section>
        <section class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6">
            <h2 class="text-2xl font-black mb-5">User Management</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs uppercase text-slate-400 border-b">
                            <th class="py-3 pr-4">ID</th>
                            <th class="py-3 pr-4">Name</th>
                            <th class="py-3 pr-4">Email</th>
                            <th class="py-3 pr-4">Role</th>
                            <th class="py-3 pr-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($users as $u): ?><tr class="border-b border-slate-50">
                                <td class="py-4 pr-4 font-bold">#<?= (int)$u['id'] ?></td>
                                <td class="py-4 pr-4 font-bold"><?= e($u['full_name']) ?></td>
                                <td class="py-4 pr-4 text-slate-500"><?= e($u['email']) ?></td>
                                <td class="py-4 pr-4"><span class="rounded-full <?= $u['role'] === 'admin' ? 'bg-[#F4A261]/20 text-[#E76F51]' : 'bg-slate-100 text-slate-600' ?> px-3 py-1 text-xs font-black"><?= e($u['role']) ?></span></td>
                                <td class="py-4 pr-4">
                                    <div class="flex gap-2"><a href="edit_user.php?id=<?= (int)$u['id'] ?>" class="rounded-full bg-slate-100 px-4 py-2 text-xs font-black hover:bg-[#F4A261] hover:text-white">Edit</a><?php if ((int)$u['id'] !== currentUserId()): ?><form method="POST" action="delete_user.php" onsubmit="return confirm('Delete this user?');"><?= csrfField() ?><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="rounded-full bg-red-50 text-red-600 px-4 py-2 text-xs font-black hover:bg-red-600 hover:text-white">Delete</button></form><?php endif; ?></div>
                                </td>
                            </tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </section>
                <section class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 mt-8">
            <div class="flex justify-between items-center mb-5">
                <h2 class="text-2xl font-black">Order Management</h2><a href="admin_orders.php" class="text-sm font-black text-[#E76F51]">View All Orders</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs uppercase text-slate-400 border-b">
                            <th class="py-3 pr-4">ID</th>
                            <th class="py-3 pr-4">Customer</th>
                            <th class="py-3 pr-4">Phone</th>
                            <th class="py-3 pr-4">Total</th>
                            <th class="py-3 pr-4">Status</th>
                            <th class="py-3 pr-4">Date</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($orders as $o): ?><tr class="border-b border-slate-50">
                                <td class="py-4 pr-4 font-bold text-[#E76F51]">#<?= (int)$o['id'] ?></td>
                                <td class="py-4 pr-4 font-bold"><?= e($o['customer_name']) ?></td>
                                <td class="py-4 pr-4 text-slate-500"><?= e($o['customer_phone']) ?></td>
                                <td class="py-4 pr-4 font-black text-[#E76F51]"><?= money($o['total_price']) ?></td>
                                <td class="py-4 pr-4"><span class="rounded-full <?php 
                                    $statusColors = [
                                        'Processing' => 'bg-yellow-100 text-yellow-800',
                                        'Shipped' => 'bg-blue-100 text-blue-800',
                                        'Delivered' => 'bg-green-100 text-green-800',
                                        'Cancelled' => 'bg-red-100 text-red-800'
                                    ];
                                    echo $statusColors[$o['status']] ?? 'bg-slate-100 text-slate-600';
                                ?> px-3 py-1 text-xs font-black"><?= e($o['status']) ?></span></td>
                                <td class="py-4 pr-4 text-sm"><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                            </tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </section>
    </main>
    <script src="js/main.js" defer></script>
</body>

</html>