<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';

$errors = [];
$successOrderId = null;
$successTotal = 0;
$name = $_SESSION['user_name'] ?? '';
$email = $_SESSION['user_email'] ?? '';
$phone = '';
$city = '';
$address = '';
$payment = 'Cash on Delivery';
$isMemberCheckout = isLoggedIn();
$shippingFee = (float)STORE_SHIPPING_FEE;

if ($isMemberCheckout) {
    $stmt = $pdo->prepare('SELECT full_name, email, phone, address FROM users WHERE id = ?');
    $stmt->execute([currentUserId()]);
    if ($user = $stmt->fetch()) {
        $name = $user['full_name'];
        $email = $user['email'] ?? $email;
        $phone = $user['phone'] ?? '';
        $address = $user['address'] ?? '';
        $city = '';
        if (str_contains($address, ' - ')) {
            [$city, $address] = array_pad(explode(' - ', $address, 2), 2, '');
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfRequire();

    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['customer_email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment = trim($_POST['payment_method'] ?? 'Cash on Delivery');
    $cartJson = (string)($_POST['cart_json'] ?? '[]');
    $cartItems = strlen($cartJson) > 20000 ? null : json_decode($cartJson, true);

    if (strlen($name) < 3) $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (!preg_match('/^[0-9+\s()-]{6,20}$/', $phone)) $errors[] = 'Please enter a valid phone number.';
    if ($city === '') $errors[] = 'City is required.';
    if (strlen($address) < 5) $errors[] = 'Street address is required.';
    if (!in_array($payment, ['Cash on Delivery'], true)) {
        $payment = 'Cash on Delivery';
        $errors[] = 'Please choose a valid payment method.';
    }
    if (!is_array($cartItems) || count($cartItems) === 0) $errors[] = 'Your cart is empty.';

    $orderItems = [];
    $subtotal = 0;
    if (!$errors) {
        foreach ($cartItems as $item) {
            $productId = (int)($item['id'] ?? 0);
            $quantity = (int)($item['quantity'] ?? 1);
            $size = trim((string)($item['size'] ?? ''));
            if ($productId <= 0) continue;
            if ($quantity < 1 || $quantity > 99) {
                $errors[] = 'Invalid quantity in your cart.';
                break;
            }
            $stmt = $pdo->prepare('SELECT id, name, price, stock_quantity, sizes FROM products WHERE id = ?');
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
            if (!$product) continue;
            if (!productHasSize($product, $size)) {
                $errors[] = 'Please choose a valid size for ' . e($product['name']) . '.';
                break;
            }
            if ((int)$product['stock_quantity'] < $quantity) {
                $errors[] = e($product['name']) . ' does not have enough stock.';
                break;
            }
            $subtotal += (float)$product['price'] * $quantity;
            $orderItems[] = ['product' => $product, 'quantity' => $quantity, 'size' => $size];
        }
        if (!$orderItems && !$errors) $errors[] = 'No valid products found in cart.';
    }

    if (!$errors) {
        $total = round($subtotal + $shippingFee, 2);
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO orders (user_id, total_price, subtotal, shipping_fee, status, customer_name, customer_email, customer_phone, customer_address, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([currentUserId(), $total, round($subtotal, 2), $shippingFee, 'Processing', $name, $email, $phone, $city . ' - ' . $address, $payment]);
            $orderId = (int)$pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity, size) VALUES (?, ?, ?, ?, ?, ?)');
            $stockStmt = $pdo->prepare('UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?');
            foreach ($orderItems as $orderItem) {
                $p = $orderItem['product'];
                $q = $orderItem['quantity'];
                $itemStmt->execute([$orderId, $p['id'], $p['name'], $p['price'], $q, $orderItem['size']]);
                $stockStmt->execute([$q, $p['id'], $q]);
                if ($stockStmt->rowCount() === 0) {
                    throw new RuntimeException('Stock changed while placing the order.');
                }
            }

            if (isLoggedIn()) {
                $stmt = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?');
                $stmt->execute([currentUserId()]);
            }
            $pdo->commit();
            $successOrderId = $orderId;
            $successTotal = $total;
        } catch (Throwable $e) {
            $pdo->rollBack();
            $errors[] = 'Could not place order. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - SYRIA STORE</title>
    <?php renderMeta(['title' => 'Checkout - SYRIA STORE', 'description' => 'Complete your SYRIA STORE order with cash on delivery.', 'robots' => 'noindex,follow']); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="bg-[#F8FAFC] text-slate-900">
    <?php include __DIR__ . '/configs/header.php'; ?>
    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
        <?php if ($successOrderId): ?>
            <section class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-8 sm:p-10 text-center max-w-xl mx-auto">
                <div class="w-20 h-20 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-4xl"><i class="fa-solid fa-check"></i></div>
                <h1 class="text-3xl font-black mt-5">Order Placed!</h1>
                <p class="text-slate-500 mt-2">Your order <strong>#SS-<?= (int)$successOrderId ?></strong> is now Processing.</p>
                <div class="mt-6 rounded-3xl bg-slate-50 border border-slate-100 p-5 text-left text-sm space-y-2">
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Order number</span><span class="font-black">#SS-<?= (int)$successOrderId ?></span></div>
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Total (incl. delivery)</span><span class="font-black"><?= money($successTotal) ?></span></div>
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Payment</span><span class="font-bold">Cash on Delivery</span></div>
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Confirmation email</span><span class="font-bold break-all text-right"><?= e($email) ?></span></div>
                </div>
                <p class="text-sm text-slate-500 mt-4">We will call you on <strong><?= e($phone) ?></strong> to confirm delivery.</p>
                <a href="index.php#featured" onclick="localStorage.removeItem('syriaStoreCart')" class="mt-6 inline-flex rounded-full bg-[#F4A261] px-6 py-3 text-white font-black hover:bg-[#E76F51]">Continue Shopping</a>
            </section>
            <script>
                localStorage.removeItem('syriaStoreCart');
            </script>
        <?php else: ?>
            <div class="mb-8"><span class="text-xs font-black tracking-widest text-[#E76F51]">FAST CHECKOUT</span>
                <h1 class="text-3xl sm:text-4xl font-black mt-2">Checkout</h1>
                <p class="text-slate-500 mt-2"><?= $isMemberCheckout ? 'Your saved member details are loaded automatically.' : 'Guest checkout is allowed. No forced account creation.' ?></p>
            </div>
            <?php if ($errors): ?><div class="mb-5 rounded-2xl bg-red-50 text-red-600 border border-red-100 px-4 py-3"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
            <form method="POST" id="checkout-form" class="grid lg:grid-cols-3 gap-6"><?= csrfField() ?><input type="hidden" name="cart_json" id="cart-json">
                <section class="lg:col-span-2 bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 md:p-8">
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <h2 class="text-2xl font-black">Delivery Details</h2><?php if ($isMemberCheckout): ?><span class="rounded-full bg-emerald-50 text-emerald-700 px-4 py-1.5 text-xs font-black">Member Checkout</span><?php else: ?><span class="rounded-full bg-orange-50 text-[#E76F51] px-4 py-1.5 text-xs font-black">Guest Checkout</span><?php endif; ?>
                    </div>
                    <div class="grid gap-4">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div><label class="font-bold text-sm" for="customer_name">Full Name</label><input id="customer_name" name="customer_name" value="<?= e($name) ?>" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                            <div><label class="font-bold text-sm" for="customer_email">Email</label><input id="customer_email" name="customer_email" type="email" value="<?= e($email) ?>" required autocomplete="email" placeholder="you@example.com" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div><label class="font-bold text-sm" for="phone">Phone Number</label><input id="phone" name="phone" type="tel" value="<?= e($phone) ?>" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                            <div><label class="font-bold text-sm" for="city">City</label><input id="city" name="city" value="<?= e($city) ?>" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                        </div>
                        <div><label class="font-bold text-sm" for="payment_method">Payment Method</label><select id="payment_method" name="payment_method" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]">
                                <option value="Cash on Delivery" selected>Cash on Delivery</option>
                                <option value="Card" disabled>Card - coming soon</option>
                            </select>
                            <p class="text-xs text-slate-500 mt-2">Card payment is not available yet, so orders are paid in cash when they arrive.</p>
                        </div>
                        <div><label class="font-bold text-sm" for="address">Street Address</label><input id="address" name="address" value="<?= e($address) ?>" required class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div><?php if (!$isMemberCheckout): ?><div class="rounded-3xl border border-[#F4A261]/30 bg-orange-50 p-4"><label class="flex gap-3"><input type="radio" checked><span><strong>Checkout as Guest</strong><span class="block text-sm text-slate-500">Place your order quickly without creating an account.</span></span></label></div><?php else: ?><div class="rounded-3xl border border-emerald-100 bg-emerald-50 p-4 text-sm text-emerald-700 font-bold"><i class="fa-solid fa-circle-check mr-2"></i>Using saved shipping information from your profile. You can still edit it for this order.</div><?php endif; ?>
                    </div>
                </section>
                <aside class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 h-fit">
                    <h2 class="text-2xl font-black mb-5">Order Summary</h2>
                    <div id="checkout-items" class="space-y-4"></div>
                    <div class="border-t mt-5 pt-5 space-y-2">
                        <div class="flex justify-between text-sm"><span class="font-bold">Subtotal</span><span id="checkout-subtotal" class="font-bold"><?= money(0) ?></span></div>
                        <div class="flex justify-between text-sm text-slate-500"><span>Delivery</span><span id="checkout-shipping"><?= money($shippingFee) ?></span></div>
                        <div class="flex justify-between pt-2"><span class="font-black">Total</span><span id="checkout-total" class="text-2xl font-black"><?= money(0) ?></span></div>
                    </div>
                    <button type="submit" class="mt-6 w-full rounded-full bg-[#F4A261] px-6 py-4 text-white font-black hover:bg-[#E76F51] transition">Place Order</button><a href="index.php#featured" class="mt-3 block text-center text-sm font-bold text-slate-500 hover:text-[#E76F51]">Continue Shopping</a>
                </aside>
            </form>
        <?php endif; ?>
    </main>
    <script src="js/main.js" defer></script>
    <script src="assets/js/checkout.js" defer></script>
</body>

</html>
