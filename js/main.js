function loadFeaturedProducts() {
    const container = document.getElementById("featuredProducts");
    if (!container) return;

    fetch('php/get_featured_products.php')
        .then(res => res.json())
        .then(products => {
            container.innerHTML = "";
            products.forEach(product => {
                const card = createProductCard(product);
                container.appendChild(card);
            });
        })
        .catch(err => {
            console.error("Failed to load featured products:", err);
            container.innerHTML = "<p>Failed to load featured products.</p>";
        });
}

// Use this existing createProductCard() function
function createProductCard(product) {
    const card = document.createElement("div");
    card.className = "product-card";
    card.innerHTML = `
        <img src="${product.image}" alt="${product.name}" class="product-image">
        <div class="product-info">
            <h3 class="product-name">${product.name}</h3>
            <p class="product-description">${product.description}</p>
            <div class="product-footer">
                <span class="product-price">$${parseFloat(product.price).toFixed(2)}</span>
                <button class="add-to-cart-btn" onclick='addToCartFromCard(${JSON.stringify(product)})'>
                    Add to Cart
                </button>
            </div>
        </div>
    `;
    return card;
}
// Check URL for success message
document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get("success") === "1") {
        showNotification("Product added successfully!");
        // Remove the query parameter from URL so it doesn't show again on refresh
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});

