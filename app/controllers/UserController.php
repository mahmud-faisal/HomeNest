<?php
require_once __DIR__ . '/../../core/Controller.php';

class UserController extends Controller {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = $this->model('User');
    }

    public function dashboard() {
        $data = [
            'title' => 'User Dashboard',
            'user' => [
                'name' => $_SESSION['user_name'],
                'email' => $_SESSION['user_email']
            ]
        ];
        $this->loadView('user/dashboard', $data);
    }

    public function profile() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->updateProfile();
        } else {
            $user = $this->userModel->getUserByEmail($_SESSION['user_email']);
            $data = [
                'title' => 'My Profile',
                'user' => $user
            ];
            $this->loadView('user/profile', $data);
        }
    }

    private function updateProfile() {
        $data = [
            'id' => $_SESSION['user_id'],
            'name' => trim($_POST['name']),
            'phone' => trim($_POST['phone'] ?? '')
        ];

        // Validate inputs
        if (empty($data['name'])) {
            $_SESSION['error'] = 'Name is required';
            header('Location: /profile');
            exit();
        }

        // Update profile
        if ($this->userModel->updateProfile($data)) {
            $_SESSION['user_name'] = $data['name'];
            $_SESSION['success'] = 'Profile updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update profile';
        }

        header('Location: /profile');
        exit();
    }
}