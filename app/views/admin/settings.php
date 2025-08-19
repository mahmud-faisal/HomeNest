<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings | Horizon Realty</title>
    <link rel="stylesheet" href="/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo">Horizon<span>Realty</span></div>
            <nav>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/admin/dashboard" class="active">Admin</a></li>
                    <li><a href="#">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="admin-profile">
                <div class="admin-photo">
                    <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Admin User">
                </div>
                <h3>Admin User</h3>
                <p>Super Administrator</p>
            </div>
            <nav class="admin-menu">
                <ul>
                    <li><a href="/admin/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="/admin/properties"><i class="fas fa-home"></i> Properties</a></li>
                    <li><a href="/admin/users"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="/admin/agents"><i class="fas fa-user-tie"></i> Agents</a></li>
                    <li><a href="/admin/inquiries"><i class="fas fa-envelope"></i> Inquiries</a></li>
                    <li><a href="/admin/settings" class="active"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="page-header">
                <h1>System Settings</h1>
                <p>Configure your website and system preferences</p>
            </div>

            <div class="settings-tabs">
                <div class="tabs-header">
                    <button class="tab-btn active" data-tab="general">General</button>
                    <button class="tab-btn" data-tab="email">Email</button>
                    <button class="tab-btn" data-tab="seo">SEO</button>
                    <button class="tab-btn" data-tab="payment">Payments</button>
                    <button class="tab-btn" data-tab="security">Security</button>
                </div>
                
                <div class="tabs-content">
                    <!-- General Settings Tab -->
                    <div class="tab-pane active" id="general">
                        <form class="settings-form">
                            <div class="form-group">
                                <label>Site Title</label>
                                <input type="text" value="Horizon Realty">
                            </div>
                            
                            <div class="form-group">
                                <label>Site Tagline</label>
                                <input type="text" value="Your Trusted Real Estate Partner">
                            </div>
                            
                            <div class="form-group">
                                <label>Site Logo</label>
                                <div class="logo-upload">
                                    <img src="/images/logo.png" alt="Current Logo" id="currentLogo">
                                    <input type="file" id="logoUpload" accept="image/*" style="display: none;">
                                    <button type="button" class="btn" onclick="document.getElementById('logoUpload').click()">Upload New Logo</button>
                                    <button type="button" class="btn btn-outline">Remove Logo</button>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Default Timezone</label>
                                <select>
                                    <option value="America/Los_Angeles" selected>(UTC-8) Pacific Time (US & Canada)</option>
                                    <option value="America/New_York">(UTC-5) Eastern Time (US & Canada)</option>
                                    <option value="America/Chicago">(UTC-6) Central Time (US & Canada)</option>
                                    <option value="America/Denver">(UTC-7) Mountain Time (US & Canada)</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Date Format</label>
                                <select>
                                    <option value="m/d/Y" selected>MM/DD/YYYY (12/31/2023)</option>
                                    <option value="d/m/Y">DD/MM/YYYY (31/12/2023)</option>
                                    <option value="Y-m-d">YYYY-MM-DD (2023-12-31)</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Time Format</label>
                                <select>
                                    <option value="g:i a" selected>12-hour (9:30 pm)</option>
                                    <option value="H:i">24-hour (21:30)</option>
                                </select>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn">Save General Settings</button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Email Settings Tab -->
                    <div class="tab-pane" id="email">
                        <form class="settings-form">
                            <div class="form-group">
                                <label>Email Sender Name</label>
                                <input type="text" value="Horizon Realty">
                            </div>
                            
                            <div class="form-group">
                                <label>Email Sender Address</label>
                                <input type="email" value="noreply@horizonrealty.com">
                            </div>
                            
                            <div class="form-group">
                                <label>SMTP Host</label>
                                <input type="text" value="mail.horizonrealty.com">
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label>SMTP Port</label>
                                    <input type="number" value="587">
                                </div>
                                <div class="form-group">
                                    <label>Encryption</label>
                                    <select>
                                        <option value="tls" selected>TLS</option>
                                        <option value="ssl">SSL</option>
                                        <option value="none">None</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>SMTP Username</label>
                                <input type="text" value="noreply@horizonrealty.com">
                            </div>
                            
                            <div class="form-group">
                                <label>SMTP Password</label>
                                <input type="password" value="********">
                            </div>
                            
                            <div class="form-group">
                                <label>Test Email Address</label>
                                <input type="email" placeholder="Enter email to send test">
                                <button type="button" class="btn btn-outline">Send Test Email</button>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn">Save Email Settings</button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- SEO Settings Tab -->
                    <div class="tab-pane" id="seo">
                        <form class="settings-form">
                            <div class="form-group">
                                <label>Meta Title</label>
                                <input type="text" value="Horizon Realty | Luxury Properties & Real Estate Services">
                            </div>
                            
                            <div class="form-group">
                                <label>Meta Description</label>
                                <textarea>Horizon Realty specializes in luxury properties and premium real estate services. Find your dream home with our expert agents.</textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Meta Keywords</label>
                                <input type="text" value="real estate, luxury homes, property, buy home, sell home, realtor">
                            </div>
                            
                            <div class="form-group">
                                <label>Google Analytics ID</label>
                                <input type="text" placeholder="UA-XXXXX-Y">
                            </div>
                            
                            <div class="form-group">
                                <label>Google Tag Manager ID</label>
                                <input type="text" placeholder="GTM-XXXXXX">
                            </div>
                            
                            <div class="form-group">
                                <label>Search Engine Visibility</label>
                                <div class="checkbox-group">
                                    <label><input type="checkbox" checked> Discourage search engines from indexing this site</label>
                                </div>
                                <p class="description">It's up to search engines to honor this request.</p>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn">Save SEO Settings</button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Payment Settings Tab -->
                    <div class="tab-pane" id="payment">
                        <form class="settings-form">
                            <div class="form-group">
                                <label>Currency</label>
                                <select>
                                    <option value="USD" selected>US Dollar (USD)</option>
                                    <option value="EUR">Euro (EUR)</option>
                                    <option value="GBP">British Pound (GBP)</option>
                                    <option value="CAD">Canadian Dollar (CAD)</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Currency Position</label>
                                <select>
                                    <option value="left" selected>Left ($99.99)</option>
                                    <option value="right">Right (99.99$)</option>
                                    <option value="left_space">Left with space ($ 99.99)</option>
                                    <option value="right_space">Right with space (99.99 $)</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Thousand Separator</label>
                                <input type="text" value=",">
                            </div>
                            
                            <div class="form-group">
                                <label>Decimal Separator</label>
                                <input type="text" value=".">
                            </div>
                            
                            <div class="form-group">
                                <label>Number of Decimals</label>
                                <input type="number" value="2" min="0" max="5">
                            </div>
                            
                            <h3>Payment Gateways</h3>
                            
                            <div class="payment-gateways">
                                <div class="gateway-item">
                                    <div class="gateway-header">
                                        <label class="toggle-switch">
                                            <input type="checkbox" checked>
                                            <span class="slider"></span>
                                        </label>
                                        <div class="gateway-info">
                                            <h4>Stripe</h4>
                                            <p>Credit card payments via Stripe</p>
                                        </div>
                                    </div>
                                    <div class="gateway-settings">
                                        <div class="form-group">
                                            <label>Publishable Key</label>
                                            <input type="text" placeholder="pk_test_xxxxxxxxxxxxxxxx">
                                        </div>
                                        <div class="form-group">
                                            <label>Secret Key</label>
                                            <input type="password" placeholder="sk_test_xxxxxxxxxxxxxxxx">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="gateway-item">
                                    <div class="gateway-header">
                                        <label class="toggle-switch">
                                            <input type="checkbox">
                                            <span class="slider"></span>
                                        </label>
                                        <div class="gateway-info">
                                            <h4>PayPal</h4>
                                            <p>PayPal Standard</p>
                                        </div>
                                    </div>
                                    <div class="gateway-settings">
                                        <div class="form-group">
                                            <label>PayPal Email</label>
                                            <input type="email" placeholder="paypal@yourbusiness.com">
                                        </div>
                                        <div class="form-group">
                                            <label>Sandbox Mode</label>
                                            <div class="checkbox-group">
                                                <label><input type="checkbox" checked> Enable PayPal sandbox</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn">Save Payment Settings</button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Security Settings Tab -->
                    <div class="tab-pane" id="security">
                        <form class="settings-form">
                            <div class="form-group">
                                <label>User Registration</label>
                                <div class="checkbox-group">
                                    <label><input type="checkbox" checked> Anyone can register</label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Default User Role</label>
                                <select>
                                    <option value="buyer" selected>Buyer</option>
                                    <option value="seller">Seller</option>
                                    <option value="agent">Agent</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Password Strength</label>
                                <select>
                                    <option value="weak">Weak (minimum 6 characters)</option>
                                    <option value="medium" selected>Medium (minimum 8 characters with letters and numbers)</option>
                                    <option value="strong">Strong (minimum 8 characters with uppercase, lowercase, numbers and symbols)</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Login Attempts</label>
                                <div class="form-row">
                                    <div class="form-group">
                                        <input type="number" value="5" min="1">
                                        <p class="description">Allowed failed attempts before lockout</p>
                                    </div>
                                    <div class="form-group">
                                        <input type="number" value="30" min="1">
                                        <p class="description">Lockout duration (minutes)</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Two-Factor Authentication</label>
                                <div class="checkbox-group">
                                    <label><input type="checkbox"> Enable for all users</label>
                                    <label><input type="checkbox" checked> Enable for admin users</label>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Security Logs</label>
                                <div class="checkbox-group">
                                    <label><input type="checkbox" checked> Enable login logging</label>
                                    <label><input type="checkbox" checked> Enable failed login alerts</label>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn">Save Security Settings</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script>
        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons and panes
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
                
                // Add active class to clicked button and corresponding pane
                this.classList.add('active');
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Logo upload preview
        document.getElementById('logoUpload').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('currentLogo').src = event.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Toggle payment gateway settings
        document.querySelectorAll('.gateway-header input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const settings = this.closest('.gateway-item').querySelector('.gateway-settings');
                if (this.checked) {
                    settings.style.display = 'block';
                } else {
                    settings.style.display = 'none';
                }
            });
            
            // Initialize visibility
            const settings = checkbox.closest('.gateway-item').querySelector('.gateway-settings');
            if (checkbox.checked) {
                settings.style.display = 'block';
            } else {
                settings.style.display = 'none';
            }
        });
    </script>
</body>
</html>