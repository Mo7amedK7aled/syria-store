<?php require_once __DIR__ . '/configs/helpers.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SYRIA STORE</title>
    <?php renderMeta(['title' => "About Us - SYRIA STORE"]); ?>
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
            <span class="text-xs font-extrabold tracking-widest text-[#E76F51]">ABOUT SYRIA STORE</span>
            <h1 class="mt-3 text-4xl md:text-5xl font-black tracking-tight">Kids fashion that feels good</h1>
            <p class="mt-4 text-slate-500">
                We’re a modern kidswear store focused on comfort, quality, and everyday style—built to make shopping simple for families.
            </p>
        </section>

        <section class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6 md:p-8">
                <h2 class="text-2xl font-extrabold">Who we are</h2>
                <p class="mt-3 text-slate-600 leading-relaxed">
                    SYRIA STORE is a curated collection of kids clothing—Boys, Girls, and Newborn essentials—plus Accessories & Shoes.
                    We select pieces that are durable, easy to wear, and ready for play, school, and special moments.
                </p>
                <div class="mt-6 grid sm:grid-cols-3 gap-4">
                    <div class="rounded-3xl bg-slate-50 border border-slate-100 p-5">
                        <div class="w-11 h-11 rounded-2xl bg-[#F4A261]/10 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-shirt text-xl text-[#E76F51]"></i>
                        </div>
                        <h3 class="font-extrabold">Quality first</h3>
                        <p class="mt-1 text-sm text-slate-500">Comfortable fabrics and reliable stitching.</p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 border border-slate-100 p-5">
                        <div class="w-11 h-11 rounded-2xl bg-[#F4A261]/10 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-bolt text-xl text-[#E76F51]"></i>
                        </div>
                        <h3 class="font-extrabold">Fast checkout</h3>
                        <p class="mt-1 text-sm text-slate-500">A smooth cart + checkout experience.</p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 border border-slate-100 p-5">
                        <div class="w-11 h-11 rounded-2xl bg-[#F4A261]/10 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-headset text-xl text-[#E76F51]"></i>
                        </div>
                        <h3 class="font-extrabold">Friendly support</h3>
                        <p class="mt-1 text-sm text-slate-500">Help with sizing, orders, and returns.</p>
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div class="bg-gradient-to-br from-[#F4A261] to-[#E76F51] rounded-[2rem] p-6 text-white shadow-lg shadow-orange-200">
                    <h3 class="text-xl font-extrabold">Need help choosing sizes?</h3>
                    <p class="mt-2 text-sm text-white/90">Use our size guide and we’ll help you pick the perfect fit.</p>
                    <a href="size-guide.php" class="mt-5 inline-flex rounded-full bg-white px-5 py-3 text-sm font-extrabold text-[#E76F51] hover:bg-orange-50 transition">View Size Guide</a>
                </div>
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-6">
                    <h3 class="text-xl font-extrabold">Talk to us</h3>
                    <p class="mt-2 text-sm text-slate-500">Questions about products, shipping, or your account?</p>
                    <a href="contact.php" class="mt-5 inline-flex w-full justify-center rounded-full bg-slate-900 px-5 py-3 text-sm font-extrabold text-white hover:bg-[#E76F51] transition">Contact Support</a>
                </div>
            </aside>
        </section>
    </main>

    <script src="js/main.js" defer></script>
    <script src="assets/js/store-interactions.js" defer></script>
</body>

</html>

