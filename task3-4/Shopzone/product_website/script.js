
// ==========================================
// API CONFIGURATION
// ==========================================

let products = [];

const API_BASE = '../../api';


// ==========================================
// SHOPPING CART
// ==========================================

let cart = [];


// ==========================================
// CURRENT CATEGORY
// ==========================================

let currentCategory = "All";


// ==========================================
// LOAD PRODUCTS FROM DATABASE
// ==========================================

async function loadProducts() {
    try {
        const response = await fetch(`${API_BASE}/products.php`);

        if (!response.ok) {
            throw new Error('Failed to load products');
        }

        products = await response.json();

        // Convert database values into frontend types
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

        // Display products only on homepage
        if (document.getElementById("productList")) {
            const input = document.getElementById("searchInput");
            if (input) input.value = new URLSearchParams(location.search).get("q") || "";
            searchProducts();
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


// ==========================================
// DISPLAY PRODUCTS
// ==========================================

function displayProducts(productArray) {

    const productList = document.getElementById("productList");
    const resultCount = document.getElementById("resultCount");

    if (!productList) {
        return;
    }

    productList.innerHTML = "";

    // Update result count
    if (resultCount) {
        resultCount.textContent =
            `Showing ${productArray.length} product(s)`;
    }

    // No products found
    if (productArray.length === 0) {
        productList.innerHTML =
            '<div class="no-products">No products found.</div>';

        return;
    }

    // Create product cards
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

                <div class="price">
                    $${product.price}
                </div>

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


// ==========================================
// VIEW PRODUCT DETAILS
// ==========================================

function viewProduct(productId) {

    window.location.href =
        `product.html?id=${productId}`;
}


// ==========================================
// SEARCH PRODUCTS
// ==========================================

function searchProducts() {

    const searchInput = document.getElementById("searchInput");

    const keyword = searchInput
        ? searchInput.value.toLowerCase().trim()
        : '';

    const filteredProducts = products.filter(product => {

        const searchableText = `
            ${product.name}
            ${product.category}
            ${product.description}
            ${product.keywords}
        `.toLowerCase();

        const matchesKeyword =
            searchableText.includes(keyword);

        const matchesCategory =
            currentCategory === "All" ||
            product.category === currentCategory;

        return matchesKeyword && matchesCategory;
    });

    displayProducts(filteredProducts);
}


// Search input event
const searchInput = document.getElementById("searchInput");

if (searchInput) {
    searchInput.addEventListener("input", searchProducts);
}


// ==========================================
// FILTER PRODUCTS BY CATEGORY
// ==========================================

function filterCategory(category) {

    currentCategory = category;

    searchProducts();
}


// ==========================================
// SORT PRODUCTS
// ==========================================

function sortProducts() {

    const sortSelect = document.getElementById("sortSelect");

    if (!sortSelect) {
        return;
    }

    const sortValue = sortSelect.value;

    const searchInput = document.getElementById("searchInput");

    const keyword = searchInput
        ? searchInput.value.toLowerCase().trim()
        : '';

    let filteredProducts = products.filter(product => {

        const searchableText = `
            ${product.name}
            ${product.category}
            ${product.description}
            ${product.keywords}
        `.toLowerCase();

        return searchableText.includes(keyword) &&
            (
                currentCategory === "All" ||
                product.category === currentCategory
            );
    });

    // Lowest price first
    if (sortValue === "low") {

        filteredProducts.sort(
            (a, b) => a.price - b.price
        );
    }

    // Highest price first
    if (sortValue === "high") {

        filteredProducts.sort(
            (a, b) => b.price - a.price
        );
    }

    // Alphabetical order
    if (sortValue === "name") {

        filteredProducts.sort(
            (a, b) => a.name.localeCompare(b.name)
        );
    }

    displayProducts(filteredProducts);
}


// ==========================================
// CUSTOMER INFORMATION MODAL
// ==========================================

function showCustomerModal() {

    return new Promise((resolve) => {

        const modal = document.createElement("div");

        modal.className = "customer-modal-overlay";

        modal.innerHTML = `
            <div class="customer-modal">

                <div class="customer-modal-header">
                    <h2>Fashion Center</h2>
                    <button type="button" class="modal-close">&times;</button>
                </div>

                <div class="customer-modal-body">

                    <h3>Customer Information</h3>

                    <p>
                        Please enter your information
                        before adding products to your cart.
                    </p>

                    <form id="customerInfoForm">

                        <label for="modalCustomerName">
                            Full Name
                        </label>

                        <input
                            type="text"
                            id="modalCustomerName"
                            placeholder="Enter your full name"
                            required
                        >

                        <label for="modalCustomerEmail">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="modalCustomerEmail"
                            placeholder="Enter your email"
                            required
                        >

                        <p id="customerModalError"></p>

                        <button type="submit" class="modal-submit">
                            Continue
                        </button>

                        <button type="button" class="modal-cancel">
                            Cancel
                        </button>

                    </form>

                </div>

            </div>
        `;

        document.body.appendChild(modal);

        const form = modal.querySelector("#customerInfoForm");
        const closeButton = modal.querySelector(".modal-close");
        const cancelButton = modal.querySelector(".modal-cancel");
        const errorMessage = modal.querySelector("#customerModalError");

        function closeModal(data = null) {
            modal.remove();
            resolve(data);
        }

        closeButton.addEventListener("click", () => {
            closeModal();
        });

        cancelButton.addEventListener("click", () => {
            closeModal();
        });

        modal.addEventListener("click", (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        form.addEventListener("submit", (event) => {

            event.preventDefault();

            const name = modal.querySelector(
                "#modalCustomerName"
            ).value.trim();

            const email = modal.querySelector(
                "#modalCustomerEmail"
            ).value.trim();

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!name) {
                errorMessage.textContent =
                    "Please enter your name.";
                return;
            }

            if (!emailPattern.test(email)) {
                errorMessage.textContent =
                    "Please enter a valid email address.";
                return;
            }
            // Save customer information for checkout
            localStorage.setItem("fashionCenterCustomer", JSON.stringify({
                name: name,
                email: email
            }));
            closeModal({
                name: name,
                email: email
            });

        });

    });
}

// ==========================================
// ADD PRODUCT TO SHOPPING CART
// ==========================================

async function addToCart(productId) {

    try {
        let response = await fetch(
            `${API_BASE}/cart.php`,
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            }
        );

        let result = await response.json();

        // First-time guest
        if (response.status === 409 && result.needs_customer) {

            // Show custom modal
            const customer = await showCustomerModal();

            // Customer cancelled
            if (!customer) {
                return;
            }

            // Create guest cart and add product
            response = await fetch(
                `${API_BASE}/cart.php`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1,
                        customer_name: customer.name,
                        customer_email: customer.email
                    })
                }
            );

            result = await response.json();
        }

        // Check response
        if (!response.ok || !result.success) {
            throw new Error(
                result.message ||
                'Unable to add product to cart.'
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

        alert(
            error.message ||
            'Unable to add product to cart.'
        );

    }
}




// ==========================================
// LOAD SHOPPING CART COUNT
// ==========================================

async function loadCartCount() {

    try {

        const response = await fetch(`${API_BASE}/cart.php`, {

            credentials: 'same-origin'

        });

        if (!response.ok) {

            throw new Error('Unable to load cart.');
        }

        const result = await response.json();

        const cartCount = document.getElementById('cartCount');

        if (cartCount) {

            cartCount.textContent = result.item_count;
        }


    } catch (error) {

        console.error('Cart loading error:', error);
    }
}


// ==========================================
// INITIALIZE SHOPPING CART
// ==========================================

loadCartCount();


// ==========================================
// LOAD PRODUCTS ON HOMEPAGE
// ==========================================

if (document.getElementById("productList")) {

    loadProducts();
}
