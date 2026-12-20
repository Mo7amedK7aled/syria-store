document.addEventListener('DOMContentLoaded', () => {
    initCartWishlistAnimations();
    initStickyMobileBar();
    initProductImageZoom();
    initEmptyCartActions();
    initFAQAccordion();
});

function popElement(element) {
    if (!element) return;
    element.classList.remove('store-pop');
    void element.offsetWidth;
    element.classList.add('store-pop');
}

function initCartWishlistAnimations() {
    const cartIcon = document.querySelector('[data-cart-icon]');
    const wishlistIcon = document.querySelector('[data-wishlist-icon]');

    document.addEventListener('syria:add-to-cart', () => popElement(cartIcon));
    document.addEventListener('syria:add-to-wishlist', () => popElement(wishlistIcon));
}

function initStickyMobileBar() {
    const stickyBar = document.querySelector('[data-sticky-add-bar]');
    const productInfo = document.querySelector('[data-product-info]');
    if (!stickyBar || !productInfo) return;

    const observer = new IntersectionObserver(([entry]) => {
        if (window.innerWidth > 768) return stickyBar.classList.remove('is-visible');
        stickyBar.classList.toggle('is-visible', !entry.isIntersecting);
    }, { threshold: 0.1 });

    observer.observe(productInfo);
}

function initProductImageZoom() {
    document.querySelectorAll('[data-zoom-image]').forEach((imageWrapper) => {
        const image = imageWrapper.querySelector('img');
        if (!image) return;

        imageWrapper.addEventListener('mousemove', (event) => {
            const rect = imageWrapper.getBoundingClientRect();
            const x = ((event.clientX - rect.left) / rect.width) * 100;
            const y = ((event.clientY - rect.top) / rect.height) * 100;
            image.style.transformOrigin = `${x}% ${y}%`;
            image.style.transform = 'scale(1.12)';
        });

        imageWrapper.addEventListener('mouseleave', () => {
            image.style.transformOrigin = 'center';
            image.style.transform = 'scale(1)';
        });
    });
}

function initEmptyCartActions() {
    document.querySelectorAll('[data-start-shopping]').forEach((button) => {
        button.addEventListener('click', () => {
            if (window.location.pathname.endsWith('checkout.php')) window.location.href = 'index.php#featured';
        });
    });
}

function initFAQAccordion() {
    document.querySelectorAll('.faq-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const item = button.closest('.faq-item');
            const content = item.querySelector('.faq-content');
            const icon = item.querySelector('.faq-icon');
            content.classList.toggle('hidden');
            icon.textContent = content.classList.contains('hidden') ? '+' : '−';
        });
    });
}
