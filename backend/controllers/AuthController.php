<?php
/**
 * Authentication Controller
 * Handles user login, logout, and session management
 */

class AuthController
{
    private $userModel;
    private $response;

    public function __construct()
    {
        require_once __DIR__ . '/../models/User.php';
        $this->userModel = new User();
        $this->response = new ResponseHandler();
    }

    public function login($email, $password)
    {
        try {
            // Validate inputs
            if (empty($email) || empty($password)) {
                return $this->response->error('Email and password are required', 400);
            }

            // Find user
            $user = $this->userModel->findByEmail($email);
            if (!$user) {
                return $this->response->error('Invalid email or password', 401);
            }

            // Check if user is active
            if ($user['status'] !== 'active') {
                return $this->response->error('User account is not active', 403);
            }

            // Verify password
            if (!$this->userModel->verifyPassword($password, $user['password'])) {
                return $this->response->error('Invalid email or password', 401);
            }

            // Create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['login_time'] = time();

            // Remove sensitive data
            unset($user['password']);

            return $this->response->success('Login successful', 200, $user);

        } catch (Exception $e) {
            return $this->response->error('Login failed: ' . $e->getMessage(), 500);
        }
    }

    public function logout()
    {
        session_destroy();
        return $this->response->success('Logout successful', 200);
    }

    public function register($data)
    {
        try {
            // Validate inputs
            $required = ['email', 'password', 'first_name', 'last_name', 'role'];
            foreach ($required as $field) {
                if (empty($data[$field] ?? null)) {
                    return $this->response->error("$field is required", 400);
                }
            }

            // Validate email format
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                return $this->response->error('Invalid email format', 400);
            }

            // Check if user exists
            $existingUser = $this->userModel->findByEmail($data['email']);
            if ($existingUser) {
                return $this->response->error('Email already registered', 409);
            }

            // Validate password strength
            if (strlen($data['password']) < 8) {
                return $this->response->error('Password must be at least 8 characters', 400);
            }

            // Valid roles
            $validRoles = ['admin', 'teacher', 'student', 'parent', 'staff'];
            if (!in_array($data['role'], $validRoles)) {
                return $this->response->error('Invalid role', 400);
            }

            // Create user
            if ($this->userModel->create($data)) {
                return $this->response->success('Registration successful', 201);
            } else {
                return $this->response->error('Registration failed', 500);
            }

        } catch (Exception $e) {
            return $this->response->error('Registration error: ' . $e->getMessage(), 500);
        }
    }

    public function getCurrentUser()
    {
        if (!isset($_SESSION['user_id'])) {
            return $this->response->error('Not authenticated', 401);
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        if (!$user) {
            return $this->response->error('User not found', 404);
        }

        unset($user['password']);
        return $this->response->success('User retrieved', 200, $user);
    }

    public function changePassword($userId, $oldPassword, $newPassword)
    {
        try {
            if (empty($oldPassword) || empty($newPassword)) {
                return $this->response->error('Old and new passwords are required', 400);
            }

            $user = $this->userModel->findById($userId);
            if (!$user) {
                return $this->response->error('User not found', 404);
            }

            if (!$this->userModel->verifyPassword($oldPassword, $user['password'])) {
                return $this->response->error('Current password is incorrect', 401);
            }

            if (strlen($newPassword) < 8) {
                return $this->response->error('New password must be at least 8 characters', 400);
            }

            if ($this->userModel->updatePassword($userId, $newPassword)) {
                return $this->response->success('Password changed successfully', 200);
            } else {
                return $this->response->error('Failed to change password', 500);
            }

        } catch (Exception $e) {
            return $this->response->error('Error: ' . $e->getMessage(), 500);
        }
    }
}
