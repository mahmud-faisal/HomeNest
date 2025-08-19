function flash($name = '', $message = '') {
    if (!empty($name)) {
        if (!empty($message)) {
            $_SESSION[$name] = $message;
        } else {
            if (isset($_SESSION[$name])) {
                $message = $_SESSION[$name];
                unset($_SESSION[$name]);
                return $message;
            }
        }
    }
}

function flashExists($name) {
    return isset($_SESSION[$name]);
}