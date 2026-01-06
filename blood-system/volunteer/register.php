<?php
/**
 * Volunteer Registration
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Register as Volunteer';
require_once '../includes/header.php';

$user_id = getUserId();
$error = '';
$success = '';

// Check if already registered as volunteer
$existing_volunteer = null;
$volunteer_status = null;

try {
    $stmt = $pdo->prepare("SELECT * FROM volunteers WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $existing_volunteer = $stmt->fetch();
    
    if ($existing_volunteer) {
        // Check if status column exists
        if (isset($existing_volunteer['status'])) {
            $volunteer_status = $existing_volunteer['status'];
            if ($volunteer_status === 'Pending') {
                $success = 'Your volunteer application is pending approval by an admin.';
            } elseif ($volunteer_status === 'Approved') {
                $success = 'You are an approved volunteer!';
            } elseif ($volunteer_status === 'Rejected') {
                $error = 'Your volunteer application was rejected. You can apply again.';
                $existing_volunteer = null; // Allow re-application
            }
        } else {
            // Status column doesn't exist - assume approved (old system)
            $volunteer_status = 'Approved';
            $success = 'You are a registered volunteer!';
        }
    }
} catch (PDOException $e) {
    // Table or column might not exist
    $existing_volunteer = null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!$existing_volunteer || $volunteer_status === 'Rejected')) {
    try {
        // Check if status column exists by trying to insert with status
        try {
            if ($existing_volunteer && $volunteer_status === 'Rejected') {
                // Update existing application to Pending
                $stmt = $pdo->prepare("UPDATE volunteers SET status = 'Pending', registered_at = NOW() WHERE user_id = ?");
                $stmt->execute([$user_id]);
            } else {
                // Create new volunteer application with Pending status
                $stmt = $pdo->prepare("INSERT INTO volunteers (user_id, status) VALUES (?, 'Pending')");
                $stmt->execute([$user_id]);
            }
        } catch (PDOException $e) {
            // Status column doesn't exist, use old method
            if (!$existing_volunteer) {
                $stmt = $pdo->prepare("INSERT INTO volunteers (user_id) VALUES (?)");
                $stmt->execute([$user_id]);
            }
        }

        $success = 'Volunteer application submitted successfully! An admin will review your application.';
        // Refresh status
        $stmt = $pdo->prepare("SELECT * FROM volunteers WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $existing_volunteer = $stmt->fetch();
        if ($existing_volunteer && isset($existing_volunteer['status'])) {
            $volunteer_status = $existing_volunteer['status'];
        } else {
            $volunteer_status = 'Approved'; // Default for old system
        }
    } catch (PDOException $e) {
        $error = 'Registration failed. Please try again.';
    }
}
?>
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Register as Volunteer</h1>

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

        <div class="bg-white shadow rounded-lg p-6">
            <?php if ($existing_volunteer && ($volunteer_status === 'Approved' || !isset($existing_volunteer['status']))): ?>
                <div class="text-center py-8">
                    <div class="text-6xl mb-4">✅</div>
                    <h2 class="text-2xl font-semibold mb-4">You are an approved volunteer!</h2>
                    <p class="text-gray-600 mb-6">You can now participate in emergency activities and earn points.</p>
                    <div class="space-y-4">
                        <a href="/blood-system/emergency/list.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md inline-block">
                            View Active Emergencies
                        </a>
                        <a href="/blood-system/volunteer/activities.php" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-md inline-block ml-4">
                            View My Activities
                        </a>
                    </div>
                </div>
            <?php elseif ($existing_volunteer && $volunteer_status === 'Pending'): ?>
                <div class="text-center py-8">
                    <div class="text-6xl mb-4">⏳</div>
                    <h2 class="text-2xl font-semibold mb-4">Application Pending</h2>
                    <p class="text-gray-600 mb-6">Your volunteer application is waiting for admin approval. You will be notified once it's reviewed.</p>
                </div>
            <?php else: ?>
                <div class="space-y-6">
                    <div class="bg-blue-50 border border-blue-200 rounded p-4">
                        <h3 class="font-semibold text-blue-900 mb-2">Volunteer Benefits:</h3>
                        <ul class="list-disc list-inside text-sm text-blue-800 space-y-1">
                            <li>Participate in emergency relief activities</li>
                            <li>Earn points for every 6 activities (30 points)</li>
                            <li>Help communities during emergencies</li>
                            <li>Track your volunteer contributions</li>
                        </ul>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
                        <h3 class="font-semibold text-yellow-900 mb-2">Emergency Categories:</h3>
                        <ul class="list-disc list-inside text-sm text-yellow-800 space-y-1">
                            <li>Marathon support</li>
                            <li>Earthquake relief</li>
                            <li>Flood relief</li>
                            <li>Fire emergency</li>
                        </ul>
                    </div>

                    <form method="POST">
                        <div class="bg-gray-50 border border-gray-200 rounded p-4 mb-4">
                            <p class="text-sm text-gray-700">
                                By registering as a volunteer, you agree to participate in emergency activities and help those in need.
                            </p>
                        </div>

                        <button type="submit"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Register as Volunteer
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <a href="/blood-system/dashboard/user.php" class="text-indigo-600 hover:text-indigo-500">
                ← Back to Dashboard
            </a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

