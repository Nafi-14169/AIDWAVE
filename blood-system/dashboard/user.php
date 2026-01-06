<?php
/**
 * User Dashboard
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireLogin();

$page_title = 'User Dashboard';
require_once '../includes/header.php';

$user_id = getUserId();

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get user points
$stmt = $pdo->prepare("SELECT * FROM user_points WHERE user_id = ?");
$stmt->execute([$user_id]);
$points = $stmt->fetch();
$total_points = $points['total_points'] ?? 0;
$blood_donation_count = $points['blood_donation_count'] ?? 0;
$volunteer_activity_count = $points['volunteer_activity_count'] ?? 0;

// Get blood donation countdown
$days_until_next_donation = null;
$can_donate = false;
if ($user['last_donation_date']) {
    $last_donation = new DateTime($user['last_donation_date']);
    $today = new DateTime();
    $diff = $today->diff($last_donation);
    $days_passed = $diff->days;
    
    if ($days_passed >= 120) {
        $can_donate = true;
    } else {
        $days_until_next_donation = 120 - $days_passed;
    }
} else {
    $can_donate = true;
}

// Get recent blood requests
$stmt = $pdo->prepare("SELECT * FROM blood_requests WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_requests = $stmt->fetchAll();

// Get unread messages count
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM messages WHERE to_user_id = ? AND is_read = 0");
$stmt->execute([$user_id]);
$unread_count = $stmt->fetch()['count'];

// Check if user is a volunteer
$is_volunteer = false;
try {
    $stmt = $pdo->prepare("SELECT status FROM volunteers WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $volunteer_status = $stmt->fetch();
    // Check if status column exists, if not, assume approved if volunteer record exists
    if ($volunteer_status) {
        if (isset($volunteer_status['status'])) {
            $is_volunteer = $volunteer_status['status'] === 'Approved';
        } else {
            // If status column doesn't exist yet, assume approved
            $is_volunteer = true;
        }
    }
} catch (PDOException $e) {
    // If column doesn't exist, check if volunteer record exists
    try {
        $stmt = $pdo->prepare("SELECT id FROM volunteers WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $is_volunteer = $stmt->fetch() !== false;
    } catch (PDOException $e2) {
        $is_volunteer = false;
    }
}

// Check if user is a donor (has donated blood)
$is_donor = false;
$donation_count = 0;
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM blood_donations WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch();
    $donation_count = $result['count'] ?? 0;
    $is_donor = $donation_count > 0;
} catch (PDOException $e) {
    // If table doesn't exist, check last_donation_date
    $donation_count = 0;
}

// Also check if user has last_donation_date (indicates they've donated)
if (!$is_donor && !empty($user['last_donation_date'])) {
    $is_donor = true;
    $donation_count = max($donation_count, 1);
}

// Check event participation badges
$is_event_participant = false;
$is_event_volunteer = false;
try {
    // Check for participant badge (completed events as participant)
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM event_participants WHERE user_id = ? AND participation_type = 'Participant' AND status IN ('Approved', 'Completed')");
    $stmt->execute([$user_id]);
    $participant_result = $stmt->fetch();
    $is_event_participant = ($participant_result['count'] ?? 0) > 0;
    
    // Check for event volunteer badge (completed events as volunteer)
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM event_participants WHERE user_id = ? AND participation_type = 'Volunteer' AND status IN ('Approved', 'Completed')");
    $stmt->execute([$user_id]);
    $volunteer_result = $stmt->fetch();
    $is_event_volunteer = ($volunteer_result['count'] ?? 0) > 0;
} catch (PDOException $e) {
    // Table might not exist yet
    $is_event_participant = false;
    $is_event_volunteer = false;
}
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Welcome Header -->
        <div class="card-white p-6 mb-6 bg-gradient-to-r from-red-50 to-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        <i class="fas fa-user-circle text-red-600 mr-2"></i>
                        Welcome, <?php echo htmlspecialchars($user['full_name']); ?>!
                    </h1>
                    <!-- Badges -->
                    <div class="flex flex-wrap gap-2 mt-3">
                        <?php if ($is_volunteer): ?>
                            <span class="badge-volunteer inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold">
                                <i class="fas fa-award mr-1"></i>Volunteer Badge
                            </span>
                        <?php endif; ?>
                        <?php if ($is_donor): ?>
                            <span class="badge-red inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold">
                                <i class="fas fa-heartbeat mr-1"></i>Donor Badge
                            </span>
                        <?php endif; ?>
                        <?php if ($is_event_participant): ?>
                            <span class="bg-purple-100 text-purple-800 border border-purple-300 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold">
                                <i class="fas fa-user-check mr-1"></i>Participant Badge
                            </span>
                        <?php endif; ?>
                        <?php if ($is_event_volunteer): ?>
                            <span class="bg-indigo-100 text-indigo-800 border border-indigo-300 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold">
                                <i class="fas fa-hands-helping mr-1"></i>Event Volunteer Badge
                            </span>
                        <?php endif; ?>
                        <?php if (!$is_volunteer && !$is_donor && !$is_event_participant && !$is_event_volunteer): ?>
                            <span class="text-xs text-gray-500 italic">Join events to earn badges!</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="/blood-system/profile/index.php" 
                       class="btn-red text-white px-6 py-2 rounded-lg font-semibold inline-flex items-center">
                        <i class="fas fa-edit mr-2"></i>Edit Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="card-white p-6 border-l-4 border-red-600">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="h-12 w-12 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-tint text-2xl text-red-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500">Total Donations</dt>
                            <dd class="text-2xl font-bold text-gray-900"><?php echo $blood_donation_count; ?></dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="card-white p-6 border-l-4 border-yellow-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="h-12 w-12 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-star text-2xl text-yellow-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500">Total Points</dt>
                            <dd class="text-2xl font-bold text-gray-900"><?php echo $total_points; ?></dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="card-white p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-envelope text-2xl text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500">Unread Messages</dt>
                            <dd class="text-2xl font-bold text-gray-900"><?php echo $unread_count; ?></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Volunteer Application Status -->
        <?php if (!$is_volunteer): ?>
            <?php
            // Check if user has pending application
            $has_pending = false;
            try {
                $stmt = $pdo->prepare("SELECT status FROM volunteers WHERE user_id = ?");
                $stmt->execute([$user_id]);
                $vol_status = $stmt->fetch();
                if ($vol_status && isset($vol_status['status']) && $vol_status['status'] === 'Pending') {
                    $has_pending = true;
                }
            } catch (PDOException $e) {
                // Status column might not exist
            }
            ?>
            <div class="card-white p-6 mb-6 bg-gradient-to-r from-blue-50 to-white border-l-4 border-blue-600">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center mb-4 md:mb-0">
                        <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-hands-helping text-2xl text-blue-600"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Become a Volunteer</h2>
                            <p class="text-sm text-gray-600">
                                <?php if ($has_pending): ?>
                                    Your application is pending approval
                                <?php else: ?>
                                    Help in emergencies and earn volunteer badges
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                    <div>
                        <?php if ($has_pending): ?>
                            <span class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 rounded-lg font-semibold">
                                <i class="fas fa-clock mr-2"></i>Pending Approval
                            </span>
                        <?php else: ?>
                            <a href="/blood-system/volunteer/register.php" 
                               class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                                <i class="fas fa-user-plus mr-2"></i>Apply Now
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Blood Donation Status -->
        <div class="card-white p-6 mb-6">
            <h2 class="text-xl font-semibold mb-4 flex items-center">
                <i class="fas fa-heartbeat text-red-600 mr-2"></i>Blood Donation Status
            </h2>
            <?php if ($can_donate): ?>
                <div class="bg-gradient-to-r from-green-50 to-green-100 border-2 border-green-400 text-green-800 px-6 py-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-2xl mr-3"></i>
                        <div>
                            <p class="font-bold text-lg">You can donate blood now!</p>
                            <p class="text-sm">আপনি এখনই রক্ত দিতে পারবেন</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="/blood-system/blood/donate.php" class="btn-red text-white px-6 py-2 rounded-lg font-semibold inline-flex items-center">
                            <i class="fas fa-tint mr-2"></i>Donate Now
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 border-2 border-yellow-400 text-yellow-800 px-6 py-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-2xl mr-3"></i>
                        <div>
                            <p class="font-bold text-lg">You can donate again after <?php echo $days_until_next_donation; ?> days</p>
                            <p class="text-sm">আপনি <?php echo $days_until_next_donation; ?> দিন পর আবার রক্ত দিতে পারবেন</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
            <a href="/blood-system/profile/index.php" class="card-white p-6 text-center group">
                <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-red-200 transition-colors">
                    <i class="fas fa-user text-2xl text-red-600"></i>
                </div>
                <div class="font-semibold text-gray-900">My Profile</div>
            </a>
            <a href="/blood-system/blood/donate.php" class="card-white p-6 text-center group">
                <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-red-200 transition-colors">
                    <i class="fas fa-tint text-2xl text-red-600"></i>
                </div>
                <div class="font-semibold text-gray-900">Donate Blood</div>
            </a>
            <a href="/blood-system/blood/request.php" class="card-white p-6 text-center group">
                <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-red-200 transition-colors">
                    <i class="fas fa-hand-holding-heart text-2xl text-red-600"></i>
                </div>
                <div class="font-semibold text-gray-900">Request Blood</div>
            </a>
            <?php if (!$is_volunteer): ?>
                <a href="/blood-system/volunteer/register.php" class="card-white p-6 text-center group border-2 border-blue-500">
                    <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200 transition-colors">
                        <i class="fas fa-hands-helping text-2xl text-blue-600"></i>
                    </div>
                    <div class="font-semibold text-gray-900">Apply Volunteer</div>
                    <div class="text-xs text-blue-600 mt-1">New</div>
                </a>
            <?php else: ?>
                <a href="/blood-system/volunteer/activities.php" class="card-white p-6 text-center group">
                    <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200 transition-colors">
                        <i class="fas fa-hands-helping text-2xl text-blue-600"></i>
                    </div>
                    <div class="font-semibold text-gray-900">Volunteer</div>
                </a>
            <?php endif; ?>
            <a href="/blood-system/blood/tracker.php" class="card-white p-6 text-center group">
                <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200 transition-colors">
                    <i class="fas fa-chart-line text-2xl text-blue-600"></i>
                </div>
                <div class="font-semibold text-gray-900">Donation Tracker</div>
            </a>
            <?php if ($is_donor): ?>
                <a href="/blood-system/blood/certificate.php" class="card-white p-6 text-center group border-2 border-yellow-500">
                    <div class="h-16 w-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-yellow-200 transition-colors">
                        <i class="fas fa-certificate text-2xl text-yellow-600"></i>
                    </div>
                    <div class="font-semibold text-gray-900">Certificate</div>
                    <div class="text-xs text-yellow-600 mt-1 font-semibold">Donor</div>
                </a>
            <?php endif; ?>
            <a href="/blood-system/rewards/points.php" class="card-white p-6 text-center group">
                <div class="h-16 w-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-yellow-200 transition-colors">
                    <i class="fas fa-gift text-2xl text-yellow-600"></i>
                </div>
                <div class="font-semibold text-gray-900">Rewards</div>
            </a>
        </div>

        <!-- Recent Blood Requests -->
        <div class="card-white p-6">
            <h2 class="text-xl font-semibold mb-4 flex items-center">
                <i class="fas fa-list text-red-600 mr-2"></i>Recent Blood Requests
            </h2>
            <?php if (empty($recent_requests)): ?>
                <p class="text-gray-500">No blood requests yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Blood Group</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Urgency</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($recent_requests as $request): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($request['blood_group']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($request['location']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 py-1 text-xs rounded-full <?php 
                                            echo $request['urgency'] === 'Critical' ? 'bg-red-100 text-red-800' : 
                                                ($request['urgency'] === 'High' ? 'bg-orange-100 text-orange-800' : 
                                                ($request['urgency'] === 'Medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800')); 
                                        ?>">
                                            <?php echo htmlspecialchars($request['urgency']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <span class="px-2 py-1 text-xs rounded-full <?php 
                                            echo $request['status'] === 'Fulfilled' ? 'bg-green-100 text-green-800' : 
                                                ($request['status'] === 'Cancelled' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800'); 
                                        ?>">
                                            <?php echo htmlspecialchars($request['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

