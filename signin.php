<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';

$errors = [];
$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfRequire();
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($fullName) < 3) $errors[] = 'Full name must be at least 3 characters.';
    if (strlen($fullName) > 120) $errors[] = 'Full name is too long.';
    if (strlen($phone) > 30) $errors[] = 'Phone number is too long.';
    if (strlen($address) > 255) $errors[] = 'Address is too long.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirmPassword) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, 'user')");
            $stmt->execute([$fullName, $email, $hash, $phone ?: null, $address ?: null]);
            $userId = (int)$pdo->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $fullName;
            $_SESSION['user_email'] = $email;
            $_SESSION['role'] = 'user';
            redirect('index.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SYRIA STORE</title>
    <?php renderMeta(['title' => "Register - SYRIA STORE"]); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="font-['Poppins'] bg-[#F8FAFC] text-slate-800">
    <?php include __DIR__ . '/configs/header.php'; ?>
    <main class="auth-page min-h-[calc(100vh-80px)] flex items-center justify-center px-4 py-12">
        <section class="auth-card w-full max-w-[520px] rounded-[2rem] p-6 sm:p-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 mx-auto bg-gradient-to-br from-[#F4A261] to-[#E76F51] flex items-center justify-center rounded-3xl shadow-lg shadow-orange-200/60"><span class="text-white text-3xl font-extrabold">S</span></div>
                <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">Create your account</h1>
                <p class="mt-2 text-sm text-slate-500">Save favorites and track orders easily.</p>
            </div>
            <?php if ($errors): ?><div class="mb-5 rounded-2xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-600"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
            <form id="signup-form" method="POST" action="signin.php" novalidate class="space-y-5">
                <?= csrfField() ?>
                <div><label class="form-label" for="full-name">Full name</label>
                    <div class="input-wrap"><i class="fa-regular fa-user"></i><input id="full-name" name="full_name" type="text" value="<?= e($fullName) ?>" placeholder="Your full name" data-validate="name"></div>
                    <p class="field-error" data-error-for="full-name"></p>
                </div>
                <div><label class="form-label" for="email">Email address</label>
                    <div class="input-wrap"><i class="fa-regular fa-envelope"></i><input id="email" name="email" type="email" value="<?= e($email) ?>" placeholder="you@example.com" data-validate="email"></div>
                    <p class="field-error" data-error-for="email"></p>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="form-label" for="phone">Phone</label>
                        <div class="input-wrap"><i class="fa-solid fa-phone"></i><input id="phone" name="phone" type="text" value="<?= e($phone) ?>" placeholder="Optional"></div>
                    </div>
                    <div><label class="form-label" for="address">Address</label>
                        <div class="input-wrap"><i class="fa-solid fa-location-dot"></i><input id="address" name="address" type="text" value="<?= e($address) ?>" placeholder="Optional"></div>
                    </div>
                </div>
                <div><label class="form-label" for="password">Password</label>
                    <div class="input-wrap"><i class="fa-solid fa-lock"></i><input id="password" name="password" type="password" placeholder="At least 8 characters" data-validate="new-password"><button type="button" class="password-toggle" data-toggle-password="password"><i class="fa-regular fa-eye"></i></button></div>
                    <p class="field-error" data-error-for="password"></p>
                </div>
                <div><label class="form-label" for="confirm-password">Confirm password</label>
                    <div class="input-wrap"><i class="fa-solid fa-shield-halved"></i><input id="confirm-password" name="confirm_password" type="password" placeholder="Repeat password" data-validate="confirm-password"><button type="button" class="password-toggle" data-toggle-password="confirm-password"><i class="fa-regular fa-eye"></i></button></div>
                    <p class="field-error" data-error-for="confirm-password"></p>
                </div>
                <button type="submit" class="auth-submit"><span>Create account</span><i class="fa-solid fa-arrow-right"></i></button>
                <p class="text-center text-sm text-slate-500">Already have an account? <a href="login.php" class="font-bold text-[#E76F51] hover:text-[#F4A261]">Sign in</a></p>
            </form>
        </section>
    </main>
    <script src="assets/js/auth-validation.js" defer></script>
    <script src="js/main.js" defer></script>
</body>

</html>