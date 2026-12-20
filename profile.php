<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';
requireLogin();

$stmt = $pdo->prepare('SELECT id, full_name, email, phone, address, profile_pic, created_at FROM users WHERE id = ?');
$stmt->execute([currentUserId()]);
$user = $stmt->fetch();
if (!$user) redirect('logout.php');

$stmt = $pdo->prepare('SELECT id, total_price, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([currentUserId()]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - SYRIA STORE</title>
    <?php renderMeta(['title' => "My Profile - SYRIA STORE"]); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="bg-[#F8FAFC] text-slate-900 font-['Nunito']">
    <?php include __DIR__ . '/configs/header.php'; ?>
    <main class="max-w-7xl mx-auto px-6 py-10">
        <section class="mb-8 rounded-[2.5rem] bg-white border border-slate-100 shadow-sm p-7 md:p-9 relative overflow-hidden">
            <div class="absolute -right-20 -top-20 w-56 h-56 rounded-full bg-[#F4A261]/20"></div>
            <div class="relative"><span class="text-xs font-extrabold tracking-widest text-[#E76F51]">MY ACCOUNT</span>
                <h1 class="mt-2 text-4xl md:text-5xl font-black tracking-tight">Welcome back, <?= e($user['full_name']) ?> 👋</h1>
                <p class="mt-3 text-slate-500 max-w-2xl">Manage your profile, wishlist, and orders from one clean dashboard.</p>
            </div>
        </section>
        <section class="grid lg:grid-cols-3 gap-6">
            <aside>
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 sticky top-24">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#F4A261] to-[#E76F51] flex items-center justify-center text-white text-4xl font-black shadow-lg shadow-orange-200"><?= e(strtoupper(substr($user['full_name'], 0, 1))) ?></div>
                    <h2 class="mt-5 text-2xl font-extrabold"><?= e($user['full_name']) ?></h2>
                    <p class="text-sm text-slate-500"><?= e($user['email']) ?></p><span class="inline-flex mt-4 px-4 py-1.5 rounded-full bg-[#F4A261]/10 text-[#E76F51] text-xs font-extrabold">Customer since <?= date('M Y', strtotime($user['created_at'])) ?></span>
                    <div class="mt-6 grid gap-3"><a href="edit_profile.php" class="w-full text-center rounded-full bg-[#F4A261] text-white py-3 text-sm font-bold hover:bg-[#E76F51] transition">Edit Profile</a><a href="wishlist.php" class="w-full text-center rounded-full border border-slate-200 py-3 text-sm font-bold hover:border-[#F4A261] hover:text-[#E76F51] transition">My Wishlist</a><a href="logout.php" class="w-full text-center rounded-full bg-slate-900 text-white py-3 text-sm font-bold hover:bg-[#E76F51] transition">Logout</a></div>
                </div>
            </aside>
            <section class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6">
                    <h2 class="text-2xl font-extrabold">Account Details</h2>
                    <p class="text-sm text-slate-500 mb-5">Keep your contact details up to date so deliveries reach you.</p>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="rounded-3xl bg-slate-50 p-4">
                            <p class="text-xs font-bold text-slate-400 uppercase">Full Name</p>
                            <p class="mt-1 font-bold"><?= e($user['full_name']) ?></p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-4">
                            <p class="text-xs font-bold text-slate-400 uppercase">Email</p>
                            <p class="mt-1 font-bold"><?= e($user['email']) ?></p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-4">
                            <p class="text-xs font-bold text-slate-400 uppercase">Phone</p>
                            <p class="mt-1 font-bold"><?= e($user['phone'] ?: 'Not added') ?></p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-4">
                            <p class="text-xs font-bold text-slate-400 uppercase">Address</p>
                            <p class="mt-1 font-bold"><?= e($user['address'] ?: 'Not added') ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6">
                    <h2 class="text-2xl font-extrabold">My Orders</h2>
                    <p class="text-sm text-slate-500 mb-5">Track the status of every order you placed.</p>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b border-slate-100 text-xs uppercase text-slate-400">
                                    <th class="py-3 pr-4">Order</th>
                                    <th class="py-3 pr-4">Date</th>
                                    <th class="py-3 pr-4">Total</th>
                                    <th class="py-3 pr-4">Status</th>
                                </tr>
                            </thead>
                            <tbody><?php if (!$orders): ?><tr>
                                        <td colspan="4" class="py-8 text-center text-slate-500">No orders yet.</td>
                                    </tr><?php endif; ?><?php foreach ($orders as $order): ?><tr class="border-b border-slate-50 hover:bg-slate-50/70">
                                        <td class="py-4 pr-4 font-extrabold">#SS-<?= (int)$order['id'] ?></td>
                                        <td class="py-4 pr-4 text-slate-500"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                        <td class="py-4 pr-4 font-bold"><?= money($order['total_price']) ?></td>
                                        <td class="py-4 pr-4"><span class="inline-flex px-3 py-1 rounded-full text-xs font-extrabold <?= statusBadgeClass($order['status']) ?>"><?= e($order['status']) ?></span></td>
                                    </tr><?php endforeach; ?></tbody>
                        </table>
                    </div>
                </div>
            </section>
        </section>
    </main>
    <script src="js/main.js" defer></script>
    <script src="assets/js/store-interactions.js" defer></script>
</body>

</html>