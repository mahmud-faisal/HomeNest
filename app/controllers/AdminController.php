<?php
require_once __DIR__ . '/../../core/Controller.php';


class AdminController extends Controller {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = $this->model('User');
    }

    public function dashboard() {
        // Get all users for admin management
        $users = $this->userModel->getAllUsers();
        
        $data = [
            'title' => 'Admin Dashboard',
            'users' => $users
        ];
        $this->loadView('admin/dashboard', $data);
    }

    public function manageUser($userId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processUserUpdate($userId);
        } else {
            $user = $this->userModel->getUserById($userId);
            if (!$user) {
                $_SESSION['error'] = 'User not found';
                header('Location: /admin/dashboard');
                exit();
            }

            $data = [
                'title' => 'Manage User',
                'user' => $user
            ];
            $this->loadView('admin/manage-user', $data);
        }

    }
    //Edit
    public function edit() {
     
        // Load edit.php view with $user data
        require APP_ROOT . "/app/views/admin/edit.php";
    }
    


    
    private function processUserUpdate($userId) {
        $data = [
            'id' => $userId,
            'name' => trim($_POST['name']),
            'email' => trim($_POST['email']),
            'role' => trim($_POST['role']),
            'status' => isset($_POST['status']) ? 1 : 0
        ];

        // Validate inputs
        if (empty($data['name']) || empty($data['email']) || empty($data['role'])) {
            $_SESSION['error'] = 'All fields are required';
            header("Location: /admin/manage-user/$userId");
            exit();
        }

        // Update user
        if ($this->userModel->updateUser($data)) {
            $_SESSION['success'] = 'User updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update user';
        }

        header('Location: /admin/dashboard');
        exit();
    }
}