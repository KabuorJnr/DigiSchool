<?php
/**
 * Authentication Middleware
 * Checks user authentication and authorization
 */

class AuthMiddleware
{
    private $response;

    public function __construct()
    {
        require_once __DIR__ . '/../utils/ResponseHandler.php';
        $this->response = new ResponseHandler();
    }

    public function authenticate()
    {
        // Check session timeout
        if (isset($_SESSION['login_time'])) {
            if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
                session_destroy();
                http_response_code(401);
                die($this->response->error('Session expired', 401));
            }
        }

        // Check if user is logged in
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
            http_response_code(401);
            die($this->response->error('Not authenticated', 401));
        }

        return true;
    }

    public function authorize($requiredRoles = [])
    {
        if (!$this->authenticate()) {
            return false;
        }

        if (empty($requiredRoles)) {
            return true;
        }

        if (!is_array($requiredRoles)) {
            $requiredRoles = [$requiredRoles];
        }

        if (!in_array($_SESSION['role'], $requiredRoles)) {
            http_response_code(403);
            die($this->response->error('Access denied: insufficient permissions', 403));
        }

        return true;
    }

    public function isAdmin()
    {
        return $this->authorize(['admin']);
    }

    public function isTeacher()
    {
        return $this->authorize(['teacher', 'admin']);
    }

    public function isStudent()
    {
        return $this->authorize(['student', 'teacher', 'admin']);
    }

    public function getCurrentUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public function getCurrentUserRole()
    {
        return $_SESSION['role'] ?? null;
    }

    public function getPermissions($role)
    {
        $permissions = [
            'admin' => [
                'view_dashboard',
                'manage_users',
                'manage_students',
                'manage_staff',
                'manage_classes',
                'manage_grades',
                'manage_attendance',
                'view_reports',
                'system_settings'
            ],
            'teacher' => [
                'view_dashboard',
                'manage_students',
                'manage_classes',
                'manage_grades',
                'manage_attendance',
                'view_reports'
            ],
            'student' => [
                'view_dashboard',
                'view_grades',
                'view_attendance',
                'view_schedule'
            ],
            'parent' => [
                'view_student_info',
                'view_grades',
                'view_attendance'
            ],
            'staff' => [
                'view_dashboard',
                'manage_attendance'
            ]
        ];

        return $permissions[$role] ?? [];
    }

    public function hasPermission($permission)
    {
        $role = $this->getCurrentUserRole();
        $permissions = $this->getPermissions($role);
        return in_array($permission, $permissions);
    }
}
