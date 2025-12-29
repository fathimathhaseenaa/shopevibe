/* ==================== GLOBAL VARIABLES ==================== */
let allProducts = [];
let filteredProducts = [];
let currentUser = null;

/* ==================== DOM CONTENT LOADED ==================== */
document.addEventListener("DOMContentLoaded", function() {
    fetchCurrentUser();
    loadFeaturedProducts();
    loadProducts();
    loadCartItems();
    updateCartSummary();
    initAuthForms();
    initCheckoutForm();
    initMobileMenu();
    initNewsletterForm();
});

/* ==================== USER AUTH ==================== */
function fetchCurrentUser() {
    fetch('php/get_user.php')
        .then(res => res.json())
        .then(data => {
            if (data.logged_in) currentUser = data;
        });
}

function initAuthForms() {
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");

    if (loginForm) loginForm.addEventListener("submit", handleLogin);
    if (registerForm) registerForm.addEventListener("submit", handleRegister);
}

function handleLogin(e) {
    e.preventDefault();
    const email = document.getElementById("loginEmail").value;
    const password = document.getElementById("loginPassword").value;

    fetch('php/auth.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ action: 'login', email, password })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            currentUser = { user_id: data.user.id, user_name: data.user.first_name + ' ' + data.user.last_name };
            showNotification("Login successful!");
            setTimeout(() => window.location.href = "index.html", 1000);
        } else {
            showNotification(data.message);
        }
    });
}

function handleRegister(e) {
    e.preventDefault();
    const firstName = document.getElementById("regFirstName").value;
    const lastName = document.getElementById("regLastName").value;
    const email = document.getElementById("regEmail").value;
    const password = document.getElementById("regPassword").value;
    const confirmPassword = document.getElementById("regConfirmPassword").value;

    if (password !== confirmPassword) return showNotification("Passwords do not match!");

    fetch('php/auth.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ action: 'register', firstName, lastName, email, password })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showNotification("Registration successful! Please login.");
            setTimeout(() => window.location.href = "login.html", 1000);
        } else {
            showNotification(data.message);
        }
    });
}

/* ==================== CART ==================== */
function getCart() {
    const cartData = localStorage.getItem("cart");
    return cartData ? JSON.parse(cartData) : [];
}

function saveCart(cart) {
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartCount();
}

function addToCart(product) {
    const cart = getCart();
    const existing = cart.find(item => item.id === product.id);
    if (existing) existing.quantity++;
    else cart.push({...product, quantity: 1});
    saveCart(cart);
    showNotification("Product added to cart!");
}

function removeFromCart(productId) {
    let cart = getCart();
    cart = cart.filter(item => item.id !== productId);
    saveCart(cart);
    showNotification("Item removed from cart");
}

function updateQuantity(productId, qty) {
    const cart = getCart();
    const item = cart.find(i => i.id === productId);
    if (!item) return;
    if (qty <= 0) removeFromCart(productId);
    else item.quantity = qty;
    saveCart(cart);
}

function updateCartCount() {
    const count = getCart().reduce((sum, i) => sum + i.quantity, 0);
    document.querySelectorAll(".cart-count").forEach(el => el.textContent = count);
}

function loadCartItems() {
    const container = document.getElementById("cartItems");
    if (!container) return;
    const cart = getCart();
    container.innerHTML = "";

    if (cart.length === 0) {
        container.innerHTML = `<div style="text-align:center;padding:3rem;">
            <h3>Your cart is empty</h3>
            <a href="products.html" class="btn-primary">Shop Now</a>
        </div>`;
        return;
    }

    cart.forEach(item => {
        const div = document.createElement("div");
        div.className = "cart-item";
        div.innerHTML = `
            <img src="${item.image}" alt="${item.name}">
            <div>
                <h3>${item.name}</h3>
                <p>$${item.price.toFixed(2)}</p>
                <button onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                <span>${item.quantity}</span>
                <button onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                <button onclick="removeFromCart(${item.id})">Remove</button>
            </div>
            <div>$${(item.price * item.quantity).toFixed(2)}</div>
        `;
        container.appendChild(div);
    });
}

function updateCartSummary() {
    const cart = getCart();
    const subtotal = cart.reduce((sum, i) => sum + i.price * i.quantity, 0);
    const shipping = subtotal > 50 ? 0 : 10;
    const tax = subtotal * 0.08;
    const total = subtotal + shipping + tax;

    document.getElementById("subtotal")?.textContent = "$" + subtotal.toFixed(2);
    document.getElementById("shipping")?.textContent = shipping === 0 && subtotal>0 ? "FREE" : "$" + shipping.toFixed(2);
    document.getElementById("tax")?.textContent = "$" + tax.toFixed(2);
    document.getElementById("total")?.textContent = "$" + total.toFixed(2);
}

/* ==================== PRODUCTS ==================== */
function loadProducts() {
    fetch('php/get_products.php')
        .then(res => res.json())
        .then(data => {
            allProducts = data;
            filteredProducts = [...allProducts];
            displayProducts(filteredProducts);
        });
}

function displayProducts(products) {
    const container = document.getElementById("productsGrid");
    if (!container) return;
    container.innerHTML = "";
    if (products.length === 0) container.innerHTML = "<p>No products found.</p>";
    else products.forEach(p => container.appendChild(createProductCard(p)));
    document.getElementById("productsCount")?.textContent = `Showing ${products.length} products`;
}

function applyFilters() {
    const categories = Array.from(document.querySelectorAll("input[name='category']:checked")).map(cb => cb.value);
    const prices = Array.from(document.querySelectorAll("input[name='price']:checked")).map(cb => cb.value);

    filteredProducts = allProducts.filter(p => {
        const categoryMatch = categories.length === 0 || categories.includes(p.category);
        const priceMatch = prices.length === 0 || prices.some(r => {
            if (r === "0-50") return p.price < 50;
            if (r === "50-100") return p.price >= 50 && p.price < 100;
            if (r === "100-200") return p.price >= 100 && p.price < 200;
            if (r === "200+") return p.price >= 200;
        });
        return categoryMatch && priceMatch;
    });
    displayProducts(filteredProducts);
}

function sortProducts() {
    const val = document.getElementById("sortSelect").value;
    if (val === "price-low") filteredProducts.sort((a,b)=>a.price-b.price);
    if (val === "price-high") filteredProducts.sort((a,b)=>b.price-a.price);
    if (val === "name") filteredProducts.sort((a,b)=>a.name.localeCompare(b.name));
    displayProducts(filteredProducts);
}

function createProductCard(product) {
    const card = document.createElement("div");
    card.className = "product-card";
    card.innerHTML = `
        <img src="${product.image}" alt="${product.name}">
        <h3>${product.name}</h3>
        <p>${product.description}</p>
        <div>
            <span>$${parseFloat(product.price).toFixed(2)}</span>
            <button onclick='addToCart(${JSON.stringify(product)})'>Add to Cart</button>
        </div>
    `;
    return card;
}

/* ==================== CHECKOUT ==================== */
function initCheckoutForm() {
    const form = document.getElementById("checkoutForm");
    if (!form) return;

    form.addEventListener("submit", function(e){
        e.preventDefault();
        if (!currentUser) return showNotification("Please login first");

        const cart = getCart();
        if (cart.length === 0) return showNotification("Cart is empty");

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());
        const order = { user_id: currentUser.user_id, total_amount: parseFloat(document.getElementById("total").textContent.replace('$','')), shipping_address: data, items: cart };

        fetch("php/place_order.php", {
            method: "POST",
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify(order)
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                localStorage.removeItem("cart");
                showNotification("Order placed successfully!");
                setTimeout(()=>window.location.href="index.html",2000);
            } else showNotification(data.message);
        });
    });
}

function loadCheckoutItems() {
    const container = document.getElementById("checkoutItems");
    if (!container) return;
    const cart = getCart();
    container.innerHTML = "";
    cart.forEach(item => {
        const div = document.createElement("div");
        div.className = "checkout-item";
        div.innerHTML = `<img src="${item.image}" alt="${item.name}">
            <p>${item.name} x ${item.quantity}</p>
            <p>$${(item.price*item.quantity).toFixed(2)}</p>`;
        container.appendChild(div);
    });
}

function updateCheckoutSummary() {
    const cart = getCart();
    const subtotal = cart.reduce((sum, i) => sum + i.price*i.quantity,0);
    const shipping = subtotal>50?0:10;
    const tax = subtotal*0.08;
    const total = subtotal+shipping+tax;

    document.getElementById("checkoutSubtotal")?.textContent = "$"+subtotal.toFixed(2);
    document.getElementById("checkoutShipping")?.textContent = shipping===0?"FREE":"$"+shipping.toFixed(2);
    document.getElementById("checkoutTax")?.textContent = "$"+tax.toFixed(2);
    document.getElementById("checkoutTotal")?.textContent = "$"+total.toFixed(2);
}

/* ==================== UI & NOTIFICATIONS ==================== */
function showNotification(msg){
    const n = document.createElement("div");
    n.className="notification";
    n.textContent = msg;
    document.body.appendChild(n);
    setTimeout(()=>document.body.removeChild(n),3000);
}

function initMobileMenu(){
    const btn = document.getElementById("mobileMenuToggle");
    const nav = document.querySelector(".nav-menu");
    if(btn && nav) btn.addEventListener("click",()=>nav.classList.toggle("active"));
}

function initNewsletterForm(){
    document.querySelectorAll(".newsletter-form").forEach(form=>{
        form.addEventListener("submit", e=>{
            e.preventDefault();
            const email = form.querySelector("input[type='email']").value;
            showNotification("Subscribed: "+email);
            form.reset();
        });
    });
}

/* ==================== FEATURED PRODUCTS ==================== */
function loadFeaturedProducts(){
    const container = document.getElementById("featuredProducts");
    if(!container) return;
    const featured = allProducts.slice(0,4);
    container.innerHTML = "";
    featured.forEach(p=>container.appendChild(createProductCard(p)));
}
