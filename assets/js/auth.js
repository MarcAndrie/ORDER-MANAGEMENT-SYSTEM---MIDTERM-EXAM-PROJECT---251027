// Authentication logic for login and registration

document.addEventListener('DOMContentLoaded', function() {
    // Login form handler
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;

            if (!username || !password) {
                Swal.fire('Error', 'Please fill in all fields', 'error');
                return;
            }

            try {
                const result = await login(username, password);

                if (result.success) {
                    Swal.fire('Success', 'Login successful!', 'success').then(() => {
                        if (result.role === 'superadmin') {
                            window.location.href = 'superadmin/index.php';
                        } else {
                            window.location.href = 'admin/index.php';
                        }
                    });
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (error) {
                console.error('Login error:', error);
                Swal.fire('Error', 'An error occurred during login', 'error');
            }
        });
    }

    // Registration form handler
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const username = document.getElementById('username').value.trim();
            const fullName = document.getElementById('full_name').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (!username || !fullName || !password || !confirmPassword) {
                Swal.fire('Error', 'Please fill in all fields', 'error');
                return;
            }

            if (password.length < 8) {
                Swal.fire('Error', 'Password must be at least 8 characters long', 'error');
                return;
            }

            if (password !== confirmPassword) {
                Swal.fire('Error', 'Passwords do not match', 'error');
                return;
            }

            try {
                const result = await register(username, fullName, password, confirmPassword);

                if (result.success) {
                    Swal.fire('Success', result.message, 'success').then(() => {
                        window.location.href = 'superadmin/manage_users.php';
                    });
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (error) {
                console.error('Registration error:', error);
                Swal.fire('Error', 'An error occurred during registration', 'error');
            }
        });
    }
});
