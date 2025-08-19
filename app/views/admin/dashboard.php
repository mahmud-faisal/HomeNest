<?php
require_once APP_ROOT . '/core/Database.php';

$db = new Database();

// Fetch recent users
$db->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
$recentUsers = $db->resultSet();

// Fetch agents
$db->query("SELECT * FROM users WHERE role = 'agent' ORDER BY created_at DESC LIMIT 5");
$recentAgents = $db->resultSet();

$db->query("SELECT * FROM properties ORDER BY pts_id DESC LIMIT 6");
$properties = $db->resultSet();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard </title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/admin_nav.php'; ?>
    <!-- <header>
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
    </header> -->

    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="admin-profile">
                <div class="admin-photo">
                    <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Admin User">
                </div>
                <h3>Admin 1</h3>
                <p>Super Administrator</p>
            </div>
            <nav class="admin-menu">
                <!-- <ul>
                    <li><a href="/admin/dashboard" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="/admin/properties"><i class="fas fa-home"></i> Properties</a></li>
                    <li><a href="/admin/users"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="/admin/agents"><i class="fas fa-user-tie"></i> Agents</a></li>
                    <li><a href="/admin/inquiries"><i class="fas fa-envelope"></i> Inquiries</a></li>
                    <li><a href="/admin/settings"><i class="fas fa-cog"></i> Settings</a></li>
                </ul> -->
            </nav>
        </aside>

        <main class="admin-content">
            <div class="page-header">
                <h1>Admin Dashboard</h1>
                <p>Welcome back, Admin. Here's what's happening with your site.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-home"></i></div>
                    <div class="stat-info">
                        <h3>Total Properties</h3>
                        <div class="stat-value">156</div>
                        <div class="stat-change">+12 this month</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h3>Registered Users</h3>
                        <div class="stat-value">2,845</div>
                        <div class="stat-change">+124 this week</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
                    <div class="stat-info">
                        <h3>Active Agents</h3>
                        <div class="stat-value">28</div>
                        <div class="stat-change">+3 this month</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-envelope"></i></div>
                    <div class="stat-info">
                        <h3>New Inquiries</h3>
                        <div class="stat-value">184</div>
                        <div class="stat-change">+24 today</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-row">
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2>Recent Properties</h2>
                        <a href="/admin/properties" class="btn btn-outline">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Agent</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Date Added</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($properties as $property): ?>
                                <tr>
                                    <td>
                                        <div class="property-cell">
                                          <img src="<?= !empty($property->pts_image) ?$property->pts_image : 'https://via.placeholder.com/40' ?>" alt="Property">
                                            <div class="property-info">
                                                <h4><?= htmlspecialchars($property->pts_name) ?></h4>
                                                <?= htmlspecialchars($property->pts_address) ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Sarah Johnson</td>
                                    <td><?= htmlspecialchars($property->pts_price) ?></td>
                                    <td><span class="status-badge active">    <?= htmlspecialchars($property->cur_status) ?></span></td>
                                    <td>Jun 12, 2023</td>
                                <td>
    <div class="table-actions">
        <!-- Edit Property -->
        <a href="/admin/properties/edit?id=<?= $property->pts_id ?>" class="icon-btn" title="Edit">
            <i class="fas fa-edit"></i>
        </a>
        <!-- Delete Property -->
        <a href="/admin/properties/delete?id=<?= $property->pts_id ?>" class="icon-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this property?');">
            <i class="fas fa-trash-alt"></i>
        </a>
    </div>
</td>

                                </tr>
                                
                                <?php endforeach; ?>

                            <!-- Close -->
                                <tr>
                                    <td>
                                        <div class="property-cell">
                                            <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-1.2.1&auto=format&fit=crop&w=60&q=80" alt="Property">
                                            <div class="property-info">
                                                <h4>Contemporary Home</h4>
                                                <p>Santa Monica, CA</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Michael Rodriguez</td>
                                    <td>$1,850,000</td>
                                    <td><span class="status-badge pending">Pending</span></td>
                                    <td>Jun 10, 2023</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="property-cell">
                                            <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-1.2.1&auto=format&fit=crop&w=60&q=80" alt="Property">
                                            <div class="property-info">
                                                <h4>Countryside Estate</h4>
                                                <p>Malibu, CA</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Emily Wilson</td>
                                    <td>$3,750,000</td>
                                    <td><span class="status-badge sold">Sold</span></td>
                                    <td>Jun 5, 2023</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h2>Recent Users</h2>
                        <a href="/admin/users" class="btn btn-outline">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Type</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <?php foreach($recentAgents as $agent): ?>
                                <tr>
                                    <td>
                                        <div class="user-cell">
                                             <img src="<?= !empty($agent->profile_image) ? $agent->profile_image : 'https://via.placeholder.com/40' ?>" alt="Agent">
                                            <div class="user-info">
                                                <h4><?= htmlspecialchars($agent->name) ?></h4>
                                                <p>Agent</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($agent->email) ?></td>
                                    <td><span class="user-type agent">Agent</span></td>
                                    <td>Jun 12, 2023</td>
                                    <td>
                                        <div class="table-actions">
                                            <td>
    <div class="table-actions">
        <a href="/admin/users/edit?id=<?= $agent->id ?>" class="icon-btn" title="Edit">
            <i class="fas fa-edit"></i>
        </a>
        <a href="/admin/messages/compose.php?to=<?= urlencode($agent->email) ?>" class="icon-btn" title="Message">
            <i class="fas fa-envelope"></i>
        </a>
    </div>
</td>

                                            
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                            </tbody>
                        </table>
                    </div>
                    <!-- Test -->

                </div>
                
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <h2>Site Analytics</h2>
                    <div class="time-filter">
                        <button class="btn btn-outline active">7 Days</button>
                        <button class="btn btn-outline">30 Days</button>
                        <button class="btn btn-outline">90 Days</button>
                    </div>
                </div>
                <div class="analytics-chart">
                    <!-- This would be replaced with an actual chart in production -->
                    <div class="chart-placeholder">
                        <p>Visitors: 12,345 | Pageviews: 34,567 | Conversions: 456</p>
                        <div class="chart-bars">
                            <div class="chart-bar" style="height: 80%;" title="Mon: 8,245"></div>
                            <div class="chart-bar" style="height: 65%;" title="Tue: 6,734"></div>
                            <div class="chart-bar" style="height: 90%;" title="Wed: 9,123"></div>
                            <div class="chart-bar" style="height: 75%;" title="Thu: 7,456"></div>
                            <div class="chart-bar" style="height: 60%;" title="Fri: 6,234"></div>
                            <div class="chart-bar" style="height: 45%;" title="Sat: 4,567"></div>
                            <div class="chart-bar" style="height: 55%;" title="Sun: 5,432"></div>
                        </div>
                        <div class="chart-labels">
                            <span>Mon</span>
                            <span>Tue</span>
                            <span>Wed</span>
                            <span>Thu</span>
                            <span>Fri</span>
                            <span>Sat</span>
                            <span>Sun</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Time filter for analytics
        document.querySelectorAll('.time-filter button').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.time-filter button').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                // In a real implementation, this would update the chart data
            });
        });
    </script>
</body>
</html>