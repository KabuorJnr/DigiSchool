# digiSchool - Setup Guide

## System Requirements

- **PHP**: 7.4 or higher
- **MySQL/MariaDB**: 5.7 or higher
- **Web Server**: Apache or Nginx
- **Git**: For version control
- **Composer**: (Optional) For PHP package management

## Installation Steps

### 1. Clone Repository

```bash
git clone <repository-url>
cd digiSchool
```

### 2. Database Setup

#### Create Database
```bash
mysql -u root -p
```

```sql
CREATE DATABASE digischool CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### Run Migrations
```bash
mysql -u root -p digischool < database/migrations/001_initial_schema.sql
```

### 3. Backend Configuration

Copy and configure the main config file:

```bash
cp backend/config/config.php backend/config/config.php
```

Edit `backend/config/config.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'digischool');
```

### 4. Start PHP Development Server

```bash
cd backend
php -S localhost:8000
```

Or for better compatibility:

```bash
php -S 0.0.0.0:8000
```

The application will be accessible at: `http://localhost:8000`

## API Endpoints

### Authentication

- **POST** `/api/auth/login` - Login
- **POST** `/api/auth/logout` - Logout
- **POST** `/api/auth/register` - Register
- **GET** `/api/auth/current-user` - Get current user

### Students

- **GET** `/api/students` - List all students
- **GET** `/api/students/:id` - Get student details
- **POST** `/api/students` - Create new student
- **PUT** `/api/students/:id` - Update student
- **DELETE** `/api/students/:id` - Delete student

### Users

- **GET** `/api/users` - List all users (admin only)
- **GET** `/api/users/:id` - Get user details
- **POST** `/api/users` - Create new user (admin only)
- **PUT** `/api/users/:id` - Update user
- **DELETE** `/api/users/:id` - Delete user (admin only)

## Project Structure

```
digiSchool/
├── backend/
│   ├── config/           # Configuration files
│   │   ├── config.php    # Main configuration
│   │   └── Database.php  # Database connection class
│   ├── controllers/      # Request handlers
│   │   └── AuthController.php
│   ├── models/          # Database models
│   │   ├── User.php
│   │   └── Student.php
│   ├── middleware/      # Authentication & validation
│   │   └── AuthMiddleware.php
│   ├── utils/           # Helper utilities
│   │   └── ResponseHandler.php
│   ├── logs/            # Application logs
│   └── index.php        # Main entry point
├── frontend/
│   ├── html/            # HTML templates
│   │   └── dashboard.html
│   ├── css/             # Stylesheets
│   │   ├── style.css
│   │   └── dashboard.css
│   ├── js/              # JavaScript
│   │   ├── main.js
│   │   └── dashboard.js
│   └── assets/          # Images, icons, fonts
├── database/
│   ├── migrations/      # Database schemas
│   │   └── 001_initial_schema.sql
│   └── seeds/           # Sample data
└── docs/                # Documentation
```

## User Roles & Permissions

### Admin
- Full system access
- Manage users, students, staff
- System settings

### Teacher
- View dashboard
- Manage classes and grades
- Track attendance

### Student
- View personal dashboard
- View grades and attendance
- View schedule

### Parent
- View student information
- View grades and attendance

### Staff
- View dashboard
- Basic attendance management

## Development Tips

### Frontend Development

The frontend is currently built with vanilla HTML, CSS, and JavaScript. To add new pages:

1. Create new HTML file in `frontend/html/`
2. Import stylesheets from `frontend/css/`
3. Add JavaScript functionality in `frontend/js/`

### Backend Development

To add new API endpoints:

1. Create controller in `backend/controllers/`
2. Add model in `backend/models/` if needed
3. Add route in `backend/index.php`
4. Add appropriate middleware for authentication/authorization

### Database Queries

Use the Database singleton class for all database operations:

```php
require_once 'config/Database.php';

$db = Database::getInstance();
$results = $db->select('users', '*', ['role' => 'student']);
```

## Troubleshooting

### Database Connection Error

1. Verify MySQL is running
2. Check credentials in `backend/config/config.php`
3. Ensure database exists: `SHOW DATABASES;`

### Permission Denied

1. Check file permissions: `chmod 755 backend/logs`
2. Ensure web server has write access to `uploads/` directory

### Session Issues

1. Clear browser cookies
2. Check `php.ini` session settings
3. Verify `/tmp` directory is writable

## Next Steps

1. Add more models (Classes, Subjects, Grades, Attendance)
2. Implement student dashboard
3. Add grade management
4. Create teacher interface
5. Add email notifications
6. Implement file uploads
7. Add comprehensive logging
8. Create admin reports

## Support & Documentation

For detailed API documentation, see `docs/` folder.
For more information on specific components, check inline code comments.

## License

MIT License - See LICENSE file for details
