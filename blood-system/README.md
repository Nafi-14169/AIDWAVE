# AIDWAVE - Emergency & Blood Support System

A complete web application for managing blood donations, emergency support, and volunteer activities.

## Features

- **User Authentication**: Registration, login, logout with role-based access (User, Volunteer, Admin)
- **Blood Donation Module**: 
  - Register blood donations
  - Track donation history
  - 120-day cooldown period between donations
  - Blood availability tracking
  - Blood request system
- **Volunteer System**: 
  - Volunteer registration
  - Participate in emergency activities (Marathon, Earthquake, Flood, Fire)
  - Track volunteer activities
- **Emergency Module**: 
  - Admin can post emergencies
  - Volunteers can join emergencies
  - Emergency contact management
- **Messaging System**: 
  - Internal user-to-user messaging
  - Blood request notifications
  - Inbox and sent messages
- **Reward & Point System**: 
  - Earn 30 points for every 6 blood donations
  - Earn 30 points for every 6 volunteer activities
  - Redeem points for rewards
  - Track redemption history

## Technology Stack

- **Frontend**: HTML5 + Tailwind CSS (via CDN)
- **Backend**: PHP (Procedural + PDO)
- **Database**: MySQL
- **Server**: Apache (XAMPP)

## Installation & Setup

### Prerequisites

- XAMPP installed and running
- MySQL database server running
- Apache web server running

### Step 1: Database Setup

1. Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`)
2. Create a new database or use existing one
3. Import the SQL schema file:
   - Navigate to: `blood-system/database/schema.sql`
   - Copy the entire SQL content
   - Go to phpMyAdmin → Select your database → SQL tab
   - Paste the SQL content and click "Go"

Alternatively, you can run the SQL file directly:
```sql
-- Open the file: blood-system/database/schema.sql
-- Copy all content and execute in phpMyAdmin SQL tab
```

### Step 2: Configure Database Connection

1. Open `blood-system/config/db.php`
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'blood_emergency_system');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Change if you have a password
   ```

### Step 3: Copy Files to XAMPP

1. Copy the entire `blood-system` folder to your XAMPP htdocs directory:
   - **Windows**: `C:\xampp\htdocs\blood-system`
   - **Linux/Mac**: `/opt/lampp/htdocs/blood-system` or your XAMPP installation path

2. Ensure the folder structure is maintained:
   ```
   htdocs/
   └── blood-system/
       ├── config/
       ├── auth/
       ├── dashboard/
       ├── blood/
       ├── volunteer/
       ├── emergency/
       ├── messages/
       ├── rewards/
       ├── admin/
       ├── includes/
       ├── database/
       └── index.php
   ```

### Step 4: Access the Application

1. Start XAMPP Control Panel
2. Start **Apache** and **MySQL** services
3. Open your web browser
4. Navigate to: `http://localhost/blood-system/`

## Default Admin Login

After importing the database schema, you can login with:

- **Username**: `admin`
- **Password**: `admin123`

**Important**: Change the admin password after first login for security!

## File Structure

```
blood-system/
├── config/
│   ├── db.php              # Database connection
│   └── session.php         # Session management
├── auth/
│   ├── register.php        # User registration
│   ├── login.php           # User login
│   └── logout.php          # User logout
├── dashboard/
│   ├── user.php            # User dashboard
│   ├── volunteer.php       # Volunteer dashboard
│   └── admin.php           # Admin dashboard
├── blood/
│   ├── donate.php          # Register blood donation
│   ├── request.php         # Request blood
│   ├── availability.php    # Blood availability
│   └── tracker.php         # Donation tracker
├── volunteer/
│   ├── register.php        # Register as volunteer
│   └── activities.php      # Volunteer activities
├── emergency/
│   ├── list.php            # List emergencies
│   └── join.php            # Join emergency
├── messages/
│   ├── inbox.php           # Message inbox
│   └── send.php            # Send message
├── rewards/
│   ├── points.php          # Points dashboard
│   └── redeem.php          # Redeem rewards
├── admin/
│   ├── emergency_contacts.php    # Manage emergency contacts
│   └── manage_emergencies.php    # Manage emergencies
├── includes/
│   ├── header.php          # Common header
│   └── footer.php          # Common footer
├── database/
│   └── schema.sql          # Database schema
├── index.php               # Home page
└── README.md               # This file
```

## Key Features Explained

### Blood Donation Rules

- Users can donate blood only after **120 days** from their last donation
- The system automatically tracks the countdown
- Bengali support: "আপনি X দিন পর আবার রক্ত দিতে পারবেন"

### Point System

- **Blood Donations**: Every 6 donations = 30 points
- **Volunteer Activities**: Every 6 activities = 30 points
- Points can be redeemed for rewards
- Points are automatically calculated and updated

### Role System

- **User**: Default role, can donate blood and request blood
- **Volunteer**: Can participate in emergency activities
- **Admin**: Can manage emergencies, contacts, and view all data

## Security Features

- Password hashing using PHP `password_hash()`
- PDO prepared statements to prevent SQL injection
- Session-based authentication
- Role-based access control
- Input validation and sanitization

## Troubleshooting

### Database Connection Error

- Check if MySQL is running in XAMPP
- Verify database credentials in `config/db.php`
- Ensure database `blood_emergency_system` exists

### Page Not Found (404)

- Verify files are in `htdocs/blood-system/`
- Check Apache is running
- Ensure correct URL: `http://localhost/blood-system/`

### Session Issues

- Check `session.php` is included in all pages
- Verify PHP sessions are enabled
- Clear browser cookies if needed

### Tailwind CSS Not Loading

- The application uses Tailwind CSS via CDN
- Check internet connection
- CDN link: `https://cdn.tailwindcss.com`

## Development Notes

- All database operations use PDO with prepared statements
- No frameworks used - pure PHP procedural code
- Responsive design using Tailwind CSS
- Mobile-friendly interface
- Bengali language support where applicable

## Support

For issues or questions:
1. Check database connection settings
2. Verify all files are in correct locations
3. Check XAMPP Apache and MySQL are running
4. Review error logs in XAMPP

## License

This project is created for educational purposes.

---

**Version**: 1.0  
**Last Updated**: 2024

