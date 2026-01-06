<?php
/**
 * Home Page
 */

require_once 'config/db.php';
require_once 'config/session.php';

$page_title = 'AIDWAVE - Emergency & Blood Support';
require_once 'includes/header.php';

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
$total_users = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM blood_donations");
$total_donations = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM emergencies WHERE status = 'Active'");
$active_emergencies = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM volunteers");
$total_volunteers = $stmt->fetch()['count'];

// Get recent emergencies
$stmt = $pdo->query("
    SELECT * FROM emergencies 
    WHERE status = 'Active' 
    ORDER BY created_at DESC 
    LIMIT 3
");
$recent_emergencies = $stmt->fetchAll();

// Get emergency contacts
$stmt = $pdo->query("SELECT * FROM emergency_contacts ORDER BY name LIMIT 6");
$contacts = $stmt->fetchAll();
?>
<div class="max-w-7xl mx-auto py-6 sm:px-4 lg:px-8">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-red-600 via-red-500 to-red-600 text-white rounded-2xl shadow-2xl p-8 md:p-12 mb-8 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white rounded-full -ml-24 -mb-24"></div>
        </div>
        <div class="relative text-center">
            <div class="mb-6">
                <i class="fas fa-heartbeat text-6xl md:text-7xl mb-4"></i>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4">AIDWAVE</h1>
            <p class="text-xl md:text-2xl mb-8 text-red-100">Emergency & Blood Support System</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <?php if (isLoggedIn()): ?>
                    <a href="/blood-system/dashboard/user.php" 
                       class="bg-white text-red-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-tachometer-alt mr-2"></i>Go to Dashboard
                    </a>
                <?php else: ?>
                    <a href="/blood-system/auth/register.php" 
                       class="bg-white text-red-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-user-plus mr-2"></i>Get Started
                    </a>
                    <a href="/blood-system/auth/login.php" 
                       class="bg-red-800 text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-red-900 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1 border-2 border-white">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mb-8">
        <div class="card-white p-6 text-center border-t-4 border-red-600">
            <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-users text-2xl text-red-600"></i>
            </div>
            <div class="text-3xl md:text-4xl font-bold text-red-600 mb-2"><?php echo $total_users; ?></div>
            <div class="text-sm md:text-base text-gray-600 font-medium">Registered Users</div>
        </div>
        <div class="card-white p-6 text-center border-t-4 border-red-500">
            <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-tint text-2xl text-red-600"></i>
            </div>
            <div class="text-3xl md:text-4xl font-bold text-red-600 mb-2"><?php echo $total_donations; ?></div>
            <div class="text-sm md:text-base text-gray-600 font-medium">Blood Donations</div>
        </div>
        <div class="card-white p-6 text-center border-t-4 border-blue-500">
            <div class="h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-hands-helping text-2xl text-blue-600"></i>
            </div>
            <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2"><?php echo $total_volunteers; ?></div>
            <div class="text-sm md:text-base text-gray-600 font-medium">Volunteers</div>
        </div>
        <div class="card-white p-6 text-center border-t-4 border-orange-500">
            <div class="h-16 w-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-exclamation-triangle text-2xl text-orange-600"></i>
            </div>
            <div class="text-3xl md:text-4xl font-bold text-orange-600 mb-2"><?php echo $active_emergencies; ?></div>
            <div class="text-sm md:text-base text-gray-600 font-medium">Active Emergencies</div>
        </div>
    </div>

    <!-- Features -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="card-white p-8 text-center group">
            <div class="h-20 w-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-red-200 transition-colors">
                <i class="fas fa-tint text-4xl text-red-600"></i>
            </div>
            <h3 class="text-xl font-bold mb-3 text-gray-900">Blood Donation</h3>
            <p class="text-gray-600 mb-4">Register as a blood donor and help save lives. Track your donations and earn rewards.</p>
            <a href="/blood-system/blood/availability.php" 
               class="text-red-600 hover:text-red-700 font-semibold inline-flex items-center">
                Learn more <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        <div class="card-white p-8 text-center group border-2 border-blue-500">
            <div class="h-20 w-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-200 transition-colors">
                <i class="fas fa-hands-helping text-4xl text-blue-600"></i>
            </div>
            <h3 class="text-xl font-bold mb-3 text-gray-900">Become a Volunteer</h3>
            <p class="text-gray-600 mb-4">Join our volunteer network and help during emergencies. Get approved and earn volunteer badges.</p>
            <?php if (isLoggedIn()): ?>
                <a href="/blood-system/volunteer/register.php" 
                   class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center mt-2">
                    <i class="fas fa-user-plus mr-2"></i>Apply Now
                </a>
            <?php else: ?>
                <div class="space-y-2">
                    <a href="/blood-system/auth/register.php" 
                       class="btn-red text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center">
                        <i class="fas fa-user-plus mr-2"></i>Register & Apply
                    </a>
                    <p class="text-xs text-gray-500">or <a href="/blood-system/auth/login.php" class="text-red-600 font-semibold">Login</a> if you have an account</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-white p-8 text-center group">
            <div class="h-20 w-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-orange-200 transition-colors">
                <i class="fas fa-exclamation-triangle text-4xl text-orange-600"></i>
            </div>
            <h3 class="text-xl font-bold mb-3 text-gray-900">Emergency Support</h3>
            <p class="text-gray-600 mb-4">Join emergency relief activities including marathons, earthquakes, floods, and fires.</p>
            <a href="/blood-system/emergency/list.php" 
               class="text-red-600 hover:text-red-700 font-semibold inline-flex items-center">
                View emergencies <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        <div class="card-white p-8 text-center group">
            <div class="h-20 w-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-yellow-200 transition-colors">
                <i class="fas fa-gift text-4xl text-yellow-600"></i>
            </div>
            <h3 class="text-xl font-bold mb-3 text-gray-900">Rewards System</h3>
            <p class="text-gray-600 mb-4">Earn points for donations and volunteer activities. Redeem points for rewards.</p>
            <?php if (isLoggedIn()): ?>
                <a href="/blood-system/rewards/points.php" 
                   class="text-red-600 hover:text-red-700 font-semibold inline-flex items-center">
                    View rewards <i class="fas fa-arrow-right ml-2"></i>
                </a>
            <?php else: ?>
                <a href="/blood-system/auth/register.php" 
                   class="text-red-600 hover:text-red-700 font-semibold inline-flex items-center">
                    Get started <i class="fas fa-arrow-right ml-2"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Active Emergencies -->
    <?php if (!empty($recent_emergencies)): ?>
        <div class="card-white p-6 md:p-8 mb-8">
            <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-exclamation-triangle text-red-600 mr-3"></i>Active Emergencies
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <?php foreach ($recent_emergencies as $emergency): ?>
                    <div class="card-white overflow-hidden border-l-4 <?php
                        echo $emergency['category'] === 'Blood Donation' ? 'border-red-600' :
                            ($emergency['category'] === 'Fire' ? 'border-red-600' :
                            ($emergency['category'] === 'Earthquake' ? 'border-orange-600' :
                            ($emergency['category'] === 'Flood' ? 'border-blue-600' : 'border-green-600')));
                    ?>">
                        <?php if (isset($emergency['poster']) && $emergency['poster']): ?>
                            <div class="h-40 overflow-hidden">
                                <img src="/blood-system/<?php echo htmlspecialchars($emergency['poster']); ?>" 
                                     alt="<?php echo htmlspecialchars($emergency['title']); ?>" 
                                     class="w-full h-full object-cover">
                            </div>
                        <?php endif; ?>
                        <div class="p-5">
                            <span class="px-3 py-1 text-xs rounded-full font-semibold <?php
                                echo $emergency['category'] === 'Blood Donation' ? 'bg-red-100 text-red-800' :
                                    ($emergency['category'] === 'Fire' ? 'bg-red-100 text-red-800' :
                                    ($emergency['category'] === 'Earthquake' ? 'bg-orange-100 text-orange-800' :
                                    ($emergency['category'] === 'Flood' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800')));
                            ?>">
                                <?php echo htmlspecialchars($emergency['category']); ?>
                            </span>
                            <h3 class="font-bold mt-3 mb-2 text-gray-900"><?php echo htmlspecialchars($emergency['title']); ?></h3>
                            <p class="text-sm text-gray-600 mb-3">
                                <i class="fas fa-map-marker-alt text-red-600 mr-1"></i>
                                <?php echo htmlspecialchars($emergency['location']); ?>
                            </p>
                            <a href="/blood-system/emergency/list.php" 
                               class="text-red-600 hover:text-red-700 font-semibold text-sm inline-flex items-center">
                                View details <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-6 text-center">
                <a href="/blood-system/emergency/list.php" 
                   class="btn-red text-white px-6 py-2 rounded-lg font-semibold inline-flex items-center">
                    View All Emergencies <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Emergency Contacts -->
    <?php if (!empty($contacts)): ?>
        <div class="card-white p-6 md:p-8">
            <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-phone-alt text-red-600 mr-3"></i>Emergency Contacts
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($contacts as $contact): ?>
                    <div class="card-white p-5 border-l-4 border-red-600">
                        <h3 class="font-bold mb-2 text-gray-900">
                            <i class="fas fa-user text-red-600 mr-2"></i>
                            <?php echo htmlspecialchars($contact['name']); ?>
                        </h3>
                        <?php if ($contact['designation']): ?>
                            <p class="text-sm text-gray-600 mb-3">
                                <i class="fas fa-briefcase text-red-600 mr-1"></i>
                                <?php echo htmlspecialchars($contact['designation']); ?>
                            </p>
                        <?php endif; ?>
                        <p class="text-sm mb-2">
                            <i class="fas fa-phone text-red-600 mr-2"></i>
                            <a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>" 
                               class="text-red-600 hover:text-red-700 font-semibold">
                                <?php echo htmlspecialchars($contact['phone']); ?>
                            </a>
                        </p>
                        <?php if ($contact['email']): ?>
                            <p class="text-sm">
                                <i class="fas fa-envelope text-red-600 mr-2"></i>
                                <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" 
                                   class="text-red-600 hover:text-red-700 font-semibold">
                                    <?php echo htmlspecialchars($contact['email']); ?>
                                </a>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>

