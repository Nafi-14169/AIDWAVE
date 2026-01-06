<?php
/**
 * User Registration Page
 */

require_once '../config/db.php';
require_once '../config/session.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $blood_group = $_POST['blood_group'] ?? '';
    $role = 'User'; // Default role

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        try {
            // Check if username exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $error = 'Username or email already exists.';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert user
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password, full_name, phone, blood_group, role)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$username, $email, $hashed_password, $full_name, $phone, $blood_group, $role]);

                // Initialize user points
                $user_id = $pdo->lastInsertId();
                $stmt = $pdo->prepare("INSERT INTO user_points (user_id) VALUES (?)");
                $stmt->execute([$user_id]);

                $success = 'Registration successful! Redirecting to login page...';
            }
        } catch (PDOException $e) {
            $error = 'Registration failed. Please try again.';
        }
    }
}

$page_title = 'Register - AIDWAVE';
require_once '../includes/header.php';
?>
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-red-50 to-white">
    <div class="max-w-2xl mx-auto">
        <div class="card-white p-8">
            <div class="text-center mb-8">
                <div class="mx-auto h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-user-plus text-3xl text-red-600"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Create Your Account</h2>
                <p class="mt-2 text-sm text-gray-600">Join AIDWAVE - Emergency & Blood Support</p>
            </div>

            <?php if ($error): ?>
                <div id="errorMessage" class="hidden"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div id="successMessage" class="hidden"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form class="space-y-6" method="POST" id="registerForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-red-600"></i>Full Name *
                        </label>
                        <input id="full_name" name="full_name" type="text" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-at mr-2 text-red-600"></i>Username *
                        </label>
                        <input id="username" name="username" type="text" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2 text-red-600"></i>Email *
                        </label>
                        <input id="email" name="email" type="email" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone mr-2 text-red-600"></i>Phone
                        </label>
                        <input id="phone" name="phone" type="tel"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                    </div>
                </div>

                <div>
                    <label for="blood_group" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tint mr-2 text-red-600"></i>Blood Group
                    </label>
                    <select id="blood_group" name="blood_group"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                        <option value="">Select Blood Group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-red-600"></i>Password *
                        </label>
                        <input id="password" name="password" type="password" required minlength="6"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                        <p class="mt-1 text-xs text-gray-500">Minimum 6 characters</p>
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-red-600"></i>Confirm Password *
                        </label>
                        <input id="confirm_password" name="confirm_password" type="password" required minlength="6"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="w-full btn-red text-white py-3 px-4 rounded-lg font-semibold text-lg shadow-lg">
                        <i class="fas fa-user-plus mr-2"></i>Create Account
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-sm text-gray-600">
                        Already have an account? 
                        <a href="login.php" class="text-red-600 font-semibold hover:text-red-700 transition-colors">
                            Sign In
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
        showError(errorMsg.textContent, 'Registration Failed');
    }
    
    if (successMsg && successMsg.textContent.trim()) {
        showSuccess(successMsg.textContent, 'Registration Successful').then(() => {
            // Redirect to login page after 2 seconds
            setTimeout(function() {
                window.location.href = 'login.php';
            }, 2000);
        });
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

