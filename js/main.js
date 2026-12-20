// main.js - dynamic store UI helpers
const products = Array.isArray(window.SYRIA_PRODUCTS) ? window.SYRIA_PRODUCTS : [];
const CART_KEY = 'syriaStoreCart';
const CURRENCY = window.SYRIA_CURRENCY_SYMBOL || window.SYRIA_CURRENCY || '';
const SHIPPING_FEE = Number(window.SYRIA_SHIPPING_FEE || 0);
let cart = readCart();

function readCart() {
    try {
        const parsed = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
        if (!Array.isArray(parsed)) return [];
        return parsed.filter(item => item && Number(item.id) > 0).map(item => ({
            id: Number(item.id),
            title: String(item.title || ''),
            price: Number(item.price || 0),
            image: String(item.image || ''),
            category: String(item.category || ''),
            size: String(item.size || ''),
            quantity: Math.max(1, Number(item.quantity || 1))
        }));
    } catch (_) {
        return [];
    }
}

function storeUrl(path) {
    const base = (window.SYRIA_BASE_URL || '').replace(/\/$/, '');
    return `${base}/${String(path).replace(/^\//, '')}`;
}

function fmtMoney(value) {
    const amount = Number(value || 0).toFixed(2);
    return CURRENCY ? `${CURRENCY} ${amount}` : `$${amount}`;
}

function matchesCategory(product, category) {
    if (category === 'all') return true;
    if (category === 'accessories-shoes') return ['Accessories', 'Shoes'].includes(String(product.category));
    return String(product.category) === category;
}

function saveCart() {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
}

function getCartCount() {
    return cart.reduce((sum, item) => sum + Number(item.quantity || 0), 0);
}

function getCartSubtotal() {
    return cart.reduce((sum, item) => sum + Number(item.price || 0) * Number(item.quantity || 0), 0);
}

function updateCartCount() {
    const count = getCartCount();
    document.querySelectorAll('#cart-count').forEach((el) => {
        el.textContent = count;
        el.classList.add('scale-110');
        setTimeout(() => el.classList.remove('scale-110'), 250);
    });
    const modalCount = document.getElementById('modal-cart-count');
    if (modalCount) modalCount.textContent = count;
}

function cartLineKey(item) {
    return `${Number(item.id)}|${String(item.size || '')}`;
}


const THEME_KEY = 'syriaTheme';
let currentSlide = 0;
let slideInterval = null;

/* -----------------------------
   Global Dark Mode
   ----------------------------- */
function updateThemeIcon(theme) {
    const isDark = theme === 'dark';
    document.querySelectorAll('#theme-toggle, [data-theme-toggle], #themeToggle, #darkModeToggle, .theme-toggle').forEach((button) => {
        button.innerHTML = isDark
            ? '<i class="fa-solid fa-sun text-xl"></i>'
            : '<i class="fa-solid fa-moon text-xl"></i>';
        button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
        button.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
    });
}

function applyTheme(theme) {
    const finalTheme = theme === 'dark' ? 'dark' : 'light';
    const isDark = finalTheme === 'dark';

    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.setAttribute('data-bs-theme', finalTheme);

    if (document.body) {
        document.body.classList.toggle('dark-mode', isDark);
        document.body.classList.toggle('light-mode', !isDark);
    }

    // Keep both keys for backward compatibility with older project versions.
    localStorage.setItem(THEME_KEY, finalTheme);
    localStorage.setItem('syria_store_theme', finalTheme);
    updateThemeIcon(finalTheme);
}

function toggleTheme() {
    const isDark = document.documentElement.classList.contains('dark') || document.documentElement.getAttribute('data-bs-theme') === 'dark';
    applyTheme(isDark ? 'light' : 'dark');
}

function initThemeToggle() {
    const savedTheme = localStorage.getItem(THEME_KEY) || localStorage.getItem('syria_store_theme');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(savedTheme || (prefersDark ? 'dark' : 'light'));

    document.querySelectorAll('#theme-toggle, [data-theme-toggle], #themeToggle, #darkModeToggle, .theme-toggle').forEach((button) => {
        if (button.dataset.themeInit === '1') return;
        button.dataset.themeInit = '1';
        button.addEventListener('click', (event) => {
            event.preventDefault();
            toggleTheme();
        });
    });
}

/* -----------------------------
   Hero Slider
   ----------------------------- */
function getSliderElements() {
    return {
        slider: document.getElementById('hero-slider'),
        slides: Array.from(document.querySelectorAll('#hero-slider .hero-slide')),
        dots: Array.from(document.querySelectorAll('#hero-slider .slide-dot')),
        prevButtons: Array.from(document.querySelectorAll('[data-slider-prev], .slider-prev')),
        nextButtons: Array.from(document.querySelectorAll('[data-slider-next], .slider-next')),
    };
}

function setSlide(slideIndex, restartTimer = true) {
    const { slides, dots } = getSliderElements();
    if (!slides.length) return;

    currentSlide = (Number(slideIndex) + slides.length) % slides.length;

    slides.forEach((slide, index) => {
        const isActive = index === currentSlide;
        slide.classList.toggle('active', isActive);
        slide.classList.toggle('opacity-100', isActive);
        slide.classList.toggle('opacity-0', !isActive);
        slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        slide.style.zIndex = isActive ? '2' : '1';
        slide.style.pointerEvents = isActive ? 'auto' : 'none';
    });

    dots.forEach((dot, index) => {
        const isActive = index === currentSlide;
        dot.classList.toggle('active', isActive);
        dot.setAttribute('aria-current', isActive ? 'true' : 'false');
        dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });

    if (restartTimer) startAutoSlide();
}

function goToSlide(slideIndex) {
    setSlide(Number(slideIndex) || 0);
}

function nextSlide() {
    setSlide(currentSlide + 1);
}

function prevSlide() {
    setSlide(currentSlide - 1);
}

function startAutoSlide() {
    clearInterval(slideInterval);
    const { slides } = getSliderElements();
    if (slides.length <= 1) return;
    slideInterval = setInterval(() => setSlide(currentSlide + 1, false), 5500);
}

function bindSliderControls() {
    const { prevButtons, nextButtons, dots } = getSliderElements();

    prevButtons.forEach((button) => {
        if (button.dataset.sliderBound === '1') return;
        button.dataset.sliderBound = '1';
        button.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            prevSlide();
        });
    });

    nextButtons.forEach((button) => {
        if (button.dataset.sliderBound === '1') return;
        button.dataset.sliderBound = '1';
        button.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            nextSlide();
        });
    });

    dots.forEach((dot, index) => {
        if (dot.dataset.sliderBound === '1') return;
        dot.dataset.sliderBound = '1';
        dot.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            goToSlide(dot.dataset.slideTo ?? index);
        });
    });
}

function initSlider() {
    const { slider, slides } = getSliderElements();
    if (!slider || !slides.length) return;

    bindSliderControls();
    setSlide(0, false);
    startAutoSlide();

    if (slider.dataset.sliderInit !== '1') {
        slider.dataset.sliderInit = '1';
        slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
        slider.addEventListener('mouseleave', startAutoSlide);

        // Keyboard accessibility for final discussion/demo polish.
        slider.setAttribute('tabindex', '0');
        slider.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowRight') nextSlide();
            if (event.key === 'ArrowLeft') prevSlide();
        });
    }
}

// Keep inline onclick handlers working reliably, and support older HTML versions.
window.goToSlide = goToSlide;
window.nextSlide = nextSlide;
window.prevSlide = prevSlide;
window.toggleTheme = toggleTheme;

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>'"]/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' }[ch]));
}

function productSizes(product) {
    const raw = String(product.sizes || '');
    return raw.split(',').map(s => s.trim()).filter(Boolean);
}

function cardAddAction(product) {
    // A card never asks for a size: products with more than one size open the
    // product page so the size can be picked there. Single-size items add directly.
    const sizes = productSizes(product);
    if (sizes.length > 1) {
        return `onclick="window.location.href='${escapeHtml(storeUrl('product.php?id=' + product.id))}'" title="Choose a size"`;
    }
    return `onclick="addToCart(${product.id}, '${escapeHtml(sizes[0] || '')}', event)"`;
}

function renderProducts(filteredProducts) {
    const container = document.getElementById('products-grid');
    if (!container) return;
    container.innerHTML = '';

    if (!filteredProducts.length) {
        container.innerHTML = '<div class="col-span-full rounded-[2rem] bg-white border border-slate-100 p-10 text-center text-slate-500 font-bold">No products found.</div>';
        return;
    }

    filteredProducts.forEach(product => {
        const adminActions = window.SYRIA_STORE_AUTH?.isAdmin ? `
            <div class="mt-3 flex gap-2">
                <a href="${storeUrl(`edit_product.php?id=${product.id}`)}" class="flex-1 text-center rounded-full bg-slate-100 px-3 py-2 text-xs font-black hover:bg-[#F4A261] hover:text-white">Edit</a>
                <form method="POST" action="${storeUrl('delete_product.php')}" onsubmit="return confirm('Delete this product?');" class="flex-1">
                    <input type="hidden" name="csrf_token" value="${escapeHtml(window.SYRIA_CSRF || '')}">
                    <input type="hidden" name="id" value="${product.id}">
                    <button class="w-full rounded-full bg-red-50 text-red-600 px-3 py-2 text-xs font-black hover:bg-red-600 hover:text-white">Delete</button>
                </form>
            </div>` : '';
        const outOfStock = Number(product.stock_quantity) <= 0;
        container.innerHTML += `
            <div class="product-card bg-white border border-slate-100 rounded-3xl overflow-hidden flex flex-col shadow-sm" data-id="${product.id}" data-category="${escapeHtml(product.category)}">
                <div class="relative zoom-card" data-zoom-image>
                    <a href="${storeUrl(`product.php?id=${product.id}`)}" class="block"><img src="${escapeHtml(product.image)}" class="w-full h-[210px] object-cover" alt="${escapeHtml(product.title)}" loading="lazy" decoding="async" width="400" height="500"></a>
                    <div class="absolute top-3 right-3 flex flex-col gap-2">
                        <button type="button" data-add-to-wishlist onclick="toggleWishlist(${product.id}, event)" class="bg-white hover:bg-[#E76F51] hover:text-white transition-colors text-[#E76F51] w-8 h-8 flex items-center justify-center rounded-2xl shadow-sm" aria-label="Wishlist"><i class="fa-regular fa-heart text-sm"></i></button>
                        <button type="button" data-add-to-cart ${cardAddAction(product)} class="bg-white hover:bg-[#F4A261] hover:text-white transition-colors text-[#F4A261] w-8 h-8 flex items-center justify-center rounded-2xl shadow-sm" aria-label="Add to cart"><i class="fa-solid fa-plus text-sm"></i></button>
                    </div>
                </div>
                <div class="p-4 flex flex-col flex-1">
                    <a href="${storeUrl(`product.php?id=${product.id}`)}" class="font-semibold text-[15px] leading-tight hover:text-[#E76F51] transition">${escapeHtml(product.title)}</a>
                    <p class="text-xs text-slate-400 mt-1 capitalize">${escapeHtml(product.category)}</p>
                    <div class="flex items-center justify-between gap-2 mt-auto pt-3">
                        <div>
                            <span class="font-extrabold text-[15px] sm:text-lg whitespace-nowrap">${fmtMoney(product.price)}</span>
                            ${outOfStock ? '<span class="block text-xs font-bold text-red-500 mt-1">Out of stock</span>' : ''}
                        </div>
                        <button type="button" data-add-to-cart ${cardAddAction(product)} class="px-4 py-[7px] text-xs font-bold bg-[#F4A261] hover:bg-[#E76F51] transition-colors text-white rounded-2xl">Add</button>
                    </div>
                    ${adminActions}
                </div>
            </div>`;
    });
}

function filterProducts(category) {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active', 'bg-[#F4A261]', 'text-white');
        btn.classList.add('text-slate-500');
    });
    const categorySelect = document.getElementById('category-select');
    if (categorySelect) categorySelect.value = category;
    const activeButton = document.getElementById(`filter-${category}`) || document.getElementById('filter-all');
    if (activeButton) {
        activeButton.classList.add('active', 'bg-[#F4A261]', 'text-white');
        activeButton.classList.remove('text-slate-500');
    }
    renderProducts(products.filter(p => matchesCategory(p, category)));
}

function filterByCategory(category) {
    const featured = document.getElementById('featured');
    if (featured) featured.scrollIntoView({ behavior: 'smooth' });
    filterProducts(category);
}

function addToCart(productId, size, e, qty) {
    if (e) e.stopImmediatePropagation();
    const product = products.find(p => Number(p.id) === Number(productId));
    if (!product) return;

    const sizes = productSizes(product);
    let chosenSize = size ? String(size).trim() : '';
    if (sizes.length && !chosenSize) {
        showToastNotification('Please choose a size first.');
        const picker = document.getElementById('size-picker');
        if (picker) picker.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }
    if (chosenSize && sizes.length && !sizes.includes(chosenSize)) chosenSize = '';

    const amount = Math.max(1, Math.min(99, parseInt(qty, 10) || 1));
    const stock = Number(product.stock_quantity || 0);
    const line = cart.find(item => cartLineKey(item) === cartLineKey({ id: product.id, size: chosenSize }));
    const inCart = line ? Number(line.quantity) : 0;
    if (stock > 0 && inCart + amount > stock) {
        showToastNotification('Only ' + stock + ' left in stock.');
        return;
    }

    if (line) line.quantity += amount;
    else cart.push({ ...product, size: chosenSize, quantity: amount });

    saveCart();
    updateCartCount();
    syncCartToDatabase(productId, amount, chosenSize);
    document.dispatchEvent(new CustomEvent('syria:add-to-cart', { detail: { product } }));
    showToastNotification(`${product.title}${chosenSize ? ' (' + chosenSize + ')' : ''} added to cart`);
}

async function syncCartToDatabase(productId, quantity, size) {
    if (!window.SYRIA_STORE_AUTH?.loggedIn) return;
    try {
        const body = new FormData();
        body.append('product_id', productId);
        body.append('quantity', quantity);
        body.append('size', size || '');
        body.append('action', 'add');
        body.append('csrf_token', window.SYRIA_CSRF || '');
        const response = await fetch(storeUrl('actions/cart_action.php'), { method: 'POST', body });
        const data = await response.json();
        if (data.ok && document.getElementById('cart-count')) document.getElementById('cart-count').textContent = data.cart_count;
    } catch (_) { }
}

async function toggleWishlist(productId, e) {
    if (e) e.stopImmediatePropagation();
    if (!window.SYRIA_STORE_AUTH?.loggedIn) {
        window.location.href = storeUrl('login.php') + '?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
        return;
    }
    try {
        const body = new FormData();
        body.append('product_id', productId);
        body.append('csrf_token', window.SYRIA_CSRF || '');
        const response = await fetch(storeUrl('actions/wishlist_toggle.php'), { method: 'POST', body });
        const data = await response.json();
        if (data.ok) {
            const counter = document.getElementById('wishlist-count');
            if (counter) counter.textContent = data.wishlist_count;
            document.dispatchEvent(new CustomEvent('syria:add-to-wishlist'));
            showToastNotification(data.message);
        } else if (data.message) {
            showToastNotification(data.message);
        }
    } catch (_) {
        showToastNotification('Wishlist update failed.');
    }
}

function showToastNotification(message) {
    const toast = document.createElement('div');
    toast.className = 'fixed bottom-5 left-1/2 -translate-x-1/2 bg-slate-900 text-white px-5 py-3 rounded-3xl flex items-center gap-x-3 shadow-xl z-999';
    toast.innerHTML = `<i class="fa-solid fa-check-circle text-[#F4A261]"></i><span class="text-sm font-medium">${escapeHtml(message)}</span>`;
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 250); }, 2200);
}

function showCart() {
    const modal = document.getElementById('cart-modal');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    renderCartItems();
}

function hideCart() {
    const modal = document.getElementById('cart-modal');
    if (!modal) return;
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}

function renderCartItems() {
    const container = document.getElementById('cart-items');
    const totalEl = document.getElementById('cart-total');
    const subtotalEl = document.getElementById('cart-subtotal');
    const shippingEl = document.getElementById('cart-shipping');
    const modalCountEl = document.getElementById('modal-cart-count');
    if (!container || !totalEl || !modalCountEl) return;
    container.innerHTML = '';
    const subtotal = getCartSubtotal();
    const shipping = cart.length ? SHIPPING_FEE : 0;
    if (!cart.length) {
        container.innerHTML = `
            <div class="empty-cart-card">
                <div class="mx-auto mb-4 w-24 h-24 rounded-full bg-[#F4A261]/10 flex items-center justify-center"><i class="fa-solid fa-bag-shopping text-4xl text-[#E76F51]"></i></div>
                <h3 class="text-xl font-extrabold text-slate-900">Your cart is empty</h3>
                <p class="mt-2 text-sm text-slate-500">Find something cute for your little one.</p>
                <button type="button" onclick="hideCart(); location.href=storeUrl('index.php#featured')" class="mt-6 rounded-full bg-[#F4A261] px-6 py-3 text-sm font-bold text-white hover:bg-[#E76F51] transition">Start Shopping</button>
            </div>`;
        totalEl.textContent = fmtMoney(0);
        if (subtotalEl) subtotalEl.textContent = fmtMoney(0);
        if (shippingEl) shippingEl.textContent = fmtMoney(0);
        modalCountEl.textContent = '0';
        return;
    }
    cart.forEach((item, index) => {
        const itemTotal = Number(item.price) * Number(item.quantity);
        container.innerHTML += `
            <div class="flex gap-x-4 items-start">
                <img src="${escapeHtml(item.image)}" class="w-16 h-16 rounded-2xl object-cover border border-slate-100" alt="${escapeHtml(item.title)}" loading="lazy" width="64" height="64">
                <div class="flex-1">
                    <div class="flex justify-between gap-3"><h5 class="font-semibold text-sm">${escapeHtml(item.title)}</h5><button onclick="removeFromCart(${index})" class="text-red-300 hover:text-red-400" aria-label="Remove"><i class="fa-solid fa-trash text-xs"></i></button></div>
                    ${item.size ? `<p class="text-xs text-slate-500">Size: ${escapeHtml(item.size)}</p>` : ''}
                    <p class="text-xs text-[#F4A261] font-bold">${fmtMoney(item.price)}</p>
                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center border border-slate-200 rounded-2xl text-xs"><button onclick="changeCartQuantity(${index}, -1)" class="px-2.5 py-[2px]" aria-label="Less">-</button><span class="px-2 font-medium">${item.quantity}</span><button onclick="changeCartQuantity(${index}, 1)" class="px-2.5 py-[2px]" aria-label="More">+</button></div>
                        <span class="font-bold text-sm">${fmtMoney(itemTotal)}</span>
                    </div>
                </div>
            </div>`;
    });
    if (subtotalEl) subtotalEl.textContent = fmtMoney(subtotal);
    if (shippingEl) shippingEl.textContent = fmtMoney(shipping);
    totalEl.textContent = fmtMoney(subtotal + shipping);
    modalCountEl.textContent = getCartCount();
}

function changeCartQuantity(index, change) {
    if (!cart[index]) return;
    const item = cart[index];
    const product = products.find(p => Number(p.id) === Number(item.id));
    const stock = product ? Number(product.stock_quantity || 0) : 0;
    let next = Math.max(1, Number(item.quantity) + change);
    if (stock > 0 && next > stock) {
        next = stock;
        showToastNotification('Only ' + stock + ' left in stock.');
    }
    item.quantity = next;
    saveCart();
    renderCartItems();
    updateCartCount();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    saveCart();
    renderCartItems();
    updateCartCount();
}

function checkout() {
    window.location.href = storeUrl('checkout.php');
}

function applySearchQuery(query) {
    const container = document.getElementById('products-grid');
    if (!container) return;
    const term = String(query || '').toLowerCase().trim();
    if (term.length < 2) {
        renderProducts(products);
        return;
    }
    renderProducts(products.filter(product =>
        String(product.title).toLowerCase().includes(term) ||
        String(product.category).toLowerCase().includes(term) ||
        String(product.description || '').toLowerCase().includes(term)
    ));
}

function initSearch() {
    const inputs = ['search-input', 'mobile-search-input']
        .map(id => document.getElementById(id))
        .filter(Boolean);

    inputs.forEach((input) => {
        input.addEventListener('input', function () {
            if (!document.getElementById('products-grid')) return;
            applySearchQuery(this.value);
        });
    });

    // A shared search link such as index.php?q=hoodie opens with the filter applied.
    const initial = new URLSearchParams(window.location.search).get('q');
    if (initial && document.getElementById('products-grid')) applySearchQuery(initial);
}

function initMobileSearch() {
    const button = document.getElementById('mobile-search-btn');
    const panel = document.getElementById('mobile-search-panel');
    if (!button || !panel) return;
    button.addEventListener('click', () => {
        const isOpen = !panel.classList.contains('hidden');
        panel.classList.toggle('hidden', isOpen);
        button.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
        if (!isOpen) {
            const input = document.getElementById('mobile-search-input');
            if (input) input.focus();
        }
    });
}

function initMobileMenu() {
    const mobileBtn = document.getElementById('mobile-menu-btn');
    if (!mobileBtn) return;
    mobileBtn.addEventListener('click', function () {
        const adminLinks = window.SYRIA_STORE_AUTH?.isAdmin ? `<a href="${storeUrl('admin_dashboard.php')}" class="block py-4 border-b font-bold text-[#E76F51]">Admin Dashboard</a>` : '';
        const authLinks = window.SYRIA_STORE_AUTH?.loggedIn ? `<a href="${storeUrl('profile.php')}" class="block py-4 border-b font-bold">Profile</a><a href="${storeUrl('logout.php')}" class="block py-4 border-b font-bold">Logout</a>` : `<a href="${storeUrl('login.php')}" class="block py-4 border-b font-bold">Login</a><a href="${storeUrl('signin.php')}" class="block py-4 border-b font-bold">Register</a>`;
        const menu = document.createElement('div');
        menu.className = 'fixed inset-0 bg-black-60 z-200 lg:hidden';
        menu.id = 'mobile-menu';
        menu.innerHTML = `
            <div class="bg-white w-[78%] max-w-xs h-full p-5 overflow-y-auto">
                <div class="flex justify-between items-center mb-8"><strong class="text-xl">SYRIA STORE</strong><button class="text-2xl text-slate-400" aria-label="Close menu">×</button></div>
                <a href="${storeUrl('index.php#featured')}" class="block py-4 border-b font-bold">Shop</a>
                <a href="${storeUrl('size-guide.php')}" class="block py-4 border-b font-bold">Size Guide</a>
                <a href="${storeUrl('about.php')}" class="block py-4 border-b font-bold">About</a>
                <a href="${storeUrl('contact.php')}" class="block py-4 border-b font-bold">Support</a>
                ${authLinks}
                ${adminLinks}
            </div>`;
        document.body.appendChild(menu);
        menu.querySelector('button').addEventListener('click', () => menu.remove());
        menu.addEventListener('click', (ev) => { if (ev.target === menu) menu.remove(); });
        mobileBtn.setAttribute('aria-expanded', 'true');
    });
}

function initializeWebsite() {
    if (document.getElementById('hero-slider')) initSlider();
    if (document.getElementById('products-grid')) renderProducts(products);
    initSearch();
    initMobileSearch();
    initMobileMenu();
    initThemeToggle();
    updateCartCount();
}

document.addEventListener('DOMContentLoaded', initializeWebsite);
