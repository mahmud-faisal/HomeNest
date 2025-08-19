<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base paths
define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_ROOT', __DIR__);

// Autoload classes
spl_autoload_register(function ($class) {
    // Convert namespace separators to directory separators
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    
    // Check in these directories
    $paths = [
        APP_ROOT . '/app/controllers/',
        APP_ROOT . '/core/',
        APP_ROOT . '/app/models/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load configuration
require APP_ROOT . '/config/config.php';

$router = new Router();

// //****************  Define all routes *******************
// $router->addRoute('/', 'HomeController', 'index');
// $router->addRoute('/about', 'HomeController', 'about');
// $router->addRoute('/contact', 'HomeController', 'contact');
// $router->addRoute('/properties', 'PropertyController', 'list');
// $router->addRoute('/services', 'HomeController', 'services');

// // Authentication Routes
// $router->addRoute('/login', 'AuthController', 'login');
// $router->addRoute('/register', 'AuthController', 'register');
// $router->addRoute('/logout', 'AuthController', 'logout');
// $router->addRoute('/forgot-password', 'AuthController', 'forgotPassword');
// $router->addRoute('/reset-password/{token}', 'AuthController', 'resetPassword');




// Public routes (no authentication needed)
$router->addRoute('/', 'HomeController', 'index');
$router->addRoute('/about', 'HomeController', 'about');
$router->addRoute('/contact', 'HomeController', 'contact');
$router->addRoute('/services', 'HomeController', 'services');
$router->addRoute('/properties', 'PropertyController', 'list');

// Authentication routes (guest-only)
$router->addRoute('/login', 'AuthController', 'login', ['middleware' => 'guest']);
$router->addRoute('/register', 'AuthController', 'register', ['middleware' => 'guest']);
$router->addRoute('/forgot-password', 'AuthController', 'forgotPassword', ['middleware' => 'guest']);
$router->addRoute('/reset-password', 'AuthController', 'resetPassword', ['middleware' => 'guest']);

// Protected routes (require authentication)
$router->addRoute('/logout', 'AuthController', 'logout', ['middleware' => 'auth']);
$router->addRoute('/dashboard', 'UserController', 'dashboard', ['middleware' => 'auth']);
$router->addRoute('/profile', 'UserController', 'profile', ['middleware' => 'auth']);
$router->addRoute('/properties/favourites', 'PropertyController', 'favourites', ['middleware' => 'auth']);


// Role-specific routes
$router->addRoute('/admin/dashboard', 'AdminController', 'dashboard', ['middleware' => 'admin']);
$router->addRoute('/agent/dashboard', 'AgentController', 'dashboard', ['middleware' => 'agent']);

//Edit
$router->addRoute('/admin/users/edit', 'AdminController', 'edit', ['middleware' => 'admin']);
$router->addRoute('/admin/users/update', 'AdminController', 'update', ['middleware' => 'admin']);

//Properties Action
$router->addRoute('/admin/properties/edit', 'PropertyController', 'edit', ['middleware' => 'admin']);
$router->addRoute('/admin/properties/delete', 'PropertyController', 'delete', ['middleware' => 'admin']);

// Appointment
$router->addRoute('/property/appoint', 'PropertyController', 'appointment', ['middleware' => 'auth']);


// Get clean URL path
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = rtrim($request_uri, '/');

// Dispatch the request
$router->dispatch($url);