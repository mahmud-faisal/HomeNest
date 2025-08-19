<?php 
// auth.php
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['user_role'] === 'admin';
}

function isAgent() {
    return isLoggedIn() && $_SESSION['user_role'] === 'agent';
}

function requireAuth() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: /login');
        exit();
    }
}

function requireGuest() {
    if (isLoggedIn()) {
        header('Location: /');
        exit();
    }
}

function requireRole($role) {
    requireAuth();
    if ($_SESSION['user_role'] !== $role) {
        header('Location: /');
        exit();
    }
}

// Add this new function for role checking
function hasRole($role) {
    return isLoggedIn() && $_SESSION['user_role'] === $role;
}