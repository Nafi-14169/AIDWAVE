<?php
/**
 * Join Emergency
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Join Emergency';
require_once '../includes/header.php';

$user_id = getUserId();
$emergency_id = $_GET['id'] ?? null;

if (!$emergency_id) {
    header('Location: /blood-system/emergency/list.php');
    exit;
}

// Get emergency details
$stmt = $pdo->prepare("SELECT * FROM emergencies WHERE id = ? AND status = 'Active'");
$stmt->execute([$emergency_id]);
$emergency = $stmt->fetch();

if (!$emergency) {
    header('Location: /blood-system/emergency/list.php');
    exit;
}

// Check if user is an approved volunteer
$stmt = $pdo->prepare("SELECT * FROM volunteers WHERE user_id = ? AND status = 'Approved'");
$stmt->execute([$user_id]);
$volunteer = $stmt->fetch();

if (!$volunteer) {
    header('Location: /blood-system/volunteer/register.php');
    exit;
}

// Check if already joined
$stmt = $pdo->prepare("SELECT * FROM volunteer_activities WHERE volunteer_id = ? AND emergency_id = ?");
$stmt->execute([$volunteer['id'], $emergency_id]);
$already_joined = $stmt->fetch();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already_joined) {
    try {
        $pdo->beginTransaction();

        // Add volunteer activity
        $stmt = $pdo->prepare("
            INSERT INTO volunteer_activities (volunteer_id, emergency_id, activity_type)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$volunteer['id'], $emergency_id, $emergency['category']]);

        // Update user points
        $stmt = $pdo->prepare("
            UPDATE user_points 
            SET volunteer_activity_count = volunteer_activity_count + 1,
                total_points = CASE 
                    WHEN (volunteer_activity_count + 1) % 6 = 0 THEN total_points + 30
                    ELSE total_points
                END
            WHERE user_id = ?
        ");
        $stmt->execute([$user_id]);

        $pdo->commit();
        $success = 'Successfully joined the emergency! Thank you for your contribution.';
        $already_joined = true; // Refresh status
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = 'Failed to join emergency. Please try again.';
    }
}
?>
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Join Emergency</h1>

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

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <div class="mb-4">
                <span class="px-3 py-1 text-xs rounded-full font-semibold <?php
                    echo $emergency['category'] === 'Fire' ? 'bg-red-100 text-red-800' :
                        ($emergency['category'] === 'Earthquake' ? 'bg-orange-100 text-orange-800' :
                        ($emergency['category'] === 'Flood' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'));
                ?>">
                    <?php echo htmlspecialchars($emergency['category']); ?>
                </span>
            </div>
            
            <h2 class="text-2xl font-semibold mb-4"><?php echo htmlspecialchars($emergency['title']); ?></h2>
            
            <div class="space-y-3 mb-6">
                <p><strong>Location:</strong> <?php echo htmlspecialchars($emergency['location']); ?></p>
                <?php if ($emergency['description']): ?>
                    <p><strong>Description:</strong></p>
                    <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($emergency['description'])); ?></p>
                <?php endif; ?>
                <p class="text-sm text-gray-500">
                    Posted: <?php echo date('M d, Y H:i', strtotime($emergency['created_at'])); ?>
                </p>
            </div>

            <?php if ($already_joined): ?>
                <div class="bg-green-50 border border-green-200 rounded p-4 text-center">
                    <div class="text-4xl mb-2">✓</div>
                    <p class="font-semibold text-green-800">You have already joined this emergency!</p>
                    <p class="text-sm text-green-700 mt-2">Thank you for your participation.</p>
                </div>
            <?php else: ?>
                <div class="bg-blue-50 border border-blue-200 rounded p-4 mb-4">
                    <p class="text-sm text-blue-800">
                        <strong>Note:</strong> By joining this emergency, you will be registered as a participant. 
                        Every 6 volunteer activities earn you 30 reward points.
                    </p>
                </div>

                <form method="POST">
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Confirm Join Emergency
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <a href="/blood-system/emergency/list.php" class="text-indigo-600 hover:text-indigo-500">
                ← Back to Emergency List
            </a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

