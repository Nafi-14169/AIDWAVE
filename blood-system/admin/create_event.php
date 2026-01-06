<?php
/**
 * Create New Event (Admin Only)
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireRole('Admin');

$page_title = 'Create New Event';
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                $success = 'Event created successfully!';
                
                // Clear form on success
                $title = $category = $location = $description = '';
            } catch (PDOException $e) {
                $error = 'Failed to create event: ' . $e->getMessage();
            }
        }
    }
}
?>

<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-calendar-plus text-red-600 mr-3"></i>Create New Event
                </h1>
                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                    <i class="fas fa-shield-alt mr-1"></i>Admin Only
                </span>
            </div>
            <p class="text-sm text-gray-600">Create a new event with poster. Users can apply to participate or volunteer.</p>
        </div>

        <?php if ($error): ?>
            <div id="errorMessage" class="hidden"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div id="successMessage" class="hidden"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <!-- Create Event Form -->
        <div class="card-white p-6 md:p-8">
            <form method="POST" enctype="multipart/form-data" class="space-y-6" id="createEventForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-heading text-red-600 mr-1"></i>Event Title *
                        </label>
                        <input type="text" id="title" name="title" required
                            value="<?php echo htmlspecialchars($title ?? ''); ?>"
                            placeholder="e.g., Blood Donation Drive 2024"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tag text-red-600 mr-1"></i>Category *
                        </label>
                        <select id="category" name="category" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                            <option value="">Select Category</option>
                            <option value="Blood Donation" <?php echo ($category ?? '') === 'Blood Donation' ? 'selected' : ''; ?>>Blood Donation</option>
                            <option value="Marathon" <?php echo ($category ?? '') === 'Marathon' ? 'selected' : ''; ?>>Marathon</option>
                            <option value="Earthquake" <?php echo ($category ?? '') === 'Earthquake' ? 'selected' : ''; ?>>Earthquake</option>
                            <option value="Flood" <?php echo ($category ?? '') === 'Flood' ? 'selected' : ''; ?>>Flood</option>
                            <option value="Fire" <?php echo ($category ?? '') === 'Fire' ? 'selected' : ''; ?>>Fire</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt text-red-600 mr-1"></i>Location *
                    </label>
                    <input type="text" id="location" name="location" required
                        value="<?php echo htmlspecialchars($location ?? ''); ?>"
                        placeholder="e.g., Dhaka, Bangladesh"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left text-red-600 mr-1"></i>Description
                    </label>
                    <textarea id="description" name="description" rows="5"
                        placeholder="Describe the event details, requirements, and any important information..."
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                </div>

                <div>
                    <label for="poster" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-image text-red-600 mr-1"></i>Event Poster (Optional)
                        <span class="text-xs text-gray-500 font-normal">- JPEG, PNG, GIF, WebP (Max 5MB)</span>
                    </label>
                    <div class="mt-2">
                        <input type="file" id="poster" name="poster" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 transition-all">
                        <p class="mt-2 text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Recommended size: 1200x600px. Poster will be displayed on event cards.
                        </p>
                    </div>
                    <div id="posterPreview" class="mt-4 hidden">
                        <img id="previewImage" src="" alt="Poster preview" class="max-w-md h-48 object-cover rounded-lg border-2 border-gray-300">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-gray-200">
                    <button type="submit"
                        class="btn-red text-white px-8 py-3 rounded-lg font-semibold text-lg flex items-center justify-center">
                        <i class="fas fa-plus-circle mr-2"></i>Create Event
                    </button>
                    <a href="/blood-system/admin/manage_emergencies.php" 
                       class="px-8 py-3 border-2 border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition-all flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Quick Links -->
        <div class="mt-6 flex flex-wrap gap-4">
            <a href="/blood-system/admin/manage_emergencies.php" 
               class="text-red-600 hover:text-red-700 font-semibold inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Back to Manage Events
            </a>
            <a href="/blood-system/dashboard/admin.php" 
               class="text-gray-600 hover:text-gray-700 font-semibold inline-flex items-center">
                <i class="fas fa-tachometer-alt mr-2"></i>Admin Dashboard
            </a>
        </div>
    </div>
</div>

<script>
// Preview poster image before upload
document.getElementById('poster')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('posterPreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('posterPreview').classList.add('hidden');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    <?php if ($error): ?>
        showError('<?php echo addslashes($error); ?>', 'Creation Failed');
    <?php endif; ?>
    
    <?php if ($success): ?>
        showSuccess('<?php echo addslashes($success); ?>', 'Event Created').then(() => {
            // Optionally redirect to manage page
            setTimeout(() => {
                window.location.href = '/blood-system/admin/manage_emergencies.php';
            }, 2000);
        });
    <?php endif; ?>
});
</script>

<?php require_once '../includes/footer.php'; ?>

