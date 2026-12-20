<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) redirect('admin_dashboard.php');

$errors = [];
$success = false;
$categories = validProductCategories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfRequire();
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    $sizes = trim($_POST['sizes'] ?? '');
    $category = trim($_POST['category'] ?? 'Boys');
    $stock = trim($_POST['stock_quantity'] ?? '0');
    if (strlen($name) < 3) $errors[] = 'Product name is required.';
    if (strlen($description) < 10) $errors[] = 'Description must be at least 10 characters.';
    if (!is_numeric($price) || (float)$price <= 0) $errors[] = 'Price must be a positive number.';
    if (!filter_var($imageUrl, FILTER_VALIDATE_URL) && !preg_match('~^[A-Za-z0-9_./-]+\.(webp|jpe?g|png|gif|avif)$~i', $imageUrl)) $errors[] = 'Image must be a full URL or a local path such as assets/img/products/name.webp.';
    $sizes = implode(', ', splitSizes($sizes));
    if (strlen($sizes) > 160) $errors[] = 'Size list is too long.';
    if (!in_array($category, $categories, true)) $errors[] = 'Invalid category.';
    if (!ctype_digit((string)$stock)) $errors[] = 'Stock quantity must be a whole number.';
    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE products SET name=?, description=?, price=?, image_url=?, category=?, stock_quantity=?, sizes=? WHERE id=?');
        $stmt->execute([$name, $description, (float)$price, $imageUrl, $category, (int)$stock, $sizes !== '' ? $sizes : 'One Size', $id]);
        $success = true;
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $product = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - SYRIA STORE</title>
    <?php renderMeta(['title' => "Edit Product - SYRIA STORE", 'robots' => 'noindex,nofollow']); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="bg-[#F8FAFC] text-slate-900"><?php include __DIR__ . '/configs/header.php'; ?><main class="max-w-3xl mx-auto px-6 py-10">
        <section class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 md:p-8"><span class="text-xs font-black tracking-widest text-[#E76F51]">ADMIN</span>
            <h1 class="text-3xl font-black mt-2">Edit Product</h1>
            <p class="text-slate-500 mt-2 mb-6">Update product details securely with prepared statements.</p><?php if ($success): ?><div class="mb-5 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-100 px-4 py-3 font-bold">Product updated successfully.</div><?php endif; ?><?php if ($errors): ?><div class="mb-5 rounded-2xl bg-red-50 text-red-600 border border-red-100 px-4 py-3"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?><form method="POST" class="grid gap-4"><?= csrfField() ?>
                <div><label class="font-bold text-sm">Product Name</label><input name="name" value="<?= e($product['name']) ?>" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                <div><label class="font-bold text-sm">Description</label><textarea name="description" rows="4" class="mt-2 w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"><?= e($product['description']) ?></textarea></div>
                <div class="grid md:grid-cols-3 gap-4">
                    <div><label class="font-bold text-sm">Price</label><input name="price" value="<?= e($product['price']) ?>" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                    <div><label class="font-bold text-sm">Category</label><select name="category" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"><?php foreach ($categories as $cat): ?><option value="<?= e($cat) ?>" <?= $product['category'] === $cat ? 'selected' : '' ?>><?= e($cat) ?></option><?php endforeach; ?></select></div>
                    <div><label class="font-bold text-sm">Stock</label><input name="stock_quantity" value="<?= e((string)$product['stock_quantity']) ?>" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                </div>
                <div><label class="font-bold text-sm">Sizes <span class="text-slate-400">(comma separated)</span></label><input name="sizes" value="<?= e($product['sizes'] ?? '') ?>" placeholder="2Y, 4Y, 6Y, 8Y" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                <div><label class="font-bold text-sm">Image URL or path</label><input name="image_url" value="<?= e($product['image_url']) ?>" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                <div class="flex gap-3"><button class="rounded-full bg-[#F4A261] px-6 py-3.5 text-white font-black hover:bg-[#E76F51] transition">Save Changes</button><a href="admin_dashboard.php" class="rounded-full bg-slate-100 px-6 py-3.5 font-black hover:bg-slate-200 transition">Back</a></div>
            </form>
        </section>
    </main>
</body>

</html>