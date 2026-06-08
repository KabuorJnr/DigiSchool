<?php
/**
 * digiSchool Main Entry Point
 * Handles routing and application initialization
 */

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Start session
session_start();

// Load configuration
require_once __DIR__ . '/config/config.php';

// Load core classes
require_once __DIR__ . '/utils/ResponseHandler.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';

// Set response headers
$response = new ResponseHandler();
$response->setHeaders('application/json');

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/api', '', $path);

// Route requests
try {
    // Authentication Routes
    if (preg_match('/^\/auth\/login$/', $path) && $method === 'POST') {
        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        
        $data = json_decode(file_get_contents('php://input'), true);
        echo $authController->login($data['email'] ?? '', $data['password'] ?? '');
    }
    
    else if (preg_match('/^\/auth\/logout$/', $path) && $method === 'POST') {
        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        echo $authController->logout();
    }
    
    else if (preg_match('/^\/auth\/register$/', $path) && $method === 'POST') {
        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        
        $data = json_decode(file_get_contents('php://input'), true);
        echo $authController->register($data);
    }
    
    else if (preg_match('/^\/auth\/current-user$/', $path) && $method === 'GET') {
        require_once __DIR__ . '/controllers/AuthController.php';
        $authController = new AuthController();
        $auth = new AuthMiddleware();
        $auth->authenticate();
        echo $authController->getCurrentUser();
    }
    
    // Student Routes
    else if (preg_match('/^\/students$/', $path) && $method === 'GET') {
        $auth = new AuthMiddleware();
        $auth->authorize(['admin', 'teacher', 'parent']);
        
        require_once __DIR__ . '/models/Student.php';
        $studentModel = new Student();
        
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;
        $students = $studentModel->getAll($limit, $offset);
        
        echo $response->success('Students retrieved', 200, $students);
    }
    
    else if (preg_match('/^\/students\/(\d+)$/', $path, $matches) && $method === 'GET') {
        $auth = new AuthMiddleware();
        $auth->authenticate();
        
        require_once __DIR__ . '/models/Student.php';
        $studentModel = new Student();
        
        $student = $studentModel->findById($matches[1]);
        if (!$student) {
            echo $response->error('Student not found', 404);
        } else {
            echo $response->success('Student retrieved', 200, $student);
        }
    }
    
    else if (preg_match('/^\/students$/', $path) && $method === 'POST') {
        $auth = new AuthMiddleware();
        $auth->authorize(['admin']);
        
        require_once __DIR__ . '/models/Student.php';
        $studentModel = new Student();
        
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $studentModel->create($data);
        
        echo $response->success('Student created', 201, ['id' => $id]);
    }
    
    // User Routes
    else if (preg_match('/^\/users$/', $path) && $method === 'GET') {
        $auth = new AuthMiddleware();
        $auth->authorize(['admin']);
        
        require_once __DIR__ . '/models/User.php';
        $userModel = new User();
        
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;
        $users = $userModel->getAll($limit, $offset);
        
        echo $response->success('Users retrieved', 200, $users);
    }
    
    else if (preg_match('/^\/users\/(\d+)$/', $path, $matches) && $method === 'GET') {
        $auth = new AuthMiddleware();
        $auth->authenticate();
        
        require_once __DIR__ . '/models/User.php';
        $userModel = new User();
        
        $user = $userModel->findById($matches[1]);
        if (!$user) {
            echo $response->error('User not found', 404);
        } else {
            unset($user['password']);
            echo $response->success('User retrieved', 200, $user);
        }
    }
    
    // 404 Not Found
    else {
        http_response_code(404);
        echo $response->error('Endpoint not found', 404);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo $response->error('Server error: ' . $e->getMessage(), 500);
}
