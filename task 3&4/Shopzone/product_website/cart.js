
// Load shopping cart
async function loadCart() {

    const cartItems = document.getElementById('cartItems');
    const cartMessage = document.getElementById('cartMessage');

    try {

        const response = await fetch('../api/cart-details.php', {
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error('Failed to load shopping cart.');
        }

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message);
        }

        // Update cart count
        document.getElementById('cartCount').textContent =
            data.item_count;

        document.getElementById('totalItems').textContent =
            data.item_count;

        document.getElementById('cartTotal').textContent =
            '$' + Number(data.total).toFixed(2);

        cartItems.innerHTML = '';

        // Check whether the cart is empty
        if (data.items.length === 0) {

            cartMessage.textContent = '';

            cartItems.innerHTML = `
                <div class="empty-cart">
                    <h2>Your cart is empty!</h2>

                    <p>You haven't added any products yet.</p>

                    <a href="index.html" class="continue-btn">
                        Start Shopping
                    </a>
                </div>
            `;

            return;
        }

        cartMessage.textContent =
            `You have ${data.item_count} item(s) in your cart.`;

        // Display cart products
        data.items.forEach(item => {

            const image = item.image
                ? `../${item.image}`
                : 'https://placehold.co/500x400?text=No+Image';

            const cartItem = document.createElement('div');

            cartItem.className = 'cart-item';

            cartItem.innerHTML = `
                <img
                    src="${image}"
                    alt="Product image"
                >

                <div class="cart-item-info">

                    <h3></h3>

                    <p>
                        Price: $${Number(item.price).toFixed(2)}
                    </p>

                    <p>
                        Quantity: ${item.quantity}
                    </p>

                    <p>
                        Subtotal:
                        <strong>
                            $${Number(item.subtotal).toFixed(2)}
                        </strong>
                    </p>

                </div>

                <button
                    class="remove-btn"
                    onclick="removeCartItem(${item.cart_item_id})"
                >
                    Remove
                </button>
            `;

            // Safely display product name
            cartItem.querySelector('h3').textContent = item.name;

            cartItems.appendChild(cartItem);

        });

    } catch (error) {

        console.error('Cart error:', error);

        cartMessage.textContent = error.message;

    }
}


// Remove product from cart
async function removeCartItem(cartItemId) {

    if (!confirm('Are you sure you want to remove this product?')) {
        return;
    }

    try {

        const response = await fetch('../api/remove-cart-item.php', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json'
            },

            credentials: 'same-origin',

            body: JSON.stringify({
                cart_item_id: cartItemId
            })

        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Unable to remove product.');
        }

        alert(result.message);

        // Refresh cart display
        await loadCart();

    } catch (error) {

        console.error(error);

        alert(error.message);

    }
}


// Load cart when page opens
document.addEventListener('DOMContentLoaded', loadCart);
