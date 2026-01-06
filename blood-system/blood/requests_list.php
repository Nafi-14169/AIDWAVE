<?php
/**
 * View All Blood Requests
 * Users can see all blood requests and respond to them
 */

require_once '../config/db.php';
require_once '../config/session.php';

$page_title = 'Blood Requests';
require_once '../includes/header.php';

$user_id = isLoggedIn() ? getUserId() : null;
$error = '';
$success = '';

// Handle marking request as fulfilled (only by requester or admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!isLoggedIn()) {
        $error = 'Please login to perform this action.';
    } else {
        $action = $_POST['action'];
        $request_id = intval($_POST['request_id'] ?? 0);
        
        if ($action === 'fulfill') {
            try {
                // Check if user is the requester or an admin
                $stmt = $pdo->prepare("SELECT user_id FROM blood_requests WHERE id = ?");
                $stmt->execute([$request_id]);
                $request = $stmt->fetch();
                
                if (!$request) {
                    $error = 'Request not found.';
                } elseif ($request['user_id'] == $user_id || hasRole('Admin')) {
                    $stmt = $pdo->prepare("UPDATE blood_requests SET status = 'Fulfilled', fulfilled_at = NOW() WHERE id = ?");
                    $stmt->execute([$request_id]);
                    $success = 'Request marked as fulfilled.';
                } else {
                    $error = 'You do not have permission to perform this action.';
                }
            } catch (PDOException $e) {
                $error = 'Failed to update request: ' . $e->getMessage();
            }
        } elseif ($action === 'cancel') {
            try {
                // Only requester can cancel
                $stmt = $pdo->prepare("SELECT user_id FROM blood_requests WHERE id = ?");
                $stmt->execute([$request_id]);
                $request = $stmt->fetch();
                
                if (!$request) {
                    $error = 'Request not found.';
                } elseif ($request['user_id'] == $user_id || hasRole('Admin')) {
                    $stmt = $pdo->prepare("UPDATE blood_requests SET status = 'Cancelled' WHERE id = ?");
                    $stmt->execute([$request_id]);
                    $success = 'Request cancelled.';
                } else {
                    $error = 'You do not have permission to cancel this request.';
                }
            } catch (PDOException $e) {
                $error = 'Failed to cancel request: ' . $e->getMessage();
            }
        }
    }
}

// Get filter parameters
$filter_status = $_GET['status'] ?? 'all'; // Default to show all requests
$filter_blood_group = $_GET['blood_group'] ?? 'all';
$filter_urgency = $_GET['urgency'] ?? 'all';
$search_query = trim($_GET['search'] ?? '');

// Build query
$query = "
    SELECT br.*, u.full_name as requester_name, u.phone as requester_phone, u.email as requester_email
    FROM blood_requests br
    JOIN users u ON br.user_id = u.id
    WHERE 1=1
";

$params = [];

if ($filter_status !== 'all') {
    $query .= " AND br.status = ?";
    $params[] = $filter_status;
}

if ($filter_blood_group !== 'all') {
    $query .= " AND br.blood_group = ?";
    $params[] = $filter_blood_group;
}

if ($filter_urgency !== 'all') {
    $query .= " AND br.urgency = ?";
    $params[] = $filter_urgency;
}

// Add search functionality
if (!empty($search_query)) {
    $query .= " AND (
        br.location LIKE ? OR 
        br.description LIKE ? OR 
        u.full_name LIKE ? OR
        u.phone LIKE ?
    )";
    $search_param = '%' . $search_query . '%';
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$query .= " ORDER BY 
    CASE br.urgency 
        WHEN 'Critical' THEN 1 
        WHEN 'High' THEN 2 
        WHEN 'Medium' THEN 3 
        WHEN 'Low' THEN 4 
    END,
    br.created_at DESC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {
    $requests = [];
    $error = 'Failed to load requests: ' . $e->getMessage();
}

// Get user's blood group if logged in
$user_blood_group = null;
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT blood_group FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    $user_blood_group = $user['blood_group'] ?? null;
}
?>

<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-list text-red-600 mr-3"></i>Blood Requests
                </h1>
                <p class="mt-2 text-sm text-gray-600">View and respond to blood donation requests</p>
            </div>
            <?php if (isLoggedIn()): ?>
                <a href="/blood-system/blood/request.php" 
                    class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center justify-center">
                    <i class="fas fa-plus mr-2"></i>New Request
                </a>
            <?php else: ?>
                <a href="/blood-system/auth/login.php" 
                    class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login to Request
                </a>
            <?php endif; ?>
        </div>

        <?php if ($error): ?>
            <div id="errorMessage" class="hidden"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div id="successMessage" class="hidden"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <!-- Search and Filters -->
        <div class="card-white p-4 md:p-6 mb-6">
            <!-- Search Bar -->
            <div class="mb-4">
                <form method="GET" class="flex gap-2">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" 
                        placeholder="Search by location, requester name, phone, or description..."
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="submit" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md">
                        🔍 Search
                    </button>
                    <?php if (!empty($search_query)): ?>
                        <a href="/blood-system/blood/requests_list.php" 
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md">
                            Clear
                        </a>
                    <?php endif; ?>
                    <!-- Preserve other filters in search -->
                    <input type="hidden" name="status" value="<?php echo htmlspecialchars($filter_status); ?>">
                    <input type="hidden" name="blood_group" value="<?php echo htmlspecialchars($filter_blood_group); ?>">
                    <input type="hidden" name="urgency" value="<?php echo htmlspecialchars($filter_urgency); ?>">
                </form>
            </div>
            
            <!-- Filters -->
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <?php if (!empty($search_query)): ?>
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_query); ?>">
                <?php endif; ?>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select id="status" name="status" 
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="all" <?php echo $filter_status === 'all' ? 'selected' : ''; ?>>All Status</option>
                        <option value="Pending" <?php echo $filter_status === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Fulfilled" <?php echo $filter_status === 'Fulfilled' ? 'selected' : ''; ?>>Fulfilled</option>
                        <option value="Cancelled" <?php echo $filter_status === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <div>
                    <label for="blood_group" class="block text-sm font-medium text-gray-700 mb-1">Blood Group</label>
                    <select id="blood_group" name="blood_group" 
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="all" <?php echo $filter_blood_group === 'all' ? 'selected' : ''; ?>>All Groups</option>
                        <option value="A+" <?php echo $filter_blood_group === 'A+' ? 'selected' : ''; ?>>A+</option>
                        <option value="A-" <?php echo $filter_blood_group === 'A-' ? 'selected' : ''; ?>>A-</option>
                        <option value="B+" <?php echo $filter_blood_group === 'B+' ? 'selected' : ''; ?>>B+</option>
                        <option value="B-" <?php echo $filter_blood_group === 'B-' ? 'selected' : ''; ?>>B-</option>
                        <option value="AB+" <?php echo $filter_blood_group === 'AB+' ? 'selected' : ''; ?>>AB+</option>
                        <option value="AB-" <?php echo $filter_blood_group === 'AB-' ? 'selected' : ''; ?>>AB-</option>
                        <option value="O+" <?php echo $filter_blood_group === 'O+' ? 'selected' : ''; ?>>O+</option>
                        <option value="O-" <?php echo $filter_blood_group === 'O-' ? 'selected' : ''; ?>>O-</option>
                    </select>
                </div>
                <div>
                    <label for="urgency" class="block text-sm font-medium text-gray-700 mb-1">Urgency</label>
                    <select id="urgency" name="urgency" 
                        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="all" <?php echo $filter_urgency === 'all' ? 'selected' : ''; ?>>All Urgency</option>
                        <option value="Critical" <?php echo $filter_urgency === 'Critical' ? 'selected' : ''; ?>>Critical</option>
                        <option value="High" <?php echo $filter_urgency === 'High' ? 'selected' : ''; ?>>High</option>
                        <option value="Medium" <?php echo $filter_urgency === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                        <option value="Low" <?php echo $filter_urgency === 'Low' ? 'selected' : ''; ?>>Low</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Blood Requests List -->
        <div class="card-white overflow-hidden">
            <?php if (empty($requests)): ?>
                <div class="p-8 text-center text-gray-500">
                    <p class="text-lg">No blood requests found.</p>
                    <?php if (isLoggedIn()): ?>
                        <a href="/blood-system/blood/request.php" class="text-indigo-600 hover:text-indigo-500 mt-2 inline-block">
                            Create a new request
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Blood Group</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requester</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Urgency</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($requests as $request): ?>
                                <tr class="<?php echo $request['status'] === 'Pending' ? 'bg-yellow-50' : ''; ?>">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 font-semibold">
                                            <?php echo htmlspecialchars($request['blood_group']); ?>
                                        </span>
                                        <?php if ($user_blood_group && $user_blood_group === $request['blood_group'] && $request['status'] === 'Pending'): ?>
                                            <span class="ml-2 text-xs text-green-600 font-semibold">✓ Match</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($request['location']); ?></div>
                                        <?php if ($request['description']): ?>
                                            <div class="text-xs text-gray-500 mt-1"><?php echo htmlspecialchars(substr($request['description'], 0, 50)); ?><?php echo strlen($request['description']) > 50 ? '...' : ''; ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($request['requester_name']); ?></div>
                                        <?php if (isLoggedIn()): ?>
                                            <div class="mt-1">
                                                <button type="button" 
                                                    onclick="toggleContactInfo(<?php echo $request['id']; ?>)"
                                                    class="text-xs text-red-600 hover:text-red-700 font-semibold">
                                                    <i class="fas fa-eye mr-1"></i>Show Contact
                                                </button>
                                                <div id="contactInfo<?php echo $request['id']; ?>" class="hidden mt-2 space-y-1">
                                                    <?php if ($request['requester_phone']): ?>
                                                        <div class="text-xs">
                                                            <i class="fas fa-phone text-red-600 mr-1"></i>
                                                            <a href="tel:<?php echo htmlspecialchars($request['requester_phone']); ?>" 
                                                               class="text-red-600 hover:text-red-700 font-semibold">
                                                                <?php echo htmlspecialchars($request['requester_phone']); ?>
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if ($request['requester_email']): ?>
                                                        <div class="text-xs">
                                                            <i class="fas fa-envelope text-red-600 mr-1"></i>
                                                            <a href="mailto:<?php echo htmlspecialchars($request['requester_email']); ?>" 
                                                               class="text-red-600 hover:text-red-700 font-semibold">
                                                                <?php echo htmlspecialchars($request['requester_email']); ?>
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-xs text-gray-500 mt-1">Login to view contact</p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full <?php 
                                            echo $request['urgency'] === 'Critical' ? 'bg-red-100 text-red-800' : 
                                                ($request['urgency'] === 'High' ? 'bg-orange-100 text-orange-800' : 
                                                ($request['urgency'] === 'Medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800')); 
                                        ?>">
                                            <?php echo htmlspecialchars($request['urgency']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full <?php 
                                            echo $request['status'] === 'Fulfilled' ? 'bg-green-100 text-green-800' : 
                                                ($request['status'] === 'Cancelled' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800'); 
                                        ?>">
                                            <?php echo htmlspecialchars($request['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M d, Y', strtotime($request['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?php if (isLoggedIn()): ?>
                                            <?php if ($user_blood_group && $user_blood_group === $request['blood_group'] && $request['status'] === 'Pending' && $request['user_id'] != $user_id): ?>
                                                <!-- I'm Available Button for Matching Blood Group -->
                                                <a href="/blood-system/messages/send.php?to=<?php echo $request['user_id']; ?>&request=<?php echo $request['id']; ?>&available=1" 
                                                    class="inline-flex items-center px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-md mr-2" 
                                                    title="I'm Available to Donate">
                                                    ✓ I'm Available
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($request['requester_phone']): ?>
                                                <a href="tel:<?php echo htmlspecialchars($request['requester_phone']); ?>" 
                                                    class="text-indigo-600 hover:text-indigo-900 mr-2" title="Call">
                                                    📞
                                                </a>
                                            <?php endif; ?>
                                            <a href="/blood-system/messages/send.php?to=<?php echo $request['user_id']; ?>&request=<?php echo $request['id']; ?>" 
                                                class="text-indigo-600 hover:text-indigo-900 mr-2" title="Message">
                                                💬 Message
                                            </a>
                                            <?php if ($request['user_id'] == $user_id || hasRole('Admin')): ?>
                                                <?php if ($request['status'] === 'Pending'): ?>
                                                    <form method="POST" class="inline" id="fulfillForm<?php echo $request['id']; ?>">
                                                        <input type="hidden" name="action" value="fulfill">
                                                        <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                                        <button type="button" 
                                                            class="text-green-600 hover:text-green-900 font-semibold" 
                                                            title="Mark as Fulfilled"
                                                            onclick="handleFulfill(<?php echo $request['id']; ?>)">
                                                            <i class="fas fa-check-circle"></i>
                                                        </button>
                                                    </form>
                                                    <form method="POST" class="inline" id="cancelForm<?php echo $request['id']; ?>">
                                                        <input type="hidden" name="action" value="cancel">
                                                        <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                                        <button type="button" 
                                                            class="text-red-600 hover:text-red-900 ml-2 font-semibold" 
                                                            title="Cancel"
                                                            onclick="handleCancel(<?php echo $request['id']; ?>)">
                                                            <i class="fas fa-times-circle"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <a href="/blood-system/auth/login.php" class="text-indigo-600 hover:text-indigo-900">
                                                Login to respond
                                            </a>
                                        <?php endif; ?>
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

<script>
function handleFulfill(requestId) {
    confirmAction('Mark this request as fulfilled?', 'Mark as Fulfilled').then((result) => {
        if (result.isConfirmed) {
            document.getElementById('fulfillForm' + requestId).submit();
        }
    });
}

function handleCancel(requestId) {
    confirmAction('Are you sure you want to cancel this request?', 'Cancel Request').then((result) => {
        if (result.isConfirmed) {
            document.getElementById('cancelForm' + requestId).submit();
        }
    });
}

function toggleContactInfo(requestId) {
    const contactInfo = document.getElementById('contactInfo' + requestId);
    const button = event.target.closest('button');
    
    if (contactInfo.classList.contains('hidden')) {
        contactInfo.classList.remove('hidden');
        button.innerHTML = '<i class="fas fa-eye-slash mr-1"></i>Hide Contact';
    } else {
        contactInfo.classList.add('hidden');
        button.innerHTML = '<i class="fas fa-eye mr-1"></i>Show Contact';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    <?php if ($error): ?>
        showError('<?php echo addslashes($error); ?>', 'Error');
    <?php endif; ?>
    
    <?php if ($success): ?>
        showSuccess('<?php echo addslashes($success); ?>', 'Success');
    <?php endif; ?>
});
</script>

<?php require_once '../includes/footer.php'; ?>

