<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries | Horizon Realty</title>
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
                    <li><a href="/agent/inquiries" class="active">📩 Inquiries</a></li>
                    <li><a href="/agent/appointments">📅 Appointments</a></li>
                    <li><a href="/agent/profile">👤 Profile</a></li>
                    <li><a href="#">🔒 Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="agent-content">
            <div class="page-header">
                <h1>Property Inquiries</h1>
                <p>Manage and respond to inquiries from potential buyers</p>
            </div>

            <div class="inquiries-toolbar">
                <div class="filter-options">
                    <select>
                        <option value="all">All Inquiries</option>
                        <option value="new">New</option>
                        <option value="responded">Responded</option>
                        <option value="scheduled">Scheduled Viewing</option>
                        <option value="followup">Follow-up Needed</option>
                    </select>
                    <select>
                        <option value="all">All Properties</option>
                        <option value="villa">Modern Luxury Villa</option>
                        <option value="home">Contemporary Family Home</option>
                        <option value="estate">Countryside Estate</option>
                        <option value="apartment">Downtown Luxury Apartment</option>
                    </select>
                </div>
                <div class="search-box">
                    <input type="text" placeholder="Search inquiries...">
                    <button class="btn">Search</button>
                </div>
            </div>

            <div class="inquiries-stats">
                <div class="stat-card">
                    <div class="stat-value">24</div>
                    <div class="stat-label">Total Inquiries</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">8</div>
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
                        <button class="btn">Respond</button>
                        <button class="btn">Schedule Viewing</button>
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
                        <button class="btn">Respond</button>
                        <button class="btn">Schedule Viewing</button>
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
                                <strong>Your response</strong>
                                <span>Yesterday at 3:45 PM</span>
                            </div>
                            <p>Hi Emily, I'd be happy to show you the apartment this weekend. Would Saturday at 2pm work for you?</p>
                        </div>
                    </div>
                    <div class="inquiry-actions">
                        <button class="btn btn-outline">Follow Up</button>
                        <button class="btn">Confirm Appointment</button>
                    </div>
                </div>

                <div class="inquiry-item scheduled">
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
                        <div class="appointment-info">
                            <strong>Scheduled viewing:</strong> Tomorrow at 11:00 AM
                        </div>
                    </div>
                    <div class="inquiry-actions">
                        <button class="btn btn-outline">Reschedule</button>
                        <button class="btn">Confirm Attendance</button>
                    </div>
                </div>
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

        // Filter inquiries
        document.querySelectorAll('.filter-options select').forEach(select => {
            select.addEventListener('change', function() {
                // In a real implementation, this would filter the inquiries
                console.log('Filtering by:', this.value);
            });
        });
    </script>
</body>
</html>