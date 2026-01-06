<?php
/**
 * Assign Volunteers to Events (Admin Only)
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireRole('Admin');

$page_title = 'Assign Volunteers to Events';
require_once '../includes/header.php';

$user_id = getUserId();
$error = '';
$success = '';

// Handle assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $volunteer_id = intval($_POST['volunteer_id'] ?? 0);
    $emergency_id = intval($_POST['emergency_id'] ?? 0);
    
    if (empty($volunteer_id) || empty($emergency_id)) {
        $error = 'Please select both volunteer and event.';
    } else {
        try {
            // Check if already assigned
            $stmt = $pdo->prepare("
                SELECT * FROM volunteer_event_assignments 
                WHERE volunteer_id = ? AND emergency_id = ? AND status != 'Cancelled'
            ");
            $stmt->execute([$volunteer_id, $emergency_id]);
            if ($stmt->fetch()) {
                $error = 'This volunteer is already assigned to this event.';
            } else {
                // Create assignment
                $stmt = $pdo->prepare("
                    INSERT INTO volunteer_event_assignments (volunteer_id, emergency_id, assigned_by, status)
                    VALUES (?, ?, ?, 'Assigned')
                ");
                $stmt->execute([$volunteer_id, $emergency_id, $user_id]);
                
                $success = 'Volunteer assigned to event successfully!';
            }
        } catch (PDOException $e) {
            $error = 'Failed to assign volunteer: ' . $e->getMessage();
        }
    }
}

// Get selected volunteer if specified
$selected_volunteer_id = $_GET['volunteer_id'] ?? null;

// Get all approved volunteers
$stmt = $pdo->query("
    SELECT v.id, v.user_id, u.full_name, u.email, u.phone
    FROM volunteers v
    JOIN users u ON v.user_id = u.id
    WHERE v.status = 'Approved'
    ORDER BY u.full_name
");
$volunteers = $stmt->fetchAll();

// Get all active emergencies
$stmt = $pdo->query("
    SELECT id, title, category, location, description
    FROM emergencies
    WHERE status = 'Active'
    ORDER BY created_at DESC
");
$emergencies = $stmt->fetchAll();

// Get recent assignments
$stmt = $pdo->query("
    SELECT vea.*, u.full_name as volunteer_name, e.title as event_title, e.category, 
           admin.full_name as assigned_by_name
    FROM volunteer_event_assignments vea
    JOIN volunteers v ON vea.volunteer_id = v.id
    JOIN users u ON v.user_id = u.id
    JOIN emergencies e ON vea.emergency_id = e.id
    JOIN users admin ON vea.assigned_by = admin.id
    ORDER BY vea.assigned_at DESC
    LIMIT 20
");
$assignments = $stmt->fetchAll();
?>

<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Assign Volunteers to Events</h1>
            <p class="mt-2 text-sm text-gray-600">Assign approved volunteers to emergency events</p>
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

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Assignment Form -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4">New Assignment</h2>
                
                <form method="POST" class="space-y-4">
                    <div>
                        <label for="volunteer_id" class="block text-sm font-medium text-gray-700">Select Volunteer *</label>
                        <select id="volunteer_id" name="volunteer_id" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Choose a volunteer...</option>
                            <?php foreach ($volunteers as $vol): ?>
                                <option value="<?php echo $vol['id']; ?>" 
                                    <?php echo ($selected_volunteer_id == $vol['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($vol['full_name']); ?> 
                                    (<?php echo htmlspecialchars($vol['email']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="emergency_id" class="block text-sm font-medium text-gray-700">Select Event *</label>
                        <select id="emergency_id" name="emergency_id" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Choose an event...</option>
                            <?php foreach ($emergencies as $emergency): ?>
                                <option value="<?php echo $emergency['id']; ?>">
                                    <?php echo htmlspecialchars($emergency['title']); ?> 
                                    - <?php echo htmlspecialchars($emergency['category']); ?> 
                                    (<?php echo htmlspecialchars($emergency['location']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Assign Volunteer
                        </button>
                    </div>
                </form>
            </div>

            <!-- Event Categories Info -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Event Categories</h2>
                <div class="space-y-3">
                    <div class="flex items-center p-3 bg-green-50 rounded">
                        <span class="text-2xl mr-3">🏃</span>
                        <div>
                            <div class="font-semibold">Marathon</div>
                            <div class="text-sm text-gray-600">Support during marathon events</div>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-orange-50 rounded">
                        <span class="text-2xl mr-3">🌍</span>
                        <div>
                            <div class="font-semibold">Earthquake</div>
                            <div class="text-sm text-gray-600">Earthquake relief operations</div>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-blue-50 rounded">
                        <span class="text-2xl mr-3">🌊</span>
                        <div>
                            <div class="font-semibold">Flood</div>
                            <div class="text-sm text-gray-600">Flood relief and rescue</div>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-red-50 rounded">
                        <span class="text-2xl mr-3">🔥</span>
                        <div>
                            <div class="font-semibold">Fire</div>
                            <div class="text-sm text-gray-600">Fire emergency response</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Assignments -->
        <div class="bg-white shadow rounded-lg p-6 mt-6">
            <h2 class="text-xl font-semibold mb-4">Recent Assignments</h2>
            <?php if (empty($assignments)): ?>
                <p class="text-gray-500">No assignments yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Volunteer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Event</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned By</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($assignments as $assignment): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($assignment['volunteer_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($assignment['event_title']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800">
                                            <?php echo htmlspecialchars($assignment['category']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($assignment['assigned_by_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full <?php 
                                            echo $assignment['status'] === 'Completed' ? 'bg-green-100 text-green-800' : 
                                                ($assignment['status'] === 'Cancelled' ? 'bg-red-100 text-red-800' : 
                                                ($assignment['status'] === 'Accepted' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800')); 
                                        ?>">
                                            <?php echo htmlspecialchars($assignment['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M d, Y', strtotime($assignment['assigned_at'])); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-6">
            <a href="/blood-system/admin/manage_volunteers.php" 
                class="text-indigo-600 hover:text-indigo-500 mr-4">
                ← Manage Volunteers
            </a>
            <a href="/blood-system/dashboard/admin.php" 
                class="text-indigo-600 hover:text-indigo-500">
                ← Back to Admin Dashboard
            </a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

