function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.innerText = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Logic for wishlist toggle
document.querySelector('.wishlist-toggle').addEventListener('click', function() {
    const productName = document.querySelector('.product-title').innerText;
    if(this.classList.contains('is-active')) {
        showToast(`The ${productName} has been added to wishlist`);
    } else {
        showToast(`The ${productName} has been removed from wishlist`);
    }
});

const lightbox = document.getElementById('productLightbox');
const lightboxImg = document.getElementById('lightboxImg');
const mainImage = document.querySelector('.main-display-frame img');

// Open Lightbox
mainImage.addEventListener('click', () => {
    lightbox.style.display = 'flex';
    lightboxImg.src = mainImage.src;
});

// Close Lightbox
document.querySelector('.close-lightbox').addEventListener('click', () => {
    lightbox.style.display = 'none';
});

// Close when clicking background
lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) lightbox.style.display = 'none';
});

function toggleWishlist(productId, productName) {
    const btn = document.querySelector('.wishlist-toggle');
    const isActive = btn.classList.toggle('is-active');

    if (isActive) {
        fetch('add_to_wishlist.php', {
            method: 'POST',
            body: new URLSearchParams({'product_id': productId})
        }).then(() => showToast(`The ${productName} has been added to wishlist`));
    } else {
        // Here you would call a remove_from_wishlist.php file
        showToast(`The ${productName} has been removed from wishlist`);
    }
}