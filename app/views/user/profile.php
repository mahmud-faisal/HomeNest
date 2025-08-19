<?php include_once APP_ROOT . '/views/includes/header.php'; ?>
<?php include_once APP_ROOT . '/views/includes/navigation.php'; ?>

<div class="user-container">
    <?php include_once APP_ROOT . '/views/includes/sidebar.php'; ?>
    
    <main class="user-content">
        <div class="page-header">
            <h1>My Profile</h1>
            <p>Manage your personal information and preferences</p>
        </div>

        <?php if (!empty($data['success_message'])): ?>
            <div class="alert alert-success">
                <?php echo $data['success_message']; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($data['error_message'])): ?>
            <div class="alert alert-danger">
                <?php echo $data['error_message']; ?>
            </div>
        <?php endif; ?>

        <div class="profile-section">
            <div class="profile-header">
                <h2>Personal Information</h2>
                <button class="btn btn-outline" id="editProfileBtn">Edit Profile</button>
            </div>
            
            <form class="profile-form" id="profileForm" action="<?php echo URL_ROOT; ?>/user/updateProfile" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="<?php echo htmlspecialchars($data['user']->first_name); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="<?php echo htmlspecialchars($data['user']->last_name); ?>" readonly>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($data['user']->email); ?>" readonly>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($data['user']->phone); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Account Type</label>
                        <input type="text" value="<?php echo ucfirst($data['user']->role); ?>" readonly>
                    </div>
                </div>
                
                <div class="form-actions" style="display: none;" id="formActions">
                    <button type="button" class="btn btn-outline" id="cancelEditBtn">Cancel</button>
                    <button type="submit" class="btn">Save Changes</button>
                </div>
            </form>
        </div>

        <div class="profile-section">
            <div class="profile-header">
                <h2>Profile Photo</h2>
            </div>
            
            <div class="profile-photo-upload">
                <div class="current-photo">
                    <img src="<?php echo $data['user']->profile_image ? URL_ROOT . '/assets/images/users/' . $data['user']->profile_image : URL_ROOT . '/assets/images/users/default.jpg'; ?>" alt="Profile Photo">
                    <div class="photo-info">
                        <p>Current profile photo</p>
                        <p>Recommended size: 400x400px</p>
                    </div>
                </div>
                <form action="<?php echo URL_ROOT; ?>/user/uploadPhoto" method="POST" enctype="multipart/form-data" class="upload-controls">
                    <input type="file" id="profilePhotoUpload" name="profile_image" accept="image/*" style="display: none;">
                    <button type="button" class="btn" onclick="document.getElementById('profilePhotoUpload').click()">Upload New Photo</button>
                    <?php if ($data['user']->profile_image && $data['user']->profile_image != 'default.jpg'): ?>
                        <button type="submit" name="remove_photo" value="1" class="btn btn-outline">Remove Photo</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="profile-section">
            <div class="profile-header">
                <h2>Notification Preferences</h2>
            </div>
            
            <form class="settings-form" action="<?php echo URL_ROOT; ?>/user/updateNotifications" method="POST">
                <div class="form-group">
                    <label>Email Notifications</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="email_property_alerts" <?php echo $data['user']->email_property_alerts ? 'checked' : ''; ?>> New properties matching my criteria</label>
                        <label><input type="checkbox" name="email_price_changes" <?php echo $data['user']->email_price_changes ? 'checked' : ''; ?>> Price changes on saved properties</label>
                        <label><input type="checkbox" name="email_newsletter" <?php echo $data['user']->email_newsletter ? 'checked' : ''; ?>> Monthly newsletter</label>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn">Save Preferences</button>
                </div>
            </form>
        </div>

        <div class="profile-section">
            <div class="profile-header">
                <h2>Change Password</h2>
            </div>
            
            <form class="password-form" action="<?php echo URL_ROOT; ?>/user/changePassword" method="POST">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn">Change Password</button>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include_once APP_ROOT . '/views/includes/footer.php'; ?>

<script>
// Edit profile functionality
const editProfileBtn = document.getElementById('editProfileBtn');
const cancelEditBtn = document.getElementById('cancelEditBtn');
const formActions = document.getElementById('formActions');
const formInputs = document.querySelectorAll('#profileForm input:not([type="email"])');

editProfileBtn.addEventListener('click', function() {
    formInputs.forEach(input => {
        input.removeAttribute('readonly');
        input.classList.add('editable');
    });
    formActions.style.display = 'flex';
    this.style.display = 'none';
});

cancelEditBtn.addEventListener('click', function() {
    formInputs.forEach(input => {
        input.setAttribute('readonly', true);
        input.classList.remove('editable');
    });
    formActions.style.display = 'none';
    editProfileBtn.style.display = 'block';
});

// Photo upload preview
document.getElementById('profilePhotoUpload').addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.querySelector('.current-photo img').src = event.target.result;
            // Auto-submit the form when a file is selected
            document.querySelector('.upload-controls').submit();
        };
        reader.readAsDataURL(e.target.files[0]);
    }
});
</script>