<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'login':
        handleLogin();
        break;
    case 'register':
        handleRegister();
        break;
    case 'logout':
        handleLogout();
        break;
    case 'get_products':
        handleGetProducts();
        break;
    case 'add_product':
        handleAddProduct();
        break;
    case 'update_product':
        handleUpdateProduct();
        break;
    case 'delete_product':
        handleDeleteProduct();
        break;
    case 'get_orders':
        handleGetOrders();
        break;
    case 'add_order':
        handleAddOrder();
        break;
    case 'get_users':
        handleGetUsers();
        break;
    case 'update_user_status':
        handleUpdateUserStatus();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function handleLogin() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username and password are required']);
        return;
    }

    $stmt = $pdo->prepare("SELECT id, username, password_hash, full_name, role, status FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
        return;
    }

    if ($user['status'] !== 'active') {
        echo json_encode(['success' => false, 'message' => 'Account is suspended']);
        return;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];

    echo json_encode(['success' => true, 'message' => 'Login successful', 'role' => $user['role']]);
}

function handleRegister() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';
    $fullName = trim($data['full_name'] ?? '');

    if (empty($username) || empty($password) || empty($confirmPassword) || empty($fullName)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        return;
    }

    if (strlen($password) < 8) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long']);
        return;
    }

    if ($password !== $confirmPassword) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
        return;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        return;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, role, status, date_added) VALUES (?, ?, ?, 'admin', 'active', NOW())");
    $stmt->execute([$username, $passwordHash, $fullName]);

    echo json_encode(['success' => true, 'message' => 'Registration successful']);
}

function handleLogout() {
    session_start();
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Logout successful']);
}

function handleGetProducts() {
    global $pdo;
    $stmt = $pdo->query("SELECT id, name, price, image, added_by, date_added FROM products ORDER BY date_added DESC");
    $products = $stmt->fetchAll();
    echo json_encode(['success' => true, 'products' => $products]);
}

function handleAddProduct() {
    global $pdo;
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $name = trim($data['name'] ?? '');
    $price = $data['price'] ?? '';
    $image = $data['image'] ?? '';

    if (empty($name) || empty($price)) {
        echo json_encode(['success' => false, 'message' => 'Name and price are required']);
        return;
    }

    if (!is_numeric($price) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid price']);
        return;
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, price, image, added_by, date_added) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$name, $price, $image, $_SESSION['username']]);

    echo json_encode(['success' => true, 'message' => 'Product added successfully']);
}

function handleUpdateProduct() {
    global $pdo;
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? '';
    $name = trim($data['name'] ?? '');
    $price = $data['price'] ?? '';
    $image = $data['image'] ?? '';

    if (empty($id) || empty($name) || empty($price)) {
        echo json_encode(['success' => false, 'message' => 'ID, name, and price are required']);
        return;
    }

    if (!is_numeric($price) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid price']);
        return;
    }

    $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, image = ? WHERE id = ?");
    $stmt->execute([$name, $price, $image, $id]);

    echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
}

function handleDeleteProduct() {
    global $pdo;
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Product ID is required']);
        return;
    }

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
}

function handleGetOrders() {
    global $pdo;
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    $startDate = $_GET['start_date'] ?? '';
    $endDate = $_GET['end_date'] ?? '';

    $query = "SELECT id, order_number, product_id, product_name, quantity, total_price, ordered_by, date_added FROM orders WHERE 1=1";
    $params = [];

    if ($_SESSION['role'] === 'admin') {
        $query .= " AND ordered_by = ?";
        $params[] = $_SESSION['username'];
    }

    if (!empty($startDate)) {
        $query .= " AND DATE(date_added) >= ?";
        $params[] = $startDate;
    }

    if (!empty($endDate)) {
        $query .= " AND DATE(date_added) <= ?";
        $params[] = $endDate;
    }

    $query .= " ORDER BY date_added DESC";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();

    $total = array_sum(array_column($orders, 'total_price'));

    echo json_encode(['success' => true, 'orders' => $orders, 'total' => $total]);
}

function handleAddOrder() {
    global $pdo;
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $cart = $data['cart'] ?? [];

    if (empty($cart)) {
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
        return;
    }

    $orderNumber = 'ORD-' . time() . '-' . rand(1000, 9999);

    foreach ($cart as $item) {
        $stmt = $pdo->prepare("INSERT INTO orders (order_number, product_id, product_name, quantity, total_price, ordered_by, date_added) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([
            $orderNumber,
            $item['id'],
            $item['name'],
            $item['quantity'],
            $item['total'],
            $_SESSION['username']
        ]);
    }

    echo json_encode(['success' => true, 'message' => 'Order saved successfully', 'order_number' => $orderNumber]);
}

function handleGetUsers() {
    global $pdo;
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    $stmt = $pdo->query("SELECT id, username, full_name, role, status, date_added FROM users WHERE role IN ('admin', 'superadmin') ORDER BY date_added DESC");
    $users = $stmt->fetchAll();
    echo json_encode(['success' => true, 'users' => $users]);
}

function handleUpdateUserStatus() {
    global $pdo;
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? '';
    $status = $data['status'] ?? '';

    if (empty($id) || !in_array($status, ['active', 'suspended'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        return;
    }

    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'admin'");
    $stmt->execute([$status, $id]);

    echo json_encode(['success' => true, 'message' => 'User status updated successfully']);
}
?>
