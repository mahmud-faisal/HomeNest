<?php
// You might already have session_start() in a global config
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Horizon Realty</title>
    <link rel="stylesheet" href="/assets/css/includes/header.css">
</head>
<body>

<header class="site-header">
    <div class="logo">
        <a href="/"><img src="/assets/images/white-removebg-usual.png" alt="" width="75px"></a>
    </div>

    <!-- Main navigation -->
    <nav class="main-nav">
        <a href="/">Home</a>
        <!-- <a href="/properties">Properties</a>

        <a href="/contact">Contact</a> -->

        <?php if (!isLoggedIn()): ?>
            <a href="/login" class="login-btn">Login</a>
            <a href="/register" class="register-btn">Register</a>
        <?php else: ?>
            <a href="/dashboard" class="dashboard-btn">Dashboard</a>
            <a href="/logout" class="logout-btn">Logout</a>
        <?php endif; ?>
    </nav>
</header>




<!-- <nav class="admin-nav">
    <div class="admin-nav-header">
        <div class="admin-avatar">
            <i class="fas fa-user-shield"></i>
        </div>
        <h3>Admin Panel</h3>
        <p><?php //echo htmlspecialchars($_SESSION['user_email'] ?? 'admin@example.com'); ?></p>
    </div>
    
    <ul class="nav-links">
        <li class="<?php //echo str_contains($_SERVER['REQUEST_URI'], '/admin/dashboard') ? 'active' : ''; ?>">
            <a href="/admin/dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="<?php //echo str_contains($_SERVER['REQUEST_URI'], '/admin/properties') ? 'active' : ''; ?>">
            <a href="/admin/properties">
                <i class="fas fa-home"></i>
                <span>Properties</span>
                <span class="badge">12</span>
            </a>
        </li>
        <li class="<?php //echo str_contains($_SERVER['REQUEST_URI'], '/admin/users') ? 'active' : ''; ?>">
            <a href="/admin/users">
                <i class="fas fa-users"></i>
                <span>Users</span>
                <span class="badge">3 new</span>
            </a>
        </li>
        <li class="<?php //echo str_contains($_SERVER['REQUEST_URI'], '/admin/agents') ? 'active' : ''; ?>">
            <a href="/admin/agents">
                <i class="fas fa-user-tie"></i>
                <span>Agents</span>
            </a>
        </li>
        <li class="<?php //echo str_contains($_SERVER['REQUEST_URI'], '/admin/inquiries') ? 'active' : ''; ?>">
            <a href="/admin/inquiries">
                <i class="fas fa-envelope"></i>
                <span>Inquiries</span>
                <span class="badge">5</span>
            </a>
        </li>
        <li class="<?php //echo str_contains($_SERVER['REQUEST_URI'], '/admin/settings') ? 'active' : ''; ?>">
            <a href="/admin/settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
        <li class="external-link">
            <a href="/" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                <span>View Site</span>
            </a>
        </li>
    </ul>
    
    <div class="nav-footer">
        <a href="/logout" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log Out</span>
        </a>
    </div>
</nav> -->
