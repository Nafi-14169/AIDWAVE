# AIDWAVE - Complete System Documentation

## Table of Contents
1. [Project Overview](#project-overview)
2. [System Architecture](#system-architecture)
3. [Directory Structure](#directory-structure)
4. [Backend Files & Functions](#backend-files--functions)
5. [Frontend Files & Components](#frontend-files--components)
6. [Database Schema](#database-schema)
7. [Features Documentation](#features-documentation)
8. [Configuration Files](#configuration-files)
9. [API & Function Reference](#api--function-reference)
10. [User Roles & Permissions](#user-roles--permissions)
11. [Installation & Setup](#installation--setup)
12. [Usage Guide](#usage-guide)

---

## Project Overview

**AIDWAVE** is a comprehensive Emergency & Blood Support System that connects donors, volunteers, and those in need. The system facilitates blood donations, emergency response coordination, volunteer management, and reward systems.

### Key Technologies
- **Backend**: PHP 7.4+ with PDO
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, Tailwind CSS, JavaScript
- **Libraries**: SweetAlert2, Font Awesome
- **Architecture**: MVC-like structure

---

## System Architecture

### Backend Architecture
```
config/
  ├── db.php          # Database connection
  └── session.php     # Session management & authentication

includes/
  ├── header.php       # Common header with navigation
  └── footer.php       # Common footer

auth/
  ├── login.php        # User authentication
  ├── register.php     # User registration
  ├── register_admin.php # Admin registration (admin only)
  └── logout.php       # Session termination

dashboard/
  ├── user.php         # User dashboard
  ├── admin.php        # Admin dashboard
  └── volunteer.php    # Volunteer dashboard

admin/
  ├── manage_volunteers.php    # Approve/reject volunteers
  ├── assign_volunteers.php    # Assign volunteers to events
  ├── manage_emergencies.php   # Manage events/emergencies
  └── create_event.php         # Create new events

blood/
  ├── availability.php         # Blood availability view
  ├── request.php              # Create blood request
  ├── requests_list.php        # List all blood requests
  ├── donate.php               # Record blood donation
  └── tracker.php             # Donation history

emergency/
  ├── list.php                 # List all events
  ├── apply.php                # Apply to join event
  └── join.php                 # Join emergency (legacy)

volunteer/
  ├── register.php             # Apply as volunteer
  └── activities.php            # Volunteer activities

profile/
  └── index.php                # User profile management

messages/
  ├── inbox.php                # View messages
  └── send.php                 # Send message

rewards/
  └── points.php               # Points & rewards
```

---

## Directory Structure

```
blood-system/
│
├── config/                    # Configuration files
│   ├── db.php                # Database connection & PDO setup
│   └── session.php           # Session management, auth functions
│
├── includes/                  # Reusable components
│   ├── header.php            # Navigation bar, SweetAlert2, common CSS
│   └── footer.php            # Footer with links, social media
│
├── auth/                      # Authentication
│   ├── login.php             # User login with role-based redirect
│   ├── register.php          # User registration
│   ├── register_admin.php    # Admin registration (admin only)
│   └── logout.php           # Destroy session
│
├── dashboard/                 # User dashboards
│   ├── user.php              # Regular user dashboard
│   ├── admin.php             # Admin dashboard with stats
│   └── volunteer.php         # Volunteer dashboard
│
├── admin/                     # Admin-only pages
│   ├── manage_volunteers.php # Approve/reject volunteer applications
│   ├── assign_volunteers.php # Assign volunteers to events
│   ├── manage_emergencies.php  # Manage events (CRUD)
│   └── create_event.php       # Create new event with poster
│
├── blood/                      # Blood donation module
│   ├── availability.php      # View blood availability by group
│   ├── request.php            # Create blood request
│   ├── requests_list.php     # List/search blood requests
│   ├── donate.php             # Record blood donation
│   └── tracker.php           # Donation history tracker
│
├── emergency/                  # Emergency/Event module
│   ├── list.php              # List all active events
│   ├── apply.php              # Apply to join event (any user)
│   └── join.php              # Join emergency (legacy - volunteers only)
│
├── volunteer/                  # Volunteer module
│   ├── register.php           # Apply to become volunteer
│   └── activities.php        # View volunteer activities
│
├── profile/                    # User profile
│   └── index.php             # View/edit user profile
│
├── messages/                   # Messaging system
│   ├── inbox.php             # View received messages
│   └── send.php              # Send message (with reply support)
│
├── rewards/                    # Rewards system
│   └── points.php            # View points & rewards
│
├── database/                   # Database files
│   ├── schema.sql            # Complete database schema
│   ├── add_user_profile_fields.sql # Migration: add profile fields
│   ├── add_event_poster.sql  # Migration: add poster field
│   ├── add_event_participants.sql # Migration: event participants
│   └── update_volunteers_table.sql # Migration: volunteer status
│
├── uploads/                    # User uploads
│   ├── events/               # Event posters
│   └── .htaccess            # Security for uploads
│
├── index.php                   # Home page
└── README.md                   # Project readme
```

---

## Backend Files & Functions

### 1. `config/db.php` - Database Configuration

**Purpose**: Establishes PDO database connection

**Key Components**:
```php
- DB_HOST, DB_NAME, DB_USER, DB_PASSWORD constants
- PDO connection with error handling
- UTF-8 charset configuration
- Global $pdo variable for use across application
```

**Usage**: Required at the top of every page that needs database access
```php
require_once '../config/db.php';
// Now $pdo is available
```

**Functions**: None (provides global `$pdo` object)

---

### 2. `config/session.php` - Session & Authentication

**Purpose**: Manages user sessions and provides authentication functions

**Key Functions**:

#### `isLoggedIn()`
- **Returns**: `boolean`
- **Purpose**: Check if user is currently logged in
- **Usage**: `if (isLoggedIn()) { ... }`

#### `getUserId()`
- **Returns**: `int|null` - Current user's ID
- **Purpose**: Get logged-in user's ID
- **Usage**: `$user_id = getUserId();`

#### `getUserRole()`
- **Returns**: `string|null` - User role (User, Volunteer, Admin)
- **Purpose**: Get current user's role
- **Usage**: `$role = getUserRole();`

#### `hasRole($role)`
- **Parameters**: `$role` (string) - Role to check
- **Returns**: `boolean`
- **Purpose**: Check if user has specific role
- **Usage**: `if (hasRole('Admin')) { ... }`

#### `requireLogin()`
- **Returns**: None (redirects if not logged in)
- **Purpose**: Ensure user is logged in, redirect to login if not
- **Usage**: `requireLogin();` at top of protected pages

#### `requireRole($role)`
- **Parameters**: `$role` (string) - Required role
- **Returns**: None (redirects if unauthorized)
- **Purpose**: Ensure user has specific role
- **Usage**: `requireRole('Admin');` at top of admin pages

**Session Variables**:
- `$_SESSION['user_id']` - User ID
- `$_SESSION['username']` - Username
- `$_SESSION['user_role']` - User role
- `$_SESSION['full_name']` - User's full name

---

### 3. `includes/header.php` - Common Header

**Purpose**: Provides consistent navigation and includes common assets

**Key Features**:
- Responsive navigation bar (red theme)
- Mobile menu toggle
- Role-based menu items
- SweetAlert2 integration
- Font Awesome icons
- Custom CSS variables (red/white theme)

**Global Variables Provided**:
- `$current_user_id` - Current user ID
- `$current_role` - Current user role
- `$current_username` - Current username
- `$current_full_name` - Current user's full name

**JavaScript Functions**:
- `showSuccess(message, title)` - Success alert
- `showError(message, title)` - Error alert
- `showWarning(message, title)` - Warning alert
- `showInfo(message, title)` - Info alert
- `confirmAction(message, title)` - Confirmation dialog

**Usage**: 
```php
$page_title = 'Page Title';
require_once 'includes/header.php';
```

---

### 4. `includes/footer.php` - Common Footer

**Purpose**: Provides consistent footer across all pages

**Features**:
- Footer links organized by category
- Contact information
- Social media links
- Copyright notice
- Responsive design

**Usage**: 
```php
require_once 'includes/footer.php';
```

---

## Frontend Files & Components

### Authentication Pages

#### `auth/login.php`
**Purpose**: User login page

**Features**:
- Username/email login
- Password authentication
- Role-based redirect (Admin → admin dashboard, Volunteer → volunteer dashboard, User → user dashboard)
- SweetAlert2 error/success notifications
- Auto-redirect if already logged in

**Backend Logic**:
1. Validates username/email and password
2. Verifies password hash using `password_verify()`
3. Sets session variables
4. Redirects based on role

**Database Queries**:
```sql
SELECT id, username, email, password, role, full_name 
FROM users 
WHERE username = ? OR email = ?
```

---

#### `auth/register.php`
**Purpose**: User registration page

**Features**:
- Full registration form (name, username, email, phone, blood group, password)
- Email/username uniqueness validation
- Password confirmation
- Auto-redirect to login after success
- SweetAlert2 notifications

**Backend Logic**:
1. Validates all required fields
2. Checks username/email uniqueness
3. Hashes password with `password_hash()`
4. Creates user record
5. Initializes user_points record
6. Redirects to login page

**Database Queries**:
```sql
-- Check uniqueness
SELECT id FROM users WHERE username = ? OR email = ?

-- Insert user
INSERT INTO users (username, email, password, full_name, phone, blood_group, role)
VALUES (?, ?, ?, ?, ?, ?, 'User')

-- Initialize points
INSERT INTO user_points (user_id) VALUES (?)
```

---

### Dashboard Pages

#### `dashboard/user.php` - User Dashboard

**Purpose**: Main dashboard for regular users

**Features**:
- Welcome message with user name
- Badge display (Volunteer, Donor, Participant, Event Volunteer)
- Statistics cards (Total Donations, Total Points, Unread Messages)
- Blood donation status (can donate / days until next donation)
- Quick action cards
- Recent blood requests list
- Volunteer application section (if not volunteer)

**Backend Queries**:
```sql
-- User info
SELECT * FROM users WHERE id = ?

-- Volunteer status
SELECT status FROM volunteers WHERE user_id = ?

-- Donor status
SELECT COUNT(*) FROM blood_donations WHERE user_id = ?

-- Points
SELECT * FROM user_points WHERE user_id = ?

-- Unread messages
SELECT COUNT(*) FROM messages WHERE to_user_id = ? AND is_read = 0

-- Recent requests
SELECT * FROM blood_requests ORDER BY created_at DESC LIMIT 5
```

**Key Variables**:
- `$user` - User information
- `$is_volunteer` - Boolean, is approved volunteer
- `$is_donor` - Boolean, has donated blood
- `$is_event_participant` - Boolean, has participated in events
- `$is_event_volunteer` - Boolean, has volunteered in events
- `$total_points` - User's total points
- `$unread_count` - Unread message count

---

#### `dashboard/admin.php` - Admin Dashboard

**Purpose**: Comprehensive admin control panel

**Features**:
- Key statistics cards (Users, Pending Requests, Active Events, Volunteers)
- Secondary stats (Total Donations, Pending Volunteers, Pending Applications)
- Quick action grid (8 action cards)
- Pending volunteer applications list
- Recent events with posters
- Blood availability overview
- Recent blood requests

**Backend Queries**:
```sql
-- Total users
SELECT COUNT(*) FROM users

-- Pending requests
SELECT COUNT(*) FROM blood_requests WHERE status = 'Pending'

-- Active events
SELECT COUNT(*) FROM emergencies WHERE status = 'Active'

-- Pending volunteers
SELECT COUNT(*) FROM volunteers WHERE status = 'Pending'

-- Approved volunteers
SELECT COUNT(*) FROM volunteers WHERE status = 'Approved'

-- Total donations
SELECT COUNT(*) FROM blood_donations

-- Pending applications
SELECT COUNT(*) FROM event_participants WHERE status = 'Applied'

-- Blood availability
SELECT blood_group, COUNT(*) as count 
FROM users 
WHERE blood_group IS NOT NULL 
GROUP BY blood_group

-- Recent requests
SELECT br.*, u.full_name as requester_name
FROM blood_requests br
JOIN users u ON br.user_id = u.id
ORDER BY br.created_at DESC LIMIT 5

-- Recent events
SELECT e.*, u.full_name as posted_by_name
FROM emergencies e
JOIN users u ON e.posted_by = u.id
ORDER BY e.created_at DESC LIMIT 5

-- Pending volunteers
SELECT v.*, u.full_name, u.email, u.phone
FROM volunteers v
JOIN users u ON v.user_id = u.id
WHERE v.status = 'Pending'
ORDER BY v.registered_at DESC LIMIT 5
```

---

### Admin Pages

#### `admin/manage_volunteers.php`

**Purpose**: Manage volunteer applications (approve/reject)

**Features**:
- Statistics (Pending, Approved, Rejected counts)
- List of all volunteer applications
- Approve/Reject buttons with SweetAlert2 confirmation
- Search and filter functionality
- Status badges

**Backend Logic**:
```php
// On approve
UPDATE volunteers 
SET status = 'Approved', approved_at = NOW() 
WHERE id = ?

// On reject
UPDATE volunteers 
SET status = 'Rejected' 
WHERE id = ?
```

**Database Queries**:
```sql
-- Get all volunteers with user info
SELECT v.*, u.full_name, u.email, u.phone, u.blood_group
FROM volunteers v
JOIN users u ON v.user_id = u.id
ORDER BY v.registered_at DESC

-- Statistics
SELECT 
    COUNT(CASE WHEN status = 'Pending' THEN 1 END) as pending,
    COUNT(CASE WHEN status = 'Approved' THEN 1 END) as approved,
    COUNT(CASE WHEN status = 'Rejected' THEN 1 END) as rejected
FROM volunteers
```

---

#### `admin/create_event.php`

**Purpose**: Create new events with poster upload

**Features**:
- Event creation form (title, category, location, description)
- Poster image upload with preview
- File validation (type, size)
- Auto-redirect after success
- SweetAlert2 notifications

**Backend Logic**:
1. Validates form data
2. Handles file upload (creates `uploads/events/` directory)
3. Validates image (JPEG, PNG, GIF, WebP, max 5MB)
4. Generates unique filename
5. Saves event to database
6. Redirects to manage events page

**File Upload Process**:
```php
// Create uploads directory
$uploads_dir = __DIR__ . '/../uploads/events/';
mkdir($uploads_dir, 0777, true);

// Validate file
$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
$max_size = 5 * 1024 * 1024; // 5MB

// Generate unique filename
$filename = 'event_' . time() . '_' . uniqid() . '.' . $extension;

// Save file
move_uploaded_file($file['tmp_name'], $filepath);

// Store path in database
$poster = 'uploads/events/' . $filename;
```

**Database Query**:
```sql
INSERT INTO emergencies (title, category, location, description, poster, posted_by, status)
VALUES (?, ?, ?, ?, ?, ?, 'Active')
```

---

#### `admin/manage_emergencies.php`

**Purpose**: Manage events (view, edit, delete)

**Features**:
- Create/Edit event form
- Poster upload/update
- Delete events (removes poster files)
- List all events with status
- Volunteer count per event
- SweetAlert2 confirmations

**Backend Logic**:
- **Add**: Creates new event
- **Edit**: Updates event, handles new poster upload, deletes old poster
- **Delete**: Deletes event and associated poster file

**Database Queries**:
```sql
-- List all events
SELECT e.*, u.full_name as posted_by_name,
       COUNT(DISTINCT va.id) as volunteer_count
FROM emergencies e
LEFT JOIN users u ON e.posted_by = u.id
LEFT JOIN volunteer_activities va ON e.id = va.emergency_id
GROUP BY e.id
ORDER BY e.created_at DESC

-- Update event
UPDATE emergencies 
SET title = ?, category = ?, location = ?, description = ?, poster = ?, status = ?
WHERE id = ?

-- Delete event
DELETE FROM emergencies WHERE id = ?
```

---

### Blood Module

#### `blood/request.php`

**Purpose**: Create blood donation request

**Features**:
- Request form (blood group, location, urgency, description)
- Immediate visibility (no admin approval needed)
- SweetAlert2 notifications

**Backend Logic**:
1. Validates required fields
2. Creates blood request with status 'Pending'
3. Notifies potential donors (if implemented)

**Database Query**:
```sql
INSERT INTO blood_requests (user_id, blood_group, location, urgency, description, status)
VALUES (?, ?, ?, ?, ?, 'Pending')
```

---

#### `blood/requests_list.php`

**Purpose**: List and search blood requests

**Features**:
- Search by location, name, phone, description
- Filter by status, blood group, urgency
- "I'm Available" button for matching donors
- Contact info toggle (privacy)
- Message requester directly
- Call requester
- Mark as fulfilled/cancel (for requester/admin)

**Backend Logic**:
- Dynamic query building based on filters
- Contact info hidden by default (privacy)
- Shows "Show Contact" button for logged-in users

**Database Query**:
```sql
SELECT br.*, u.full_name as requester_name, u.phone as requester_phone, u.email as requester_email
FROM blood_requests br
JOIN users u ON br.user_id = u.id
WHERE 1=1
  AND (status = ? OR ? = 'All')
  AND (blood_group = ? OR ? = '')
  AND (urgency = ? OR ? = '')
  AND (
    location LIKE ? OR 
    u.full_name LIKE ? OR 
    u.phone LIKE ? OR 
    br.description LIKE ?
  )
ORDER BY br.created_at DESC
```

**Actions**:
- **Fulfill**: Updates request status to 'Fulfilled'
- **Cancel**: Updates request status to 'Cancelled'

---

#### `blood/availability.php`

**Purpose**: View blood availability by group

**Features**:
- Grid display of all blood groups
- Total donors per group
- Available donors count
- Recent donations list
- Quick action buttons

**Database Queries**:
```sql
-- Blood availability
SELECT 
    blood_group,
    COUNT(*) as donor_count,
    COUNT(CASE WHEN last_donation_date IS NULL OR last_donation_date < DATE_SUB(NOW(), INTERVAL 90 DAY) THEN 1 END) as available_donors
FROM users
WHERE blood_group IS NOT NULL AND blood_group != ''
GROUP BY blood_group

-- Recent donations
SELECT bd.*, u.full_name, u.blood_group
FROM blood_donations bd
JOIN users u ON bd.user_id = u.id
ORDER BY bd.donation_date DESC
LIMIT 10
```

---

### Emergency/Event Module

#### `emergency/list.php`

**Purpose**: List all active events

**Features**:
- Event cards with posters
- Category badges
- Volunteer count
- Apply buttons (Participant/Volunteer)
- Emergency contacts section
- Responsive grid layout

**Database Query**:
```sql
SELECT e.*, u.full_name as posted_by_name,
       COUNT(DISTINCT va.id) as volunteer_count
FROM emergencies e
LEFT JOIN users u ON e.posted_by = u.id
LEFT JOIN volunteer_activities va ON e.id = va.emergency_id
WHERE e.status = 'Active'
GROUP BY e.id
ORDER BY e.created_at DESC
```

---

#### `emergency/apply.php`

**Purpose**: Apply to join event (any user)

**Features**:
- Choose participation type (Participant/Volunteer)
- Event poster display
- Auto-approval for Blood Donation events
- Points award (20 points for Blood Donation)
- Status display if already applied

**Backend Logic**:
1. Checks if already applied
2. Creates event_participants record
3. Auto-approves Blood Donation events
4. Awards points for Blood Donation participation

**Database Queries**:
```sql
-- Check existing participation
SELECT * FROM event_participants 
WHERE user_id = ? AND emergency_id = ?

-- Create participation
INSERT INTO event_participants (user_id, emergency_id, participation_type, status)
VALUES (?, ?, ?, 'Applied')

-- Auto-approve Blood Donation
UPDATE event_participants 
SET status = 'Approved', approved_at = NOW()
WHERE user_id = ? AND emergency_id = ? AND status = 'Applied'

-- Award points
UPDATE user_points 
SET total_points = total_points + 20
WHERE user_id = ?
```

---

### Volunteer Module

#### `volunteer/register.php`

**Purpose**: Apply to become volunteer

**Features**:
- Volunteer application form
- Status tracking (Pending, Approved, Rejected)
- Re-application if rejected
- Status display

**Backend Logic**:
1. Checks if already applied
2. Creates volunteer record with status 'Pending'
3. Requires admin approval

**Database Query**:
```sql
-- Check existing application
SELECT * FROM volunteers WHERE user_id = ?

-- Create application
INSERT INTO volunteers (user_id, status)
VALUES (?, 'Pending')
```

---

### Profile Module

#### `profile/index.php`

**Purpose**: View and edit user profile

**Features**:
- Profile display (avatar, badges, stats)
- Edit form (name, email, phone, blood group, gender, DOB, address)
- Username is read-only
- Email/phone uniqueness validation
- Badge display (Volunteer, Donor, Participant, Event Volunteer)
- Statistics (donations, points, member since)

**Backend Logic**:
1. Validates email/phone uniqueness
2. Updates user record
3. Updates session variables

**Database Queries**:
```sql
-- Get user
SELECT * FROM users WHERE id = ?

-- Check email uniqueness
SELECT id FROM users WHERE email = ? AND id != ?

-- Check phone uniqueness
SELECT id FROM users WHERE phone = ? AND id != ?

-- Update user
UPDATE users 
SET full_name = ?, email = ?, phone = ?, blood_group = ?, gender = ?, dob = ?, address = ?
WHERE id = ?

-- Check badges
SELECT COUNT(*) FROM event_participants 
WHERE user_id = ? AND participation_type = 'Participant' AND status IN ('Approved', 'Completed')

SELECT COUNT(*) FROM event_participants 
WHERE user_id = ? AND participation_type = 'Volunteer' AND status IN ('Approved', 'Completed')
```

---

### Messages Module

#### `messages/inbox.php`

**Purpose**: View received messages

**Features**:
- List of all received messages
- Unread indicator
- Reply button
- Mark as read
- Related request link

**Database Query**:
```sql
SELECT m.*, 
       u_from.full_name as from_name,
       u_from.email as from_email
FROM messages m
JOIN users u_from ON m.from_user_id = u_from.id
WHERE m.to_user_id = ?
ORDER BY m.created_at DESC
```

---

#### `messages/send.php`

**Purpose**: Send message (with reply support)

**Features**:
- Send new message
- Reply to existing message
- Pre-fill recipient, subject, body when replying
- Link to blood request
- SweetAlert2 notifications

**Backend Logic**:
1. Pre-fills form if replying
2. Validates recipient exists
3. Creates message record
4. Links to blood request if provided

**Database Query**:
```sql
INSERT INTO messages (from_user_id, to_user_id, subject, body, related_request_id)
VALUES (?, ?, ?, ?, ?)
```

---

## Database Schema

### Core Tables

#### `users` - User Accounts
```sql
- id (INT, PRIMARY KEY)
- username (VARCHAR(50), UNIQUE)
- email (VARCHAR(100), UNIQUE)
- password (VARCHAR(255)) - Hashed with password_hash()
- full_name (VARCHAR(100))
- phone (VARCHAR(20))
- blood_group (VARCHAR(5))
- gender (ENUM('Male', 'Female', 'Other'))
- dob (DATE)
- address (TEXT)
- role (ENUM('User', 'Volunteer', 'Admin'))
- last_donation_date (DATE)
- created_at (TIMESTAMP)
```

#### `volunteers` - Volunteer Applications
```sql
- id (INT, PRIMARY KEY)
- user_id (INT, UNIQUE, FOREIGN KEY → users.id)
- status (ENUM('Pending', 'Approved', 'Rejected'))
- registered_at (TIMESTAMP)
- approved_at (TIMESTAMP)
```

#### `emergencies` - Events/Emergencies
```sql
- id (INT, PRIMARY KEY)
- title (VARCHAR(200))
- category (ENUM('Marathon', 'Earthquake', 'Flood', 'Fire', 'Blood Donation'))
- description (TEXT)
- poster (VARCHAR(255)) - Path to uploaded image
- location (VARCHAR(200))
- posted_by (INT, FOREIGN KEY → users.id)
- status (ENUM('Active', 'Completed', 'Cancelled'))
- created_at (TIMESTAMP)
```

#### `event_participants` - Event Participation
```sql
- id (INT, PRIMARY KEY)
- user_id (INT, FOREIGN KEY → users.id)
- emergency_id (INT, FOREIGN KEY → emergencies.id)
- participation_type (ENUM('Participant', 'Volunteer'))
- status (ENUM('Applied', 'Approved', 'Completed', 'Cancelled'))
- applied_at (TIMESTAMP)
- approved_at (TIMESTAMP)
- completed_at (TIMESTAMP)
- UNIQUE KEY (user_id, emergency_id)
```

#### `blood_requests` - Blood Requests
```sql
- id (INT, PRIMARY KEY)
- user_id (INT, FOREIGN KEY → users.id)
- blood_group (VARCHAR(5))
- location (VARCHAR(200))
- urgency (ENUM('Low', 'Medium', 'High', 'Critical'))
- status (ENUM('Pending', 'Fulfilled', 'Cancelled'))
- description (TEXT)
- created_at (TIMESTAMP)
- fulfilled_at (TIMESTAMP)
```

#### `blood_donations` - Blood Donations
```sql
- id (INT, PRIMARY KEY)
- user_id (INT, FOREIGN KEY → users.id)
- donation_date (DATE)
- blood_group (VARCHAR(5))
- location (VARCHAR(200))
- created_at (TIMESTAMP)
```

#### `messages` - User Messages
```sql
- id (INT, PRIMARY KEY)
- from_user_id (INT, FOREIGN KEY → users.id)
- to_user_id (INT, FOREIGN KEY → users.id)
- subject (VARCHAR(200))
- body (TEXT)
- is_read (TINYINT(1))
- related_request_id (INT, FOREIGN KEY → blood_requests.id)
- created_at (TIMESTAMP)
```

#### `user_points` - Points System
```sql
- id (INT, PRIMARY KEY)
- user_id (INT, FOREIGN KEY → users.id)
- total_points (INT)
- blood_donation_count (INT)
- volunteer_activity_count (INT)
- updated_at (TIMESTAMP)
```

---

## Features Documentation

### 1. User Authentication

**Files**: `auth/login.php`, `auth/register.php`, `config/session.php`

**Features**:
- Secure password hashing (bcrypt)
- Role-based access control
- Session management
- Auto-redirect based on role
- Remember user session

**Security**:
- Passwords hashed with `password_hash()` (PASSWORD_DEFAULT)
- Password verification with `password_verify()`
- SQL injection prevention (PDO prepared statements)
- XSS prevention (htmlspecialchars)

---

### 2. Blood Donation System

**Files**: `blood/request.php`, `blood/requests_list.php`, `blood/donate.php`, `blood/availability.php`

**Features**:
- Create blood requests (immediate visibility)
- Search and filter requests
- Contact requester (privacy-protected)
- "I'm Available" button for matching donors
- Track donation history
- View blood availability by group
- 90-day donation interval check

**Workflow**:
1. User creates blood request
2. Request immediately visible to all users
3. Matching donors can click "I'm Available"
4. Donor messages requester
5. Donation completed
6. Request marked as fulfilled

---

### 3. Event Management System

**Files**: `admin/create_event.php`, `admin/manage_emergencies.php`, `emergency/list.php`, `emergency/apply.php`

**Features**:
- Admin creates events with posters
- Event categories (Blood Donation, Marathon, Earthquake, Flood, Fire)
- Poster image upload (JPEG, PNG, GIF, WebP, max 5MB)
- Any user can apply to join events
- Choose participation type (Participant/Volunteer)
- Auto-approval for Blood Donation events
- Points awarded for participation
- Badge system based on participation

**Event Creation Flow**:
1. Admin creates event with poster
2. Event visible on event list page
3. Users apply as Participant or Volunteer
4. Status: Applied → Approved → Completed
5. Badges awarded upon completion

---

### 4. Volunteer System

**Files**: `volunteer/register.php`, `admin/manage_volunteers.php`, `admin/assign_volunteers.php`

**Features**:
- Any user can apply to become volunteer
- Admin approval required
- Status tracking (Pending, Approved, Rejected)
- Admin can assign volunteers to events
- Volunteer activities tracking
- Points for volunteer activities

**Volunteer Application Flow**:
1. User applies via volunteer/register.php
2. Status set to 'Pending'
3. Admin reviews in manage_volunteers.php
4. Admin approves or rejects
5. Approved volunteers get Volunteer Badge
6. Admin can assign to events

---

### 5. Badge System

**Badge Types**:
1. **Volunteer Badge** - Approved volunteer status
2. **Donor Badge** - Has donated blood
3. **Participant Badge** - Has participated in events
4. **Event Volunteer Badge** - Has volunteered in events

**Display Locations**:
- User dashboard (`dashboard/user.php`)
- User profile (`profile/index.php`)

**Badge Logic**:
```php
// Volunteer Badge
$is_volunteer = (volunteer status === 'Approved')

// Donor Badge
$is_donor = (COUNT(blood_donations) > 0)

// Participant Badge
$is_event_participant = (COUNT(event_participants WHERE type='Participant' AND status IN ('Approved', 'Completed')) > 0)

// Event Volunteer Badge
$is_event_volunteer = (COUNT(event_participants WHERE type='Volunteer' AND status IN ('Approved', 'Completed')) > 0)
```

---

### 6. Messaging System

**Files**: `messages/inbox.php`, `messages/send.php`

**Features**:
- Direct messaging between users
- Reply to messages
- Link messages to blood requests
- Unread message indicator
- Message threading (via related_request_id)

**Message Flow**:
1. User sends message from send.php
2. Message stored with from_user_id, to_user_id
3. Recipient sees in inbox.php
4. Recipient can reply (pre-fills form)
5. Messages linked to blood requests if applicable

---

### 7. Points & Rewards System

**Files**: `rewards/points.php`

**Features**:
- Points for blood donations
- Points for volunteer activities (every 6 activities = 30 points)
- Points for Blood Donation event participation (20 points)
- View total points
- Redeem points for rewards (if implemented)

**Points Calculation**:
- Blood Donation: Points awarded per donation
- Volunteer Activities: 30 points every 6 activities
- Event Participation: 20 points for Blood Donation events

---

### 8. Profile Management

**Files**: `profile/index.php`

**Features**:
- View profile information
- Edit profile (name, email, phone, blood group, gender, DOB, address)
- Username is read-only
- Email/phone uniqueness validation
- Badge display
- Statistics display
- Avatar (initial letter)

---

## Configuration Files

### `config/db.php`

**Purpose**: Database connection configuration

**Configuration**:
```php
DB_HOST = 'localhost'
DB_NAME = 'blood_emergency_system'
DB_USER = 'root'
DB_PASSWORD = '' // Set your password
```

**Usage**: Required in all pages that need database access

---

### `config/session.php`

**Purpose**: Session management and authentication

**Session Configuration**:
- Session start
- Authentication functions
- Role checking functions
- Redirect functions

---

## API & Function Reference

### Authentication Functions

#### `isLoggedIn()`
Check if user is logged in
```php
if (isLoggedIn()) {
    // User is logged in
}
```

#### `getUserId()`
Get current user ID
```php
$user_id = getUserId();
```

#### `getUserRole()`
Get current user role
```php
$role = getUserRole(); // Returns 'User', 'Volunteer', or 'Admin'
```

#### `hasRole($role)`
Check if user has specific role
```php
if (hasRole('Admin')) {
    // User is admin
}
```

#### `requireLogin()`
Require user to be logged in (redirects if not)
```php
requireLogin(); // Must be at top of protected page
```

#### `requireRole($role)`
Require specific role (redirects if not authorized)
```php
requireRole('Admin'); // Must be at top of admin page
```

---

### SweetAlert2 Functions (JavaScript)

Available in all pages via `includes/header.php`:

#### `showSuccess(message, title)`
Display success alert
```javascript
showSuccess('Operation completed!', 'Success');
```

#### `showError(message, title)`
Display error alert
```javascript
showError('Something went wrong!', 'Error');
```

#### `showWarning(message, title)`
Display warning alert
```javascript
showWarning('Please check your input', 'Warning');
```

#### `showInfo(message, title)`
Display info alert
```javascript
showInfo('This is information', 'Info');
```

#### `confirmAction(message, title)`
Display confirmation dialog
```javascript
confirmAction('Are you sure?', 'Confirm').then((result) => {
    if (result.isConfirmed) {
        // User confirmed
    }
});
```

---

## User Roles & Permissions

### User (Default Role)
**Permissions**:
- View blood requests
- Create blood requests
- View events
- Apply to events
- Apply to become volunteer
- Send/receive messages
- View/edit own profile
- View own dashboard

**Restrictions**:
- Cannot create events
- Cannot approve volunteers
- Cannot access admin pages

---

### Volunteer (Approved)
**Permissions**:
- All User permissions
- Join emergencies (legacy system)
- View volunteer activities
- Volunteer Badge displayed

**Restrictions**:
- Cannot create events
- Cannot approve volunteers
- Cannot access admin pages

---

### Admin
**Permissions**:
- All User and Volunteer permissions
- Create events
- Manage events (edit, delete)
- Approve/reject volunteers
- Assign volunteers to events
- Access admin dashboard
- View all statistics

**Special Access**:
- `/admin/*` pages
- `/dashboard/admin.php`
- Event creation and management
- Volunteer management

---

## Installation & Setup

### 1. Database Setup

**Step 1**: Create database
```sql
CREATE DATABASE blood_emergency_system;
```

**Step 2**: Run main schema
```sql
-- Run database/schema.sql
SOURCE database/schema.sql;
```

**Step 3**: Run migrations (if needed)
```sql
-- Add profile fields
SOURCE database/add_user_profile_fields.sql;

-- Add event poster support
SOURCE database/add_event_poster.sql;

-- Add event participants
SOURCE database/add_event_participants.sql;

-- Update volunteers table
SOURCE database/update_volunteers_table.sql;
```

### 2. Configuration

**Edit `config/db.php`**:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'blood_emergency_system');
define('DB_USER', 'root');
define('DB_PASSWORD', 'your_password');
```

### 3. File Permissions

**Create uploads directory**:
```bash
mkdir uploads/events
chmod 777 uploads/events
```

### 4. Web Server Setup

**Apache Configuration**:
- Document root: `F:\xamp\htdocs\blood-system`
- URL: `http://localhost/blood-system/`

**Required PHP Extensions**:
- PDO
- PDO_MySQL
- GD (for image handling)
- Session

---

## Usage Guide

### For Regular Users

1. **Register Account**
   - Go to Register page
   - Fill in details
   - Auto-redirected to login

2. **Login**
   - Use username/email and password
   - Redirected to dashboard based on role

3. **Create Blood Request**
   - Dashboard → Request Blood
   - Fill in details
   - Request immediately visible

4. **Apply to Events**
   - Emergency List → Click event
   - Choose Participant or Volunteer
   - Get approved and earn badges

5. **Apply as Volunteer**
   - Dashboard → Apply Volunteer
   - Wait for admin approval
   - Get Volunteer Badge when approved

---

### For Admins

1. **Create Event**
   - Admin Dashboard → Create Event
   - Fill in details and upload poster
   - Event immediately visible

2. **Manage Volunteers**
   - Admin Dashboard → Manage Volunteers
   - Review applications
   - Approve or reject

3. **Assign Volunteers**
   - Admin Dashboard → Assign Volunteers
   - Select volunteer and event
   - Create assignment

4. **Manage Events**
   - Admin Dashboard → Manage Events
   - View, edit, or delete events
   - Update posters

---

## File Dependencies

### Required Includes Order

**Every Page**:
```php
require_once '../config/db.php';        // Database connection
require_once '../config/session.php';    // Authentication
require_once '../includes/header.php';   // Navigation & assets
// Page content
require_once '../includes/footer.php';   // Footer
```

### Common Patterns

**Protected Page**:
```php
require_once '../config/db.php';
require_once '../config/session.php';
requireLogin(); // or requireRole('Admin')
$page_title = 'Page Title';
require_once '../includes/header.php';
// Content
require_once '../includes/footer.php';
```

**Admin Page**:
```php
require_once '../config/db.php';
require_once '../config/session.php';
requireRole('Admin');
$page_title = 'Admin Page';
require_once '../includes/header.php';
// Content
require_once '../includes/footer.php';
```

---

## Security Features

1. **Password Security**
   - Bcrypt hashing
   - Never stored in plain text

2. **SQL Injection Prevention**
   - PDO prepared statements
   - Parameter binding

3. **XSS Prevention**
   - `htmlspecialchars()` on all user output
   - Input sanitization

4. **File Upload Security**
   - File type validation
   - File size limits
   - Unique filenames
   - Stored outside web root (recommended)

5. **Session Security**
   - Session-based authentication
   - Role-based access control
   - Automatic redirects for unauthorized access

6. **Privacy Protection**
   - Contact info hidden by default
   - Show on click only
   - Login required to view contacts

---

## Database Relationships

```
users (1) ──→ (1) volunteers
users (1) ──→ (N) blood_requests
users (1) ──→ (N) blood_donations
users (1) ──→ (N) event_participants
users (1) ──→ (N) messages (as sender)
users (1) ──→ (N) messages (as receiver)
users (1) ──→ (1) user_points

emergencies (1) ──→ (N) event_participants
emergencies (1) ──→ (N) volunteer_activities
emergencies (1) ──→ (N) volunteer_event_assignments

blood_requests (1) ──→ (N) messages (via related_request_id)
```

---

## Common Database Queries

### Get User with Role
```sql
SELECT id, username, email, role, full_name 
FROM users 
WHERE id = ?
```

### Check Volunteer Status
```sql
SELECT status FROM volunteers WHERE user_id = ?
```

### Get User Badges
```sql
-- Donor badge
SELECT COUNT(*) FROM blood_donations WHERE user_id = ?

-- Participant badge
SELECT COUNT(*) FROM event_participants 
WHERE user_id = ? AND participation_type = 'Participant' 
AND status IN ('Approved', 'Completed')

-- Event Volunteer badge
SELECT COUNT(*) FROM event_participants 
WHERE user_id = ? AND participation_type = 'Volunteer' 
AND status IN ('Approved', 'Completed')
```

### Get Active Events
```sql
SELECT * FROM emergencies 
WHERE status = 'Active' 
ORDER BY created_at DESC
```

### Get Pending Requests
```sql
SELECT * FROM blood_requests 
WHERE status = 'Pending' 
ORDER BY created_at DESC
```

---

## Error Handling

### Database Errors
- All PDO queries wrapped in try-catch
- Error messages displayed via SweetAlert2
- User-friendly error messages

### File Upload Errors
- Type validation
- Size validation
- Error messages displayed

### Authentication Errors
- Invalid credentials → Error message
- Unauthorized access → Redirect to dashboard
- Session expired → Redirect to login

---

## Best Practices

1. **Always use prepared statements** for database queries
2. **Always escape output** with `htmlspecialchars()`
3. **Validate input** on both client and server side
4. **Use transactions** for multiple related queries
5. **Check permissions** before allowing actions
6. **Handle errors gracefully** with user-friendly messages
7. **Use SweetAlert2** for all user notifications
8. **Maintain consistent styling** with white/red theme
9. **Keep code DRY** (Don't Repeat Yourself)
10. **Document complex logic** with comments

---

## Troubleshooting

### Common Issues

**1. Database Connection Error**
- Check `config/db.php` credentials
- Verify database exists
- Check MySQL service is running

**2. Session Not Working**
- Check `session_start()` is called
- Verify session directory permissions
- Check PHP session configuration

**3. File Upload Not Working**
- Check `uploads/events/` directory exists
- Verify directory permissions (777)
- Check PHP upload_max_filesize setting

**4. Images Not Displaying**
- Check file paths are correct
- Verify files exist in uploads directory
- Check .htaccess configuration

**5. Badges Not Showing**
- Run migration scripts
- Check database columns exist
- Verify badge query logic

---

## Future Enhancements

### Recommended Additions

1. **Email Notifications**
   - Send emails for blood requests
   - Notify on volunteer approval
   - Event reminders

2. **SMS Integration**
   - SMS for urgent blood requests
   - Event notifications

3. **Advanced Search**
   - Full-text search
   - Advanced filters
   - Map integration

4. **Reporting**
   - Donation reports
   - Event participation reports
   - User activity reports

5. **Mobile App**
   - React Native app
   - Push notifications
   - Offline support

---

## Support & Maintenance

### Regular Maintenance Tasks

1. **Database Backups**
   - Daily automated backups
   - Manual backup before updates

2. **File Cleanup**
   - Remove old event posters
   - Clean up unused uploads

3. **Session Cleanup**
   - Clear expired sessions
   - Monitor session storage

4. **Log Monitoring**
   - Check error logs
   - Monitor database queries
   - Track user activity

---

## Version History

- **v1.0** - Initial release with basic features
- **v1.1** - Added volunteer system with approval
- **v1.2** - Added event management with posters
- **v1.3** - Added event participation system
- **v1.4** - Added badge system
- **v1.5** - UI/UX redesign with SweetAlert2
- **v1.6** - Rebranded to AIDWAVE

---

## Contact & Support

For issues, questions, or contributions, please refer to the project repository or contact the development team.

---

**Documentation Version**: 1.0  
**Last Updated**: 2024  
**System Name**: AIDWAVE - Emergency & Blood Support System

