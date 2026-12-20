<?php
require_once __DIR__ . '/configs/helpers.php';
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfRequire();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $success = true;
    }
}

$faqs = [
    ['q' => 'How long does delivery take?', 'a' => 'Delivery usually takes 2 to 5 business days depending on your city. Delivery costs ' . money(STORE_SHIPPING_FEE) . ' and is added to the order total before you confirm.'],
    ['q' => 'Can I exchange the size?', 'a' => 'Yes. You can request an exchange within 14 days if the item is unused and in original condition. Contact us on WhatsApp with your order number.'],
    ['q' => 'Do you offer cash on delivery?', 'a' => 'Yes. Cash on delivery is the only payment method right now, available in the areas we deliver to.'],
    ['q' => 'How can I choose the right size?', 'a' => 'Use our Size Guide page to compare your child’s age, height, and weight before ordering.'],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Support - SYRIA STORE</title>
    <?php renderMeta(['title' => "Contact Support - SYRIA STORE"]); ?>
    <link rel="stylesheet" href="css/tailwind.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="bg-[#F8FAFC] text-slate-900 font-['Nunito']">
    <?php include __DIR__ . '/configs/header.php'; ?>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <section class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-xs font-extrabold tracking-widest text-[#E76F51]">SUPPORT CENTER</span>
            <h1 class="mt-3 text-4xl md:text-5xl font-black tracking-tight">How can we help you?</h1>
            <p class="mt-4 text-slate-500">Have a question about sizing, orders, delivery, or returns? Send us a message and our team will help you quickly.</p>
        </section>

        <section class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 md:p-8">
                <h2 class="text-2xl font-extrabold mb-1">Send a Message</h2>
                <p class="text-sm text-slate-500 mb-6">We usually reply within one business day.</p>

                <?php if ($success): ?>
                    <div class="mb-5 rounded-3xl bg-emerald-50 border border-emerald-100 px-5 py-4 text-emerald-700 font-bold">Thank you! Your message has been received.</div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="mb-5 rounded-3xl bg-red-50 border border-red-100 px-5 py-4 text-red-600 font-bold"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" class="grid gap-4" novalidate><?= csrfField() ?>
                    <div><label class="block text-sm font-bold mb-2">Full Name</label><input type="text" name="name" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 outline-none transition focus:border-[#F4A261] focus:bg-white" placeholder="Your name" required></div>
                    <div><label class="block text-sm font-bold mb-2">Email Address</label><input type="email" name="email" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 outline-none transition focus:border-[#F4A261] focus:bg-white" placeholder="you@example.com" required></div>
                    <div><label class="block text-sm font-bold mb-2">Message</label><textarea name="message" rows="5" class="w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-5 py-3 outline-none transition focus:border-[#F4A261] focus:bg-white" placeholder="Tell us how we can help..." required></textarea></div>
                    <button type="submit" class="rounded-full bg-[#F4A261] px-6 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-orange-200 transition hover:bg-[#E76F51] hover:-translate-y-0.5">Send Message</button>
                </form>
            </div>

            <aside class="space-y-5">
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6">
                    <div class="w-12 h-12 rounded-2xl bg-[#F4A261]/10 flex items-center justify-center mb-4"><i class="fa-brands fa-whatsapp text-2xl text-[#E76F51]"></i></div>
                    <h3 class="text-xl font-extrabold">WhatsApp Support</h3>
                    <p class="mt-2 text-sm text-slate-500">Need fast help? Chat with us directly on WhatsApp.</p>
                    <p class="mt-1 text-sm font-bold text-slate-700"><?= e(STORE_SUPPORT_PHONE_DISPLAY) ?></p>
                    <a href="https://wa.me/<?= e(STORE_SUPPORT_PHONE) ?>" target="_blank" rel="noopener" class="mt-5 inline-flex w-full justify-center rounded-full bg-emerald-500 px-5 py-3 text-sm font-extrabold text-white hover:bg-emerald-600 transition">Open WhatsApp</a>
                </div>
                <div class="bg-gradient-to-br from-[#F4A261] to-[#E76F51] rounded-[2rem] p-6 text-white shadow-lg shadow-orange-200">
                    <h3 class="text-xl font-extrabold">Size Questions?</h3>
                    <p class="mt-2 text-sm text-white/90">Check our size guide before ordering to pick the perfect fit.</p>
                    <a href="size-guide.php" class="mt-5 inline-flex rounded-full bg-white px-5 py-3 text-sm font-extrabold text-[#E76F51] hover:bg-orange-50 transition">View Size Guide</a>
                </div>
            </aside>
        </section>


        <section id="policies" class="mt-10 grid md:grid-cols-3 gap-5">
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6">
                <div class="w-12 h-12 rounded-2xl bg-[#F4A261]/10 flex items-center justify-center mb-4"><i class="fa-solid fa-truck text-xl text-[#E76F51]"></i></div>
                <h2 class="text-xl font-extrabold">Shipping</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-500">
                    <li>Delivery fee: <strong class="text-slate-700"><?= money(STORE_SHIPPING_FEE) ?></strong> per order, shown in the cart and at checkout.</li>
                    <li>Delivery time: 2 to 5 business days after we confirm your order by phone.</li>
                    <li>Cash on delivery is paid to the courier when the order arrives.</li>
                </ul>
            </div>
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6">
                <div class="w-12 h-12 rounded-2xl bg-[#F4A261]/10 flex items-center justify-center mb-4"><i class="fa-solid fa-rotate-left text-xl text-[#E76F51]"></i></div>
                <h2 class="text-xl font-extrabold">Exchange & Returns</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-500">
                    <li>Size exchange within <strong class="text-slate-700">14 days</strong> of delivery.</li>
                    <li>The item must be unused, unwashed and in its original condition.</li>
                    <li>Send us the order number on WhatsApp and we arrange the exchange.</li>
                </ul>
            </div>
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6">
                <div class="w-12 h-12 rounded-2xl bg-[#F4A261]/10 flex items-center justify-center mb-4"><i class="fa-solid fa-user-shield text-xl text-[#E76F51]"></i></div>
                <h2 class="text-xl font-extrabold">Privacy</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-500">
                    <li>We use your name, phone, email and address only to deliver and support your order.</li>
                    <li>We never sell or share your details with anyone else.</li>
                    <li>Ask us any time to delete your account and order history.</li>
                </ul>
            </div>
        </section>
        <section class="mt-10 bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 md:p-8">
            <div class="mb-6">
                <h2 class="text-2xl font-extrabold">Frequently Asked Questions</h2>
                <p class="text-sm text-slate-500">Quick answers for common customer questions.</p>
            </div>
            <div class="space-y-3" id="faq-list">
                <?php foreach ($faqs as $faq): ?>
                    <div class="faq-item rounded-3xl border border-slate-100 bg-slate-50 overflow-hidden">
                        <button type="button" class="faq-toggle w-full flex items-center justify-between text-left px-5 py-4 font-extrabold"><span><?php echo htmlspecialchars($faq['q']); ?></span><span class="faq-icon text-[#E76F51] text-xl">+</span></button>
                        <div class="faq-content hidden px-5 pb-5 text-sm text-slate-500"><?php echo htmlspecialchars($faq['a']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <script src="js/main.js" defer></script>
    <script src="assets/js/store-interactions.js" defer></script>
</body>

</html>