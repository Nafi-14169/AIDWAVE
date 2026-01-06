<?php
/**
 * Points Dashboard
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Rewards & Points';
require_once '../includes/header.php';

$user_id = getUserId();

// Get user points
$stmt = $pdo->prepare("SELECT * FROM user_points WHERE user_id = ?");
$stmt->execute([$user_id]);
$points = $stmt->fetch();
$total_points = $points['total_points'] ?? 0;
$blood_donation_count = $points['blood_donation_count'] ?? 0;
$volunteer_activity_count = $points['volunteer_activity_count'] ?? 0;

// Get redemption history
$stmt = $pdo->prepare("
    SELECT rr.*, r.name as reward_name, r.points_required
    FROM reward_redemptions rr
    JOIN rewards r ON rr.reward_id = r.id
    WHERE rr.user_id = ?
    ORDER BY rr.redeemed_at DESC
");
$stmt->execute([$user_id]);
$redemptions = $stmt->fetchAll();

// Get available rewards
$stmt = $pdo->query("
    SELECT * FROM rewards 
    WHERE is_active = 1 AND stock > 0
    ORDER BY points_required ASC
");
$available_rewards = $stmt->fetchAll();
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Rewards & Points</h1>

        <!-- Points Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg p-6 shadow-lg">
                <div class="text-sm font-medium mb-2">Total Points</div>
                <div class="text-4xl font-bold"><?php echo $total_points; ?></div>
            </div>
            <div class="bg-white shadow rounded-lg p-6">
                <div class="text-sm font-medium text-gray-500 mb-2">Blood Donations</div>
                <div class="text-2xl font-bold text-red-600"><?php echo $blood_donation_count; ?></div>
                <div class="text-xs text-gray-500 mt-1">
                    <?php echo floor($blood_donation_count / 6) * 30; ?> points earned
                </div>
            </div>
            <div class="bg-white shadow rounded-lg p-6">
                <div class="text-sm font-medium text-gray-500 mb-2">Volunteer Activities</div>
                <div class="text-2xl font-bold text-indigo-600"><?php echo $volunteer_activity_count; ?></div>
                <div class="text-xs text-gray-500 mt-1">
                    <?php echo floor($volunteer_activity_count / 6) * 30; ?> points earned
                </div>
            </div>
            <div class="bg-white shadow rounded-lg p-6">
                <div class="text-sm font-medium text-gray-500 mb-2">Redemptions</div>
                <div class="text-2xl font-bold text-green-600"><?php echo count($redemptions); ?></div>
            </div>
        </div>

        <!-- Points Rules -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">How to Earn Points</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border-l-4 border-red-500 pl-4">
                    <h3 class="font-semibold text-lg mb-2">🩸 Blood Donations</h3>
                    <p class="text-gray-600">Every 6 blood donations = <strong>30 points</strong></p>
                    <p class="text-sm text-gray-500 mt-1">Current: <?php echo $blood_donation_count; ?> donations</p>
                    <p class="text-sm text-gray-500">
                        Next reward at: <?php echo 6 - ($blood_donation_count % 6); ?> more donations
                    </p>
                </div>
                <div class="border-l-4 border-indigo-500 pl-4">
                    <h3 class="font-semibold text-lg mb-2">🎯 Volunteer Activities</h3>
                    <p class="text-gray-600">Every 6 volunteer activities = <strong>30 points</strong></p>
                    <p class="text-sm text-gray-500 mt-1">Current: <?php echo $volunteer_activity_count; ?> activities</p>
                    <p class="text-sm text-gray-500">
                        Next reward at: <?php echo 6 - ($volunteer_activity_count % 6); ?> more activities
                    </p>
                </div>
            </div>
        </div>

        <!-- Available Rewards -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">Available Rewards</h2>
            <?php if (empty($available_rewards)): ?>
                <p class="text-gray-500">No rewards available at the moment.</p>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($available_rewards as $reward): ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                            <h3 class="font-semibold text-lg mb-2"><?php echo htmlspecialchars($reward['name']); ?></h3>
                            <p class="text-sm text-gray-600 mb-3"><?php echo htmlspecialchars($reward['description']); ?></p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-2xl font-bold text-indigo-600"><?php echo $reward['points_required']; ?></div>
                                    <div class="text-xs text-gray-500">points required</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500 mb-1">Stock: <?php echo $reward['stock']; ?></div>
                                    <?php if ($total_points >= $reward['points_required']): ?>
                                        <a href="/blood-system/rewards/redeem.php?id=<?php echo $reward['id']; ?>" 
                                           class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm">
                                            Redeem
                                        </a>
                                    <?php else: ?>
                                        <button disabled 
                                                class="bg-gray-300 text-gray-500 px-4 py-2 rounded-md text-sm cursor-not-allowed">
                                            Need <?php echo $reward['points_required'] - $total_points; ?> more
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Redemption History -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Redemption History</h2>
            <?php if (empty($redemptions)): ?>
                <p class="text-gray-500">No redemptions yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reward</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Points Used</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($redemptions as $redemption): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($redemption['reward_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo $redemption['points_used']; ?> points
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M d, Y H:i', strtotime($redemption['redeemed_at'])); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

