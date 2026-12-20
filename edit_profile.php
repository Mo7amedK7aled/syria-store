<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';
requireLogin();

$stmt = $pdo->prepare('SELECT full_name, email, phone, address FROM users WHERE id = ?');
$stmt->execute([currentUserId()]);
$user = $stmt->fetch();
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfRequire();
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($fullName) < 3) $errors[] = 'Full name must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
    if ($password !== '' && strlen($password) < 8) $errors[] = 'New password must be at least 8 characters.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id <> ?');
        $stmt->execute([$email, currentUserId()]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already used by another account.';
        } else {
            if ($password !== '') {
                $stmt = $pdo->prepare('UPDATE users SET full_name=?, email=?, phone=?, address=?, password=? WHERE id=?');
                $stmt->execute([$fullName, $email, $phone ?: null, $address ?: null, password_hash($password, PASSWORD_DEFAULT), currentUserId()]);
            } else {
                $stmt = $pdo->prepare('UPDATE users SET full_name=?, email=?, phone=?, address=? WHERE id=?');
                $stmt->execute([$fullName, $email, $phone ?: null, $address ?: null, currentUserId()]);
            }
            $_SESSION['user_name'] = $fullName;
            $_SESSION['user_email'] = $email;
            $success = true;
            $user = ['full_name' => $fullName, 'email' => $email, 'phone' => $phone, 'address' => $address];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - SYRIA STORE</title>
    <?php renderMeta(['title' => "Edit Profile - SYRIA STORE"]); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="bg-[#F8FAFC] text-slate-900"><?php include __DIR__ . '/configs/header.php'; ?><main class="max-w-3xl mx-auto px-6 py-10">
        <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 md:p-8">
            <h1 class="text-3xl font-black">Edit Profile</h1>
            <p class="text-slate-500 mt-2 mb-6">Update your account data securely using prepared statements.</p><?php if ($success): ?><div class="mb-5 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-100 px-4 py-3 font-bold">Profile updated successfully.</div><?php endif; ?><?php if ($errors): ?><div class="mb-5 rounded-2xl bg-red-50 text-red-600 border border-red-100 px-4 py-3"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?><form method="POST" class="grid gap-4"><?= csrfField() ?>
                <div><label class="font-bold text-sm">Full Name</label><input name="full_name" value="<?= e($user['full_name']) ?>" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                <div><label class="font-bold text-sm">Email</label><input name="email" type="email" value="<?= e($user['email']) ?>" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div><label class="font-bold text-sm">Phone</label><input name="phone" value="<?= e($user['phone'] ?? '') ?>" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                    <div><label class="font-bold text-sm">Address</label><input name="address" value="<?= e($user['address'] ?? '') ?>" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]"></div>
                </div>
                <div><label class="font-bold text-sm">New Password <span class="text-slate-400">(optional)</span></label><input name="password" type="password" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 focus:outline-none focus:border-[#F4A261]" placeholder="Leave empty to keep current password"></div><button class="rounded-full bg-[#F4A261] px-6 py-3.5 text-white font-black hover:bg-[#E76F51] transition">Save Changes</button>
            </form>
        </div>
    </main>
    <script src="js/main.js" defer></script>
</body>

</html>