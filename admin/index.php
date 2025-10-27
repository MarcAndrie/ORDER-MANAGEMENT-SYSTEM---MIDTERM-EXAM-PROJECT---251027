<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'superadmin'])) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">POS System - Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="products.php">Products</a>
                <a class="nav-link" href="reports.php">Reports</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Products</h5>
                    </div>
                    <div class="card-body">
                        <div id="productsList" class="row">
                            <!-- Products will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Cart</h5>
                    </div>
                    <div class="card-body">
                        <div id="cartItems">
                            <!-- Cart items will be displayed here -->
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong id="totalAmount">₱0.00</strong>
                        </div>
                        <div id="paymentSection" style="display: none;">
                            <hr>
                            <div class="mb-3">
                                <label for="cashTendered" class="form-label">Cash Tendered</label>
                                <input type="number" step="0.01" class="form-control" id="cashTendered" min="0" placeholder="Enter cash amount">
                            </div>
                            <div class="mb-3">
                                <label for="changeAmount" class="form-label">Change</label>
                                <input type="text" class="form-control" id="changeAmount" readonly>
                            </div>
                            <button class="btn btn-success w-100" onclick="processPayment()">Complete Payment</button>
                        </div>
                        <button class="btn btn-primary w-100 mt-3" onclick="showPaymentSection()">Checkout</button>
                        <button class="btn btn-secondary w-100 mt-2" onclick="clearCart()">Clear Cart</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="totalAmountModal" class="form-label">Total Amount</label>
                        <input type="text" class="form-control" id="totalAmountModal" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="cashTendered" class="form-label">Cash Tendered</label>
                        <input type="number" step="0.01" class="form-control" id="cashTendered" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="changeAmount" class="form-label">Change</label>
                        <input type="text" class="form-control" id="changeAmount" readonly>
                    </div>
                    <button type="button" class="btn btn-success w-100" onclick="processPayment()">Complete Payment</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/api.js"></script>
    <script src="../assets/js/pos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load products on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
        });
    </script>
</body>
</html>
