<?php
/**
 * Emergency List
 */

require_once '../config/db.php';
require_once '../config/session.php';

$page_title = 'Emergency List';
require_once '../includes/header.php';

// Get all active emergencies
$stmt = $pdo->query("
    SELECT e.*, u.full_name as posted_by_name,
           COUNT(DISTINCT va.id) as volunteer_count
    FROM emergencies e
    LEFT JOIN users u ON e.posted_by = u.id
    LEFT JOIN volunteer_activities va ON e.id = va.emergency_id
    WHERE e.status = 'Active'
    GROUP BY e.id
    ORDER BY e.created_at DESC
");
$emergencies = $stmt->fetchAll();

// Get emergency contacts
$stmt = $pdo->query("SELECT * FROM emergency_contacts ORDER BY name");
$contacts = $stmt->fetchAll();
?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Active Emergencies</h1>

        <!-- Emergency Contacts -->
        <?php if (!empty($contacts)): ?>
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Emergency Contacts</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($contacts as $contact): ?>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h3 class="font-semibold text-lg mb-2"><?php echo htmlspecialchars($contact['name']); ?></h3>
                            <?php if ($contact['designation']): ?>
                                <p class="text-sm text-gray-600 mb-2"><?php echo htmlspecialchars($contact['designation']); ?></p>
                            <?php endif; ?>
                            <p class="text-sm"><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>" class="text-indigo-600"><?php echo htmlspecialchars($contact['phone']); ?></a></p>
                            <?php if ($contact['email']): ?>
                                <p class="text-sm"><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="text-indigo-600"><?php echo htmlspecialchars($contact['email']); ?></a></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Emergencies List -->
        <?php if (empty($emergencies)): ?>
            <div class="bg-white shadow rounded-lg p-6 text-center">
                <div class="text-6xl mb-4">🚨</div>
                <h2 class="text-2xl font-semibold mb-2">No Active Emergencies</h2>
                <p class="text-gray-600">There are currently no active emergencies.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($emergencies as $emergency): ?>
                    <div class="card-white overflow-hidden">
                        <?php if ($emergency['poster']): ?>
                            <div class="h-48 overflow-hidden">
                                <img src="/blood-system/<?php echo htmlspecialchars($emergency['poster']); ?>" 
                                     alt="<?php echo htmlspecialchars($emergency['title']); ?>" 
                                     class="w-full h-full object-cover">
                            </div>
                        <?php else: ?>
                            <div class="h-48 bg-gradient-to-br from-red-100 to-red-200 flex items-center justify-center">
                                <i class="fas fa-calendar-alt text-6xl text-red-400"></i>
                            </div>
                        <?php endif; ?>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3 py-1 text-xs rounded-full font-semibold <?php
                                    echo $emergency['category'] === 'Blood Donation' ? 'bg-red-100 text-red-800' :
                                        ($emergency['category'] === 'Fire' ? 'bg-red-100 text-red-800' :
                                        ($emergency['category'] === 'Earthquake' ? 'bg-orange-100 text-orange-800' :
                                        ($emergency['category'] === 'Flood' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800')));
                                ?>">
                                    <?php echo htmlspecialchars($emergency['category']); ?>
                                </span>
                                <span class="text-sm text-gray-500"><?php echo $emergency['volunteer_count']; ?> volunteers</span>
                            </div>
                            
                            <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($emergency['title']); ?></h3>
                            
                            <p class="text-sm text-gray-600 mb-4">
                                <strong>Location:</strong> <?php echo htmlspecialchars($emergency['location']); ?>
                            </p>
                            
                            <?php if ($emergency['description']): ?>
                                <p class="text-sm text-gray-700 mb-4"><?php echo nl2br(htmlspecialchars($emergency['description'])); ?></p>
                            <?php endif; ?>
                            
                            <p class="text-xs text-gray-500 mb-4">
                                Posted by: <?php echo htmlspecialchars($emergency['posted_by_name']); ?><br>
                                <?php echo date('M d, Y H:i', strtotime($emergency['created_at'])); ?>
                            </p>
                            
                            <?php if (isLoggedIn()): ?>
                                <?php
                                $user_id = getUserId();
                                // Check if already applied/joined
                                $stmt = $pdo->prepare("SELECT * FROM event_participants WHERE user_id = ? AND emergency_id = ?");
                                $stmt->execute([$user_id, $emergency['id']]);
                                $participation = $stmt->fetch();
                                ?>
                                
                                <?php if ($participation): ?>
                                    <div class="text-center bg-green-100 text-green-800 px-4 py-2 rounded-md">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Applied as <?php echo htmlspecialchars($participation['participation_type']); ?>
                                        <div class="text-xs mt-1">Status: <?php echo htmlspecialchars($participation['status']); ?></div>
                                    </div>
                                <?php else: ?>
                                    <div class="space-y-2">
                                        <a href="/blood-system/emergency/apply.php?id=<?php echo $emergency['id']; ?>&type=Participant" 
                                           class="block w-full text-center btn-red text-white px-4 py-2 rounded-lg font-semibold">
                                            <i class="fas fa-user-plus mr-1"></i>Apply as Participant
                                        </a>
                                        <a href="/blood-system/emergency/apply.php?id=<?php echo $emergency['id']; ?>&type=Volunteer" 
                                           class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold">
                                            <i class="fas fa-hands-helping mr-1"></i>Apply as Volunteer
                                        </a>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="/blood-system/auth/login.php" 
                                   class="block w-full text-center btn-red text-white px-4 py-2 rounded-lg font-semibold">
                                    <i class="fas fa-sign-in-alt mr-1"></i>Login to Apply
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (hasRole('Admin')): ?>
            <div class="mt-6">
                <a href="/blood-system/admin/manage_emergencies.php" 
                   class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                    <i class="fas fa-plus-circle mr-2"></i>Create New Event (Admin Only)
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>

