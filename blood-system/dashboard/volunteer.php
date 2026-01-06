<?php
/**
 * Volunteer Dashboard
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireRole('Volunteer');

$page_title = 'Volunteer Dashboard';
require_once '../includes/header.php';

$user_id = getUserId();

// Get volunteer info
$stmt = $pdo->prepare("SELECT v.*, u.full_name, u.email FROM volunteers v JOIN users u ON v.user_id = u.id WHERE v.user_id = ?");
$stmt->execute([$user_id]);
$volunteer = $stmt->fetch();

// Get volunteer activities count
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM volunteer_activities WHERE volunteer_id = ?");
$stmt->execute([$volunteer['id']]);
$activity_count = $stmt->fetch()['count'];

// Get user points
$stmt = $pdo->prepare("SELECT * FROM user_points WHERE user_id = ?");
$stmt->execute([$user_id]);
$points = $stmt->fetch();
$total_points = $points['total_points'] ?? 0;
$volunteer_activity_count = $points['volunteer_activity_count'] ?? 0;

// Get recent activities
$stmt = $pdo->prepare("
    SELECT va.*, e.title, e.category, e.location 
    FROM volunteer_activities va 
    JOIN emergencies e ON va.emergency_id = e.id 
    WHERE va.volunteer_id = ? 
    ORDER BY va.completed_at DESC 
    LIMIT 10
");
$stmt->execute([$volunteer['id']]);
$recent_activities = $stmt->fetchAll();
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Volunteer Dashboard</h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-3xl">🎯</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Activities Completed</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo $activity_count; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-3xl">⭐</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Points</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo $total_points; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-3xl">📊</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Activities for Points</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo $volunteer_activity_count; ?> / 6</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <a href="/blood-system/emergency/list.php" class="bg-white shadow rounded-lg p-6 hover:bg-gray-50 text-center">
                <div class="text-3xl mb-2">🚨</div>
                <div class="font-semibold text-lg">View Emergencies</div>
                <div class="text-sm text-gray-500 mt-2">Join active emergencies</div>
            </a>
            <a href="/blood-system/volunteer/activities.php" class="bg-white shadow rounded-lg p-6 hover:bg-gray-50 text-center">
                <div class="text-3xl mb-2">📋</div>
                <div class="font-semibold text-lg">My Activities</div>
                <div class="text-sm text-gray-500 mt-2">View all activities</div>
            </a>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Recent Activities</h2>
            <?php if (empty($recent_activities)): ?>
                <p class="text-gray-500">No activities yet. <a href="/blood-system/emergency/list.php" class="text-indigo-600">Join an emergency</a></p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Emergency</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($recent_activities as $activity): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($activity['title']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($activity['category']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($activity['location']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y H:i', strtotime($activity['completed_at'])); ?></td>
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

