<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Listings | Horizon Realty</title>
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
                    <li><a href="/agent/listings" class="active">🏠 My Listings</a></li>
                    <li><a href="/agent/inquiries">📩 Inquiries</a></li>
                    <li><a href="/agent/appointments">📅 Appointments</a></li>
                    <li><a href="/agent/profile">👤 Profile</a></li>
                    <li><a href="#">🔒 Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="agent-content">
            <div class="page-header">
                <h1>My Listings</h1>
                <p>Manage your current property listings</p>
                <div class="header-actions">
                    <a href="/properties/add" class="btn">➕ Add New Listing</a>
                </div>
            </div>

            <div class="listings-toolbar">
                <div class="view-options">
                    <button class="view-btn active" data-view="all">All Listings</button>
                    <button class="view-btn" data-view="active">Active</button>
                    <button class="view-btn" data-view="pending">Pending</button>
                    <button class="view-btn" data-view="sold">Sold</button>
                </div>
                <div class="search-filter">
                    <input type="text" placeholder="Search listings...">
                    <button class="btn">Search</button>
                </div>
            </div>

            <div class="listings-stats">
                <div class="stat-item">
                    <span class="stat-label">Total Listings</span>
                    <span class="stat-value">12</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Active</span>
                    <span class="stat-value">8</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Pending</span>
                    <span class="stat-value">3</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Sold This Month</span>
                    <span class="stat-value">1</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Total Value</span>
                    <span class="stat-value">$24.5M</span>
                </div>
            </div>

            <div class="listings-table">
                <table>
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>Status</th>
                            <th>Price</th>
                            <th>Views</th>
                            <th>Inquiries</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="property-cell">
                                    <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" alt="Property">
                                    <div class="property-info">
                                        <h4>Modern Luxury Villa</h4>
                                        <p>Beverly Hills, CA</p>
                                        <div class="property-meta">
                                            <span>5 Beds</span>
                                            <span>4.5 Baths</span>
                                            <span>4,200 sqft</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>$2,450,000</td>
                            <td>248</td>
                            <td>18</td>
                            <td>Today</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit">✏️</button>
                                    <button class="icon-btn" title="View">👁️</button>
                                    <button class="icon-btn" title="Promote">📢</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="property-cell">
                                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" alt="Property">
                                    <div class="property-info">
                                        <h4>Contemporary Family Home</h4>
                                        <p>Santa Monica, CA</p>
                                        <div class="property-meta">
                                            <span>4 Beds</span>
                                            <span>3 Baths</span>
                                            <span>3,100 sqft</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td>$1,850,000</td>
                            <td>185</td>
                            <td>12</td>
                            <td>2 days ago</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit">✏️</button>
                                    <button class="icon-btn" title="View">👁️</button>
                                    <button class="icon-btn" title="Promote">📢</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="property-cell">
                                    <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" alt="Property">
                                    <div class="property-info">
                                        <h4>Countryside Estate</h4>
                                        <p>Malibu, CA</p>
                                        <div class="property-meta">
                                            <span>6 Beds</span>
                                            <span>5.5 Baths</span>
                                            <span>5,300 sqft</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge sold">Sold</span></td>
                            <td>$3,750,000</td>
                            <td>320</td>
                            <td>24</td>
                            <td>1 week ago</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit">✏️</button>
                                    <button class="icon-btn" title="View">👁️</button>
                                    <button class="icon-btn" title="Promote">📢</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="property-cell">
                                    <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" alt="Property">
                                    <div class="property-info">
                                        <h4>Downtown Luxury Apartment</h4>
                                        <p>New York, NY</p>
                                        <div class="property-meta">
                                            <span>2 Beds</span>
                                            <span>2 Baths</span>
                                            <span>1,800 sqft</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>$1,950,000</td>
                            <td>195</td>
                            <td>9</td>
                            <td>3 days ago</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit">✏️</button>
                                    <button class="icon-btn" title="View">👁️</button>
                                    <button class="icon-btn" title="Promote">📢</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <a href="#" class="page-nav disabled">Previous</a>
                <a href="#" class="page-number active">1</a>
                <a href="#" class="page-number">2</a>
                <a href="#" class="page-number">3</a>
                <a href="#" class="page-nav">Next</a>
            </div>
        </main>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // View options toggle
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                // Here you would filter the listings based on the selected view
            });
        });

        // Listing status tooltips
        document.querySelectorAll('.status-badge').forEach(badge => {
            badge.addEventListener('mouseover', function() {
                let tooltipText = '';
                if (this.classList.contains('active')) {
                    tooltipText = 'Active listing - currently on market';
                } else if (this.classList.contains('pending')) {
                    tooltipText = 'Pending sale - offer accepted';
                } else if (this.classList.contains('sold')) {
                    tooltipText = 'Sold - transaction completed';
                }
                this.setAttribute('title', tooltipText);
            });
        });
    </script>
</body>
</html>