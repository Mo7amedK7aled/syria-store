<?php
require_once __DIR__ . '/configs/helpers.php';
require_once __DIR__ . '/configs/db_connect.php';

$errors = [];
$email = trim($_POST['email'] ?? '');
$redirectTo = $_GET['redirect'] ?? $_POST['redirect'] ?? 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfRequire();
    $password = (string)($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($password === '') $errors[] = 'Please enter your password.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, full_name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'] ?? 'user';
            redirect(safeRedirectPath($redirectTo));
        }
        $errors[] = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SYRIA STORE</title>
    <?php renderMeta(['title' => "Login - SYRIA STORE"]); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="font-['Poppins'] bg-[#F8FAFC] text-slate-800">
    <?php include __DIR__ . '/configs/header.php'; ?>
    <main class="auth-page min-h-[calc(100vh-80px)] flex items-center justify-center px-4 py-12">
        <section class="auth-card w-full max-w-[460px] rounded-[2rem] p-6 sm:p-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 mx-auto bg-gradient-to-br from-[#F4A261] to-[#E76F51] flex items-center justify-center rounded-3xl shadow-lg shadow-orange-200/60"><span class="text-white text-3xl font-extrabold">S</span></div>
                <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900">Welcome back</h1>
                <p class="mt-2 text-sm text-slate-500">Login to manage orders, wishlist, and checkout faster.</p>
            </div>
            <?php if ($errors): ?><div class="mb-5 rounded-2xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-600"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
            <form id="login-form" method="POST" action="login.php" novalidate class="space-y-5">
                <?= csrfField() ?>
                <input type="hidden" name="redirect" value="<?= e($redirectTo) ?>">
                <div><label for="email" class="form-label">Email address</label>
                    <div class="input-wrap"><i class="fa-regular fa-envelope"></i><input id="email" name="email" type="email" autocomplete="email" value="<?= e($email) ?>" placeholder="you@example.com" data-validate="email"></div>
                    <p class="field-error" data-error-for="email"></p>
                </div>
                <div><label for="password" class="form-label">Password</label>
                    <div class="input-wrap"><i class="fa-solid fa-lock"></i><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Your password" data-validate="password"><button type="button" class="password-toggle" aria-label="Show password" data-toggle-password="password"><i class="fa-regular fa-eye"></i></button></div>
                    <p class="field-error" data-error-for="password"></p>
                </div>
                <button type="submit" class="auth-submit"><span>Sign in</span><i class="fa-solid fa-arrow-right"></i></button>
                <p class="text-center text-sm text-slate-500">Don’t have an account? <a href="signin.php" class="font-bold text-[#E76F51] hover:text-[#F4A261]">Create one</a></p>
                
            </form>
        </section>
    </main>
    <script src="assets/js/auth-validation.js" defer></script>
    <script src="js/main.js" defer></script>
</body>

</html>