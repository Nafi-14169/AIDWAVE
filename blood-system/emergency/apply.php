<?php
/**
 * Apply to Join Event (Any User)
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Apply to Join Event';
require_once '../includes/header.php';

$user_id = getUserId();
$emergency_id = $_GET['id'] ?? null;
$participation_type = $_GET['type'] ?? 'Participant'; // Participant or Volunteer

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

// Check if already applied/joined
$stmt = $pdo->prepare("SELECT * FROM event_participants WHERE user_id = ? AND emergency_id = ?");
$stmt->execute([$user_id, $emergency_id]);
$existing_participation = $stmt->fetch();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existing_participation) {
    $participation_type = $_POST['participation_type'] ?? 'Participant';
    
    try {
        $pdo->beginTransaction();

        // Add event participation
        $stmt = $pdo->prepare("
            INSERT INTO event_participants (user_id, emergency_id, participation_type, status)
            VALUES (?, ?, ?, 'Applied')
        ");
        $stmt->execute([$user_id, $emergency_id, $participation_type]);

        // For Blood Donation events, auto-approve participants
        if ($emergency['category'] === 'Blood Donation') {
            $stmt = $pdo->prepare("
                UPDATE event_participants 
                SET status = 'Approved', approved_at = NOW()
                WHERE user_id = ? AND emergency_id = ?
            ");
            $stmt->execute([$user_id, $emergency_id]);
            
            // Award points for blood donation participation
            $stmt = $pdo->prepare("
                UPDATE user_points 
                SET total_points = total_points + 20
                WHERE user_id = ?
            ");
            $stmt->execute([$user_id]);
        }

        $pdo->commit();
        $success = 'Successfully applied to join the event! ' . 
                   ($emergency['category'] === 'Blood Donation' ? 'Your application has been approved.' : 'Your application is pending approval.');
        
        // Refresh status
        $stmt = $pdo->prepare("SELECT * FROM event_participants WHERE user_id = ? AND emergency_id = ?");
        $stmt->execute([$user_id, $emergency_id]);
        $existing_participation = $stmt->fetch();
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = 'Failed to apply. Please try again.';
    }
}
?>
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-calendar-check text-red-600 mr-3"></i>Apply to Join Event
        </h1>

        <?php if ($error): ?>
            <div id="errorMessage" class="hidden"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div id="successMessage" class="hidden"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="card-white p-6 mb-6">
            <?php if ($emergency['poster']): ?>
                <div class="mb-6">
                    <img src="/blood-system/<?php echo htmlspecialchars($emergency['poster']); ?>" 
                         alt="<?php echo htmlspecialchars($emergency['title']); ?>" 
                         class="w-full h-64 object-cover rounded-lg">
                </div>
            <?php endif; ?>
            
            <div class="mb-4">
                <span class="px-3 py-1 text-xs rounded-full font-semibold <?php
                    echo $emergency['category'] === 'Blood Donation' ? 'bg-red-100 text-red-800' :
                        ($emergency['category'] === 'Fire' ? 'bg-red-100 text-red-800' :
                        ($emergency['category'] === 'Earthquake' ? 'bg-orange-100 text-orange-800' :
                        ($emergency['category'] === 'Flood' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800')));
                ?>">
                    <?php echo htmlspecialchars($emergency['category']); ?>
                </span>
            </div>
            
            <h2 class="text-2xl font-bold mb-4"><?php echo htmlspecialchars($emergency['title']); ?></h2>
            
            <div class="space-y-3 mb-6">
                <p class="flex items-center">
                    <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                    <strong>Location:</strong> <span class="ml-2"><?php echo htmlspecialchars($emergency['location']); ?></span>
                </p>
                <?php if ($emergency['description']): ?>
                    <div>
                        <strong>Description:</strong>
                        <p class="text-gray-700 mt-1"><?php echo nl2br(htmlspecialchars($emergency['description'])); ?></p>
                    </div>
                <?php endif; ?>
                <p class="text-sm text-gray-500">
                    <i class="fas fa-clock mr-1"></i>
                    Posted: <?php echo date('M d, Y H:i', strtotime($emergency['created_at'])); ?>
                </p>
            </div>

            <?php if ($existing_participation): ?>
                <div class="bg-gradient-to-r from-green-50 to-green-100 border-2 border-green-400 rounded-lg p-6 text-center">
                    <div class="text-5xl mb-3">✓</div>
                    <p class="font-bold text-lg text-green-800">You have already applied to this event!</p>
                    <p class="text-sm text-green-700 mt-2">
                        Status: <span class="font-semibold"><?php echo htmlspecialchars($existing_participation['status']); ?></span>
                    </p>
                    <p class="text-sm text-green-700 mt-1">
                        Type: <span class="font-semibold"><?php echo htmlspecialchars($existing_participation['participation_type']); ?></span>
                    </p>
                    <?php if ($existing_participation['status'] === 'Approved'): ?>
                        <p class="text-sm text-green-600 mt-3">
                            <i class="fas fa-award mr-1"></i>You will earn a badge upon completion!
                        </p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Choose your participation type:</strong>
                    </p>
                    <ul class="text-sm text-blue-700 mt-2 space-y-1 ml-6">
                        <li>• <strong>Participant:</strong> Join as a regular participant</li>
                        <li>• <strong>Volunteer:</strong> Join as a volunteer (requires approval)</li>
                    </ul>
                    <?php if ($emergency['category'] === 'Blood Donation'): ?>
                        <p class="text-sm text-green-700 mt-2 font-semibold">
                            <i class="fas fa-gift mr-1"></i>Blood Donation events are auto-approved and award 20 points!
                        </p>
                    <?php endif; ?>
                </div>

                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Participation Type *</label>
                        <select name="participation_type" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                            <option value="Participant" <?php echo $participation_type === 'Participant' ? 'selected' : ''; ?>>Participant</option>
                            <option value="Volunteer" <?php echo $participation_type === 'Volunteer' ? 'selected' : ''; ?>>Volunteer</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full btn-red text-white py-3 px-4 rounded-lg font-semibold text-lg">
                        <i class="fas fa-paper-plane mr-2"></i>Apply to Join Event
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <a href="/blood-system/emergency/list.php" 
               class="text-red-600 hover:text-red-700 font-semibold inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Back to Event List
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($error): ?>
        showError('<?php echo addslashes($error); ?>', 'Application Failed');
    <?php endif; ?>
    
    <?php if ($success): ?>
        showSuccess('<?php echo addslashes($success); ?>', 'Application Submitted');
    <?php endif; ?>
});
</script>

<?php require_once '../includes/footer.php'; ?>

