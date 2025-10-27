// Product management logic

let products = [];

async function loadProducts() {
    try {
        const result = await getProducts();
        if (result.success) {
            products = result.products;
            displayProducts();
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    } catch (error) {
        console.error('Error loading products:', error);
        Swal.fire('Error', 'Failed to load products', 'error');
    }
}

function displayProducts() {
    const container = document.getElementById('productsList');
    if (container) {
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
                            <button class="btn btn-primary me-2" onclick="addToCart(${product.id}, '${product.name}', ${product.price})">Add to Cart</button>
                            ${document.querySelector('nav .navbar-brand')?.textContent.includes('Super Admin') ?
                                `<button class="btn btn-warning me-2" onclick="editProduct(${product.id})">Edit</button>
                                 <button class="btn btn-danger" onclick="deleteProduct(${product.id})">Delete</button>` : ''}
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(productCard);
        });
    }

    // Also update table view if exists
    const tableBody = document.getElementById('productsTableBody');
    if (tableBody) {
        tableBody.innerHTML = '';
        products.forEach(product => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><img src="${product.image || 'https://via.placeholder.com/50x50?text=No+Image'}" alt="${product.name}" style="width: 50px; height: 50px; object-fit: cover;"></td>
                <td>${product.name}</td>
                <td>₱${parseFloat(product.price).toFixed(2)}</td>
                <td>${product.added_by}</td>
                <td>${new Date(product.date_added).toLocaleDateString()}</td>
                <td>
                    <button class="btn btn-warning btn-sm me-2" onclick="editProduct(${product.id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="confirmDeleteProduct(${product.id})">Delete</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }
}

async function handleAddProduct() {
    const name = document.getElementById('productName').value.trim();
    const price = document.getElementById('productPrice').value;
    const image = document.getElementById('productImage').value.trim();

    if (!name || !price) {
        Swal.fire('Error', 'Please fill in all required fields', 'error');
        return;
    }

    if (parseFloat(price) <= 0) {
        Swal.fire('Error', 'Price must be greater than 0', 'error');
        return;
    }

    try {
        const result = await addProduct(name, price, image);
        if (result.success) {
            Swal.fire('Success', result.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('addProductModal')).hide();
            document.getElementById('addProductForm').reset();
            loadProducts();
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    } catch (error) {
        console.error('Error adding product:', error);
        Swal.fire('Error', 'Failed to add product', 'error');
    }
}

function editProduct(id) {
    const product = products.find(p => p.id == id);
    if (!product) return;

    document.getElementById('editProductId').value = product.id;
    document.getElementById('editProductName').value = product.name;
    document.getElementById('editProductPrice').value = product.price;
    document.getElementById('editProductImage').value = product.image || '';

    new bootstrap.Modal(document.getElementById('editProductModal')).show();
}

async function updateProduct() {
    const id = document.getElementById('editProductId').value;
    const name = document.getElementById('editProductName').value.trim();
    const price = document.getElementById('editProductPrice').value;
    const image = document.getElementById('editProductImage').value.trim();

    if (!name || !price) {
        Swal.fire('Error', 'Please fill in all required fields', 'error');
        return;
    }

    if (parseFloat(price) <= 0) {
        Swal.fire('Error', 'Price must be greater than 0', 'error');
        return;
    }

    try {
        const result = await apiRequest('update_product', { id, name, price, image }, 'POST');
        if (result.success) {
            Swal.fire('Success', result.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('editProductModal')).hide();
            loadProducts();
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    } catch (error) {
        console.error('Error updating product:', error);
        Swal.fire('Error', 'Failed to update product', 'error');
    }
}

async function confirmDeleteProduct(id) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: 'You won\'t be able to revert this!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    });

    if (result.isConfirmed) {
        await deleteProduct(id);
    }
}

async function deleteProduct(id) {
    try {
        const result = await apiRequest('delete_product', { id }, 'POST');
        if (result.success) {
            Swal.fire('Deleted!', result.message, 'success');
            loadProducts();
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    } catch (error) {
        console.error('Error deleting product:', error);
        Swal.fire('Error', 'Failed to delete product', 'error');
    }
}

// Form event listeners
document.addEventListener('DOMContentLoaded', function() {
    const addForm = document.getElementById('addProductForm');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleAddProduct();
        });
    }

    const editForm = document.getElementById('editProductForm');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            updateProduct();
        });
    }
});
