<?php
/**
 * Admin Dashboard - Professional UI/UX Design
 */

require_once '../config/db.php';
require_once '../config/session.php';
requireRole('Admin');

$page_title = 'Admin Dashboard';
require_once '../includes/header.php';

// Get comprehensive statistics
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
$total_users = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM blood_requests WHERE status = 'Pending'");
$pending_requests = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM emergencies WHERE status = 'Active'");
$active_emergencies = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM volunteers WHERE status = 'Pending'");
$pending_volunteers = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM volunteers WHERE status = 'Approved'");
$approved_volunteers = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM blood_donations");
$total_donations = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM event_participants WHERE status = 'Applied'");
$pending_applications = $stmt->fetch()['count'];

// Get blood availability
$stmt = $pdo->query("
    SELECT blood_group, COUNT(*) as count 
    FROM users 
    WHERE blood_group IS NOT NULL AND blood_group != ''
    GROUP BY blood_group
    ORDER BY blood_group
");
$blood_availability = $stmt->fetchAll();

// Recent blood requests
$stmt = $pdo->query("
    SELECT br.*, u.full_name as requester_name
    FROM blood_requests br
    JOIN users u ON br.user_id = u.id
    ORDER BY br.created_at DESC 
    LIMIT 5
");
$recent_requests = $stmt->fetchAll();

// Recent events
$stmt = $pdo->query("
    SELECT e.*, u.full_name as posted_by_name
    FROM emergencies e
    JOIN users u ON e.posted_by = u.id
    ORDER BY e.created_at DESC 
    LIMIT 5
");
$recent_events = $stmt->fetchAll();

// Pending volunteer applications
$stmt = $pdo->query("
    SELECT v.*, u.full_name, u.email, u.phone
    FROM volunteers v
    JOIN users u ON v.user_id = u.id
    WHERE v.status = 'Pending'
    ORDER BY v.registered_at DESC
    LIMIT 5
");
$pending_volunteer_apps = $stmt->fetchAll();
?>

<div class="max-w-7xl mx-auto py-6 sm:px-4 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2 flex items-center">
                        <i class="fas fa-shield-alt text-red-600 mr-3"></i>Admin Dashboard
                    </h1>
                    <p class="text-gray-600">Welcome back! Here's an overview of your system.</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <i class="fas fa-clock"></i>
                        <span><?php echo date('l, F j, Y'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="card-white p-6 border-l-4 border-blue-500 hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Users</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo number_format($total_users); ?></p>
                        <p class="text-xs text-gray-500 mt-2">Registered members</p>
                    </div>
                    <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-3xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <!-- Pending Requests -->
            <div class="card-white p-6 border-l-4 border-orange-500 hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Pending Requests</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo number_format($pending_requests); ?></p>
                        <p class="text-xs text-gray-500 mt-2">Blood requests</p>
                    </div>
                    <div class="h-16 w-16 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-circle text-3xl text-orange-600"></i>
                    </div>
                </div>
            </div>

            <!-- Active Events -->
            <div class="card-white p-6 border-l-4 border-red-500 hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Active Events</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo number_format($active_emergencies); ?></p>
                        <p class="text-xs text-gray-500 mt-2">Ongoing events</p>
                    </div>
                    <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-check text-3xl text-red-600"></i>
                    </div>
                </div>
            </div>

            <!-- Volunteers -->
            <div class="card-white p-6 border-l-4 border-green-500 hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Volunteers</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo number_format($approved_volunteers); ?></p>
                        <p class="text-xs text-gray-500 mt-2">
                            <?php if ($pending_volunteers > 0): ?>
                                <span class="text-orange-600 font-semibold"><?php echo $pending_volunteers; ?> pending</span>
                            <?php else: ?>
                                All approved
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="h-16 w-16 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-hands-helping text-3xl text-green-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secondary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="card-white p-5 text-center">
                <div class="h-12 w-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-tint text-2xl text-purple-600"></i>
                </div>
                <p class="text-2xl font-bold text-gray-900"><?php echo number_format($total_donations); ?></p>
                <p class="text-sm text-gray-600">Total Donations</p>
            </div>
            <div class="card-white p-5 text-center">
                <div class="h-12 w-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-user-clock text-2xl text-yellow-600"></i>
                </div>
                <p class="text-2xl font-bold text-gray-900"><?php echo number_format($pending_volunteers); ?></p>
                <p class="text-sm text-gray-600">Pending Volunteers</p>
            </div>
            <div class="card-white p-5 text-center">
                <div class="h-12 w-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-file-alt text-2xl text-indigo-600"></i>
                </div>
                <p class="text-2xl font-bold text-gray-900"><?php echo number_format($pending_applications); ?></p>
                <p class="text-sm text-gray-600">Pending Applications</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-bolt text-red-600 mr-2"></i>Quick Actions
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <a href="/blood-system/admin/create_event.php" 
                   class="card-white p-6 text-center group border-2 border-red-500 hover:border-red-600 transition-all">
                    <div class="h-14 w-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-red-200 transition-colors">
                        <i class="fas fa-calendar-plus text-2xl text-red-600"></i>
                    </div>
                    <div class="font-bold text-gray-900">Create Event</div>
                    <div class="text-xs text-red-600 mt-1 font-semibold">New</div>
                </a>
                <a href="/blood-system/admin/manage_emergencies.php" 
                   class="card-white p-6 text-center group hover:shadow-lg transition-all">
                    <div class="h-14 w-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200 transition-colors">
                        <i class="fas fa-list text-2xl text-blue-600"></i>
                    </div>
                    <div class="font-bold text-gray-900">Manage Events</div>
                    <div class="text-xs text-gray-500 mt-1">View & Edit</div>
                </a>
                <a href="/blood-system/admin/manage_volunteers.php" 
                   class="card-white p-6 text-center group hover:shadow-lg transition-all">
                    <div class="h-14 w-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-green-200 transition-colors">
                        <i class="fas fa-users-cog text-2xl text-green-600"></i>
                    </div>
                    <div class="font-bold text-gray-900">Manage Volunteers</div>
                    <?php if ($pending_volunteers > 0): ?>
                        <div class="text-xs text-orange-600 mt-1 font-semibold"><?php echo $pending_volunteers; ?> pending</div>
                    <?php else: ?>
                        <div class="text-xs text-gray-500 mt-1">All approved</div>
                    <?php endif; ?>
                </a>
                <a href="/blood-system/admin/assign_volunteers.php" 
                   class="card-white p-6 text-center group hover:shadow-lg transition-all">
                    <div class="h-14 w-14 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-200 transition-colors">
                        <i class="fas fa-user-check text-2xl text-purple-600"></i>
                    </div>
                    <div class="font-bold text-gray-900">Assign Volunteers</div>
                    <div class="text-xs text-gray-500 mt-1">To events</div>
                </a>
                <a href="/blood-system/blood/requests_list.php" 
                   class="card-white p-6 text-center group hover:shadow-lg transition-all">
                    <div class="h-14 w-14 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-orange-200 transition-colors">
                        <i class="fas fa-hand-holding-heart text-2xl text-orange-600"></i>
                    </div>
                    <div class="font-bold text-gray-900">Blood Requests</div>
                    <?php if ($pending_requests > 0): ?>
                        <div class="text-xs text-orange-600 mt-1 font-semibold"><?php echo $pending_requests; ?> pending</div>
                    <?php else: ?>
                        <div class="text-xs text-gray-500 mt-1">All processed</div>
                    <?php endif; ?>
                </a>
                <a href="/blood-system/blood/availability.php" 
                   class="card-white p-6 text-center group hover:shadow-lg transition-all">
                    <div class="h-14 w-14 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-red-200 transition-colors">
                        <i class="fas fa-tint text-2xl text-red-600"></i>
                    </div>
                    <div class="font-bold text-gray-900">Blood Availability</div>
                    <div class="text-xs text-gray-500 mt-1">View inventory</div>
                </a>
                <a href="/blood-system/admin/emergency_contacts.php" 
                   class="card-white p-6 text-center group hover:shadow-lg transition-all">
                    <div class="h-14 w-14 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-yellow-200 transition-colors">
                        <i class="fas fa-phone-alt text-2xl text-yellow-600"></i>
                    </div>
                    <div class="font-bold text-gray-900">Emergency Contacts</div>
                    <div class="text-xs text-gray-500 mt-1">Manage contacts</div>
                </a>
                <a href="/blood-system/rewards/points.php" 
                   class="card-white p-6 text-center group hover:shadow-lg transition-all">
                    <div class="h-14 w-14 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-pink-200 transition-colors">
                        <i class="fas fa-gift text-2xl text-pink-600"></i>
                    </div>
                    <div class="font-bold text-gray-900">Rewards System</div>
                    <div class="text-xs text-gray-500 mt-1">Manage rewards</div>
                </a>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Pending Volunteer Applications -->
            <?php if (!empty($pending_volunteer_apps)): ?>
                <div class="card-white p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-user-clock text-red-600 mr-2"></i>Pending Volunteers
                        </h2>
                        <a href="/blood-system/admin/manage_volunteers.php" 
                           class="text-sm text-red-600 hover:text-red-700 font-semibold">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="space-y-3">
                        <?php foreach ($pending_volunteer_apps as $vol): ?>
                            <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg border border-orange-200">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-orange-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900"><?php echo htmlspecialchars($vol['full_name']); ?></p>
                                        <p class="text-xs text-gray-600"><?php echo htmlspecialchars($vol['email']); ?></p>
                                    </div>
                                </div>
                                <a href="/blood-system/admin/manage_volunteers.php" 
                                   class="text-xs bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg font-semibold">
                                    Review
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Recent Events -->
            <div class="card-white p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-calendar text-red-600 mr-2"></i>Recent Events
                    </h2>
                    <a href="/blood-system/admin/manage_emergencies.php" 
                       class="text-sm text-red-600 hover:text-red-700 font-semibold">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <?php if (empty($recent_events)): ?>
                    <p class="text-gray-500 text-center py-8">No events created yet.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recent_events as $event): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex items-center flex-1">
                                    <?php if ($event['poster']): ?>
                                        <img src="/blood-system/<?php echo htmlspecialchars($event['poster']); ?>" 
                                             alt="<?php echo htmlspecialchars($event['title']); ?>" 
                                             class="h-12 w-12 object-cover rounded-lg mr-3">
                                    <?php else: ?>
                                        <div class="h-12 w-12 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-calendar text-red-600"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-900 truncate"><?php echo htmlspecialchars($event['title']); ?></p>
                                        <div class="flex items-center space-x-2 mt-1">
                                            <span class="px-2 py-0.5 text-xs rounded-full <?php
                                                echo $event['category'] === 'Blood Donation' ? 'bg-red-100 text-red-800' :
                                                    ($event['category'] === 'Fire' ? 'bg-red-100 text-red-800' :
                                                    ($event['category'] === 'Earthquake' ? 'bg-orange-100 text-orange-800' :
                                                    ($event['category'] === 'Flood' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800')));
                                            ?>">
                                                <?php echo htmlspecialchars($event['category']); ?>
                                            </span>
                                            <span class="text-xs text-gray-500">
                                                <?php echo date('M d', strtotime($event['created_at'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <a href="/blood-system/admin/manage_emergencies.php?edit=<?php echo $event['id']; ?>" 
                                   class="ml-3 text-red-600 hover:text-red-700">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Blood Availability & Recent Requests -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Blood Availability -->
            <div class="card-white p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-tint text-red-600 mr-2"></i>Blood Availability
                </h2>
                <?php if (empty($blood_availability)): ?>
                    <p class="text-gray-500 text-center py-8">No blood donors registered yet.</p>
                <?php else: ?>
                    <div class="grid grid-cols-4 md:grid-cols-4 gap-3">
                        <?php foreach ($blood_availability as $blood): ?>
                            <div class="text-center p-4 bg-red-50 rounded-lg border-2 border-red-200 hover:border-red-400 transition-all">
                                <div class="text-2xl font-bold text-red-600 mb-1"><?php echo htmlspecialchars($blood['blood_group']); ?></div>
                                <div class="text-sm font-semibold text-gray-700"><?php echo $blood['count']; ?></div>
                                <div class="text-xs text-gray-500">donors</div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="/blood-system/blood/availability.php" 
                           class="text-sm text-red-600 hover:text-red-700 font-semibold">
                            View Full Details <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Blood Requests -->
            <div class="card-white p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-list text-red-600 mr-2"></i>Recent Blood Requests
                    </h2>
                    <a href="/blood-system/blood/requests_list.php" 
                       class="text-sm text-red-600 hover:text-red-700 font-semibold">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <?php if (empty($recent_requests)): ?>
                    <p class="text-gray-500 text-center py-8">No blood requests yet.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recent_requests as $request): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <span class="font-bold text-red-600"><?php echo htmlspecialchars($request['blood_group']); ?></span>
                                        <span class="px-2 py-0.5 text-xs rounded-full <?php 
                                            echo $request['urgency'] === 'Critical' ? 'bg-red-100 text-red-800' : 
                                                ($request['urgency'] === 'High' ? 'bg-orange-100 text-orange-800' : 
                                                ($request['urgency'] === 'Medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800')); 
                                        ?>">
                                            <?php echo htmlspecialchars($request['urgency']); ?>
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-map-marker-alt text-red-600 mr-1"></i>
                                        <?php echo htmlspecialchars($request['location']); ?>
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <?php echo htmlspecialchars($request['requester_name']); ?> • 
                                        <?php echo date('M d, Y', strtotime($request['created_at'])); ?>
                                    </p>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full ml-3 <?php 
                                    echo $request['status'] === 'Fulfilled' ? 'bg-green-100 text-green-800' : 
                                        ($request['status'] === 'Cancelled' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800'); 
                                ?>">
                                    <?php echo htmlspecialchars($request['status']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
