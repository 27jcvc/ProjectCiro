// Conecta la galería y el selector de unidades con las acciones compartidas de shop.js.
(() => {
    const page = document.querySelector('.product-page');
    const id = Number(page.dataset.product);
    const thumbs = page.querySelectorAll('.product-gallery button');
    thumbs.forEach(button => button.onclick = () => {
        const container = page.querySelector('.product-hero .jewel-photo');
        const image = container.querySelector('img') || new Image();
        image.alt = page.querySelector('h1').textContent;
        image.src = button.querySelector('img').src;
        container.append(image);
        thumbs.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    });
    const fav = page.querySelector('[data-preferits]');
    if (fav) fav.onclick = () => window.toggleWishlist(id, fav);
    const dialog = page.querySelector('dialog');
    const quantity = page.querySelector('output');
    const heart = page.querySelector('.product-heart');

    page.querySelectorAll('[data-product-login]').forEach(button => {
        button.onclick = () => dialog.showModal();
    });
    if (dialog) {
        dialog.onclick = event => {
            if (event.target === dialog) dialog.close();
        };
        // Las recomendaciones de la ficha usan el mismo aviso de acceso.
        page.querySelectorAll('.product-related button').forEach(button => {
            button.onclick = () => dialog.showModal();
        });
    } else {
        heart.onclick = () => window.toggleWishlist(id, heart);
    }
    page.querySelectorAll('[data-step]').forEach(button => {
        button.onclick = () => {
            const next = Number(quantity.value) + Number(button.dataset.step);
            quantity.value = Math.max(1, Math.min(next, Number(quantity.dataset.max)));
        };
    });
    const add = page.querySelector('#product-add');
    if (add) add.onclick = () => window.addToCart(id, Number(quantity.value), add);
})();
