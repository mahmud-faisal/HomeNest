<?php
class Controller {
    public function __construct() {
        // Base constructor
    }


    protected function loadView($viewPath, $data = []) {
        
        extract($data);
        
        // Correct path
         $viewFile = APP_ROOT . '/app/views/' . $viewPath . '.php';
        
        
        error_log("Attempting to load view: " . $viewFile);
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
        
            $error = "View not found at: " . $viewFile . "\n";
            $error .= "Current directory: " . __DIR__ . "\n";
            $error .= "Checked paths:\n";
            $error .= "- " . dirname(__DIR__, 2) . "/app/views/{$viewPath}.php\n";
            
            error_log($error);
            die("View loading failed. Check server logs for details.");
        }
    }

 protected function model($modelName) {
    // Use absolute path from project root
    $modelFile = APP_ROOT . '/app/model/' . $modelName . '.php';
    
    error_log("Model path: " . $modelFile);
    error_log("Real path: " . realpath($modelFile));
    
    if (file_exists($modelFile)) {
        require_once $modelFile;
        return new $modelName();
    } else {
        die("Model loading failed. Verified path: " . $modelFile . 
            "<br>File exists: " . (file_exists($modelFile) ? 'Yes' : 'No') . 
            "<br>Real path: " . (realpath($modelFile) ?: 'Invalid path'));
    }
}

// protected function redirect($url) {
//     header("Location: " . $url);
//     exit;
// }

}