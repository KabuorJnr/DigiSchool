# digiSchool - School Management System

A comprehensive PHP-based school management system inspired by openSIS, designed to handle student records, staff management, roles, and permissions.

## Project Overview

digiSchool is a full-stack web application built with PHP for backend and HTML/CSS/JavaScript for frontend. It provides:

- **Student Management**: Track student information, enrollment, attendance, and grades
- **Staff Management**: Manage teacher, admin, and support staff profiles
- **Role-Based Access Control**: Implement different permission levels for users
- **Dashboard**: Centralized interface for viewing key metrics and data
- **Authentication**: Secure login with session management

## Technology Stack

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Database**: MySQL/MariaDB
- **Server**: Apache/Nginx
- **Version Control**: Git

## Project Structure

```
digiSchool/
├── backend/
│   ├── config/          # Configuration files
│   ├── controllers/      # Request handlers
│   ├── models/          # Database models
│   ├── middleware/      # Authentication, validation
│   ├── routes/          # API endpoints
│   ├── utils/           # Helper functions
│   └── logs/            # Application logs
├── frontend/
│   ├── html/            # HTML templates
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   └── assets/          # Images, icons, fonts
├── database/
│   ├── migrations/      # Database schema
│   └── seeds/           # Sample data
└── docs/                # Documentation
```

## Getting Started

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache or Nginx web server
- Git

### Installation

1. Clone the repository
```bash
git clone <repository-url>
cd digiSchool
```

2. Set up the database
```bash
mysql -u root -p < database/migrations/schema.sql
mysql -u root -p < database/seeds/initial_data.sql
```

3. Configure backend
```bash
cp backend/config/config.example.php backend/config/config.php
# Edit config.php with your database credentials
```

4. Start the development server
```bash
cd backend
php -S localhost:8000
```

5. Access the application
Open your browser and navigate to `http://localhost:8000`

## User Roles

- **Admin**: Full access to all system features
- **Teacher**: Access to class, student, and grade management
- **Student**: View personal information and grades
- **Parent**: View student information and attendance
- **Staff**: Limited access based on role

## Features

- ✅ User authentication and authorization
- ✅ Dashboard with KPIs
- ✅ Student profile management
- ✅ Staff directory
- ✅ Class and schedule management
- ✅ Grade tracking
- ✅ Attendance management
- ✅ Role-based permissions

## API Endpoints

- `POST /api/auth/login` - User login
- `POST /api/auth/logout` - User logout
- `GET /api/students` - List all students
- `GET /api/students/{id}` - Get student details
- `GET /api/staff` - List all staff
- `POST /api/users` - Create new user

## Contributing

1. Create a feature branch
2. Make your changes
3. Submit a pull request

## License

MIT License - See LICENSE file for details

## Support

For issues and questions, please open an issue on the repository.
