<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Agents | Horizon Realty</title>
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
                    <li><a href="/admin/agents" class="active"><i class="fas fa-user-tie"></i> Agents</a></li>
                    <li><a href="/admin/inquiries"><i class="fas fa-envelope"></i> Inquiries</a></li>
                    <li><a href="/admin/settings"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="page-header">
                <h1>Manage Agents</h1>
                <p>View and manage all real estate agents</p>
                <div class="header-actions">
                    <button class="btn" id="addAgentBtn"><i class="fas fa-plus"></i> Add New Agent</button>
                    <button class="btn btn-outline"><i class="fas fa-download"></i> Export Agents</button>
                </div>
            </div>

            <div class="toolbar">
                <div class="search-filter">
                    <input type="text" placeholder="Search agents..." id="agentSearch">
                    <button class="btn"><i class="fas fa-search"></i> Search</button>
                </div>
                <div class="view-options">
                    <button class="btn btn-outline" id="filterToggle"><i class="fas fa-filter"></i> Filters</button>
                </div>
            </div>

            <div class="filters-panel" id="filtersPanel">
                <div class="filter-group">
                    <label>Status</label>
                    <select id="statusFilter">
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="on-leave">On Leave</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Experience</label>
                    <select id="experienceFilter">
                        <option value="">All Levels</option>
                        <option value="junior">Junior (0-2 years)</option>
                        <option value="mid">Mid-Level (3-5 years)</option>
                        <option value="senior">Senior (5+ years)</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Specialization</label>
                    <select id="specializationFilter">
                        <option value="">All Specializations</option>
                        <option value="residential">Residential</option>
                        <option value="commercial">Commercial</option>
                        <option value="luxury">Luxury</option>
                        <option value="rentals">Rentals</option>
                    </select>
                </div>
                <button class="btn" id="applyFilters">Apply Filters</button>
                <button class="btn btn-outline" id="resetFilters">Reset</button>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Agent</th>
                            <th>Contact</th>
                            <th>Listings</th>
                            <th>Experience</th>
                            <th>Specialization</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Agent">
                                    <div class="user-info">
                                        <h4>Sarah Johnson</h4>
                                        <p>License: CA-12345678</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p>sarah@horizonrealty.com</p>
                                <p>(555) 123-4567</p>
                            </td>
                            <td>12</td>
                            <td>12 years</td>
                            <td>Luxury, Residential</td>
                            <td>★★★★★ (28)</td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="View"><i class="fas fa-eye"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/men/67.jpg" alt="Agent">
                                    <div class="user-info">
                                        <h4>Michael Rodriguez</h4>
                                        <p>License: CA-87654321</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p>michael@horizonrealty.com</p>
                                <p>(555) 987-6543</p>
                            </td>
                            <td>8</td>
                            <td>5 years</td>
                            <td>Commercial, Residential</td>
                            <td>★★★★☆ (15)</td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="View"><i class="fas fa-eye"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Agent">
                                    <div class="user-info">
                                        <h4>Emily Wilson</h4>
                                        <p>License: CA-56781234</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p>emily@horizonrealty.com</p>
                                <p>(555) 456-7890</p>
                            </td>
                            <td>6</td>
                            <td>3 years</td>
                            <td>Rentals, Residential</td>
                            <td>★★★★☆ (12)</td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="View"><i class="fas fa-eye"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Agent">
                                    <div class="user-info">
                                        <h4>Robert Chen</h4>
                                        <p>License: CA-34567812</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p>robert@horizonrealty.com</p>
                                <p>(555) 234-5678</p>
                            </td>
                            <td>4</td>
                            <td>1 year</td>
                            <td>Residential</td>
                            <td>★★★★☆ (8)</td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="View"><i class="fas fa-eye"></i></button>
                                    <button class="icon-btn" title="Message"><i class="fas fa-envelope"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="table-info">
                    Showing 1 to 4 of 28 agents
                </div>
                <div class="pagination">
                    <button class="btn btn-outline" disabled>Previous</button>
                    <button class="btn btn-outline active">1</button>
                    <button class="btn btn-outline">2</button>
                    <button class="btn btn-outline">3</button>
                    <button class="btn btn-outline">Next</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Agent Modal -->
    <div class="modal" id="addAgentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Agent</h2>
                <button class="close-btn">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addAgentForm">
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
                            <label>Phone</label>
                            <input type="tel" required>
                        </div>
                        <div class="form-group">
                            <label>License Number</label>
                            <input type="text" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Experience</label>
                            <select required>
                                <option value="">Select Experience</option>
                                <option value="junior">Junior (0-2 years)</option>
                                <option value="mid">Mid-Level (3-5 years)</option>
                                <option value="senior">Senior (5+ years)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select required>
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="on-leave">On Leave</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Specializations</label>
                        <div class="checkbox-group">
                            <label><input type="checkbox" name="specialization" value="residential"> Residential</label>
                            <label><input type="checkbox" name="specialization" value="commercial"> Commercial</label>
                            <label><input type="checkbox" name="specialization" value="luxury"> Luxury</label>
                            <label><input type="checkbox" name="specialization" value="rentals"> Rentals</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Profile Photo</label>
                        <input type="file" accept="image/*">
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" id="cancelAddAgent">Cancel</button>
                        <button type="submit" class="btn">Add Agent</button>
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

        // Add agent modal
        const addAgentModal = document.getElementById('addAgentModal');
        const addAgentBtn = document.getElementById('addAgentBtn');
        const closeModal = document.querySelector('.close-btn');
        const cancelAddAgent = document.getElementById('cancelAddAgent');

        addAgentBtn.addEventListener('click', function() {
            addAgentModal.style.display = 'block';
        });

        closeModal.addEventListener('click', function() {
            addAgentModal.style.display = 'none';
        });

        cancelAddAgent.addEventListener('click', function() {
            addAgentModal.style.display = 'none';
        });

        window.addEventListener('click', function(e) {
            if (e.target === addAgentModal) {
                addAgentModal.style.display = 'none';
            }
        });

        // Form submission
        document.getElementById('addAgentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // In a real implementation, this would submit the form data
            alert('Agent added successfully!');
            addAgentModal.style.display = 'none';
            this.reset();
        });
    </script>
</body>
</html>