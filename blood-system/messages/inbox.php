<?php
/**
 * Messages Inbox
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Messages';
require_once '../includes/header.php';

$user_id = getUserId();

// Mark message as read if requested
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ? AND to_user_id = ?");
    $stmt->execute([$_GET['mark_read'], $user_id]);
    header('Location: /blood-system/messages/inbox.php');
    exit;
}

// Get inbox messages
$stmt = $pdo->prepare("
    SELECT m.*, u_from.full_name as from_name, u_from.username as from_username,
           br.blood_group, br.location as request_location
    FROM messages m
    JOIN users u_from ON m.from_user_id = u_from.id
    LEFT JOIN blood_requests br ON m.related_request_id = br.id
    WHERE m.to_user_id = ?
    ORDER BY m.is_read ASC, m.created_at DESC
");
$stmt->execute([$user_id]);
$messages = $stmt->fetchAll();

// Get unread count
$unread_count = count(array_filter($messages, function($m) { return !$m['is_read']; }));

// Get sent messages
$stmt = $pdo->prepare("
    SELECT m.*, u_to.full_name as to_name, u_to.username as to_username
    FROM messages m
    JOIN users u_to ON m.to_user_id = u_to.id
    WHERE m.from_user_id = ?
    ORDER BY m.created_at DESC
");
$stmt->execute([$user_id]);
$sent_messages = $stmt->fetchAll();

$active_tab = $_GET['tab'] ?? 'inbox';
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Messages</h1>
            <a href="/blood-system/messages/send.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
                Send Message
            </a>
        </div>

        <!-- Tabs -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="-mb-px flex space-x-8">
                <a href="?tab=inbox" 
                   class="<?php echo $active_tab === 'inbox' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Inbox <?php if ($unread_count > 0): ?><span class="bg-red-500 text-white rounded-full px-2 py-1 text-xs"><?php echo $unread_count; ?></span><?php endif; ?>
                </a>
                <a href="?tab=sent" 
                   class="<?php echo $active_tab === 'sent' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Sent
                </a>
            </nav>
        </div>

        <!-- Inbox Messages -->
        <?php if ($active_tab === 'inbox'): ?>
            <div class="bg-white shadow rounded-lg">
                <?php if (empty($messages)): ?>
                    <div class="p-8 text-center">
                        <div class="text-6xl mb-4">📬</div>
                        <p class="text-gray-500">No messages yet.</p>
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-gray-200">
                        <?php foreach ($messages as $message): ?>
                            <div class="p-6 <?php echo !$message['is_read'] ? 'bg-blue-50' : ''; ?> hover:bg-gray-50">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-2">
                                            <h3 class="text-lg font-semibold text-gray-900">
                                                <?php echo htmlspecialchars($message['subject']); ?>
                                            </h3>
                                            <?php if (!$message['is_read']): ?>
                                                <span class="ml-2 bg-blue-500 text-white text-xs rounded-full px-2 py-1">New</span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-2">
                                            From: <strong><?php echo htmlspecialchars($message['from_name']); ?></strong> 
                                            (<?php echo htmlspecialchars($message['from_username']); ?>)
                                        </p>
                                        <?php if ($message['related_request_id']): ?>
                                            <p class="text-xs text-indigo-600 mb-2">
                                                Related to blood request: <?php echo htmlspecialchars($message['blood_group']); ?> - <?php echo htmlspecialchars($message['request_location']); ?>
                                            </p>
                                        <?php endif; ?>
                                        <p class="text-gray-700 mb-2"><?php echo nl2br(htmlspecialchars($message['body'])); ?></p>
                                        <p class="text-xs text-gray-500">
                                            <?php echo date('M d, Y H:i', strtotime($message['created_at'])); ?>
                                        </p>
                                        <div class="mt-3 flex gap-2">
                                            <a href="/blood-system/messages/send.php?to=<?php echo $message['from_user_id']; ?>&reply=<?php echo $message['id']; ?>" 
                                               class="inline-flex items-center px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-md">
                                                💬 Reply
                                            </a>
                                            <?php if ($message['related_request_id']): ?>
                                                <a href="/blood-system/blood/requests_list.php" 
                                                   class="inline-flex items-center px-3 py-1 bg-gray-600 hover:bg-gray-700 text-white text-xs font-semibold rounded-md">
                                                    View Request
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex flex-col gap-2">
                                        <?php if (!$message['is_read']): ?>
                                            <a href="?mark_read=<?php echo $message['id']; ?>" 
                                               class="text-sm text-indigo-600 hover:text-indigo-800">
                                                Mark as read
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Sent Messages -->
        <?php if ($active_tab === 'sent'): ?>
            <div class="bg-white shadow rounded-lg">
                <?php if (empty($sent_messages)): ?>
                    <div class="p-8 text-center">
                        <div class="text-6xl mb-4">📤</div>
                        <p class="text-gray-500">No sent messages yet.</p>
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-gray-200">
                        <?php foreach ($sent_messages as $message): ?>
                            <div class="p-6 hover:bg-gray-50">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        <?php echo htmlspecialchars($message['subject']); ?>
                                    </h3>
                                    <p class="text-sm text-gray-600 mb-2">
                                        To: <strong><?php echo htmlspecialchars($message['to_name']); ?></strong> 
                                        (<?php echo htmlspecialchars($message['to_username']); ?>)
                                    </p>
                                    <p class="text-gray-700 mb-2"><?php echo nl2br(htmlspecialchars($message['body'])); ?></p>
                                    <p class="text-xs text-gray-500">
                                        <?php echo date('M d, Y H:i', strtotime($message['created_at'])); ?>
                                        <?php if ($message['is_read']): ?>
                                            <span class="text-green-600 ml-2">✓ Read</span>
                                        <?php else: ?>
                                            <span class="text-gray-400 ml-2">Unread</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

