<?php
/**
 * Blood Availability
 */

require_once '../config/db.php';
require_once '../config/session.php';

$page_title = 'Blood Availability';
require_once '../includes/header.php';

// Get blood availability by group
$stmt = $pdo->query("
    SELECT 
        u.blood_group,
        COUNT(DISTINCT u.id) as donor_count,
        COUNT(DISTINCT CASE WHEN u.last_donation_date IS NULL OR DATEDIFF(CURDATE(), u.last_donation_date) >= 120 THEN u.id END) as available_donors
    FROM users u
    WHERE u.blood_group IS NOT NULL AND u.blood_group != ''
    GROUP BY u.blood_group
    ORDER BY u.blood_group
");
$blood_availability = $stmt->fetchAll();

// Get recent donations
$stmt = $pdo->query("
    SELECT bd.*, u.full_name, u.phone
    FROM blood_donations bd
    JOIN users u ON bd.user_id = u.id
    ORDER BY bd.donation_date DESC
    LIMIT 10
");
$recent_donations = $stmt->fetchAll();
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-tint text-red-600 mr-3"></i>Blood Availability
        </h1>

        <!-- Blood Group Availability -->
        <div class="card-white p-6 md:p-8 mb-6">
            <h2 class="text-xl font-bold mb-6 flex items-center">
                <i class="fas fa-heartbeat text-red-600 mr-2"></i>Available Blood Groups
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-4 lg:grid-cols-8 gap-4">
                <?php if (empty($blood_availability)): ?>
                    <div class="col-span-full text-center text-gray-500 py-8">
                        <i class="fas fa-inbox text-4xl mb-4 text-gray-400"></i>
                        <p>No blood donors registered yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($blood_availability as $blood): ?>
                        <div class="card-white text-center p-4 border-2 border-red-200 hover:border-red-500 transition-all group">
                            <div class="text-3xl font-bold text-red-600 mb-2 group-hover:scale-110 transition-transform">
                                <?php echo htmlspecialchars($blood['blood_group']); ?>
                            </div>
                            <div class="text-xs md:text-sm text-gray-600">
                                <div class="mb-1">Total: <span class="font-semibold"><?php echo $blood['donor_count']; ?></span></div>
                                <div class="font-bold text-green-600">
                                    <i class="fas fa-check-circle mr-1"></i>Available: <?php echo $blood['available_donors']; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Donations -->
        <div class="card-white p-6 md:p-8">
            <h2 class="text-xl font-bold mb-4 flex items-center">
                <i class="fas fa-history text-red-600 mr-2"></i>Recent Donations
            </h2>
            <?php if (empty($recent_donations)): ?>
                <p class="text-gray-500">No donations recorded yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Donor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Blood Group</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($recent_donations as $donation): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($donation['full_name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 font-semibold">
                                            <?php echo htmlspecialchars($donation['blood_group']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($donation['location'] ?? 'N/A'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y', strtotime($donation['donation_date'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php if (isLoggedIn()): ?>
            <div class="mt-6 flex flex-col sm:flex-row gap-4">
                <a href="/blood-system/blood/donate.php" 
                   class="btn-red text-white px-6 py-3 rounded-lg font-semibold text-center inline-flex items-center justify-center">
                    <i class="fas fa-tint mr-2"></i>Donate Blood
                </a>
                <a href="/blood-system/blood/request.php" 
                   class="bg-red-700 hover:bg-red-800 text-white px-6 py-3 rounded-lg font-semibold text-center inline-flex items-center justify-center">
                    <i class="fas fa-hand-holding-heart mr-2"></i>Request Blood
                </a>
                <a href="/blood-system/blood/requests_list.php" 
                   class="bg-white border-2 border-red-600 text-red-600 hover:bg-red-50 px-6 py-3 rounded-lg font-semibold text-center inline-flex items-center justify-center">
                    <i class="fas fa-list mr-2"></i>View All Requests
                </a>
            </div>
        <?php else: ?>
            <div class="mt-6 text-center space-y-2">
                <p class="text-gray-600">Login to donate or request blood</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/blood-system/auth/login.php" 
                       class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center justify-center">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                    <a href="/blood-system/blood/requests_list.php" 
                       class="bg-white border-2 border-red-600 text-red-600 hover:bg-red-50 px-6 py-3 rounded-lg font-semibold inline-flex items-center justify-center">
                        <i class="fas fa-list mr-2"></i>View Blood Requests
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

