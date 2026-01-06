<?php
/**
 * Manage Volunteer Applications (Admin Only)
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireRole('Admin');

$page_title = 'Manage Volunteer Applications';
require_once '../includes/header.php';

$user_id = getUserId();
$error = '';
$success = '';

// Handle approve/reject actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $volunteer_id = intval($_POST['volunteer_id'] ?? 0);
    
    if ($action === 'approve') {
        try {
            $pdo->beginTransaction();
            
            // Get volunteer info
            $stmt = $pdo->prepare("SELECT user_id FROM volunteers WHERE id = ?");
            $stmt->execute([$volunteer_id]);
            $volunteer = $stmt->fetch();
            
            if ($volunteer) {
                // Update volunteer status
                $stmt = $pdo->prepare("UPDATE volunteers SET status = 'Approved', approved_at = NOW() WHERE id = ?");
                $stmt->execute([$volunteer_id]);
                
                // Update user role to Volunteer
                $stmt = $pdo->prepare("UPDATE users SET role = 'Volunteer' WHERE id = ?");
                $stmt->execute([$volunteer['user_id']]);
                
                $pdo->commit();
                $success = 'Volunteer application approved successfully!';
            } else {
                $error = 'Volunteer not found.';
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = 'Failed to approve volunteer: ' . $e->getMessage();
        }
    } elseif ($action === 'reject') {
        try {
            $stmt = $pdo->prepare("UPDATE volunteers SET status = 'Rejected' WHERE id = ?");
            $stmt->execute([$volunteer_id]);
            $success = 'Volunteer application rejected.';
        } catch (PDOException $e) {
            $error = 'Failed to reject volunteer: ' . $e->getMessage();
        }
    }
}

// Get filter
$filter_status = $_GET['status'] ?? 'Pending';

// Get volunteer applications
$query = "
    SELECT v.*, u.full_name, u.email, u.phone, u.blood_group, u.created_at as user_created
    FROM volunteers v
    JOIN users u ON v.user_id = u.id
    WHERE 1=1
";

$params = [];
if ($filter_status !== 'all') {
    $query .= " AND v.status = ?";
    $params[] = $filter_status;
}

$query .= " ORDER BY v.registered_at DESC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $volunteers = $stmt->fetchAll();
} catch (PDOException $e) {
    $volunteers = [];
    $error = 'Failed to load volunteers: ' . $e->getMessage();
}

// Get statistics
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected
    FROM volunteers
");
$stats = $stmt->fetch();
?>

<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Manage Volunteer Applications</h1>
            <p class="mt-2 text-sm text-gray-600">Review and approve volunteer applications</p>
        </div>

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

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-3xl">👥</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Applications</dt>
                                <dd class="text-lg font-medium text-gray-900"><?php echo $stats['total']; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-3xl">⏳</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Pending</dt>
                                <dd class="text-lg font-medium text-yellow-900"><?php echo $stats['pending']; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-3xl">✅</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Approved</dt>
                                <dd class="text-lg font-medium text-green-900"><?php echo $stats['approved']; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-3xl">❌</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Rejected</dt>
                                <dd class="text-lg font-medium text-red-900"><?php echo $stats['rejected']; ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <div class="bg-white shadow rounded-lg p-4 mb-6">
            <form method="GET" class="flex gap-4">
                <select name="status" 
                    class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="all" <?php echo $filter_status === 'all' ? 'selected' : ''; ?>>All Status</option>
                    <option value="Pending" <?php echo $filter_status === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Approved" <?php echo $filter_status === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="Rejected" <?php echo $filter_status === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                </select>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
                    Filter
                </button>
            </form>
        </div>

        <!-- Volunteer Applications List -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <?php if (empty($volunteers)): ?>
                <div class="p-8 text-center text-gray-500">
                    <p class="text-lg">No volunteer applications found.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Blood Group</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Applied Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($volunteers as $vol): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($vol['full_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($vol['email']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($vol['phone'] ?? 'N/A'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($vol['blood_group'] ?? 'N/A'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M d, Y', strtotime($vol['registered_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full <?php 
                                            echo $vol['status'] === 'Approved' ? 'bg-green-100 text-green-800' : 
                                                ($vol['status'] === 'Rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); 
                                        ?>">
                                            <?php echo htmlspecialchars($vol['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?php if ($vol['status'] === 'Pending'): ?>
                                            <form method="POST" class="inline" id="approveForm<?php echo $vol['id']; ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="volunteer_id" value="<?php echo $vol['id']; ?>">
                                                <button type="button" 
                                                    class="text-green-600 hover:text-green-900 font-semibold"
                                                    onclick="handleApprove(<?php echo $vol['id']; ?>, '<?php echo addslashes($vol['full_name']); ?>')">
                                                    <i class="fas fa-check-circle mr-1"></i>Approve
                                                </button>
                                            </form>
                                            <form method="POST" class="inline ml-4" id="rejectForm<?php echo $vol['id']; ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <input type="hidden" name="volunteer_id" value="<?php echo $vol['id']; ?>">
                                                <button type="button" 
                                                    class="text-red-600 hover:text-red-900 font-semibold"
                                                    onclick="handleReject(<?php echo $vol['id']; ?>, '<?php echo addslashes($vol['full_name']); ?>')">
                                                    <i class="fas fa-times-circle mr-1"></i>Reject
                                                </button>
                                            </form>
                                        <?php elseif ($vol['status'] === 'Approved'): ?>
                                            <a href="/blood-system/admin/assign_volunteers.php?volunteer_id=<?php echo $vol['id']; ?>" 
                                                class="text-indigo-600 hover:text-indigo-900">
                                                Assign to Event
                                            </a>
                                        <?php else: ?>
                                            <span class="text-gray-400">No actions</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <a href="/blood-system/dashboard/admin.php" 
                class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                ← Back to Admin Dashboard
            </a>
        </div>
    </div>
</div>

<script>
function handleApprove(volunteerId, name) {
    confirmAction('Approve volunteer application for ' + name + '?', 'Approve Volunteer').then((result) => {
        if (result.isConfirmed) {
            document.getElementById('approveForm' + volunteerId).submit();
        }
    });
}

function handleReject(volunteerId, name) {
    confirmAction('Reject volunteer application for ' + name + '?', 'Reject Volunteer').then((result) => {
        if (result.isConfirmed) {
            document.getElementById('rejectForm' + volunteerId).submit();
        }
    });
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

