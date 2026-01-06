<?php
/**
 * Volunteer Activities
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'My Volunteer Activities';
require_once '../includes/header.php';

$user_id = getUserId();

// Check if user is an approved volunteer
$stmt = $pdo->prepare("SELECT * FROM volunteers WHERE user_id = ? AND status = 'Approved'");
$stmt->execute([$user_id]);
$volunteer = $stmt->fetch();

if (!$volunteer) {
    header('Location: /blood-system/volunteer/register.php');
    exit;
}

// Get all activities
$stmt = $pdo->prepare("
    SELECT va.*, e.title, e.category, e.location, e.description, e.created_at as emergency_created
    FROM volunteer_activities va
    JOIN emergencies e ON va.emergency_id = e.id
    WHERE va.volunteer_id = ?
    ORDER BY va.completed_at DESC
");
$stmt->execute([$volunteer['id']]);
$activities = $stmt->fetchAll();

// Get statistics
$total_activities = count($activities);
$activities_by_category = [];
foreach ($activities as $activity) {
    $cat = $activity['category'];
    $activities_by_category[$cat] = ($activities_by_category[$cat] ?? 0) + 1;
}

// Get user points
$stmt = $pdo->prepare("SELECT * FROM user_points WHERE user_id = ?");
$stmt->execute([$user_id]);
$points = $stmt->fetch();
$volunteer_activity_count = $points['volunteer_activity_count'] ?? 0;
$next_reward_at = 6 - ($volunteer_activity_count % 6);
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">My Volunteer Activities</h1>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-3xl">🎯</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Activities</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo $total_activities; ?></dd>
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
                                <dt class="text-sm font-medium text-gray-500 truncate">For Points</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo $volunteer_activity_count; ?> / 6</dd>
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
                                <dt class="text-sm font-medium text-gray-500 truncate">Next Reward</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo $next_reward_at; ?> more</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-3xl">📈</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Categories</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo count($activities_by_category); ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activities by Category -->
        <?php if (!empty($activities_by_category)): ?>
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Activities by Category</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <?php foreach ($activities_by_category as $category => $count): ?>
                        <div class="text-center p-4 bg-gray-50 rounded">
                            <div class="text-2xl font-bold text-indigo-600 mb-1"><?php echo $count; ?></div>
                            <div class="text-sm text-gray-600"><?php echo htmlspecialchars($category); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Activities List -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">All Activities</h2>
            <?php if (empty($activities)): ?>
                <p class="text-gray-500">No activities yet. <a href="/blood-system/emergency/list.php" class="text-indigo-600">Join an emergency</a></p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Emergency</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed At</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($activities as $activity): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($activity['title']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800">
                                            <?php echo htmlspecialchars($activity['category']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($activity['location']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M d, Y H:i', strtotime($activity['completed_at'])); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <a href="/blood-system/emergency/list.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md inline-block">
                View Active Emergencies
            </a>
            <a href="/blood-system/dashboard/volunteer.php" class="text-indigo-600 hover:text-indigo-500 ml-4">
                ← Back to Dashboard
            </a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

