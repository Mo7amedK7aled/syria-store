<?php require_once __DIR__ . '/configs/helpers.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Size Guide - SYRIA STORE</title>
    <?php renderMeta(['title' => "Size Guide - SYRIA STORE"]); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/tailwind.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/css/auth-checkout.css">
</head>

<body class="bg-[#F8FAFC] text-slate-900 font-['Nunito']">
    <?php include __DIR__ . '/configs/header.php'; ?>

    <main class="max-w-6xl mx-auto px-6 py-10">
        <section class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-xs font-extrabold tracking-widest text-[#E76F51]">SIZE GUIDE</span>
            <h1 class="mt-3 text-4xl md:text-5xl font-black tracking-tight">Choose the perfect fit</h1>
            <p class="mt-4 text-slate-500">Compare your child’s age, height, and weight. If your child is between two sizes, choose the larger size for comfort.</p>
        </section>

        <section class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[520px] text-left">
                    <thead class="bg-orange-50 text-[#E76F51]">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-extrabold">Age</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-extrabold">Height</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-extrabold">Weight</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-sm font-extrabold">Recommended Size</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-bold">0 - 3 Months</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">50 - 60 cm</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">3 - 6 kg</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-extrabold">Newborn</td>
                        </tr>
                        <tr>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-bold">3 - 6 Months</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">60 - 68 cm</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">6 - 8 kg</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-extrabold">6M</td>
                        </tr>
                        <tr>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-bold">1 - 2 Years</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">80 - 92 cm</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">10 - 14 kg</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-extrabold">2Y</td>
                        </tr>
                        <tr>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-bold">3 - 4 Years</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">98 - 104 cm</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">14 - 18 kg</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-extrabold">4Y</td>
                        </tr>
                        <tr>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-bold">5 - 6 Years</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">110 - 116 cm</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">18 - 22 kg</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-extrabold">6Y</td>
                        </tr>
                        <tr>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-bold">7 - 8 Years</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">122 - 128 cm</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-500">22 - 28 kg</td>
                            <td class="px-4 sm:px-6 py-3 sm:py-4 font-extrabold">8Y</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="sm:hidden px-4 py-3 text-xs text-slate-400 border-t border-slate-100">Swipe the table sideways to see every column.</p>
        </section>

        <section class="mt-6 grid md:grid-cols-2 gap-5">
            <div class="rounded-[2rem] bg-gradient-to-br from-[#F4A261] to-[#E76F51] p-6 text-white">
                <h2 class="text-2xl font-extrabold">Quick Fit Tip</h2>
                <p class="mt-2 text-white/90">For hoodies and jackets, choose one size larger so your child can move comfortably.</p>
            </div>
            <div class="rounded-[2rem] bg-white border border-slate-100 p-6">
                <h2 class="text-2xl font-extrabold">Need Help?</h2>
                <p class="mt-2 text-slate-500">Still unsure? Contact support and we’ll help you choose the right size.</p><a href="contact.php" class="mt-4 inline-flex rounded-full bg-slate-900 text-white px-5 py-3 text-sm font-bold hover:bg-[#E76F51] transition">Contact Support</a>
            </div>
        </section>
    </main>
    <script src="js/main.js" defer></script>
    <script src="assets/js/store-interactions.js" defer></script>
</body>

</html>