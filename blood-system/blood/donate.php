<?php
/**
 * Blood Donation Registration
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Donate Blood';
require_once '../includes/header.php';

$user_id = getUserId();
$error = '';
$success = '';

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Check if user can donate
$can_donate = false;
$days_until_next = null;
if ($user['last_donation_date']) {
    $last_donation = new DateTime($user['last_donation_date']);
    $today = new DateTime();
    $diff = $today->diff($last_donation);
    $days_passed = $diff->days;
    
    if ($days_passed >= 120) {
        $can_donate = true;
    } else {
        $days_until_next = 120 - $days_passed;
    }
} else {
    $can_donate = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $can_donate) {
    $donation_date = $_POST['donation_date'] ?? date('Y-m-d');
    $blood_group = $_POST['blood_group'] ?? $user['blood_group'];
    $location = trim($_POST['location'] ?? '');

    if (empty($blood_group)) {
        $error = 'Please select your blood group.';
    } else {
        try {
            $pdo->beginTransaction();

            // Insert blood donation record
            $stmt = $pdo->prepare("
                INSERT INTO blood_donations (user_id, donation_date, blood_group, location)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$user_id, $donation_date, $blood_group, $location]);

            // Update user's last donation date and blood group
            $stmt = $pdo->prepare("
                UPDATE users 
                SET last_donation_date = ?, blood_group = ?
                WHERE id = ?
            ");
            $stmt->execute([$donation_date, $blood_group, $user_id]);

            // Update user points
            $stmt = $pdo->prepare("
                UPDATE user_points 
                SET blood_donation_count = blood_donation_count + 1,
                    total_points = CASE 
                        WHEN (blood_donation_count + 1) % 6 = 0 THEN total_points + 30
                        ELSE total_points
                    END
                WHERE user_id = ?
            ");
            $stmt->execute([$user_id]);

            $pdo->commit();
            $success = 'Blood donation recorded successfully! Thank you for your contribution.';
            $can_donate = false; // Refresh status
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Failed to record donation. Please try again.';
        }
    }
}
?>
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Blood Donation Registration</h1>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if (!$can_donate): ?>
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                <p class="font-semibold">You cannot donate blood yet.</p>
                <p>You can donate again after <?php echo $days_until_next; ?> days.</p>
                <p>আপনি <?php echo $days_until_next; ?> দিন পর আবার রক্ত দিতে পারবেন</p>
            </div>
        <?php else: ?>
            <div class="bg-white shadow rounded-lg p-6">
                <form method="POST" class="space-y-6">
                    <div>
                        <label for="donation_date" class="block text-sm font-medium text-gray-700">Donation Date *</label>
                        <input type="date" id="donation_date" name="donation_date" 
                            value="<?php echo date('Y-m-d'); ?>" required
                            max="<?php echo date('Y-m-d'); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="blood_group" class="block text-sm font-medium text-gray-700">Blood Group *</label>
                        <select id="blood_group" name="blood_group" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select Blood Group</option>
                            <option value="A+" <?php echo ($user['blood_group'] === 'A+') ? 'selected' : ''; ?>>A+</option>
                            <option value="A-" <?php echo ($user['blood_group'] === 'A-') ? 'selected' : ''; ?>>A-</option>
                            <option value="B+" <?php echo ($user['blood_group'] === 'B+') ? 'selected' : ''; ?>>B+</option>
                            <option value="B-" <?php echo ($user['blood_group'] === 'B-') ? 'selected' : ''; ?>>B-</option>
                            <option value="AB+" <?php echo ($user['blood_group'] === 'AB+') ? 'selected' : ''; ?>>AB+</option>
                            <option value="AB-" <?php echo ($user['blood_group'] === 'AB-') ? 'selected' : ''; ?>>AB-</option>
                            <option value="O+" <?php echo ($user['blood_group'] === 'O+') ? 'selected' : ''; ?>>O+</option>
                            <option value="O-" <?php echo ($user['blood_group'] === 'O-') ? 'selected' : ''; ?>>O-</option>
                        </select>
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700">Donation Location</label>
                        <input type="text" id="location" name="location" 
                            placeholder="e.g., Dhaka Medical College"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded p-4">
                        <p class="text-sm text-blue-800">
                            <strong>Note:</strong> You can donate blood again only after 120 days from your last donation.
                        </p>
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Register Donation
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <div class="mt-6">
            <a href="/blood-system/blood/tracker.php" class="text-indigo-600 hover:text-indigo-500">
                ← View Donation History
            </a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

