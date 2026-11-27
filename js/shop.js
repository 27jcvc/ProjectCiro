// Script simple per incrementar el comptador del carret i anunciar-lo
// als lectors de pantalla mitjançant la regió viva #cart-status.

let cartCount = 0;

function addToCart() {
    cartCount++;

    const badge = document.getElementById('cart-badge');
    if (badge) {
        badge.innerText = cartCount;
    }

    const status = document.getElementById('cart-status');
    if (status) {
        status.textContent = cartCount === 1
            ? '1 article al carret.'
            : cartCount + ' articles al carret.';
    }
}
