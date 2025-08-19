<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties | Horizon Realty</title>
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
                    <li><a href="/admin/properties" class="active"><i class="fas fa-home"></i> Properties</a></li>
                    <li><a href="/admin/users"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="/admin/agents"><i class="fas fa-user-tie"></i> Agents</a></li>
                    <li><a href="/admin/inquiries"><i class="fas fa-envelope"></i> Inquiries</a></li>
                    <li><a href="/admin/settings"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="page-header">
                <h1>Manage Properties</h1>
                <p>View, edit, and manage all property listings</p>
                <div class="header-actions">
                    <a href="/admin/properties/add" class="btn"><i class="fas fa-plus"></i> Add New Property</a>
                </div>
            </div>

            <div class="toolbar">
                <div class="search-filter">
                    <input type="text" placeholder="Search properties...">
                    <button class="btn"><i class="fas fa-search"></i> Search</button>
                </div>
                <div class="view-options">
                    <button class="btn btn-outline"><i class="fas fa-filter"></i> Filters</button>
                    <button class="btn btn-outline"><i class="fas fa-download"></i> Export</button>
                </div>
            </div>

            <div class="filters-panel">
                <div class="filter-group">
                    <label>Status</label>
                    <select>
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="sold">Sold</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Type</label>
                    <select>
                        <option value="">All Types</option>
                        <option value="house">House</option>
                        <option value="apartment">Apartment</option>
                        <option value="condo">Condo</option>
                        <option value="land">Land</option>
                        <option value="commercial">Commercial</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Price Range</label>
                    <div class="range-inputs">
                        <input type="number" placeholder="Min">
                        <span>to</span>
                        <input type="number" placeholder="Max">
                    </div>
                </div>
                <div class="filter-group">
                    <label>Date Added</label>
                    <select>
                        <option value="">Any Time</option>
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                        <option value="year">This Year</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
                <button class="btn">Apply Filters</button>
                <button class="btn btn-outline">Reset</button>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th><input type="checkbox"></th>
                            <th>Property</th>
                            <th>Price</th>
                            <th>Type</th>
                            <th>Agent</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="property-cell">
                                    <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-1.2.1&auto=format&fit=crop&w=60&q=80" alt="Property">
                                    <div class="property-info">
                                        <h4>Modern Luxury Villa</h4>
                                        <p>Beverly Hills, CA</p>
                                        <div class="property-meta">
                                            <span>5 Beds</span>
                                            <span>4.5 Baths</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>$2,450,000</td>
                            <td>House</td>
                            <td>Sarah Johnson</td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>248</td>
                            <td>Jun 12, 2023</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="View"><i class="fas fa-eye"></i></button>
                                    <button class="icon-btn" title="Promote"><i class="fas fa-bullhorn"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="property-cell">
                                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-1.2.1&auto=format&fit=crop&w=60&q=80" alt="Property">
                                    <div class="property-info">
                                        <h4>Contemporary Home</h4>
                                        <p>Santa Monica, CA</p>
                                        <div class="property-meta">
                                            <span>4 Beds</span>
                                            <span>3 Baths</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>$1,850,000</td>
                            <td>House</td>
                            <td>Michael Rodriguez</td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td>185</td>
                            <td>Jun 10, 2023</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="View"><i class="fas fa-eye"></i></button>
                                    <button class="icon-btn" title="Promote"><i class="fas fa-bullhorn"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="property-cell">
                                    <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-1.2.1&auto=format&fit=crop&w=60&q=80" alt="Property">
                                    <div class="property-info">
                                        <h4>Countryside Estate</h4>
                                        <p>Malibu, CA</p>
                                        <div class="property-meta">
                                            <span>6 Beds</span>
                                            <span>5.5 Baths</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>$3,750,000</td>
                            <td>House</td>
                            <td>Emily Wilson</td>
                            <td><span class="status-badge sold">Sold</span></td>
                            <td>320</td>
                            <td>Jun 5, 2023</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="View"><i class="fas fa-eye"></i></button>
                                    <button class="icon-btn" title="Promote"><i class="fas fa-bullhorn"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>
                                <div class="property-cell">
                                    <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?ixlib=rb-1.2.1&auto=format&fit=crop&w=60&q=80" alt="Property">
                                    <div class="property-info">
                                        <h4>Downtown Apartment</h4>
                                        <p>New York, NY</p>
                                        <div class="property-meta">
                                            <span>2 Beds</span>
                                            <span>2 Baths</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>$1,950,000</td>
                            <td>Condo</td>
                            <td>Robert Chen</td>
                            <td><span class="status-badge active">Active</span></td>
                            <td>195</td>
                            <td>Jun 3, 2023</td>
                            <td>
                                <div class="table-actions">
                                    <button class="icon-btn" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button class="icon-btn" title="View"><i class="fas fa-eye"></i></button>
                                    <button class="icon-btn" title="Promote"><i class="fas fa-bullhorn"></i></button>
                                    <button class="icon-btn" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="table-info">
                    Showing 1 to 10 of 156 properties
                </div>
                <div class="pagination">
                    <button class="btn btn-outline" disabled>Previous</button>
                    <button class="btn btn-outline active">1</button>
                    <button class="btn btn-outline">2</button>
                    <button class="btn btn-outline">3</button>
                    <span>...</span>
                    <button class="btn btn-outline">16</button>
                    <button class="btn btn-outline">Next</button>
                </div>
            </div>
        </main>
    </div>

   <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Toggle filters panel
        document.querySelector('.view-options .btn:nth-child(1)').addEventListener('click', function() {
            document.querySelector('.filters-panel').classList.toggle('active');
        });

        // Select all checkboxes
        document.querySelector('thead input[type="checkbox"]').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    </script>
</body>
</html>