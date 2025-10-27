// POS cart and order logic

let cart = [];

function loadProducts() {
    getProducts().then(result => {
        if (result.success) {
            displayProducts(result.products);
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    }).catch(error => {
        console.error('Error loading products:', error);
        Swal.fire('Error', 'Failed to load products', 'error');
    });
}

function displayProducts(products) {
    const container = document.getElementById('productsList');
    if (!container) return;

    container.innerHTML = '';

    products.forEach(product => {
        const productCard = document.createElement('div');
        productCard.className = 'col-md-4 mb-4';
        productCard.innerHTML = `
            <div class="card h-100">
                <img src="${product.image || 'https://via.placeholder.com/300x200?text=No+Image'}" class="card-img-top" alt="${product.name}" style="height: 200px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">${product.name}</h5>
                    <p class="card-text">₱${parseFloat(product.price).toFixed(2)}</p>
                    <div class="mt-auto">
                        <div class="input-group">
                            <input type="number" class="form-control" id="qty-${product.id}" min="1" value="1" style="max-width: 80px;">
                            <button class="btn btn-primary" onclick="addToCart(${product.id}, '${product.name.replace(/'/g, "\\'")}', ${product.price})">Add</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(productCard);
    });
}

function addToCart(id, name, price) {
    const qtyInput = document.getElementById(`qty-${id}`);
    const quantity = parseInt(qtyInput?.value) || 1;

    if (quantity <= 0) {
        Swal.fire('Error', 'Quantity must be greater than 0', 'error');
        return;
    }

    const existingItem = cart.find(item => item.id === id);
    if (existingItem) {
        existingItem.quantity += quantity;
        existingItem.total = existingItem.quantity * existingItem.price;
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            quantity: quantity,
            total: quantity * price
        });
    }

    updateCartDisplay();
}

function updateCartDisplay() {
    const cartContainer = document.getElementById('cartItems');
    if (!cartContainer) return;

    cartContainer.innerHTML = '';

    if (cart.length === 0) {
        cartContainer.innerHTML = '<p class="text-muted">Cart is empty</p>';
        updateTotal();
        return;
    }

    cart.forEach((item, index) => {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'd-flex justify-content-between align-items-center mb-2';
        itemDiv.innerHTML = `
            <div>
                <strong>${item.name}</strong><br>
                <small>₱${item.price.toFixed(2)} x ${item.quantity}</small>
            </div>
            <div class="d-flex align-items-center">
                <span class="me-2">₱${item.total.toFixed(2)}</span>
                <button class="btn btn-sm btn-danger" onclick="removeFromCart(${index})">×</button>
            </div>
        `;
        cartContainer.appendChild(itemDiv);
    });

    updateTotal();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartDisplay();
}

function updateTotal() {
    const total = cart.reduce((sum, item) => sum + item.total, 0);
    const totalElement = document.getElementById('totalAmount');
    if (totalElement) {
        totalElement.textContent = `₱${total.toFixed(2)}`;
    }
}

function clearCart() {
    cart = [];
    updateCartDisplay();
    hidePaymentSection();
}

function showPaymentSection() {
    if (cart.length === 0) {
        Swal.fire('Error', 'Cart is empty', 'error');
        return;
    }

    document.getElementById('paymentSection').style.display = 'block';
    document.getElementById('cashTendered').focus();

    // Add event listener for cash input
    document.getElementById('cashTendered').addEventListener('input', calculateChange);
}

function calculateChange() {
    const total = cart.reduce((sum, item) => sum + item.total, 0);
    const cashTendered = parseFloat(document.getElementById('cashTendered').value) || 0;
    const change = cashTendered - total;
    document.getElementById('changeAmount').value = change >= 0 ? `₱${change.toFixed(2)}` : 'Insufficient cash';
}

async function processPayment() {
    const total = cart.reduce((sum, item) => sum + item.total, 0);
    const cashTendered = parseFloat(document.getElementById('cashTendered').value) || 0;

    if (cashTendered < total) {
        Swal.fire('Error', 'Insufficient cash tendered', 'error');
        return;
    }

    try {
        const response = await addOrder(cart);
        if (response.success) {
            const change = cashTendered - total;
            Swal.fire('Success', `Order processed successfully! Order #: ${response.order_number}\nChange: ₱${change.toFixed(2)}`, 'success');
            clearCart();
            hidePaymentSection();
        } else {
            Swal.fire('Error', response.message, 'error');
        }
    } catch (error) {
        console.error('Error processing order:', error);
        Swal.fire('Error', 'Failed to process order', 'error');
    }
}

function hidePaymentSection() {
    const paymentSection = document.getElementById('paymentSection');
    if (paymentSection) {
        paymentSection.style.display = 'none';
        document.getElementById('cashTendered').value = '';
        document.getElementById('changeAmount').value = '';
    }
}


