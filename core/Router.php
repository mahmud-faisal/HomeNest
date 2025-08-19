<?php
class Router {
    private $routes = [];
    
    public function addRoute($url, $controller, $method, $options = []) {
        $this->routes[$url] = [
            'controller' => $controller,
            'method' => $method,
            'options' => $options
        ];
    }
    
 public function dispatch($requestUrl) {
    // Normalize the URL
    $url = trim($requestUrl, '/');
    $url = $url === '' ? '/' : '/' . $url;
    
    // Debug output
    error_log("Attempting to route: " . $url);
    
    if (isset($this->routes[$url])) {
        $route = $this->routes[$url];
        $controllerName = $route['controller'];
        $method = $route['method'];
        
        // Debug
        error_log("Found route: " . $controllerName . "->" . $method);
        
        // Handle middleware first
        if (isset($route['options']['middleware'])) {
            $this->handleMiddleware($route['options']['middleware']);
        }
        
        // Instantiate controller
        $controllerFile = APP_ROOT . '/app/controllers/' . $controllerName . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                
                if (method_exists($controller, $method)) {
                    $controller->$method();
                    return;
                } else {
                    error_log("Method not found: " . $method);
                }
            } else {
                error_log("Class not found: " . $controllerName);
            }
        } else {
            error_log("Controller file not found: " . $controllerFile);
        }
    }
    
    // 404 handling
    // header("HTTP/1.0 404 Not Found");
    // $this->load404Page();
}

// private function load404Page() {
//     $controller = new HomeController();
//     $controller->loadView('errors/404');
// }

private function handleMiddleware($middleware) {
    session_start(); // Ensure session is started
    
    switch($middleware) {
        case 'auth':
            if (!isset($_SESSION['user_id'])) {
                $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
                header('Location: /login');
                exit();
            }
            break;
            
        case 'guest':
            if (isset($_SESSION['user_id'])) {
                header('Location: /');
                exit();
            }
            break;
            
        case 'admin':
            if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
                header('Location: /login');
                exit();
            }
            break;
            
        case 'agent':
            if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'agent') {
                header('Location: /login');
                exit();
            }
            break;
    }
}
}