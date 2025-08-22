document.addEventListener('DOMContentLoaded', function() {
    const cartItemsContainer = document.getElementById('cartItemsContainer');
    const cartTotalElement = document.getElementById('cartTotal');

    function fetchCartItems() {
        fetch('fetch_cart.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let total = 0;
                    cartItemsContainer.innerHTML = '';
                    data.items.forEach(item => {
                        const itemElement = document.createElement('div');
                        itemElement.classList.add('cart-item');
                        itemElement.innerHTML = `
                            <img src="${item.image_url}" alt="${item.productName}" class="product-img">
                            <div class="product-details">
                                <h3>${item.productName}</h3>
                                <p>Price: $${item.price}</p>
                                <label for="quantity-${item.productId}">Quantity:</label>
                                <input type="number" id="quantity-${item.productId}" name="quantity" value="${item.qnt}" min="1" class="quantity-input" onchange="updateItemTotal(${item.productId}, ${item.price})">
                                <p id="total-${item.productId}">Total: $${item.totPrice}</p>
                                <button style="background-color: #333d29 ;color: #9B8059" class="delete-btn" data-product-id="${item.productId}">Delete</button>
                            </div>
                        `;
                        cartItemsContainer.appendChild(itemElement);
                        total += parseFloat(item.totPrice);
                    });
                    cartTotalElement.textContent = `Cart Total: $${total.toFixed(2)}`;
                } else {
                    console.error('Failed to fetch cart items');
                }
            })
            .catch(error => console.error('Error fetching cart items:', error));
    }

    function handleDeleteButtonClick(event) {
        if (event.target.classList.contains('delete-btn')) {
            const productId = event.target.getAttribute('data-product-id');

            fetch('delete_cart_item.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ productId: productId })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the item from the DOM immediately
                        event.target.closest('.cart-item').remove();
                        // Update the total cart value
                        updateCartTotal();
                    } else {
                        console.error('Failed to delete item');
                    }
                })
                .catch(error => console.error('Error deleting item:', error));
        }
    }



    function updateItemTotal(productId, price) {
        const quantity = document.getElementById(`quantity-${productId}`).value;
        const totalElement = document.getElementById(`total-${productId}`);
        const total = (quantity * price).toFixed(2);
        totalElement.textContent = `Total: $${total}`;

        // Optionally, update the total cart value
        let newTotal = 0;
        document.querySelectorAll('.cart-item').forEach(item => {
            const itemPrice = parseFloat(item.querySelector('.quantity-input').value) * parseFloat(item.querySelector('.product-details p').textContent.replace('Price: $', ''));
            newTotal += itemPrice;
        });
        cartTotalElement.textContent = `Cart Total: $${newTotal.toFixed(2)}`;
    }

    // Attach event listener to handle delete button click
    cartItemsContainer.addEventListener('click', handleDeleteButtonClick);

    // Initial fetch of cart items
    fetchCartItems();
});

function addittionToCart(productId) {
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            productId: productId,
            quantity: 1
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Product added to cart!');
            } else {
                alert('Failed to add product to cart.');
            }
        })
        .catch(error => console.error('Error adding product to cart:', error));
}


//////////////////////////////////////////////
document.addEventListener('DOMContentLoaded', function () {
    const proceedToCheckoutBtn = document.querySelector('.checkout-btn');

    proceedToCheckoutBtn.addEventListener('click', function () {
        // Fetch all cart items with their updated quantities
        const cartItems = Array.from(document.querySelectorAll('.cart-item')).map(item => {
            const productId = item.querySelector('.delete-btn').getAttribute('data-product-id');
            const quantity = item.querySelector('.quantity-input').value;
            const price = parseFloat(item.querySelector('.product-details p').textContent.replace('Price: $', ''));

            return { productId, quantity, price };
        });

        fetch('processCheckout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ cartItems: cartItems })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                } else {
                    alert('Checkout failed. Please try again.');
                }
            })
            .catch(error => console.error('Error during checkout:', error));
    });
});

///
function updateItemTotal(productId, price) {
    const quantityInput = document.getElementById(`quantity-${productId}`);
    const newQuantity = quantityInput.value;
    const newTotal = (newQuantity * price).toFixed(2);

    const totalElement = document.getElementById(`total-${productId}`);
    totalElement.textContent = `Total: $${newTotal}`;

    updateCartTotal();
}

function updateCartTotal() {
    let total = 0;
    document.querySelectorAll('.cart-item').forEach(item => {
        const totalElement = item.querySelector('[id^="total-"]');
        total += parseFloat(totalElement.textContent.replace('Total: $', ''));
    });
    const cartTotalElement = document.getElementById('cartTotal');
    cartTotalElement.textContent = `Cart Total: $${total.toFixed(2)}`;
}
//

