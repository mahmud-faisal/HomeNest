<?php require_once __DIR__ . '/../includes/header.php'; ?>
<link rel="stylesheet" href="/assets/css/auth.css">
<div class="auth-container">
    <div class="auth-card">
        <h2>Welcome Back</h2>
        <p>Sign in to access your saved properties and messages.</p>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <form action="/login" method="POST" id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required class="form-control" placeholder="your@email.com">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required class="form-control" placeholder="Your password">
                <small class="form-text text-right"><a href="/forgot-password">Forgot password?</a></small>
            </div>
            
            <div class="form-group form-check">
                <input type="checkbox" id="remember" name="remember" class="form-check-input">
                <label for="remember" class="form-check-label">Remember me</label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>
        
        <div class="auth-footer">
            <p>Don't have an account? <a href="/register">Register</a></p>
            <div class="social-login">
                <p>Or sign in with:</p>
                <div class="social-buttons">
                    <a href="/auth/google" class="btn btn-outline-danger"><i class="fab fa-google"></i> Google</a>
                    <a href="/auth/facebook" class="btn btn-outline-primary"><i class="fab fa-facebook-f"></i> Facebook</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>