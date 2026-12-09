
const checkoutItems = document.getElementById('checkoutItems');
const checkoutTotal = document.getElementById('checkoutTotal');
const checkoutForm = document.getElementById('checkoutForm');
const checkoutMessage = document.getElementById('checkoutMessage');
const placeOrderButton = document.getElementById('placeOrderButton');

let cartIsEmpty = false;

function formatPrice(price) {
    return Number(price).toLocaleString('en-US') + ' VND';
}
// ==========================================
// AUTO-FILL CUSTOMER INFORMATION
// ==========================================
function prefillCustomerInformation() {

    const savedCustomer = localStorage.getItem(
        "fashionCenterCustomer"
    );

    if (!savedCustomer) {
        return;
    }

    try {

        const customer = JSON.parse(savedCustomer);

        document.getElementById("customerName").value =
            customer.name || "";

        document.getElementById("customerEmail").value =
            customer.email || "";

    } catch (error) {

        console.error(
            "Unable to load customer information:",
            error
        );

    }
}

// Fill customer information when checkout opens
prefillCustomerInformation();


async function loadCheckoutCart() {
    try {
        const response = await fetch('../../api/cart-details.php');
        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Could not load your cart.');
        }

        if (!data.items || data.items.length === 0) {
            cartIsEmpty = true;
            checkoutItems.textContent = 'Your cart is empty.';
            checkoutTotal.textContent = formatPrice(0);
            placeOrderButton.disabled = true;
            return;
        }

        let total = 0;
        checkoutItems.innerHTML = '';

        data.items.forEach(item => {
            const name = item.name || item.product_name || 'Product';
            const quantity = Number(item.quantity);
            const price = Number(item.price);
            const subtotal = item.subtotal !== undefined
                ? Number(item.subtotal)
                : price * quantity;

            total += subtotal;

            const row = document.createElement('div');
            row.className = 'checkout-item';

            const productInfo = document.createElement('span');
            productInfo.textContent = `${name} × ${quantity}`;

            const productPrice = document.createElement('strong');
            productPrice.textContent = formatPrice(subtotal);

            row.appendChild(productInfo);
            row.appendChild(productPrice);
            checkoutItems.appendChild(row);
        });

        checkoutTotal.textContent = formatPrice(total);

    } catch (error) {
        checkoutItems.textContent = error.message;
        placeOrderButton.disabled = true;
    }
}

checkoutForm.addEventListener('submit', async function(event) {
    event.preventDefault();

    if (cartIsEmpty) {
        checkoutMessage.textContent = 'Your cart is empty.';
        return;
    }

    const customerName =
        document.getElementById('customerName').value.trim();

    const customerEmail =
        document.getElementById('customerEmail').value.trim();

    const customerAddress =
        document.getElementById('customerAddress').value.trim();

    checkoutMessage.textContent = '';
    placeOrderButton.disabled = true;
    placeOrderButton.textContent = 'Processing...';

    try {
        const response = await fetch('../../api/checkout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                customer_name: customerName,
                customer_email: customerEmail,
                customer_address: customerAddress
            })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Checkout failed.');
        }

        alert(
            `Order placed successfully!\nYour order ID is #${data.order_id}`
        );

        window.location.href = 'index.html';

    } catch (error) {
        checkoutMessage.textContent = error.message;
        placeOrderButton.disabled = false;
        placeOrderButton.textContent = 'Place Order';
    }
});

loadCheckoutCart();
