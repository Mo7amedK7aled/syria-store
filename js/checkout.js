document.addEventListener('DOMContentLoaded', () => {
    const CURRENCY = window.SYRIA_CURRENCY_SYMBOL || window.SYRIA_CURRENCY || '';
    const SHIPPING_FEE = Number(window.SYRIA_SHIPPING_FEE || 0);
    const fmtMoney = (value) => {
        const amount = Number(value || 0).toFixed(2);
        return CURRENCY ? `${CURRENCY} ${amount}` : `$${amount}`;
    };
    const escapeHtml = (value) => String(value ?? '').replace(/[&<>'"]/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' }[ch]));

    const list = document.getElementById('checkout-items');
    const totalEl = document.getElementById('checkout-total');
    const subtotalEl = document.getElementById('checkout-subtotal');
    const shippingEl = document.getElementById('checkout-shipping');
    const cartJson = document.getElementById('cart-json');
    const form = document.getElementById('checkout-form');
    if (!list || !totalEl || !cartJson) return;

    let cart = [];
    try {
        const parsed = JSON.parse(localStorage.getItem('syriaStoreCart') || '[]');
        if (Array.isArray(parsed)) cart = parsed.filter(item => item && Number(item.id) > 0);
    } catch (_) {
        cart = [];
    }

    cartJson.value = JSON.stringify(cart);

    if (!cart.length) {
        list.innerHTML = '<div class="empty-cart-card"><h3 class="font-black text-lg">Your cart is empty</h3><p class="text-sm text-slate-500 mt-1">Add products before checkout.</p><a href="index.php#featured" class="mt-4 inline-flex rounded-full bg-[#F4A261] px-5 py-2.5 text-white font-bold">Start Shopping</a></div>';
        if (subtotalEl) subtotalEl.textContent = fmtMoney(0);
        if (shippingEl) shippingEl.textContent = fmtMoney(0);
        totalEl.textContent = fmtMoney(0);
        if (form) {
            const submit = form.querySelector('button[type="submit"]');
            if (submit) {
                submit.disabled = true;
                submit.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }
        return;
    }

    list.innerHTML = '';
    let subtotal = 0;
    cart.forEach(item => {
        const quantity = Math.max(1, Number(item.quantity || 1));
        const line = Number(item.price || 0) * quantity;
        subtotal += line;
        list.innerHTML += `<div class="flex gap-3"><img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.title)}" class="w-14 h-14 rounded-2xl object-cover" loading="lazy" width="56" height="56"><div class="flex-1"><p class="font-bold text-sm">${escapeHtml(item.title)}</p><p class="text-xs text-slate-500">Qty: ${quantity}${item.size ? ' · Size: ' + escapeHtml(item.size) : ''}</p></div><strong>${fmtMoney(line)}</strong></div>`;
    });

    if (subtotalEl) subtotalEl.textContent = fmtMoney(subtotal);
    if (shippingEl) shippingEl.textContent = fmtMoney(SHIPPING_FEE);
    totalEl.textContent = fmtMoney(subtotal + SHIPPING_FEE);

    // Keep the hidden field in step with the cart in case it changed in another tab.
    if (form) {
        form.addEventListener('submit', () => {
            cartJson.value = localStorage.getItem('syriaStoreCart') || '[]';
        });
    }
});
