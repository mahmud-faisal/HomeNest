<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inquiries | Horizon Realty</title>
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
                    <li><a href="/admin/inquiries" class="active"><i class="fas fa-envelope"></i> Inquiries</a></li>
                    <li><a href="/admin/settings"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="page-header">
                <h1>Manage Inquiries</h1>
                <p>View and manage all property inquiries</p>
                <div class="header-actions">
                    <button class="btn btn-outline"><i class="fas fa-download"></i> Export Inquiries</button>
                </div>
            </div>

            <div class="toolbar">
                <div class="search-filter">
                    <input type="text" placeholder="Search inquiries..." id="inquirySearch">
                    <button class="btn"><i class="fas fa-search"></i> Search</button>
                </div>
                <div class="view-options">
                    <button class="btn btn-outline" id="filterToggle"><i class="fas fa-filter"></i> Filters</button>
                    <div class="bulk-actions">
                        <button class="btn btn-outline">Bulk Actions <i class="fas fa-caret-down"></i></button>
                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item">Mark as Read</a>
                            <a href="#" class="dropdown-item">Mark as Unread</a>
                            <a href="#" class="dropdown-item">Assign to Agent</a>
                            <a href="#" class="dropdown-item">Delete Selected</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="filters-panel" id="filtersPanel">
                <div class="filter-group">
                    <label>Status</label>
                    <select id="statusFilter">
                        <option value="">All Statuses</option>
                        <option value="new">New</option>
                        <option value="read">Read</option>
                        <option value="responded">Responded</option>
                        <option value="assigned">Assigned</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Property</label>
                    <select id="propertyFilter">
                        <option value="">All Properties</option>
                        <option value="villa">Modern Luxury Villa</option>
                        <option value="home">Contemporary Family Home</option>
                        <option value="estate">Countryside Estate</option>
                        <option value="apartment">Downtown Luxury Apartment</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Date Range</label>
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

            <div class="inquiries-stats">
                <div class="stat-card">
                    <div class="stat-value">184</div>
                    <div class="stat-label">Total Inquiries</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">24</div>
                    <div class="stat-label">New Today</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">65%</div>
                    <div class="stat-label">Response Rate</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">12</div>
                    <div class="stat-label">Converted to Viewings</div>
                </div>
            </div>

            <div class="inquiries-list">
                <div class="inquiry-item unread">
                    <div class="inquiry-meta">
                        <div class="inquiry-client">
                            <div class="client-avatar">JD</div>
                            <div class="client-info">
                                <h4>John D.</h4>
                                <p>Interested in: Modern Luxury Villa</p>
                            </div>
                        </div>
                        <div class="inquiry-time">10 min ago</div>
                    </div>
                    <div class="inquiry-content">
                        <p>Hello, I'm very interested in this property. Could you please provide more details about the HOA fees and any recent renovations?</p>
                    </div>
                    <div class="inquiry-actions">
                        <button class="btn btn-outline">Mark as Read</button>
                        <button class="btn">Assign to Agent</button>
                        <button class="btn">Respond</button>
                    </div>
                </div>

                <div class="inquiry-item">
                    <div class="inquiry-meta">
                        <div class="inquiry-client">
                            <div class="client-avatar">MW</div>
                            <div class="client-info">
                                <h4>Michael W.</h4>
                                <p>Interested in: Contemporary Family Home</p>
                            </div>
                        </div>
                        <div class="inquiry-time">2 hours ago</div>
                    </div>
                    <div class="inquiry-content">
                        <p>Is this property still available? What's the earliest we could schedule a viewing?</p>
                    </div>
                    <div class="inquiry-actions">
                        <button class="btn btn-outline">Mark as Unread</button>
                        <button class="btn">Assign to Agent</button>
                        <button class="btn">Respond</button>
                    </div>
                </div>

                <div class="inquiry-item responded">
                    <div class="inquiry-meta">
                        <div class="inquiry-client">
                            <div class="client-avatar">ES</div>
                            <div class="client-info">
                                <h4>Emily S.</h4>
                                <p>Interested in: Downtown Luxury Apartment</p>
                            </div>
                        </div>
                        <div class="inquiry-time">Yesterday</div>
                    </div>
                    <div class="inquiry-content">
                        <p>Thank you for the additional photos! We'd like to schedule a viewing for this weekend if possible.</p>
                        <div class="response-bubble">
                            <div class="response-header">
                                <strong>Admin Response</strong>
                                <span>Yesterday at 3:45 PM</span>
                            </div>
                            <p>Hi Emily, I'd be happy to show you the apartment this weekend. Would Saturday at 2pm work for you?</p>
                        </div>
                    </div>
                    <div class="inquiry-actions">
                        <button class="btn btn-outline">Follow Up</button>
                        <button class="btn">Assign to Agent</button>
                    </div>
                </div>

                <div class="inquiry-item assigned">
                    <div class="inquiry-meta">
                        <div class="inquiry-client">
                            <div class="client-avatar">RJ</div>
                            <div class="client-info">
                                <h4>Robert J.</h4>
                                <p>Interested in: Countryside Estate</p>
                            </div>
                        </div>
                        <div class="inquiry-time">2 days ago</div>
                    </div>
                    <div class="inquiry-content">
                        <p>This property looks perfect for our needs. We're relocating from New York and need something move-in ready.</p>
                        <div class="assigned-info">
                            <strong>Assigned to:</strong> Sarah Johnson (Jun 14, 2023)
                        </div>
                    </div>
                    <div class="inquiry-actions">
                        <button class="btn btn-outline">Reassign</button>
                        <button class="btn">View Details</button>
                    </div>
                </div>
            </div>

            <div class="table-footer">
                <div class="table-info">
                    Showing 1 to 4 of 184 inquiries
                </div>
                <div class="pagination">
                    <button class="btn btn-outline" disabled>Previous</button>
                    <button class="btn btn-outline active">1</button>
                    <button class="btn btn-outline">2</button>
                    <button class="btn btn-outline">3</button>
                    <span>...</span>
                    <button class="btn btn-outline">19</button>
                    <button class="btn btn-outline">Next</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Assign Agent Modal -->
    <div class="modal" id="assignAgentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Assign Inquiry to Agent</h2>
                <button class="close-btn">&times;</button>
            </div>
            <div class="modal-body">
                <form id="assignAgentForm">
                    <div class="form-group">
                        <label>Select Agent</label>
                        <select required>
                            <option value="">Select Agent</option>
                            <option value="1">Sarah Johnson (12 listings)</option>
                            <option value="2">Michael Rodriguez (8 listings)</option>
                            <option value="3">Emily Wilson (6 listings)</option>
                            <option value="4">Robert Chen (4 listings)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Notes for Agent</label>
                        <textarea placeholder="Add any special instructions for the agent"></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" id="cancelAssignAgent">Cancel</button>
                        <button type="submit" class="btn">Assign Inquiry</button>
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

        // Mark inquiry as read/unread
        document.querySelectorAll('.inquiry-item').forEach(item => {
            const markReadBtn = item.querySelector('.btn-outline');
            if (markReadBtn) {
                markReadBtn.addEventListener('click', function() {
                    if (item.classList.contains('unread')) {
                        item.classList.remove('unread');
                        this.textContent = 'Mark as Unread';
                    } else {
                        item.classList.add('unread');
                        this.textContent = 'Mark as Read';
                    }
                });
            }
        });

        // Assign agent modal
        const assignAgentModal = document.getElementById('assignAgentModal');
        const assignAgentBtns = document.querySelectorAll('.inquiry-actions .btn:not(.btn-outline)');
        const closeModal = document.querySelector('.close-btn');
        const cancelAssignAgent = document.getElementById('cancelAssignAgent');

        assignAgentBtns.forEach(btn => {
            if (btn.textContent.includes('Assign')) {
                btn.addEventListener('click', function() {
                    assignAgentModal.style.display = 'block';
                });
            }
        });

        closeModal.addEventListener('click', function() {
            assignAgentModal.style.display = 'none';
        });

        cancelAssignAgent.addEventListener('click', function() {
            assignAgentModal.style.display = 'none';
        });

        window.addEventListener('click', function(e) {
            if (e.target === assignAgentModal) {
                assignAgentModal.style.display = 'none';
            }
        });

        // Form submission
        document.getElementById('assignAgentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // In a real implementation, this would submit the form data
            alert('Inquiry assigned successfully!');
            assignAgentModal.style.display = 'none';
            this.reset();
        });
    </script>
</body>
</html>