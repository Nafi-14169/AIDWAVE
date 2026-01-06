<?php
/**
 * Blood Donation Tracker
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Donation Tracker';
require_once '../includes/header.php';

$user_id = getUserId();

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get donation history
$stmt = $pdo->prepare("
    SELECT * FROM blood_donations 
    WHERE user_id = ? 
    ORDER BY donation_date DESC
");
$stmt->execute([$user_id]);
$donations = $stmt->fetchAll();

// Calculate statistics
$total_donations = count($donations);
$last_donation_date = $user['last_donation_date'];

// Calculate days until next donation
$can_donate = false;
$days_until_next = null;
if ($last_donation_date) {
    $last_donation = new DateTime($last_donation_date);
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

// Get user points
$stmt = $pdo->prepare("SELECT * FROM user_points WHERE user_id = ?");
$stmt->execute([$user_id]);
$points = $stmt->fetch();
$blood_donation_count = $points['blood_donation_count'] ?? 0;
$next_reward_at = 6 - ($blood_donation_count % 6);
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Blood Donation Tracker</h1>

        <!-- Status Card -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">Your Donation Status</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-4 bg-gray-50 rounded">
                    <div class="text-3xl font-bold text-red-600 mb-2"><?php echo $total_donations; ?></div>
                    <div class="text-sm text-gray-600">Total Donations</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded">
                    <?php if ($can_donate): ?>
                        <div class="text-2xl font-bold text-green-600 mb-2">Ready</div>
                        <div class="text-sm text-gray-600">You can donate now</div>
                        <div class="text-xs text-gray-500 mt-1">আপনি এখনই রক্ত দিতে পারবেন</div>
                    <?php else: ?>
                        <div class="text-2xl font-bold text-yellow-600 mb-2"><?php echo $days_until_next; ?></div>
                        <div class="text-sm text-gray-600">Days until next donation</div>
                        <div class="text-xs text-gray-500 mt-1">আপনি <?php echo $days_until_next; ?> দিন পর আবার রক্ত দিতে পারবেন</div>
                    <?php endif; ?>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded">
                    <div class="text-2xl font-bold text-indigo-600 mb-2"><?php echo $next_reward_at; ?></div>
                    <div class="text-sm text-gray-600">Donations until next reward</div>
                    <div class="text-xs text-gray-500 mt-1">(Every 6 donations = 30 points)</div>
                </div>
            </div>
        </div>

        <!-- Donation History -->
        <div class="card-white p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-history text-red-600 mr-2"></i>Donation History
                </h2>
                <?php if ($total_donations > 0): ?>
                    <a href="/blood-system/blood/certificate.php" 
                       class="text-sm text-red-600 hover:text-red-700 font-semibold inline-flex items-center">
                        <i class="fas fa-certificate mr-1"></i>View Certificate
                    </a>
                <?php endif; ?>
            </div>
            <?php if (empty($donations)): ?>
                <p class="text-gray-500">No donation records yet. <a href="/blood-system/blood/donate.php" class="text-indigo-600">Register your first donation</a></p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Blood Group</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days Since</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($donations as $donation): ?>
                                <?php
                                $donation_date = new DateTime($donation['donation_date']);
                                $today = new DateTime();
                                $days_since = $today->diff($donation_date)->days;
                                ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo date('M d, Y', strtotime($donation['donation_date'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 font-semibold">
                                            <?php echo htmlspecialchars($donation['blood_group']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($donation['location'] ?? 'N/A'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo $days_since; ?> days ago
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Certificate Section -->
        <?php if ($total_donations > 0): ?>
            <div class="card-white p-6 mt-6 bg-gradient-to-r from-red-50 to-white border-l-4 border-red-600">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center mb-4 md:mb-0">
                        <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-certificate text-3xl text-red-600"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Blood Donor Certificate</h3>
                            <p class="text-sm text-gray-600">Download or print your donor certificate</p>
                        </div>
                    </div>
                    <a href="/blood-system/blood/certificate.php" 
                       class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                        <i class="fas fa-certificate mr-2"></i>View Certificate
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-6 flex flex-col sm:flex-row gap-4">
            <?php if ($can_donate): ?>
                <a href="/blood-system/blood/donate.php" 
                   class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center justify-center">
                    <i class="fas fa-plus-circle mr-2"></i>Register New Donation
                </a>
            <?php endif; ?>
            <a href="/blood-system/dashboard/user.php" 
               class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg font-semibold inline-flex items-center justify-center hover:bg-gray-200 transition-all">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

