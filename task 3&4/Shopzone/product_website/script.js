// Products loaded from the PHP API
let products = [];

// Load products from the database
async function loadProducts() {
    try {
        const response = await fetch('../api/products.php');

        if (!response.ok) {
            throw new Error('Failed to load products');
        }

        products = await response.json();

        // Convert database values into the types used by the frontend
        products = products.map(product => ({
            ...product,
            id: Number(product.id),
            price: Number(product.price),
            stock: Number(product.stock),
            image: product.image
                ? `../${product.image}`
                : 'https://placehold.co/500x400?text=No+Image',
            keywords: ''
        }));

        // Only display product cards on the homepage
        if (document.getElementById("productList")) {
            displayProducts(products);
        }

        return products;

    } catch (error) {
        console.error('Error loading products:', error);

        const productList = document.getElementById('productList');

        if (productList) {
            productList.innerHTML =
                '<p>Unable to load products. Please try again later.</p>';
        }
    }
}

// Shopping cart
let cart = [];

// Current category
let currentCategory = "All";

// Display products

function displayProducts(productArray) {
    const productList = document.getElementById("productList");
    const resultCount = document.getElementById("resultCount");

    productList.innerHTML = "";

    resultCount.textContent =
        `Showing ${productArray.length} product(s)`;


    if (resultCount) {
        resultCount.textContent =
            `Showing ${productArray.length} product(s)`;
    }
    
    if (productArray.length === 0) {
        productList.innerHTML =
            '<div class="no-products">No products found.</div>';
        return;
    }

    productArray.forEach(product => {
        const card = document.createElement("div");

        card.className = "product-card";

        card.innerHTML = `
            <img
                src="${product.image}"
                alt="${product.name}"
                onclick="viewProduct(${product.id})"
                style="cursor:pointer"
            >

            <div class="product-info">
                <h3
                    onclick="viewProduct(${product.id})"
                    style="cursor:pointer"
                >
                    ${product.name}
                </h3>

                <p>${product.description}</p>

                <p>Category: ${product.category}</p>

                <div class="price">$${product.price}</div>

                <button onclick="addToCart(${product.id})">
                    Add to Cart
                </button>

                <button
                    onclick="viewProduct(${product.id})"
                    style="margin-top:8px; background:#333"
                >
                    View Details
                </button>
            </div>
        `;

        productList.appendChild(card);
    });
}

// Navigate to product details page
function viewProduct(productId) {
    window.location.href = `product.html?id=${productId}`;
}


// Search products using keywords
function searchProducts() {
    const keyword = document
        .getElementById("searchInput")
        .value
        .toLowerCase()
        .trim();

    const filteredProducts = products.filter(product => {
        const searchableText = `
            ${product.name}
            ${product.category}
            ${product.description}
            ${product.keywords}
        `.toLowerCase();

        const matchesKeyword = searchableText.includes(keyword);

        const matchesCategory =
            currentCategory === "All" ||
            product.category === currentCategory;

        return matchesKeyword && matchesCategory;
    });

    displayProducts(filteredProducts);
}

const searchInput = document.getElementById("searchInput");

if (searchInput) {
    searchInput.addEventListener("input", searchProducts);
}
// Filter by category
function filterCategory(category) {
    currentCategory = category;
    searchProducts();
}

// Sort products by price or name
function sortProducts() {
    const sortValue =
        document.getElementById("sortSelect").value;

    const keyword = document
        .getElementById("searchInput")
        .value
        .toLowerCase()
        .trim();

    let filteredProducts = products.filter(product => {
        const searchableText = `
            ${product.name}
            ${product.category}
            ${product.description}
            ${product.keywords}
        `.toLowerCase();

        return searchableText.includes(keyword) &&
            (currentCategory === "All" ||
             product.category === currentCategory);
    });

    if (sortValue === "low") {
        filteredProducts.sort((a, b) => a.price - b.price);
    }

    if (sortValue === "high") {
        filteredProducts.sort((a, b) => b.price - a.price);
    }

    if (sortValue === "name") {
        filteredProducts.sort((a, b) =>
            a.name.localeCompare(b.name)
        );
    }

    displayProducts(filteredProducts);
}


// Add product to the database shopping cart
async function addToCart(productId) {

    try {

        // Initial request
        let response = await fetch('../api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                product_id: productId,
                quantity: 1
            })
        });

        let result = await response.json();

        // First-time guest: ask for customer information
        if (response.status === 409 && result.needs_customer) {

            const customerName = prompt(
                'Please enter your name:'
            );

            if (!customerName || !customerName.trim()) {
                return;
            }

            const customerEmail = prompt(
                'Please enter your email address:'
            );

            if (!customerEmail || !customerEmail.trim()) {
                return;
            }

            // Send customer information and product
            response = await fetch('../api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1,
                    customer_name: customerName.trim(),
                    customer_email: customerEmail.trim()
                })
            });

            result = await response.json();
        }

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to add product.'
            );
        }

        // Update cart count
        const cartCount = document.getElementById('cartCount');

        if (cartCount) {
            cartCount.textContent = result.item_count;
        }

        alert(result.message);

    } catch (error) {

        console.error('Add to cart error:', error);

        alert(error.message || 'Unable to add product to cart.');
    }
}


// Load cart count when the page opens
async function loadCartCount() {

    try {

        const response = await fetch('../api/cart.php', {
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error('Unable to load cart.');
        }

        const result = await response.json();

        document.getElementById('cartCount').textContent =
            result.item_count;

    } catch (error) {

        console.error('Cart loading error:', error);

    }
}


// Initialize shopping cart
loadCartCount();


// Automatically load products on the homepage
if (document.getElementById("productList")) {
    loadProducts();
}

