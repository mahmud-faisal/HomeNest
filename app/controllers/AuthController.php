<?php
require_once __DIR__ . '/../../core/Controller.php';
class AuthController extends Controller {
    private $userModel;
    // app/controllers/AuthController.php
public function __construct() {
    parent::__construct();
    
    // Debug output
    error_log("APP_ROOT: " . APP_ROOT);
    error_log("Current dir: " . __DIR__);
    
    $this->userModel = $this->model('User');
    
    if (!$this->userModel) {
        die("User model initialization failed. Check:<br>
            - User.php exists in app/models/<br>
            - File permissions are correct<br>
            - No syntax errors in User.php");
    }
}
    
    
    // Show login form
    public function login() {
         $data = [
            'title' => 'Welcome to Our Real Estate HAHA',
            'content' => 'Find your dream home today!'
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processLogin();
        } else {
            $this->loadView('auth/login',$data);
        }
    }
    
    // Process login
    
private function processLogin() {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    session_start();
    // Validate inputs
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields';
        header('Location: /login');
        exit();
    }
    
    $user = $this->userModel->getUserByEmail($email);
    
    if (!$user || !password_verify($password, $user->password)) {
        $_SESSION['error'] = 'Invalid email or password';
        header('Location: /login');
        exit();
    }
    
    // Set session
    $_SESSION['user_id'] = $user->id;
    $_SESSION['user_email'] = $user->email;
    $_SESSION['user_name'] = $user->name;
    $_SESSION['user_role'] = $user->role;
    
    // Redirect based on role
    $this->redirectToDashboard($user->role);
}

private function redirectToDashboard($role) {
    switch ($role) {
        case 'admin':
            header('Location: /admin/dashboard');
            break;
        case 'agent':
            header('Location: /agent/dashboard');
            break;
        default: // user
            header('Location: /dashboard');
    }
    exit();
}
    
    // Show register form
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processRegistration();
        } else {
            $this->loadView('auth/register');
        }
    }
    
    // Process registration
    private function processRegistration() {
        $data = [
            'name' => trim($_POST['name']),
            'email' => trim($_POST['email']),
            'phone' => trim($_POST['phone'] ?? ''),
            'password' => $_POST['password'],
            'confirm_password' => $_POST['confirm_password'],
            'terms' => isset($_POST['terms'])
        ];
        
        // Validate inputs
        if (empty($data['name']) || empty($data['email']) || empty($data['password']) || empty($data['confirm_password'])) {
            $_SESSION['error'] = 'Please fill in all required fields';
            header('Location: /register');
            exit();
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Please enter a valid email address';
            header('Location: /register');
            exit();
        }
        
        if ($data['password'] !== $data['confirm_password']) {
            $_SESSION['error'] = 'Passwords do not match';
            header('Location: /register');
            exit();
        }
        
        if (strlen($data['password']) < 8) {
            $_SESSION['error'] = 'Password must be at least 8 characters long';
            header('Location: /register');
            exit();
        }
        
        if (!preg_match('/\d/', $data['password'])) {
            $_SESSION['error'] = 'Password must contain at least one number';
            header('Location: /register');
            exit();
        }
        
        if (!$data['terms']) {
            $_SESSION['error'] = 'You must agree to the terms and conditions';
            header('Location: /register');
            exit();
        }
        
        // Check if email exists
        if ($this->userModel->getUserByEmail($data['email'])) {
            $_SESSION['error'] = 'Email is already taken';
            header('Location: /register');
            exit();
        }
        
        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Register user
        if ($this->userModel->register($data)) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            header('Location: /login');
        } else {
            $_SESSION['error'] = 'Something went wrong. Please try again.';
            header('Location: /register');
        }
        exit();
    }
    
    // Show forgot password form
    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // $this->processForgotPassword();
        } else {
            $this->loadView('auth/forgot-password');
        }
    }
    
    // Process forgot password
    // private function processForgotPassword() {
    //     $email = trim($_POST['email']);
        
    //     // Validate email
    //     if (empty($email)) {
    //         $_SESSION['error'] = 'Please enter your email address';
    //         header('Location: /forgot-password');
    //         exit();
    //     }
        
    //     $user = $this->userModel->getUserByEmail($email);
        
    //     if ($user) {
    //         // Generate token
    //         $token = bin2hex(random_bytes(32));
    //         $expires = date('Y-m-d H:i:s', time() + 60 * 60); // 1 hour
            
    //         // Save token to database
    //         $this->userModel->setResetToken($user->id, $token, $expires);
            
    //         // Send email
    //         $resetLink = BASE_URL . "/reset-password?token=$token";
    //         $subject = "Password Reset Request";
    //         $message = "Hello {$user->name},\n\n";
    //         $message .= "You requested to reset your password. Click the link below to reset it:\n";
    //         $message .= "$resetLink\n\n";
    //         $message .= "This link will expire in 1 hour.\n";
    //         $message .= "If you didn't request this, please ignore this email.\n";
            
    //         mail($user->email, $subject, $message);
    //     }
        
    //     // Always show success message (for security)
    //     $_SESSION['success'] = 'If an account exists with that email, we have sent a password reset link.';
    //     header('Location: /forgot-password');
    //     exit();
    // }
    
    // // Show reset password form
    // public function resetPassword() {
    //     $token = $_GET['token'] ?? '';
        
    //     if (empty($token)) {
    //         $_SESSION['error'] = 'Invalid reset token';
    //         header('Location: /forgot-password');
    //         exit();
    //     }
        
    //     $user = $this->userModel->getUserByResetToken($token);
        
    //     if (!$user || strtotime($user->reset_expires) < time()) {
    //         $_SESSION['error'] = 'Invalid or expired reset token';
    //         header('Location: /forgot-password');
    //         exit();
    //     }
        
    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //         $this->processResetPassword($user->id);
    //     } else {
    //         $this->loadView('auth/reset-password', ['token' => $token]);
    //     }
    // }
    
    // Process reset password
    private function processResetPassword($userId) {
        $token = $_POST['token'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate inputs
        if (empty($password) || empty($confirm_password)) {
            $_SESSION['error'] = 'Please fill in all fields';
            header("Location: /reset-password?token=$token");
            exit();
        }
        
        if ($password !== $confirm_password) {
            $_SESSION['error'] = 'Passwords do not match';
            header("Location: /reset-password?token=$token");
            exit();
        }
        
        if (strlen($password) < 8) {
            $_SESSION['error'] = 'Password must be at least 8 characters long';
            header("Location: /reset-password?token=$token");
            exit();
        }
        
        if (!preg_match('/\d/', $password)) {
            $_SESSION['error'] = 'Password must contain at least one number';
            header("Location: /reset-password?token=$token");
            exit();
        }
        
        // Hash new password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Update password and clear token
        if ($this->userModel->updatePassword($userId, $hashedPassword)) {
            $this->userModel->clearResetToken($userId);
            $_SESSION['success'] = 'Your password has been updated successfully. Please login.';
            header('Location: /login');
        } else {
            $_SESSION['error'] = 'Something went wrong. Please try again.';
            header("Location: /reset-password?token=$token");
        }
        exit();
    }
    
    // Logout
    public function logout() {
        // Unset all session variables
        $_SESSION = array();
        
        // Delete session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destroy the session
        session_destroy();
        
        // Delete remember me cookie if exists
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        header('Location: /');
        exit();
    }
}