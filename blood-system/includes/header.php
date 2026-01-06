<?php
/**
 * Common Header Component
 */
require_once __DIR__ . '/../config/session.php';
$current_user_id = getUserId();
$current_role = getUserRole();
$current_username = $_SESSION['username'] ?? '';
$current_full_name = $_SESSION['full_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'AIDWAVE - Emergency & Blood Support'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-red: #DC2626;
            --primary-red-dark: #B91C1C;
            --primary-red-light: #FEE2E2;
            --white: #FFFFFF;
            --gray-light: #F9FAFB;
            --gray-medium: #E5E7EB;
            --gray-dark: #6B7280;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .navbar-red {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .btn-red {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            transition: all 0.3s ease;
        }
        .btn-red:hover {
            background: linear-gradient(135deg, #B91C1C 0%, #991B1B 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }
        .card-white {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        .card-white:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }
        .badge-red {
            background: var(--primary-red-light);
            color: var(--primary-red);
            border: 1px solid var(--primary-red);
        }
        .badge-volunteer {
            background: #DBEAFE;
            color: #1E40AF;
            border: 1px solid #3B82F6;
        }
        .mobile-menu {
            display: none;
        }
        @media (max-width: 768px) {
            .mobile-menu {
                display: block;
            }
            .desktop-menu {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="navbar-red text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/blood-system/index.php" class="flex items-center space-x-2">
                        <i class="fas fa-heartbeat text-2xl"></i>
                        <span class="text-xl font-bold hidden sm:inline">AIDWAVE</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex md:items-center md:space-x-1">
                    <a href="/blood-system/index.php" 
                       class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20 transition-colors">
                        <i class="fas fa-home mr-1"></i> Home
                    </a>
                    <?php if (isLoggedIn()): ?>
                        <a href="/blood-system/dashboard/user.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20 transition-colors">
                            <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                        </a>
                        <a href="/blood-system/profile/index.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20 transition-colors">
                            <i class="fas fa-user mr-1"></i> Profile
                        </a>
                        <a href="/blood-system/blood/availability.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20 transition-colors">
                            <i class="fas fa-tint mr-1"></i> Blood
                        </a>
                        <a href="/blood-system/blood/requests_list.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20 transition-colors">
                            <i class="fas fa-list mr-1"></i> Requests
                        </a>
                        <a href="/blood-system/emergency/list.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20 transition-colors">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Emergencies
                        </a>
                        <a href="/blood-system/messages/inbox.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20 transition-colors relative">
                            <i class="fas fa-envelope mr-1"></i> Messages
                        </a>
                        <?php if (hasRole('Admin')): ?>
                            <a href="/blood-system/dashboard/admin.php" 
                               class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20 transition-colors">
                                <i class="fas fa-shield-alt mr-1"></i> Admin
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- User Actions -->
                <div class="flex items-center space-x-3">
                    <?php if (isLoggedIn()): ?>
                        <div class="hidden md:block text-sm">
                            <a href="/blood-system/profile/index.php" class="hover:text-gray-200 transition-colors">
                                <i class="fas fa-user-circle mr-1"></i>
                                <?php echo htmlspecialchars($current_full_name); ?>
                            </a>
                        </div>
                        <a href="/blood-system/auth/logout.php" 
                           class="btn-red px-4 py-2 rounded-md text-sm font-medium text-white">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </a>
                    <?php else: ?>
                        <a href="/blood-system/auth/login.php" 
                           class="btn-red px-4 py-2 rounded-md text-sm font-medium text-white">
                            <i class="fas fa-sign-in-alt mr-1"></i> Login
                        </a>
                    <?php endif; ?>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="md:hidden text-white p-2">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4 border-t border-white border-opacity-20 mt-2">
                <div class="flex flex-col space-y-1 pt-2">
                    <a href="/blood-system/index.php" 
                       class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20">
                        <i class="fas fa-home mr-2"></i> Home
                    </a>
                    <?php if (isLoggedIn()): ?>
                        <a href="/blood-system/dashboard/user.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                        </a>
                        <a href="/blood-system/profile/index.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20">
                            <i class="fas fa-user mr-2"></i> Profile
                        </a>
                        <a href="/blood-system/blood/availability.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20">
                            <i class="fas fa-tint mr-2"></i> Blood Availability
                        </a>
                        <a href="/blood-system/blood/requests_list.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20">
                            <i class="fas fa-list mr-2"></i> Blood Requests
                        </a>
                        <a href="/blood-system/emergency/list.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20">
                            <i class="fas fa-exclamation-triangle mr-2"></i> Emergencies
                        </a>
                        <a href="/blood-system/messages/inbox.php" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20">
                            <i class="fas fa-envelope mr-2"></i> Messages
                        </a>
                        <?php if (hasRole('Admin')): ?>
                            <a href="/blood-system/dashboard/admin.php" 
                               class="px-3 py-2 rounded-md text-sm font-medium hover:bg-white hover:bg-opacity-20">
                                <i class="fas fa-shield-alt mr-2"></i> Admin Panel
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            if (menu) {
                menu.classList.toggle('hidden');
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-bars');
                    icon.classList.toggle('fa-times');
                }
            }
        });

        // SweetAlert2 helper functions
        function showSuccess(message, title = 'Success!') {
            Swal.fire({
                icon: 'success',
                title: title,
                text: message,
                confirmButtonColor: '#DC2626',
                timer: 3000,
                timerProgressBar: true
            });
        }

        function showError(message, title = 'Error!') {
            Swal.fire({
                icon: 'error',
                title: title,
                text: message,
                confirmButtonColor: '#DC2626'
            });
        }

        function showWarning(message, title = 'Warning!') {
            Swal.fire({
                icon: 'warning',
                title: title,
                text: message,
                confirmButtonColor: '#DC2626'
            });
        }

        function showInfo(message, title = 'Info') {
            Swal.fire({
                icon: 'info',
                title: title,
                text: message,
                confirmButtonColor: '#DC2626'
            });
        }

        function confirmAction(message, title = 'Are you sure?') {
            return Swal.fire({
                title: title,
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Yes, proceed!',
                cancelButtonText: 'Cancel'
            });
        }
    </script>
