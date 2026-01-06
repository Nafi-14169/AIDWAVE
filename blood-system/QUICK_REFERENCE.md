# AIDWAVE - Quick Reference Guide

## File Quick Reference

### 🔐 Authentication Files
| File | Purpose | Access |
|------|---------|--------|
| `auth/login.php` | User login | Public |
| `auth/register.php` | User registration | Public |
| `auth/register_admin.php` | Create admin account | Admin only |
| `auth/logout.php` | Logout user | Logged in |

### 📊 Dashboard Files
| File | Purpose | Access |
|------|---------|--------|
| `dashboard/user.php` | User dashboard | Logged in |
| `dashboard/admin.php` | Admin dashboard | Admin only |
| `dashboard/volunteer.php` | Volunteer dashboard | Volunteer |

### 👨‍💼 Admin Files
| File | Purpose | Access |
|------|---------|--------|
| `admin/create_event.php` | Create new event | Admin only |
| `admin/manage_emergencies.php` | Manage events (CRUD) | Admin only |
| `admin/manage_volunteers.php` | Approve/reject volunteers | Admin only |
| `admin/assign_volunteers.php` | Assign volunteers to events | Admin only |
| `admin/emergency_contacts.php` | Manage emergency contacts | Admin only |

### 🩸 Blood Module Files
| File | Purpose | Access |
|------|---------|--------|
| `blood/request.php` | Create blood request | Logged in |
| `blood/requests_list.php` | List/search requests | Public (view), Logged in (actions) |
| `blood/availability.php` | View blood availability | Public |
| `blood/donate.php` | Record donation | Logged in |
| `blood/tracker.php` | Donation history | Logged in |

### 🚨 Emergency/Event Files
| File | Purpose | Access |
|------|---------|--------|
| `emergency/list.php` | List all events | Public |
| `emergency/apply.php` | Apply to join event | Logged in |
| `emergency/join.php` | Join emergency (legacy) | Approved volunteer |

### 👥 Volunteer Files
| File | Purpose | Access |
|------|---------|--------|
| `volunteer/register.php` | Apply as volunteer | Logged in |
| `volunteer/activities.php` | View activities | Approved volunteer |

### 👤 Profile Files
| File | Purpose | Access |
|------|---------|--------|
| `profile/index.php` | View/edit profile | Logged in |

### 💬 Messages Files
| File | Purpose | Access |
|------|---------|--------|
| `messages/inbox.php` | View messages | Logged in |
| `messages/send.php` | Send message | Logged in |

### 🎁 Rewards Files
| File | Purpose | Access |
|------|---------|--------|
| `rewards/points.php` | View points | Logged in |
| `rewards/redeem.php` | Redeem rewards | Logged in |

### ⚙️ Config Files
| File | Purpose | Usage |
|------|---------|-------|
| `config/db.php` | Database connection | Required in all pages |
| `config/session.php` | Session & auth functions | Required in all pages |

### 🧩 Include Files
| File | Purpose | Usage |
|------|---------|-------|
| `includes/header.php` | Navigation & assets | Include at top |
| `includes/footer.php` | Footer | Include at bottom |

---

## Common Code Patterns

### Standard Page Template
```php
<?php
require_once '../config/db.php';
require_once '../config/session.php';
requireLogin(); // or requireRole('Admin')

$page_title = 'Page Title';
require_once '../includes/header.php';
?>

<!-- Page Content -->

<?php require_once '../includes/footer.php'; ?>
```

### Database Query Pattern
```php
try {
    $stmt = $pdo->prepare("SELECT * FROM table WHERE id = ?");
    $stmt->execute([$id]);
    $result = $stmt->fetch();
} catch (PDOException $e) {
    $error = 'Error message';
}
```

### Form Submission Pattern
```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = trim($_POST['field'] ?? '');
    
    if (empty($data)) {
        $error = 'Validation error';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO table (field) VALUES (?)");
            $stmt->execute([$data]);
            $success = 'Success message';
        } catch (PDOException $e) {
            $error = 'Database error';
        }
    }
}
```

### SweetAlert2 Pattern
```php
<?php if ($error): ?>
    <div id="errorMessage" class="hidden"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($error): ?>
        showError('<?php echo addslashes($error); ?>', 'Error');
    <?php endif; ?>
});
</script>
```

---

## Database Tables Quick Reference

| Table | Purpose | Key Fields |
|-------|---------|------------|
| `users` | User accounts | id, username, email, role |
| `volunteers` | Volunteer applications | user_id, status |
| `emergencies` | Events/emergencies | id, title, category, poster |
| `event_participants` | Event participation | user_id, emergency_id, participation_type |
| `blood_requests` | Blood requests | id, user_id, blood_group, status |
| `blood_donations` | Donation records | user_id, donation_date |
| `messages` | User messages | from_user_id, to_user_id, subject |
| `user_points` | Points system | user_id, total_points |

---

## Function Quick Reference

### Authentication
- `isLoggedIn()` - Check login status
- `getUserId()` - Get current user ID
- `getUserRole()` - Get current role
- `hasRole($role)` - Check specific role
- `requireLogin()` - Require login
- `requireRole($role)` - Require specific role

### SweetAlert2 (JavaScript)
- `showSuccess(message, title)` - Success alert
- `showError(message, title)` - Error alert
- `showWarning(message, title)` - Warning alert
- `showInfo(message, title)` - Info alert
- `confirmAction(message, title)` - Confirmation dialog

---

## URL Structure

```
/blood-system/
├── index.php                    # Home page
├── auth/
│   ├── login.php               # /blood-system/auth/login.php
│   └── register.php            # /blood-system/auth/register.php
├── dashboard/
│   ├── user.php                # /blood-system/dashboard/user.php
│   └── admin.php               # /blood-system/dashboard/admin.php
├── admin/
│   ├── create_event.php        # /blood-system/admin/create_event.php
│   └── manage_emergencies.php  # /blood-system/admin/manage_emergencies.php
├── blood/
│   ├── request.php             # /blood-system/blood/request.php
│   └── requests_list.php       # /blood-system/blood/requests_list.php
└── emergency/
    ├── list.php                # /blood-system/emergency/list.php
    └── apply.php               # /blood-system/emergency/apply.php
```

---

## Feature Checklist

### ✅ Implemented Features
- [x] User authentication (login/register)
- [x] Role-based access control
- [x] Blood request system
- [x] Blood availability tracking
- [x] Event management with posters
- [x] Event participation system
- [x] Volunteer application & approval
- [x] Badge system (4 types)
- [x] Messaging system
- [x] Profile management
- [x] Points & rewards system
- [x] Admin dashboard
- [x] Responsive design
- [x] SweetAlert2 integration
- [x] File upload system

### 🔄 Future Enhancements
- [ ] Email notifications
- [ ] SMS integration
- [ ] Advanced search
- [ ] Reporting system
- [ ] Mobile app
- [ ] Real-time notifications
- [ ] Map integration
- [ ] Analytics dashboard

---

## Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| Database connection error | Check `config/db.php` credentials |
| Session not working | Verify `session_start()` is called |
| File upload fails | Check directory permissions (777) |
| Images not displaying | Verify file paths and .htaccess |
| Badges not showing | Run migration scripts |
| SweetAlert2 not working | Check CDN link in header.php |

---

**Quick Reference Version**: 1.0  
**For full documentation, see DOCUMENTATION.md**

