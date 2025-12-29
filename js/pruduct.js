document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category');  // Get category from URL if exists
    
    fetchProducts(category);
});

// Fetch products from the server
function fetchProducts(category) {
    fetch('php/get_products.php') // Your PHP endpoint returning JSON of all products
        .then(response => response.json())
        .then(products => {
            // Filter by category if needed
            const filteredProducts = category ? 
                products.filter(product => product.category === category) : products;

            displayProducts(filteredProducts);
        })
        .catch(error => {
            console.error('Error fetching products:', error);
            const container = document.getElementById("productsGrid");
            if (container) container.innerHTML = "<p>Failed to load products.</p>";
        });
}

// Display products in the grid
function displayProducts(products) {
    const container = document.getElementById("productsGrid");
    if (!container) return;

    container.innerHTML = ""; // Clear previous content

    if (products.length === 0) {
        container.innerHTML = "<p>No products found matching your criteria.</p>";
        return;
    }

    products.forEach(product => {
        const card = createProductCard(product);
        container.appendChild(card);
    });
}

// Create a product card element
function createProductCard(product) {
    const card = document.createElement("div");
    card.className = "product-card";
    card.innerHTML = `
        <img src="${product.image}" alt="${product.name}" class="product-image">
        <h3 class="product-name">${product.name}</h3>
        <p class="product-price">$${parseFloat(product.price).toFixed(2)}</p>
        <button class="add-to-cart-btn" onclick='addToCart(${JSON.stringify(product)})'>
            Add to Cart
        </button>
    `;
    return card;
}

// Add to cart function (stores cart in localStorage or redirects to PHP cart endpoint)
function addToCart(product) {
    fetch(`products.php?action=add&id=${product.id}`)
        .then(() => {
            alert(`${product.name} added to cart!`);
            // Optionally, update cart count dynamically here
        })
        .catch(err => {
            console.error('Add to cart failed:', err);
        });
}
