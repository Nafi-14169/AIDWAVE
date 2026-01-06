<?php
/**
 * User Profile - View and Edit Profile
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'My Profile';
require_once '../includes/header.php';

$user_id = getUserId();
$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $blood_group = $_POST['blood_group'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $address = trim($_POST['address'] ?? '');
    
    // Validation
    if (empty($full_name) || empty($email)) {
        $error = 'Full name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        try {
            // Check if email is already taken by another user
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                $error = 'Email is already taken by another user.';
            } else {
                // Check if phone is already taken by another user
                if (!empty($phone)) {
                    $stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ? AND id != ?");
                    $stmt->execute([$phone, $user_id]);
                    if ($stmt->fetch()) {
                        $error = 'Phone number is already taken by another user.';
                    }
                }
                
                if (empty($error)) {
                    // Update user profile
                    $stmt = $pdo->prepare("
                        UPDATE users 
                        SET full_name = ?, email = ?, phone = ?, blood_group = ?, gender = ?, dob = ?, address = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$full_name, $email, $phone ?: null, $blood_group ?: null, $gender ?: null, $dob ?: null, $address ?: null, $user_id]);
                    
                    // Update session
                    $_SESSION['full_name'] = $full_name;
                    
                    $success = 'Profile updated successfully!';
                }
            }
        } catch (PDOException $e) {
            $error = 'Failed to update profile: ' . $e->getMessage();
        }
    }
}

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Check if user is a volunteer
$is_volunteer = false;
try {
    $stmt = $pdo->prepare("SELECT status FROM volunteers WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $volunteer_status = $stmt->fetch();
    if ($volunteer_status) {
        if (isset($volunteer_status['status'])) {
            $is_volunteer = $volunteer_status['status'] === 'Approved';
        } else {
            $is_volunteer = true;
        }
    }
} catch (PDOException $e) {
    try {
        $stmt = $pdo->prepare("SELECT id FROM volunteers WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $is_volunteer = $stmt->fetch() !== false;
    } catch (PDOException $e2) {
        $is_volunteer = false;
    }
}

// Check if user is a donor (has donated blood)
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM blood_donations WHERE user_id = ?");
$stmt->execute([$user_id]);
$donation_result = $stmt->fetch();
$donation_count = $donation_result['count'] ?? 0;
$is_donor = $donation_count > 0;

// Check event participation badges
$is_event_participant = false;
$is_event_volunteer = false;
try {
    // Check for participant badge (completed events as participant)
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM event_participants WHERE user_id = ? AND participation_type = 'Participant' AND status IN ('Approved', 'Completed')");
    $stmt->execute([$user_id]);
    $participant_result = $stmt->fetch();
    $is_event_participant = ($participant_result['count'] ?? 0) > 0;
    
    // Check for event volunteer badge (completed events as volunteer)
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM event_participants WHERE user_id = ? AND participation_type = 'Volunteer' AND status IN ('Approved', 'Completed')");
    $stmt->execute([$user_id]);
    $volunteer_result = $stmt->fetch();
    $is_event_volunteer = ($volunteer_result['count'] ?? 0) > 0;
} catch (PDOException $e) {
    // Table might not exist yet
    $is_event_participant = false;
    $is_event_volunteer = false;
}

// Get total donations count
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM blood_donations WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_donations = $stmt->fetch()['count'] ?? 0;

// Get user points
$stmt = $pdo->prepare("SELECT * FROM user_points WHERE user_id = ?");
$stmt->execute([$user_id]);
$points = $stmt->fetch();
$total_points = $points['total_points'] ?? 0;
?>

<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-user-circle text-red-600 mr-3"></i>My Profile
            </h1>
            <p class="mt-2 text-sm text-gray-600">View and update your profile information</p>
        </div>

        <?php if ($error): ?>
            <div id="errorMessage" class="hidden"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div id="successMessage" class="hidden"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Profile Info Card -->
            <div class="lg:col-span-1">
                <div class="card-white p-6">
                    <div class="text-center">
                        <div class="mx-auto h-24 w-24 bg-gradient-to-br from-red-100 to-red-200 rounded-full flex items-center justify-center mb-4 border-4 border-white shadow-lg">
                            <span class="text-4xl font-bold text-red-600">
                                <?php echo strtoupper(substr($user['full_name'] ?? 'U', 0, 1)); ?>
                            </span>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-900"><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></h2>
                        <p class="text-sm text-gray-500">@<?php echo htmlspecialchars($user['username'] ?? 'username'); ?></p>
                        
                        <!-- Badges -->
                        <div class="mt-4 flex flex-wrap justify-center gap-2">
                            <?php if ($is_volunteer): ?>
                                <span class="badge-volunteer inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-award mr-1"></i>Volunteer Badge
                                </span>
                            <?php endif; ?>
                            <?php if ($is_donor): ?>
                                <span class="badge-red inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-heartbeat mr-1"></i>Donor Badge
                                </span>
                            <?php endif; ?>
                            <?php if ($is_event_participant): ?>
                                <span class="bg-purple-100 text-purple-800 border border-purple-300 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-user-check mr-1"></i>Participant Badge
                                </span>
                            <?php endif; ?>
                            <?php if ($is_event_volunteer): ?>
                                <span class="bg-indigo-100 text-indigo-800 border border-indigo-300 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-hands-helping mr-1"></i>Event Volunteer Badge
                                </span>
                            <?php endif; ?>
                            <?php if (!$is_volunteer && !$is_donor && !$is_event_participant && !$is_event_volunteer): ?>
                                <span class="text-xs text-gray-500 italic">No badges yet. Join events to earn badges!</span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Stats -->
                        <div class="mt-6 space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Total Donations:</span>
                                <span class="font-semibold"><?php echo $total_donations; ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Total Points:</span>
                                <span class="font-semibold"><?php echo $total_points; ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Member Since:</span>
                                <span class="font-semibold"><?php echo isset($user['created_at']) && $user['created_at'] ? date('M Y', strtotime($user['created_at'])) : 'N/A'; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Profile Form -->
            <div class="lg:col-span-2">
                <div class="card-white p-6">
                    <h2 class="text-xl font-semibold mb-4 flex items-center">
                        <i class="fas fa-edit text-red-600 mr-2"></i>Edit Profile Information
                    </h2>
                    
                    <form method="POST" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="full_name" class="block text-sm font-medium text-gray-700">Full Name *</label>
                                <input type="text" id="full_name" name="full_name" required
                                    value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div>
                                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                                <input type="text" id="username" name="username" 
                                    value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" disabled
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 text-gray-500">
                                <p class="mt-1 text-xs text-gray-500">Username cannot be changed</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                                <input type="email" id="email" name="email" required
                                    value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                <input type="tel" id="phone" name="phone"
                                    value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="blood_group" class="block text-sm font-medium text-gray-700">Blood Group</label>
                                <select id="blood_group" name="blood_group"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+" <?php echo (isset($user['blood_group']) && $user['blood_group'] === 'A+') ? 'selected' : ''; ?>>A+</option>
                                    <option value="A-" <?php echo (isset($user['blood_group']) && $user['blood_group'] === 'A-') ? 'selected' : ''; ?>>A-</option>
                                    <option value="B+" <?php echo (isset($user['blood_group']) && $user['blood_group'] === 'B+') ? 'selected' : ''; ?>>B+</option>
                                    <option value="B-" <?php echo (isset($user['blood_group']) && $user['blood_group'] === 'B-') ? 'selected' : ''; ?>>B-</option>
                                    <option value="AB+" <?php echo (isset($user['blood_group']) && $user['blood_group'] === 'AB+') ? 'selected' : ''; ?>>AB+</option>
                                    <option value="AB-" <?php echo (isset($user['blood_group']) && $user['blood_group'] === 'AB-') ? 'selected' : ''; ?>>AB-</option>
                                    <option value="O+" <?php echo (isset($user['blood_group']) && $user['blood_group'] === 'O+') ? 'selected' : ''; ?>>O+</option>
                                    <option value="O-" <?php echo (isset($user['blood_group']) && $user['blood_group'] === 'O-') ? 'selected' : ''; ?>>O-</option>
                                </select>
                            </div>

                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                                <select id="gender" name="gender"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?php echo (isset($user['gender']) && $user['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo (isset($user['gender']) && $user['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo (isset($user['gender']) && $user['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>

                            <div>
                                <label for="dob" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                <input type="date" id="dob" name="dob"
                                    value="<?php echo htmlspecialchars($user['dob'] ?? ''); ?>"
                                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                            <textarea id="address" name="address" rows="3"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>

                        <div class="flex justify-end gap-4">
                            <a href="/blood-system/dashboard/user.php" 
                                class="px-6 py-3 border-2 border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition-all">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <button type="submit"
                                class="btn-red text-white px-6 py-3 rounded-lg font-semibold shadow-lg">
                                <i class="fas fa-save mr-2"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($error): ?>
        showError('<?php echo addslashes($error); ?>', 'Update Failed');
    <?php endif; ?>
    
    <?php if ($success): ?>
        showSuccess('<?php echo addslashes($success); ?>', 'Profile Updated');
    <?php endif; ?>
});
</script>

<?php require_once '../includes/footer.php'; ?>

