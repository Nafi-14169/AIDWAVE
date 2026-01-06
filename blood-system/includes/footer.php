    <!-- Footer -->
    <footer class="bg-white border-t-4 border-red-600 mt-12">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-bold text-red-600 mb-4">
                        <i class="fas fa-heartbeat mr-2"></i>AIDWAVE
                    </h3>
                    <p class="text-sm text-gray-600">
                        AIDWAVE - Connecting donors, volunteers, and those in need. Together we save lives.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/blood-system/index.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-home mr-1"></i> Home</a></li>
                        <li><a href="/blood-system/blood/availability.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-tint mr-1"></i> Blood Availability</a></li>
                        <li><a href="/blood-system/blood/requests_list.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-list mr-1"></i> Blood Requests</a></li>
                        <li><a href="/blood-system/emergency/list.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-exclamation-triangle mr-1"></i> Emergencies</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Support</h4>
                    <ul class="space-y-2">
                        <?php if (isLoggedIn()): ?>
                            <li><a href="/blood-system/dashboard/user.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-tachometer-alt mr-1"></i> Dashboard</a></li>
                            <li><a href="/blood-system/profile/index.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-user mr-1"></i> Profile</a></li>
                            <li><a href="/blood-system/messages/inbox.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-envelope mr-1"></i> Messages</a></li>
                        <?php else: ?>
                            <li><a href="/blood-system/auth/login.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-sign-in-alt mr-1"></i> Login</a></li>
                            <li><a href="/blood-system/auth/register.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-user-plus mr-1"></i> Register</a></li>
                        <?php endif; ?>
                        <li><a href="/blood-system/rewards/points.php" class="text-sm text-gray-600 hover:text-red-600 transition-colors"><i class="fas fa-gift mr-1"></i> Rewards</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><i class="fas fa-envelope mr-2 text-red-600"></i> support@bloodsystem.com</li>
                        <li><i class="fas fa-phone mr-2 text-red-600"></i> +880 1234-567890</li>
                        <li><i class="fas fa-map-marker-alt mr-2 text-red-600"></i> Dhaka, Bangladesh</li>
                    </ul>
                    <div class="mt-4 flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-red-600 transition-colors">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-red-600 transition-colors">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-red-600 transition-colors">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-gray-200">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-sm text-gray-600">
                        &copy; <?php echo date('Y'); ?> AIDWAVE. All rights reserved.
                    </p>
                    <div class="mt-4 md:mt-0 flex space-x-6 text-sm text-gray-600">
                        <a href="#" class="hover:text-red-600 transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-red-600 transition-colors">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Auto-hide success messages after 3 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const successMessages = document.querySelectorAll('.bg-green-100');
            successMessages.forEach(function(msg) {
                setTimeout(function() {
                    msg.style.transition = 'opacity 0.5s';
                    msg.style.opacity = '0';
                    setTimeout(function() {
                        msg.remove();
                    }, 500);
                }, 3000);
            });
        });
    </script>
</body>
</html>
