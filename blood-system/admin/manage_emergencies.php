<?php
/**
 * Manage Emergencies (Admin Only)
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireRole('Admin');

$page_title = 'Manage Emergencies';
require_once '../includes/header.php';

$user_id = getUserId();
$error = '';
$success = '';

// Create uploads directory if it doesn't exist
$uploads_dir = __DIR__ . '/../uploads/events/';
if (!file_exists($uploads_dir)) {
    mkdir($uploads_dir, 0777, true);
}

// Handle file upload
function handleFileUpload($file, $uploads_dir) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        return false; // Invalid file type
    }
    
    if ($file['size'] > $max_size) {
        return false; // File too large
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'event_' . time() . '_' . uniqid() . '.' . $extension;
    $filepath = $uploads_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return 'uploads/events/' . $filename;
    }
    
    return false;
}

// Handle add/edit/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $category = $_POST['category'] ?? '';
        $location = trim($_POST['location'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (empty($title) || empty($category) || empty($location)) {
            $error = 'Title, category, and location are required.';
        } else {
            // Handle poster upload
            $poster = null;
            if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
                $upload_result = handleFileUpload($_FILES['poster'], $uploads_dir);
                if ($upload_result === false) {
                    $error = 'Invalid poster file. Please upload a valid image (JPEG, PNG, GIF, WebP) under 5MB.';
                } elseif ($upload_result !== null) {
                    $poster = $upload_result;
                }
            }
            
            if (empty($error)) {
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO emergencies (title, category, location, description, poster, posted_by, status)
                        VALUES (?, ?, ?, ?, ?, ?, 'Active')
                    ");
                    $stmt->execute([$title, $category, $location, $description, $poster, $user_id]);
                    $success = 'Event posted successfully.';
                } catch (PDOException $e) {
                    $error = 'Failed to post event: ' . $e->getMessage();
                }
            }
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? null;
        $title = trim($_POST['title'] ?? '');
        $category = $_POST['category'] ?? '';
        $location = trim($_POST['location'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status = $_POST['status'] ?? 'Active';
        
        if (empty($title) || empty($category) || empty($location) || !$id) {
            $error = 'Title, category, and location are required.';
        } else {
            // Get current poster
            $stmt = $pdo->prepare("SELECT poster FROM emergencies WHERE id = ?");
            $stmt->execute([$id]);
            $current = $stmt->fetch();
            $poster = $current['poster'] ?? null;
            
            // Handle new poster upload
            if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
                $upload_result = handleFileUpload($_FILES['poster'], $uploads_dir);
                if ($upload_result === false) {
                    $error = 'Invalid poster file. Please upload a valid image (JPEG, PNG, GIF, WebP) under 5MB.';
                } elseif ($upload_result !== null) {
                    // Delete old poster if exists
                    if ($poster && file_exists(__DIR__ . '/../' . $poster)) {
                        unlink(__DIR__ . '/../' . $poster);
                    }
                    $poster = $upload_result;
                }
            }
            
            if (empty($error)) {
                try {
                    $stmt = $pdo->prepare("
                        UPDATE emergencies 
                        SET title = ?, category = ?, location = ?, description = ?, poster = ?, status = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$title, $category, $location, $description, $poster, $status, $id]);
                    $success = 'Event updated successfully.';
                } catch (PDOException $e) {
                    $error = 'Failed to update event: ' . $e->getMessage();
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? null;
        if ($id) {
            try {
                // Delete poster file if exists
                $stmt = $pdo->prepare("SELECT poster FROM emergencies WHERE id = ?");
                $stmt->execute([$id]);
                $emergency = $stmt->fetch();
                if ($emergency && $emergency['poster'] && file_exists(__DIR__ . '/../' . $emergency['poster'])) {
                    unlink(__DIR__ . '/../' . $emergency['poster']);
                }
                
                $stmt = $pdo->prepare("DELETE FROM emergencies WHERE id = ?");
                $stmt->execute([$id]);
                $success = 'Event deleted successfully.';
            } catch (PDOException $e) {
                $error = 'Failed to delete event: ' . $e->getMessage();
            }
        }
    }
}

// Get all emergencies
$stmt = $pdo->query("
    SELECT e.*, u.full_name as posted_by_name,
           COUNT(DISTINCT va.id) as volunteer_count
    FROM emergencies e
    LEFT JOIN users u ON e.posted_by = u.id
    LEFT JOIN volunteer_activities va ON e.id = va.emergency_id
    GROUP BY e.id
    ORDER BY e.created_at DESC
");
$emergencies = $stmt->fetchAll();

// Get emergency for editing
$edit_emergency = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM emergencies WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_emergency = $stmt->fetch();
}
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-calendar-plus text-red-600 mr-3"></i>Manage Events (Admin Only)
        </h1>
        <p class="text-sm text-gray-600 mb-6">Only administrators can create and manage events.</p>

        <?php if ($error): ?>
            <div id="errorMessage" class="hidden"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div id="successMessage" class="hidden"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <!-- Add/Edit Form -->
        <div class="card-white p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold flex items-center">
                    <i class="fas fa-<?php echo $edit_emergency ? 'edit' : 'plus-circle'; ?> text-red-600 mr-2"></i>
                    <?php echo $edit_emergency ? 'Edit Event' : 'Create New Event'; ?>
                </h2>
                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                    <i class="fas fa-shield-alt mr-1"></i>Admin Only
                </span>
            </div>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="<?php echo $edit_emergency ? 'edit' : 'add'; ?>">
                <?php if ($edit_emergency): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_emergency['id']; ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700">Title *</label>
                        <input type="text" id="title" name="title" required
                            value="<?php echo htmlspecialchars($edit_emergency['title'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700">Category *</label>
                        <select id="category" name="category" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select Category</option>
                            <option value="Blood Donation" <?php echo ($edit_emergency['category'] ?? '') === 'Blood Donation' ? 'selected' : ''; ?>>Blood Donation</option>
                            <option value="Marathon" <?php echo ($edit_emergency['category'] ?? '') === 'Marathon' ? 'selected' : ''; ?>>Marathon</option>
                            <option value="Earthquake" <?php echo ($edit_emergency['category'] ?? '') === 'Earthquake' ? 'selected' : ''; ?>>Earthquake</option>
                            <option value="Flood" <?php echo ($edit_emergency['category'] ?? '') === 'Flood' ? 'selected' : ''; ?>>Flood</option>
                            <option value="Fire" <?php echo ($edit_emergency['category'] ?? '') === 'Fire' ? 'selected' : ''; ?>>Fire</option>
                        </select>
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700">Location *</label>
                        <input type="text" id="location" name="location" required
                            value="<?php echo htmlspecialchars($edit_emergency['location'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <?php if ($edit_emergency): ?>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select id="status" name="status"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="Active" <?php echo ($edit_emergency['status'] ?? '') === 'Active' ? 'selected' : ''; ?>>Active</option>
                                <option value="Completed" <?php echo ($edit_emergency['status'] ?? '') === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="Cancelled" <?php echo ($edit_emergency['status'] ?? '') === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="4"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"><?php echo htmlspecialchars($edit_emergency['description'] ?? ''); ?></textarea>
                </div>

                <div>
                    <label for="poster" class="block text-sm font-medium text-gray-700">
                        Event Poster (Optional)
                        <span class="text-xs text-gray-500">- JPEG, PNG, GIF, WebP (Max 5MB)</span>
                    </label>
                    <?php if ($edit_emergency && $edit_emergency['poster']): ?>
                        <div class="mb-2">
                            <img src="/blood-system/<?php echo htmlspecialchars($edit_emergency['poster']); ?>" 
                                 alt="Current poster" 
                                 class="max-w-xs h-32 object-cover rounded border border-gray-300">
                            <p class="text-xs text-gray-500 mt-1">Current poster</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="poster" name="poster" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                        class="btn-red text-white px-6 py-2 rounded-lg font-semibold">
                        <i class="fas fa-save mr-2"></i><?php echo $edit_emergency ? 'Update' : 'Create'; ?> Event
                    </button>
                    <?php if ($edit_emergency): ?>
                        <a href="/blood-system/admin/manage_emergencies.php" 
                           class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-md">
                            Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Events List -->
        <div class="card-white p-6">
            <h2 class="text-xl font-bold mb-4 flex items-center">
                <i class="fas fa-calendar-alt text-red-600 mr-2"></i>All Events
            </h2>
            <?php if (empty($emergencies)): ?>
                <p class="text-gray-500">No emergencies posted yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Volunteers</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($emergencies as $emergency): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($emergency['title']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 py-1 text-xs rounded-full <?php
                                            echo $emergency['category'] === 'Fire' ? 'bg-red-100 text-red-800' :
                                                ($emergency['category'] === 'Earthquake' ? 'bg-orange-100 text-orange-800' :
                                                ($emergency['category'] === 'Flood' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'));
                                        ?>">
                                            <?php echo htmlspecialchars($emergency['category']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($emergency['location']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 py-1 text-xs rounded-full <?php
                                            echo $emergency['status'] === 'Active' ? 'bg-green-100 text-green-800' :
                                                ($emergency['status'] === 'Completed' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800');
                                        ?>">
                                            <?php echo htmlspecialchars($emergency['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo $emergency['volunteer_count']; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo date('M d, Y', strtotime($emergency['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="?edit=<?php echo $emergency['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this emergency?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $emergency['id']; ?>">
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-6 flex flex-wrap gap-4">
            <a href="/blood-system/admin/create_event.php" 
               class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                <i class="fas fa-plus-circle mr-2"></i>Create New Event
            </a>
            <a href="/blood-system/dashboard/admin.php" 
               class="px-6 py-3 border-2 border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition-all inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Back to Admin Dashboard
            </a>
        </div>
    </div>
</div>

<script>
function handleDelete(eventId, eventTitle) {
    confirmAction('Are you sure you want to delete the event "' + eventTitle + '"?', 'Delete Event').then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm' + eventId).submit();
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

