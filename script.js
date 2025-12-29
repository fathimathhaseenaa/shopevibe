let allProducts = [
    { 
        id: 1, 
        name: 'Premium Headphones', 
        description: 'High-quality wireless headphones with noise cancellation', 
        price: 299.99, 
        category: 'electronics', 
        image: 'https://images.pexels.com/photos/3394650/pexels-photo-3394650.jpeg',
        stock: 50 
    },
    { 
        id: 2, 
        name: 'Designer Watch', 
        description: 'Elegant timepiece with leather strap', 
        price: 599.99, 
        category: 'fashion', 
        image: 'https://images.pexels.com/photos/190819/pexels-photo-190819.jpeg',
        stock: 30 
    },
    { 
        id: 3, 
        name: 'Smart Speaker', 
        description: 'Voice-controlled speaker with premium sound', 
        price: 149.99, 
        category: 'electronics', 
        image: 'https://images.pexels.com/photos/8534088/pexels-photo-8534088.jpeg',
        stock: 75 
    },
    { 
        id: 4, 
        name: 'Running Shoes', 
        description: 'Lightweight running shoes for maximum performance', 
        price: 129.99, 
        category: 'sports', 
        image: 'https://images.pexels.com/photos/2529148/pexels-photo-2529148.jpeg',
        stock: 100 
    },
    { 
        id: 5, 
        name: 'Coffee Maker', 
        description: 'Automatic coffee machine with timer', 
        price: 249.99, 
        category: 'home', 
        image: 'https://images.pexels.com/photos/4226897/pexels-photo-4226897.jpeg',
        stock: 40 
    },
    { 
        id: 6, 
        name: 'Laptop Backpack', 
        description: 'Durable backpack with laptop compartment', 
        price: 79.99, 
        category: 'fashion', 
        image: 'https://images.pexels.com/photos/2905238/pexels-photo-2905238.jpeg',
        stock: 60 
    },
    { 
        id: 7, 
        name: 'Yoga Mat', 
        description: 'Non-slip yoga mat with carrying strap', 
        price: 39.99, 
        category: 'sports', 
        image: 'https://images.pexels.com/photos/4056723/pexels-photo-4056723.jpeg',
        stock: 120 
    },
    { 
        id: 8, 
        name: 'Table Lamp', 
        description: 'Modern LED desk lamp with adjustable brightness', 
        price: 89.99, 
        category: 'home', 
        image: 'https://images.pexels.com/photos/1112598/pexels-photo-1112598.jpeg',
        stock: 45 
    }
];

// Initial filtered products, which will be displayed on the page
let filteredProducts = [...allProducts];

// Load all products when the page is ready
document.addEventListener("DOMContentLoaded", function() {
    loadProducts();
});

// Function to load and display all products
function loadProducts() {
    displayProducts(filteredProducts);
}

// Function to display products
function displayProducts(products) {
    const container = document.getElementById("productsGrid");
    if (!container) return;

    container.innerHTML = ""; // Clear current products in grid

    if (products.length === 0) {
        container.innerHTML = "<p>No products found matching your criteria.</p>";
        return;
    }

    products.forEach(product => {
        const card = createProductCard(product);
        container.appendChild(card);
    });

    updateProductCount(products.length);
}

// Function to create a product card HTML element
function createProductCard(product) {
    const card = document.createElement("div");
    card.classList.add("product-card");

    card.innerHTML = `
        <img class="product-image" src="${product.image}" alt="${product.name}">
        <div class="product-info">
            <h3 class="product-name">${product.name}</h3>
            <p class="product-description">${product.description}</p>
            <div class="product-footer">
                <span class="product-price">$${product.price.toFixed(2)}</span>
                <button class="add-to-cart-btn" onclick="addToCart(${product.id})">Add to Cart</button>
            </div>
        </div>
    `;

    return card;
}

// Function to update the product count displayed
function updateProductCount(count) {
    const countElement = document.getElementById("productsCount");
    if (countElement) {
        countElement.textContent = `Showing ${count} products`;
    }
}

// Function to add product to cart (simplified)
function addToCart(productId) {
    const product = allProducts.find(p => p.id === productId);
    alert(`${product.name} has been added to the cart!`);
}

// Function to apply filters based on category and price range
function applyFilters() {
    const categoryCheckboxes = document.querySelectorAll("input[name='category']:checked");
    const priceCheckboxes = document.querySelectorAll("input[name='price']:checked");

    const selectedCategories = Array.from(categoryCheckboxes).map(cb => cb.value);
    const selectedPrices = Array.from(priceCheckboxes).map(cb => cb.value);

    filteredProducts = allProducts.filter(product => {
        let categoryMatch = selectedCategories.length === 0 || selectedCategories.includes(product.category);
        let priceMatch = selectedPrices.length === 0 || checkPriceRange(product.price, selectedPrices);

        return categoryMatch && priceMatch;
    });

    displayProducts(filteredProducts);
}

// Function to check if the product price is in the selected price range
function checkPriceRange(price, ranges) {
    return ranges.some(range => {
        if (range === "0-50") return price < 50;
        if (range === "50-100") return price >= 50 && price < 100;
        if (range === "100-200") return price >= 100 && price < 200;
        if (range === "200+") return price >= 200;
        return false;
    });
}

// Function to sort products based on selected criteria
function sortProducts() {
    const sortValue = document.getElementById("sortSelect").value;

    switch(sortValue) {
        case "price-low":
            filteredProducts.sort((a, b) => a.price - b.price);
            break;
        case "price-high":
            filteredProducts.sort((a, b) => b.price - a.price);
            break;
        case "name":
            filteredProducts.sort((a, b) => a.name.localeCompare(b.name));
            break;
        default:
            filteredProducts = [...allProducts];
    }

    displayProducts(filteredProducts);
}
