<?php
/**
 * Emergency Contacts Management (Admin Only)
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireRole('Admin');

$page_title = 'Emergency Contacts';
require_once '../includes/header.php';

$error = '';
$success = '';

// Handle add/edit/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $designation = trim($_POST['designation'] ?? '');
        
        if (empty($name) || empty($phone)) {
            $error = 'Name and phone are required.';
        } else {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO emergency_contacts (name, phone, email, designation)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$name, $phone, $email, $designation]);
                $success = 'Emergency contact added successfully.';
            } catch (PDOException $e) {
                $error = 'Failed to add contact. Please try again.';
            }
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? null;
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $designation = trim($_POST['designation'] ?? '');
        
        if (empty($name) || empty($phone) || !$id) {
            $error = 'Name and phone are required.';
        } else {
            try {
                $stmt = $pdo->prepare("
                    UPDATE emergency_contacts 
                    SET name = ?, phone = ?, email = ?, designation = ?
                    WHERE id = ?
                ");
                $stmt->execute([$name, $phone, $email, $designation, $id]);
                $success = 'Emergency contact updated successfully.';
            } catch (PDOException $e) {
                $error = 'Failed to update contact. Please try again.';
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'] ?? null;
        if ($id) {
            try {
                $stmt = $pdo->prepare("DELETE FROM emergency_contacts WHERE id = ?");
                $stmt->execute([$id]);
                $success = 'Emergency contact deleted successfully.';
            } catch (PDOException $e) {
                $error = 'Failed to delete contact. Please try again.';
            }
        }
    }
}

// Get all contacts
$stmt = $pdo->query("SELECT * FROM emergency_contacts ORDER BY name");
$contacts = $stmt->fetchAll();

// Get contact for editing
$edit_contact = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM emergency_contacts WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_contact = $stmt->fetch();
}
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Emergency Contacts Management</h1>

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

        <!-- Add/Edit Form -->
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4">
                <?php echo $edit_contact ? 'Edit Contact' : 'Add New Contact'; ?>
            </h2>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="<?php echo $edit_contact ? 'edit' : 'add'; ?>">
                <?php if ($edit_contact): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_contact['id']; ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name *</label>
                        <input type="text" id="name" name="name" required
                            value="<?php echo htmlspecialchars($edit_contact['name'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone *</label>
                        <input type="tel" id="phone" name="phone" required
                            value="<?php echo htmlspecialchars($edit_contact['phone'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="email" name="email"
                            value="<?php echo htmlspecialchars($edit_contact['email'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="designation" class="block text-sm font-medium text-gray-700">Designation</label>
                        <input type="text" id="designation" name="designation"
                            value="<?php echo htmlspecialchars($edit_contact['designation'] ?? ''); ?>"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md">
                        <?php echo $edit_contact ? 'Update' : 'Add'; ?> Contact
                    </button>
                    <?php if ($edit_contact): ?>
                        <a href="/blood-system/admin/emergency_contacts.php" 
                           class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-md">
                            Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Contacts List -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">All Emergency Contacts</h2>
            <?php if (empty($contacts)): ?>
                <p class="text-gray-500">No emergency contacts added yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Designation</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($contacts as $contact): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($contact['name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>" class="text-indigo-600">
                                            <?php echo htmlspecialchars($contact['phone']); ?>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php if ($contact['email']): ?>
                                            <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="text-indigo-600">
                                                <?php echo htmlspecialchars($contact['email']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php echo htmlspecialchars($contact['designation'] ?? '-'); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="?edit=<?php echo $contact['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this contact?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">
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

        <div class="mt-6">
            <a href="/blood-system/dashboard/admin.php" class="text-indigo-600 hover:text-indigo-500">
                ← Back to Admin Dashboard
            </a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

