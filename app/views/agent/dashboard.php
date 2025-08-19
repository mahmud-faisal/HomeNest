<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard | Horizon Realty</title>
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
                    <li><a href="/agent/dashboard" class="active">Dashboard</a></li>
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
                    <li><a href="/agent/dashboard" class="active">📊 Dashboard</a></li>
                    <li><a href="/agent/listings">🏠 My Listings</a></li>
                    <li><a href="/agent/inquiries">📩 Inquiries</a></li>
                    <li><a href="/agent/appointments">📅 Appointments</a></li>
                    <li><a href="/agent/profile">👤 Profile</a></li>
                    <li><a href="#">🔒 Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="agent-content">
            <div class="page-header">
                <h1>Agent Dashboard</h1>
                <p>Welcome back, Sarah! Here's what's happening with your listings.</p>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">🏠</div>
                    <div class="stat-info">
                        <h3>Active Listings</h3>
                        <div class="stat-value">12</div>
                        <div class="stat-change">+2 from last month</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👀</div>
                    <div class="stat-info">
                        <h3>Total Views</h3>
                        <div class="stat-value">1,248</div>
                        <div class="stat-change">↑ 15% from last week</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📩</div>
                    <div class="stat-info">
                        <h3>New Inquiries</h3>
                        <div class="stat-value">18</div>
                        <div class="stat-change">↓ 3 from last week</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-info">
                        <h3>Closed Sales</h3>
                        <div class="stat-value">5</div>
                        <div class="stat-change">↑ $1.2M this month</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Activity</h2>
                    <a href="#" class="btn btn-outline">View All</a>
                </div>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon">📅</div>
                        <div class="activity-content">
                            <p><strong>New showing scheduled</strong> for Modern Luxury Villa at 3:00 PM tomorrow</p>
                            <div class="activity-meta">Today at 2:45 PM • <a href="#">View Details</a></div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">📩</div>
                        <div class="activity-content">
                            <p><strong>New inquiry</strong> from Michael S. for Contemporary Family Home</p>
                            <div class="activity-meta">Today at 1:30 PM • <a href="#">Respond</a></div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">🏠</div>
                        <div class="activity-content">
                            <p><strong>Listing published</strong> for Urban Chic Loft in Downtown LA</p>
                            <div class="activity-meta">Yesterday at 4:15 PM • <a href="#">View Listing</a></div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">💰</div>
                        <div class="activity-content">
                            <p><strong>Offer accepted</strong> for Countryside Estate at $3.6M</p>
                            <div class="activity-meta">Yesterday at 11:20 AM • <a href="#">View Details</a></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Upcoming Appointments</h3>
                        <a href="/agent/appointments" class="btn btn-outline">View All</a>
                    </div>
                    <div class="appointments-list">
                        <div class="appointment-item">
                            <div class="appointment-time">
                                <div class="appointment-date">TODAY</div>
                                <div class="appointment-hour">2:00 PM</div>
                            </div>
                            <div class="appointment-details">
                                <h4>Showing: Modern Luxury Villa</h4>
                                <p>Client: Robert Chen</p>
                                <p>Phone: (555) 123-4567</p>
                            </div>
                            <div class="appointment-actions">
                                <button class="btn btn-outline">Reschedule</button>
                                <button class="btn">Confirm</button>
                            </div>
                        </div>
                        <div class="appointment-item">
                            <div class="appointment-time">
                                <div class="appointment-date">TOMORROW</div>
                                <div class="appointment-hour">10:30 AM</div>
                            </div>
                            <div class="appointment-details">
                                <h4>Consultation Meeting</h4>
                                <p>Client: Emily Wilson</p>
                                <p>Location: Horizon Realty Office</p>
                            </div>
                            <div class="appointment-actions">
                                <button class="btn btn-outline">Reschedule</button>
                                <button class="btn">Confirm</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Recent Inquiries</h3>
                        <a href="/agent/inquiries" class="btn btn-outline">View All</a>
                    </div>
                    <div class="inquiries-list">
                        <div class="inquiry-item">
                            <div class="inquiry-property">
                                <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" alt="Property">
                                <div class="inquiry-property-info">
                                    <h4>Contemporary Family Home</h4>
                                    <p>Santa Monica, CA</p>
                                </div>
                            </div>
                            <div class="inquiry-client">
                                <p><strong>Michael S.</strong></p>
                                <p>michael@example.com</p>
                                <p>(555) 987-6543</p>
                            </div>
                            <div class="inquiry-status new">
                                New
                            </div>
                        </div>
                        <div class="inquiry-item">
                            <div class="inquiry-property">
                                <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" alt="Property">
                                <div class="inquiry-property-info">
                                    <h4>Modern Luxury Villa</h4>
                                    <p>Beverly Hills, CA</p>
                                </div>
                            </div>
                            <div class="inquiry-client">
                                <p><strong>Jennifer L.</strong></p>
                                <p>jennifer@example.com</p>
                                <p>(555) 456-7890</p>
                            </div>
                            <div class="inquiry-status responded">
                                Responded
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Toggle mobile menu
        document.querySelector('.mobile-menu-toggle').addEventListener('click', function() {
            document.querySelector('.agent-sidebar').classList.toggle('active');
        });

        // Mark notifications as read
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function() {
                this.classList.remove('unread');
            });
        });
    </script>
</body>
</html>