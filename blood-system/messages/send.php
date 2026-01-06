<?php
/**
 * Send Message
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Send Message';
require_once '../includes/header.php';

$user_id = getUserId();
$error = '';
$success = '';

// Get recipient if specified
$recipient_id = $_GET['to'] ?? null;
$related_request_id = $_GET['request'] ?? null;
$is_available = isset($_GET['available']) && $_GET['available'] == '1';
$reply_to_message_id = $_GET['reply'] ?? null;

$recipient = null;
$related_request = null;
$reply_message = null;
$prefilled_subject = '';
$prefilled_body = '';

if ($recipient_id) {
    $stmt = $pdo->prepare("SELECT id, username, full_name, email FROM users WHERE id = ?");
    $stmt->execute([$recipient_id]);
    $recipient = $stmt->fetch();
}

// Handle reply to message
if ($reply_to_message_id) {
    $stmt = $pdo->prepare("
        SELECT m.*, u_from.full_name as from_name, u_from.id as from_id
        FROM messages m
        JOIN users u_from ON m.from_user_id = u_from.id
        WHERE m.id = ? AND m.to_user_id = ?
    ");
    $stmt->execute([$reply_to_message_id, $user_id]);
    $reply_message = $stmt->fetch();
    
    if ($reply_message) {
        $recipient_id = $reply_message['from_id'];
        $recipient = ['id' => $reply_message['from_id'], 'full_name' => $reply_message['from_name']];
        $prefilled_subject = "Re: " . $reply_message['subject'];
        $prefilled_body = "\n\n--- Original Message ---\n" . $reply_message['body'] . "\n\n";
        
        // Preserve related request ID if the original message had one
        if ($reply_message['related_request_id']) {
            $related_request_id = $reply_message['related_request_id'];
            $stmt = $pdo->prepare("SELECT * FROM blood_requests WHERE id = ?");
            $stmt->execute([$related_request_id]);
            $related_request = $stmt->fetch();
        }
    }
}

if ($related_request_id) {
    $stmt = $pdo->prepare("SELECT * FROM blood_requests WHERE id = ?");
    $stmt->execute([$related_request_id]);
    $related_request = $stmt->fetch();
    
    // Pre-fill message if "I'm Available" button was clicked
    if ($is_available && $related_request && empty($prefilled_body)) {
        $prefilled_subject = "I'm Available to Donate - " . $related_request['blood_group'] . " Blood";
        $prefilled_body = "Hello,\n\nI saw your blood request for " . $related_request['blood_group'] . " blood group in " . $related_request['location'] . ".\n\nI am available to donate blood. Please let me know when and where I can help.\n\nThank you!";
    }
}

// Get all users for recipient selection
$stmt = $pdo->prepare("SELECT id, username, full_name, email FROM users WHERE id != ? ORDER BY full_name");
$stmt->execute([$user_id]);
$all_users = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to_user_id = $_POST['to_user_id'] ?? null;
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $related_req_id = $_POST['related_request_id'] ?? null;

    if (empty($to_user_id) || empty($subject) || empty($body)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO messages (from_user_id, to_user_id, subject, body, related_request_id)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$user_id, $to_user_id, $subject, $body, $related_req_id ?: null]);
            
            $success = 'Message sent successfully!';
            
            // Clear form
            $recipient = null;
            $related_request = null;
            $subject = '';
            $body = '';
        } catch (PDOException $e) {
            $error = 'Failed to send message. Please try again.';
        }
    }
}
?>
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Send Message</h1>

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
            <form method="POST" class="space-y-6">
                <div>
                    <label for="to_user_id" class="block text-sm font-medium text-gray-700">To *</label>
                    <select id="to_user_id" name="to_user_id" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select Recipient</option>
                        <?php foreach ($all_users as $user): ?>
                            <option value="<?php echo $user['id']; ?>" 
                                <?php echo ($recipient && $recipient['id'] == $user['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($user['full_name']); ?> (<?php echo htmlspecialchars($user['username']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($reply_message): ?>
                    <div class="bg-gray-50 border border-gray-200 rounded p-4 mb-4">
                        <p class="text-sm text-gray-700">
                            <strong>Replying to:</strong> <?php echo htmlspecialchars($reply_message['from_name']); ?>
                        </p>
                        <?php if ($related_request): ?>
                            <input type="hidden" name="related_request_id" value="<?php echo $related_request['id']; ?>">
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($related_request && !$reply_message): ?>
                    <div class="bg-blue-50 border border-blue-200 rounded p-4 mb-4">
                        <p class="text-sm text-blue-800">
                            <strong>Related to:</strong> Blood request for <?php echo htmlspecialchars($related_request['blood_group']); ?> 
                            in <?php echo htmlspecialchars($related_request['location']); ?>
                        </p>
                        <input type="hidden" name="related_request_id" value="<?php echo $related_request['id']; ?>">
                    </div>
                <?php endif; ?>

                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700">Subject *</label>
                    <input type="text" id="subject" name="subject" required
                        value="<?php echo htmlspecialchars($subject ?? $prefilled_subject); ?>"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="body" class="block text-sm font-medium text-gray-700">Message *</label>
                    <textarea id="body" name="body" rows="6" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"><?php echo htmlspecialchars($body ?? $prefilled_body); ?></textarea>
                </div>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Send Message
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-6">
            <a href="/blood-system/messages/inbox.php" class="text-indigo-600 hover:text-indigo-500">
                ← Back to Messages
            </a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

