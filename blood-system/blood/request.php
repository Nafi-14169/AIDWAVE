<?php
/**
 * Blood Request
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'Request Blood';
require_once '../includes/header.php';

$user_id = getUserId();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blood_group = $_POST['blood_group'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $urgency = $_POST['urgency'] ?? 'Medium';
    $description = trim($_POST['description'] ?? '');

    if (empty($blood_group) || empty($location)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO blood_requests (user_id, blood_group, location, urgency, description, status)
                VALUES (?, ?, ?, ?, ?, 'Pending')
            ");
            $stmt->execute([$user_id, $blood_group, $location, $urgency, $description]);

            // Find potential donors and send notifications
            $stmt = $pdo->prepare("
                SELECT DISTINCT u.id, u.email, u.full_name
                FROM users u
                WHERE u.blood_group = ? 
                AND u.id != ?
                AND (u.last_donation_date IS NULL OR DATEDIFF(CURDATE(), u.last_donation_date) >= 120)
            ");
            $stmt->execute([$blood_group, $user_id]);
            $potential_donors = $stmt->fetchAll();

            $request_id = $pdo->lastInsertId();

            // Send messages to potential donors
            foreach ($potential_donors as $donor) {
                $stmt = $pdo->prepare("
                    INSERT INTO messages (from_user_id, to_user_id, subject, body, related_request_id)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $subject = "Blood Request: " . $blood_group . " needed";
                $body = "A blood request has been made for " . $blood_group . " blood group in " . $location . ". Urgency: " . $urgency . ".\n\n" . $description;
                $stmt->execute([$user_id, $donor['id'], $subject, $body, $request_id]);
            }

            $success = 'Blood request submitted successfully and is now visible to all users! Potential donors have been notified via messages.';
        } catch (PDOException $e) {
            $error = 'Failed to submit request. Please try again.';
        }
    }
}
?>
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Request Blood</h1>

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
                    <label for="blood_group" class="block text-sm font-medium text-gray-700">Blood Group Required *</label>
                    <select id="blood_group" name="blood_group" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select Blood Group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700">Location *</label>
                    <input type="text" id="location" name="location" required
                        placeholder="e.g., Dhaka Medical College, Room 205"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="urgency" class="block text-sm font-medium text-gray-700">Urgency Level *</label>
                    <select id="urgency" name="urgency" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                        <option value="Critical">Critical</option>
                    </select>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Additional Details</label>
                    <textarea id="description" name="description" rows="4"
                        placeholder="Provide any additional information about the blood request..."
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Note:</strong> Your request will be immediately visible to all users on the Blood Requests page. Eligible donors with matching blood group will also be notified via the messaging system. No admin approval is needed - your request is live instantly!
                    </p>
                </div>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-6">
            <a href="/blood-system/blood/availability.php" class="text-indigo-600 hover:text-indigo-500">
                ← Check Blood Availability
            </a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

