<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Super Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">POS System - Super Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">POS</a>
                <a class="nav-link" href="reports.php">Reports</a>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>User Management</h5>
                <a href="../register.php" class="btn btn-primary">Add New Admin</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="usersTable">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Date Added</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <!-- Users will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/api.js"></script>
    <script src="../assets/js/manage_users.js"></script>
    <script>
        async function loadUsers() {
            try {
                const response = await fetch('../api.php?action=get_users');
                const data = await response.json();

                if (data.success) {
                    const tbody = document.getElementById('usersTableBody');
                    tbody.innerHTML = '';

                    data.users.forEach(user => {
                        const statusBadge = user.status === 'active' ? 
                            '<span class="badge bg-success">Active</span>' : 
                            '<span class="badge bg-danger">Suspended</span>';

                        const actionButton = user.status === 'active' ? 
                            `<button class="btn btn-warning btn-sm" onclick="updateUserStatus(${user.id}, 'suspended')">Suspend</button>` : 
                            `<button class="btn btn-success btn-sm" onclick="updateUserStatus(${user.id}, 'active')">Activate</button>`;

                        tbody.innerHTML += `
                            <tr>
                                <td>${user.username}</td>
                                <td>${user.full_name}</td>
                                <td>${user.role}</td>
                                <td>${statusBadge}</td>
                                <td>${new Date(user.date_added).toLocaleDateString()}</td>
                                <td>${actionButton}</td>
                            </tr>
                        `;
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            } catch (error) {
                console.error('Error loading users:', error);
                Swal.fire('Error', 'Failed to load users', 'error');
            }
        }

        async function updateUserStatus(userId, status) {
            const action = status === 'suspended' ? 'suspend' : 'activate';
            const result = await Swal.fire({
                title: `Are you sure you want to ${action} this user?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No'
            });

            if (result.isConfirmed) {
                try {
                    const response = await fetch('../api.php?action=update_user_status', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: userId, status: status })
                    });
                    const data = await response.json();

                    if (data.success) {
                        Swal.fire('Success', data.message, 'success');
                        loadUsers();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                } catch (error) {
                    console.error('Error updating user status:', error);
                    Swal.fire('Error', 'Failed to update user status', 'error');
                }
            }
        }

        // Load users on page load
        document.addEventListener('DOMContentLoaded', loadUsers);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
