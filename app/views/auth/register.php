<?php require_once __DIR__ . '/../includes/header.php'; ?>
<link rel="stylesheet" href="/assets/css/auth.css">
<div class="auth-container">
    <div class="auth-card">
        <h2>Create an Account</h2>
        <p>Join our real estate community to save properties, contact agents, and more.</p>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <form action="/register" method="POST" id="registerForm">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required class="form-control" placeholder="John Doe">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required class="form-control" placeholder="your@email.com">
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number (Optional)</label>
                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+1234567890">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required class="form-control" placeholder="At least 8 characters">
                <small class="form-text text-muted">Minimum 8 characters with at least one number</small>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required class="form-control" placeholder="Confirm your password">
            </div>
            
            <div class="form-group form-check">
                <input type="checkbox" id="terms" name="terms" required class="form-check-input">
                <label for="terms" class="form-check-label">I agree to the <a href="/terms">Terms of Service</a> and <a href="/privacy">Privacy Policy</a></label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        
        <div class="auth-footer">
            <p>Already have an account? <a href="/login">Sign In</a></p>
            <div class="social-login">
                <p>Or register with:</p>
                <div class="social-buttons">
                    <a href="/auth/google" class="btn btn-outline-danger"><i class="fab fa-google"></i> Google</a>
                    <a href="/auth/facebook" class="btn btn-outline-primary"><i class="fab fa-facebook-f"></i> Facebook</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match!');
        return false;
    }
    
    if (password.length < 8) {
        e.preventDefault();
        alert('Password must be at least 8 characters long!');
        return false;
    }
    
    if (!/\d/.test(password)) {
        e.preventDefault();
        alert('Password must contain at least one number!');
        return false;
    }
    
    return true;
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>