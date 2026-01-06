<?php
/**
 * User Login Page
 */

require_once '../config/db.php';
require_once '../config/session.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: /blood-system/dashboard/user.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, email, password, role, full_name FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();

            if ($user) {
                // Verify password
                if (password_verify($password, $user['password'])) {
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['full_name'] = $user['full_name'];

                    $success = 'Login successful! Redirecting...';
                    // Redirect based on role
                    if ($user['role'] === 'Admin') {
                        header('Location: /blood-system/dashboard/admin.php');
                    } elseif ($user['role'] === 'Volunteer') {
                        header('Location: /blood-system/dashboard/volunteer.php');
                    } else {
                        header('Location: /blood-system/dashboard/user.php');
                    }
                    exit;
                } else {
                    $error = 'Invalid password. Please check your password and try again.';
                }
            } else {
                $error = 'User not found. Please check your username/email.';
            }
        } catch (PDOException $e) {
            $error = 'Login failed: ' . $e->getMessage();
        }
    }
}

$page_title = 'Login - AIDWAVE';
require_once '../includes/header.php';
?>
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-red-50 to-white">
    <div class="max-w-md w-full">
        <div class="card-white p-8">
            <div class="text-center mb-8">
                <div class="mx-auto h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-heartbeat text-3xl text-red-600"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Sign In</h2>
                <p class="mt-2 text-sm text-gray-600">Welcome back to AIDWAVE</p>
            </div>

            <?php if ($error): ?>
                <div id="errorMessage" class="hidden"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div id="successMessage" class="hidden"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form class="space-y-6" method="POST" id="loginForm">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-red-600"></i>Username or Email
                    </label>
                    <input id="username" name="username" type="text" required autofocus
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-red-600"></i>Password
                    </label>
                    <input id="password" name="password" type="password" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                </div>

                <div>
                    <button type="submit"
                        class="w-full btn-red text-white py-3 px-4 rounded-lg font-semibold text-lg shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-sm text-gray-600">
                        Don't have an account? 
                        <a href="register.php" class="text-red-600 font-semibold hover:text-red-700 transition-colors">
                            Register Now
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const errorMsg = document.getElementById('errorMessage');
    const successMsg = document.getElementById('successMessage');
    
    if (errorMsg && errorMsg.textContent.trim()) {
        showError(errorMsg.textContent, 'Login Failed');
    }
    
    if (successMsg && successMsg.textContent.trim()) {
        showSuccess(successMsg.textContent, 'Success');
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

