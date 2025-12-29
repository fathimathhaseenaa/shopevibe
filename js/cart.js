document.addEventListener("DOMContentLoaded", function() {
    updateCartCount();
    loadCartItems();
});

// CART STORAGE
function getCart() {
    const cart = localStorage.getItem("cart");
    return cart ? JSON.parse(cart) : [];
}

function saveCart(cart) {
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartCount();
}

function updateCartCount() {
    const cart = getCart();
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll(".cart-count").forEach(el => el.textContent = totalItems);
}

// ADD TO CART
function addToCart(product) {
    if (product.stock <= 0) {
        showNotification("Out of stock!");
        return;
    }

    const cart = getCart();
    const existing = cart.find(i => i.id === product.id);

    if (existing) {
        if (existing.quantity < product.stock) existing.quantity++;
        else { showNotification("Max stock reached!"); return; }
    } else {
        cart.push({ id: product.id, name: product.name, price: product.price, image: product.image, quantity: 1 });
    }

    saveCart(cart);
    adjustStock(product.id, -1);
    showNotification("Added to cart!");
}

// REMOVE ITEM
function removeFromCart(productId) {
    const cart = getCart();
    const item = cart.find(i => i.id === productId);
    if (item) adjustStock(productId, item.quantity);
    saveCart(cart.filter(i => i.id !== productId));
    loadCartItems();
    showNotification("Removed from cart!");
}

// CHANGE QUANTITY
function changeQuantity(productId, newQty) {
    const cart = getCart();
    const item = cart.find(i => i.id === productId);
    if (!item) return;

    const product = allProducts.find(p => p.id === productId);
    if (newQty > item.quantity) {
        if (product.stock <= 0) { showNotification("No more stock!"); return; }
        adjustStock(productId, -1);
    } else if (newQty < item.quantity) {
        adjustStock(productId, 1);
    }

    item.quantity = newQty <= 0 ? 0 : newQty;
    saveCart(cart.filter(i => i.quantity > 0));
    loadCartItems();
}

// ADJUST STOCK
function adjustStock(productId, qtyChange) {
    const product = allProducts.find(p => p.id === productId);
    if (!product) return;
    product.stock += qtyChange;
    if (document.getElementById("productsGrid")) displayProducts(filteredProducts);
}

// SHOW NOTIFICATION
function showNotification(msg) {
    const notif = document.createElement("div");
    notif.className = "notification";
    notif.textContent = msg;
    notif.style = `
        position: fixed; top: 80px; right: 20px; background: #10b981; color: white; padding: 1rem 1.5rem;
        border-radius: 8px; z-index: 9999; animation: slideIn 0.3s ease;
    `;
    document.body.appendChild(notif);
    setTimeout(() => {
        notif.style.animation = "slideOut 0.3s ease";
        setTimeout(() => document.body.removeChild(notif), 300);
    }, 3000);
}

// LOAD CART ITEMS
function loadCartItems() {
    const container = document.getElementById("cartItems");
    if (!container) return;
    const cart = getCart();
    container.innerHTML = cart.length === 0
        ? `<p>Your cart is empty</p>`
        : cart.map(item => `
            <div class="cart-item">
                <img src="${item.image}" alt="${item.name}">
                <div>
                    <p>${item.name}</p>
                    <p>$${item.price.toFixed(2)} x ${item.quantity}</p>
                    <button onclick="changeQuantity(${item.id}, ${item.quantity-1})">-</button>
                    <button onclick="changeQuantity(${item.id}, ${item.quantity+1})">+</button>
                    <button onclick="removeFromCart(${item.id})">Remove</button>
                </div>
            </div>
        `).join("");
}
