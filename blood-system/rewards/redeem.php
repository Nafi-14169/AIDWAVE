<?php
/**
 * Redeem Reward
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Redeem Reward';
require_once '../includes/header.php';

$user_id = getUserId();
$reward_id = $_GET['id'] ?? null;

if (!$reward_id) {
    header('Location: /blood-system/rewards/points.php');
    exit;
}

// Get reward details
$stmt = $pdo->prepare("SELECT * FROM rewards WHERE id = ? AND is_active = 1");
$stmt->execute([$reward_id]);
$reward = $stmt->fetch();

if (!$reward || $reward['stock'] <= 0) {
    header('Location: /blood-system/rewards/points.php');
    exit;
}

// Get user points
$stmt = $pdo->prepare("SELECT * FROM user_points WHERE user_id = ?");
$stmt->execute([$user_id]);
$points = $stmt->fetch();
$total_points = $points['total_points'] ?? 0;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($total_points < $reward['points_required']) {
        $error = 'You do not have enough points to redeem this reward.';
    } elseif ($reward['stock'] <= 0) {
        $error = 'This reward is out of stock.';
    } else {
        try {
            $pdo->beginTransaction();

            // Create redemption record
            $stmt = $pdo->prepare("
                INSERT INTO reward_redemptions (user_id, reward_id, points_used)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$user_id, $reward_id, $reward['points_required']]);

            // Deduct points
            $stmt = $pdo->prepare("
                UPDATE user_points 
                SET total_points = total_points - ?
                WHERE user_id = ?
            ");
            $stmt->execute([$reward['points_required'], $user_id]);

            // Decrease stock
            $stmt = $pdo->prepare("
                UPDATE rewards 
                SET stock = stock - 1
                WHERE id = ?
            ");
            $stmt->execute([$reward_id]);

            $pdo->commit();
            $success = 'Reward redeemed successfully!';
            $total_points -= $reward['points_required'];
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Failed to redeem reward. Please try again.';
        }
    }
}
?>
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Redeem Reward</h1>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($success); ?>
                <div class="mt-2">
                    <a href="/blood-system/rewards/points.php" class="text-green-800 underline">View all rewards</a>
                </div>
            </div>
        <?php endif; ?>

        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-2xl font-semibold mb-4"><?php echo htmlspecialchars($reward['name']); ?></h2>
            
            <div class="space-y-4 mb-6">
                <div>
                    <p class="text-gray-600 mb-2"><?php echo nl2br(htmlspecialchars($reward['description'])); ?></p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded">
                        <div class="text-sm text-gray-500 mb-1">Points Required</div>
                        <div class="text-2xl font-bold text-indigo-600"><?php echo $reward['points_required']; ?></div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded">
                        <div class="text-sm text-gray-500 mb-1">Available Stock</div>
                        <div class="text-2xl font-bold text-green-600"><?php echo $reward['stock']; ?></div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-blue-800 mb-1">Your Current Points</div>
                            <div class="text-2xl font-bold text-blue-900"><?php echo $total_points; ?></div>
                        </div>
                        <?php if ($total_points >= $reward['points_required']): ?>
                            <div class="text-green-600 font-semibold">✓ Sufficient Points</div>
                        <?php else: ?>
                            <div class="text-red-600 font-semibold">
                                Need <?php echo $reward['points_required'] - $total_points; ?> more
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if ($total_points >= $reward['points_required'] && !$success): ?>
                <form method="POST">
                    <div class="bg-yellow-50 border border-yellow-200 rounded p-4 mb-4">
                        <p class="text-sm text-yellow-800">
                            <strong>Confirm:</strong> This will deduct <?php echo $reward['points_required']; ?> points from your account.
                        </p>
                    </div>
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Confirm Redemption
                    </button>
                </form>
            <?php elseif (!$success): ?>
                <div class="bg-gray-100 border border-gray-300 rounded p-4 text-center">
                    <p class="text-gray-600 mb-2">You need more points to redeem this reward.</p>
                    <a href="/blood-system/rewards/points.php" class="text-indigo-600 hover:text-indigo-800">
                        View other rewards
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <a href="/blood-system/rewards/points.php" class="text-indigo-600 hover:text-indigo-500">
                ← Back to Rewards
            </a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

