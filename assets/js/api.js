// API helper functions for Fetch API calls

const API_BASE = window.location.pathname.includes('/admin/') || window.location.pathname.includes('/superadmin/') || window.location.pathname.includes('/root/') ? '../api.php' : 'api.php';

async function apiRequest(action, data = {}, method = 'GET') {
    const url = `${API_BASE}?action=${action}`;
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        },
    };

    if (method !== 'GET') {
        options.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(url, options);
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API request failed:', error);
        throw error;
    }
}

// Authentication API calls
async function login(username, password) {
    return await apiRequest('login', { username, password }, 'POST');
}

async function register(username, full_name, password, confirm_password) {
    return await apiRequest('register', { username, full_name, password, confirm_password }, 'POST');
}

async function logout() {
    return await apiRequest('logout', {}, 'POST');
}

// Product API calls
async function getProducts() {
    return await apiRequest('get_products');
}

async function addProduct(name, price, image) {
    return await apiRequest('add_product', { name, price, image }, 'POST');
}

async function updateProduct(id, name, price, image) {
    return await apiRequest('update_product', { id, name, price, image }, 'POST');
}

async function deleteProduct(id) {
    return await apiRequest('delete_product', { id }, 'POST');
}

// Order API calls
async function getOrders(startDate = '', endDate = '') {
    const params = new URLSearchParams();
    params.append('action', 'get_orders');
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);

    const response = await fetch(`${API_BASE}?${params}`);
    return await response.json();
}

async function addOrder(cart) {
    return await apiRequest('add_order', { cart }, 'POST');
}

// User API calls
async function getUsers() {
    return await apiRequest('get_users');
}

async function updateUserStatus(id, status) {
    return await apiRequest('update_user_status', { id, status }, 'POST');
}
