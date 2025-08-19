<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Horizon Realty</title>
    <link rel="stylesheet" href="/css/agent.css">
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo">Horizon<span>Realty</span></div>
            <nav>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/properties">Properties</a></li>
                    <li><a href="/services">Services</a></li>
                    <li><a href="/about">About</a></li>
                    <li><a href="/contact">Contact</a></li>
                    <li><a href="/agent/dashboard">Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="agent-container">
        <aside class="agent-sidebar">
            <div class="agent-profile-summary">
                <div class="agent-photo">
                    <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Sarah Johnson">
                </div>
                <h3>Sarah Johnson</h3>
                <p>Senior Real Estate Agent</p>
                <div class="agent-rating">
                    ★★★★★ <span>4.9 (28 reviews)</span>
                </div>
            </div>
            <nav class="agent-menu">
                <ul>
                    <li><a href="/agent/dashboard">📊 Dashboard</a></li>
                    <li><a href="/agent/listings">🏠 My Listings</a></li>
                    <li><a href="/agent/inquiries">📩 Inquiries</a></li>
                    <li><a href="/agent/appointments">📅 Appointments</a></li>
                    <li><a href="/agent/profile" class="active">👤 Profile</a></li>
                    <li><a href="#">🔒 Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="agent-content">
            <div class="page-header">
                <h1>My Profile</h1>
                <p>Manage your personal information and professional profile</p>
            </div>

            <div class="profile-section">
                <div class="profile-header">
                    <h2>Personal Information</h2>
                    <button class="btn btn-outline" id="editProfileBtn">Edit Profile</button>
                </div>
                
                <form class="profile-form" id="profileForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" value="Sarah" readonly>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" value="Johnson" readonly>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="sarah@horizonrealty.com" readonly>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="tel" value="(555) 123-4567" readonly>
                        </div>
                        <div class="form-group">
                            <label>License Number</label>
                            <input type="text" value="CA-12345678" readonly>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Bio</label>
                        <textarea readonly>With over 12 years of experience in Beverly Hills real estate, I specialize in luxury properties and investment opportunities. My clients appreciate my attention to detail, market knowledge, and commitment to achieving their real estate goals.</textarea>
                    </div>
                    
                    <div class="form-actions" style="display: none;" id="formActions">
                        <button type="button" class="btn btn-outline" id="cancelEditBtn">Cancel</button>
                        <button type="submit" class="btn">Save Changes</button>
                    </div>
                </form>
            </div>

            <div class="profile-section">
                <div class="profile-header">
                    <h2>Professional Details</h2>
                </div>
                
                <div class="profile-details">
                    <div class="detail-item">
                        <label>Position</label>
                        <p>Senior Real Estate Agent</p>
                    </div>
                    <div class="detail-item">
                        <label>Years of Experience</label>
                        <p>12 years</p>
                    </div>
                    <div class="detail-item">
                        <label>Specializations</label>
                        <p>Luxury Homes, Investment Properties, Relocation</p>
                    </div>
                    <div class="detail-item">
                        <label>Languages</label>
                        <p>English, Spanish, French</p>
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <div class="profile-header">
                    <h2>Profile Photo</h2>
                </div>
                
                <div class="profile-photo-upload">
                    <div class="current-photo">
                        <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Sarah Johnson">
                        <div class="photo-info">
                            <p>Current profile photo</p>
                            <p>Recommended size: 400x400px</p>
                        </div>
                    </div>
                    <div class="upload-controls">
                        <input type="file" id="profilePhotoUpload" accept="image/*" style="display: none;">
                        <button class="btn" onclick="document.getElementById('profilePhotoUpload').click()">Upload New Photo</button>
                        <button class="btn btn-outline">Remove Photo</button>
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <div class="profile-header">
                    <h2>Social Media & Contact</h2>
                </div>
                
                <form class="social-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Facebook</label>
                            <input type="text" placeholder="https://facebook.com/yourprofile">
                        </div>
                        <div class="form-group">
                            <label>Instagram</label>
                            <input type="text" placeholder="https://instagram.com/yourprofile">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>LinkedIn</label>
                            <input type="text" placeholder="https://linkedin.com/in/yourprofile">
                        </div>
                        <div class="form-group">
                            <label>Twitter</label>
                            <input type="text" placeholder="https://twitter.com/yourprofile">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn">Save Social Links</button>
                    </div>
                </form>
            </div>

            <div class="profile-section">
                <div class="profile-header">
                    <h2>Change Password</h2>
                </div>
                
                <form class="password-form">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password">
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password">
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn">Change Password</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Edit profile functionality
        const editProfileBtn = document.getElementById('editProfileBtn');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const formActions = document.getElementById('formActions');
        const formInputs = document.querySelectorAll('#profileForm input, #profileForm textarea');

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
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
</body>
</html>