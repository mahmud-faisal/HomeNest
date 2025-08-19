<link rel="stylesheet" href="/assets/css/includes/user_nav.css">
<nav class="user-nav">
    <div class="user-nav-header">
        <div class="user-avatar">
            <img src="/assets/images/avatars/<?php echo $_SESSION['user_id'] ?? 'default' ?>.jpg" alt="User Avatar">
        </div>
        <h3>Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></h3>
    </div>
    
    <ul class="nav-links">
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false ? 'active' : ''; ?>">
            <a href="/dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], '/favorites') !== false ? 'active' : ''; ?>">
            <a href="/user/favorites">
                <i class="fas fa-heart"></i>
                <span>Saved Properties</span>
                <span class="badge">5</span>
            </a>
        </li>
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], '/appointments') !== false ? 'active' : ''; ?>">
            <a href="/user/appointments">
                <i class="fas fa-calendar-alt"></i>
                <span>My Appointments</span>
                <span class="badge">2</span>
            </a>
        </li>
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], '/inquiries') !== false ? 'active' : ''; ?>">
            <a href="/user/inquiries">
                <i class="fas fa-question-circle"></i>
                <span>My Inquiries</span>
            </a>
        </li>
        <li class="<?php echo strpos($_SERVER['REQUEST_URI'], '/profile') !== false ? 'active' : ''; ?>">
            <a href="/profile">
                <i class="fas fa-user-cog"></i>
                <span>Profile Settings</span>
            </a>
        </li>
    </ul>
    
    <div class="nav-footer">
        <a href="/logout" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log Out</span>
        </a>
    </div>
</nav>