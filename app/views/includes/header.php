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
        <a href="/properties">Properties</a>
        <a href="/services">Services</a>

        <a href="/contact">Contact</a>

        <?php if (!isLoggedIn()): ?>
            <a href="/login" class="login-btn">Login</a>
            <a href="/register" class="register-btn">Register</a>
        <?php else: ?>
            <a href="/dashboard" class="dashboard-btn">Dashboard</a>
            <a href="/logout" class="logout-btn">Logout</a>
        <?php endif; ?>
    </nav>
</header>
