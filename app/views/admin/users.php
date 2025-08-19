<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Horizon Realty</title>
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
                    <li><a href="/admin/users" class="active"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="/admin/agents"><i class="fas fa-user-tie"></i> Agents</a></li>
                    <li><a href="/admin/inquiries"><i class="fas fa-envelope"></i> Inquiries</a></li>
                    <li><a href="/admin/settings"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="page-header">
                <h1>Manage Users</h1>
                <p>View and manage all registered users</p>
                <div class="header-actions">
                    <button class="btn" id="addUserBtn"><i class="fas fa-plus"></i> Add New User</button>
                    <button class="btn btn-outline"><i class="fas fa-download"></i> Export Users</button>
                </div>
            </div>

            <div class="toolbar">
                <div class="search-filter">
                    <input type="text" placeholder="Search users..." id="userSearch">
                    <button class="btn"><i class="fas fa-search"></i> Search</button>
                </div>
                <div class="view-options">
                    <button class="btn btn-outline" id="filterToggle"><i class="fas fa-filter"></i> Filters</button>
                    <div class="bulk-actions">
                        <button class="btn btn-outline">Bulk Actions <i class="fas fa-caret-down"></i></button>
                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item">Activate Selected</a>
                            <a href="#" class="dropdown-item">Deactivate Selected</a>
                            <a href="#" class="dropdown-item">Delete Selected</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="filters-panel" id="filtersPanel">
                <div class="filter-group">
                    <label>User Type</label>
                    <select id="userTypeFilter">
                        <option value="">All Types</option>
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                        <option value="agent">Agent</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select id="statusFilter">
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Registration Date</label>
                    <select id="dateFilter">
                        <option value="">Any Time</option>
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                        <option value="year">This Year</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
                <div class="filter-group" id="customDateRange" style="display: none;">
                    <label>Custom Range</label>
                    <div class="date-range-inputs">
                        <input type="date" id="startDate">
                        <span>to</span>
                        <input type="date" id="endDate">
                    </div>
                </div>
                <button class="btn" id="applyFilters">Apply Filters</button>
                <button class="btn btn-outline" id="resetFilters">Reset</button>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Properties</th>
                            <th>Last Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="checkbox" class="user-checkbox"></td>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User">
                                    <div class="user-info">
                                        <h4>Robert Chen</h4>
                                        <p>Joined: Jun 14, 2023</p>
                                    </div>
                                </div>
                            </td>
                            <td>robert@example.com</td>
                            <td><span class="user-type buyer">Buyer</span></td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>0</td>
                            <td>Today</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="user-checkbox"></td>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="User">
                                    <div class="user-info">
                                        <h4>Sarah Johnson</h4>
                                        <p>Joined: Jun 12, 2023</p>
                                    </div>
                                </div>
                            </td>
                            <td>sarah@horizonrealty.com</td>
                            <td><span class="user-type agent">Agent</span></td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>12</td>
                            <td>Today</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="user-checkbox"></td>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="User">
                                    <div class="user-info">
                                        <h4>Emily Wilson</h4>
                                        <p>Joined: Jun 10, 2023</p>
                                    </div>
                                </div>
                            </td>
                            <td>emily@example.com</td>
                            <td><span class="user-type buyer">Buyer</span></td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>0</td>
                            <td>Yesterday</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="user-checkbox"></td>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/men/67.jpg" alt="User">
                                    <div class="user-info">
                                        <h4>Michael Rodriguez</h4>
                                        <p>Joined: Jun 8, 2023</p>
                                    </div>
                                </div>
                            </td>
                            <td>michael@horizonrealty.com</td>
                            <td><span class="user-type agent">Agent</span></td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>8</td>
                            <td>2 days ago</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="user-checkbox"></td>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="User">
                                    <div class="user-info">
                                        <h4>Jennifer Lee</h4>
                                        <p>Joined: Jun 5, 2023</p>
                                    </div>
                                </div>
                            </td>
                            <td>jennifer@example.com</td>
                            <td><span class="user-type seller">Seller</span></td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td>1</td>
                            <td>3 days ago</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox" class="user-checkbox"></td>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="User">
                                    <div class="user-info">
                                        <h4>David Kim</h4>
                                        <p>Joined: May 28, 2023</p>
                                    </div>
                                </div>
                            </td>
                            <td>david@example.com</td>
                            <td><span class="user-type buyer">Buyer</span></td>
                            <td><span class="status-badge suspended">Suspended</span></td>
                            <td>0</td>
                            <td>1 week ago</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="table-info">
                    Showing 1 to 6 of 2,845 users
                </div>
                <div class="pagination">
                    <button class="btn btn-outline" disabled>Previous</button>
                    <button class="btn btn-outline active">1</button>
                    <button class="btn btn-outline">2</button>
                    <button class="btn btn-outline">3</button>
                    <span>...</span>
                    <button class="btn btn-outline">285</button>
                    <button class="btn btn-outline">Next</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Add User Modal -->
    <div class="modal" id="addUserModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New User</h2>
                <button class="close-btn">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addUserForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>User Type</label>
                            <select required>
                                <option value="">Select Type</option>
                                <option value="buyer">Buyer</option>
                                <option value="seller">Seller</option>
                                <option value="agent">Agent</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select required>
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Profile Photo</label>
                        <input type="file" accept="image/*">
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" id="cancelAddUser">Cancel</button>
                        <button type="submit" class="btn">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Toggle filters panel
        document.getElementById('filterToggle').addEventListener('click', function() {
            document.getElementById('filtersPanel').classList.toggle('active');
        });

        // Show/hide custom date range
        document.getElementById('dateFilter').addEventListener('change', function() {
            const customRange = document.getElementById('customDateRange');
            if (this.value === 'custom') {
                customRange.style.display = 'block';
            } else {
                customRange.style.display = 'none';
            }
        });

        // Select all checkboxes
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Bulk actions dropdown
        document.querySelector('.bulk-actions').addEventListener('click', function(e) {
            if (e.target.closest('.btn')) {
                this.querySelector('.dropdown-menu').classList.toggle('show');
            }
        });

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            if (!e.target.closest('.bulk-actions')) {
                document.querySelector('.bulk-actions .dropdown-menu').classList.remove('show');
            }
        });

        // Add user modal
        const addUserModal = document.getElementById('addUserModal');
        const addUserBtn = document.getElementById('addUserBtn');
        const closeModal = document.querySelector('.close-btn');
        const cancelAddUser = document.getElementById('cancelAddUser');

        addUserBtn.addEventListener('click', function() {
            addUserModal.style.display = 'block';
        });

        closeModal.addEventListener('click', function() {
            addUserModal.style.display = 'none';
        });

        cancelAddUser.addEventListener('click', function() {
            addUserModal.style.display = 'none';
        });

        window.addEventListener('click', function(e) {
            if (e.target === addUserModal) {
                addUserModal.style.display = 'none';
            }
        });

        // Form submission
        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // In a real implementation, this would submit the form data
            alert('User added successfully!');
            addUserModal.style.display = 'none';
            this.reset();
        });
    </script>
</body>
</html>