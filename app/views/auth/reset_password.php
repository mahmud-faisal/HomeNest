<?php require_once __DIR__ . '/../includes/header.php'; ?>
<link rel="stylesheet" href="/assets/css/auth.css">
<div class="auth-container">
    <div class="auth-card">
        <h2>Reset Your Password</h2>
        <p>Create a new password for your account.</p>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <form action="/reset-password" method="POST" id="resetPasswordForm">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? ''); ?>">
            
            <div class="form-group">
                <label for="password">New Password</label>
                <input type="password" id="password" name="password" required class="form-control" placeholder="At least 8 characters">
                <small class="form-text text-muted">Minimum 8 characters with at least one number</small>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required class="form-control" placeholder="Confirm your password">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Update Password</button>
        </form>
        
        <div class="auth-footer">
            <p><a href="/login">Back to Sign In</a></p>
        </div>
    </div>
</div>

<script>
document.getElementById('resetPasswordForm').addEventListener('submit', function(e) {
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