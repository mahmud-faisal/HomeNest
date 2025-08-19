<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | Horizon Realty</title>
    <link rel="stylesheet" href="/css/agent.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
                    <li><a href="/agent/appointments" class="active">📅 Appointments</a></li>
                    <li><a href="/agent/profile">👤 Profile</a></li>
                    <li><a href="#">🔒 Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="agent-content">
            <div class="page-header">
                <h1>Appointments</h1>
                <p>Manage your scheduled property viewings and meetings</p>
                <div class="header-actions">
                    <button class="btn" id="newAppointmentBtn">➕ New Appointment</button>
                </div>
            </div>

            <div class="appointments-toolbar">
                <div class="view-options">
                    <button class="view-btn active" data-view="upcoming">Upcoming</button>
                    <button class="view-btn" data-view="today">Today</button>
                    <button class="view-btn" data-view="past">Past</button>
                    <button class="view-btn" data-view="all">All</button>
                </div>
                <div class="date-navigation">
                    <button class="btn btn-outline" id="prevWeekBtn">← Previous Week</button>
                    <div class="current-week">June 12 - 18, 2023</div>
                    <button class="btn btn-outline" id="nextWeekBtn">Next Week →</button>
                </div>
            </div>

            <div class="calendar-view">
                <div class="calendar-header">
                    <div class="day-header">Sunday<br>Jun 12</div>
                    <div class="day-header">Monday<br>Jun 13</div>
                    <div class="day-header">Tuesday<br>Jun 14</div>
                    <div class="day-header">Wednesday<br>Jun 15</div>
                    <div class="day-header">Thursday<br>Jun 16</div>
                    <div class="day-header">Friday<br>Jun 17</div>
                    <div class="day-header">Saturday<br>Jun 18</div>
                </div>
                <div class="calendar-body">
                    <div class="day-column">
                        <div class="time-slot">
                            <div class="time-label">9:00 AM</div>
                            <div class="time-block"></div>
                        </div>
                        <div class="time-slot">
                            <div class="time-label">10:00 AM</div>
                            <div class="time-block"></div>
                        </div>
                        <div class="time-slot">
                            <div class="time-label">11:00 AM</div>
                            <div class="appointment-block" style="height: 100px;">
                                <div class="appointment-details">
                                    <strong>Showing: Modern Luxury Villa</strong>
                                    <p>Client: Robert Chen</p>
                                    <p>11:00 AM - 12:00 PM</p>
                                </div>
                                <div class="appointment-actions">
                                    <button class="icon-btn" title="Confirm">✓</button>
                                    <button class="icon-btn" title="Reschedule">↻</button>
                                </div>
                            </div>
                        </div>
                        <div class="time-slot">
                            <div class="time-label">12:00 PM</div>
                            <div class="time-block"></div>
                        </div>
                        <div class="time-slot">
                            <div class="time-label">1:00 PM</div>
                            <div class="time-block"></div>
                        </div>
                        <div class="time-slot">
                            <div class="time-label">2:00 PM</div>
                            <div class="appointment-block" style="height: 150px;">
                                <div class="appointment-details">
                                    <strong>Consultation Meeting</strong>
                                    <p>Client: Emily Wilson</p>
                                    <p>2:00 PM - 3:30 PM</p>
                                    <p>Location: Office</p>
                                </div>
                                <div class="appointment-actions">
                                    <button class="icon-btn" title="Confirm">✓</button>
                                    <button class="icon-btn" title="Reschedule">↻</button>
                                </div>
                            </div>
                        </div>
                        <div class="time-slot">
                            <div class="time-label">3:00 PM</div>
                            <div class="time-block"></div>
                        </div>
                        <div class="time-slot">
                            <div class="time-label">4:00 PM</div>
                            <div class="time-block"></div>
                        </div>
                    </div>
                    <div class="day-column">
                        <!-- Monday appointments would go here -->
                    </div>
                    <div class="day-column">
                        <!-- Tuesday appointments would go here -->
                    </div>
                    <div class="day-column">
                        <!-- Wednesday appointments would go here -->
                    </div>
                    <div class="day-column">
                        <!-- Thursday appointments would go here -->
                    </div>
                    <div class="day-column">
                        <!-- Friday appointments would go here -->
                    </div>
                    <div class="day-column">
                        <!-- Saturday appointments would go here -->
                    </div>
                </div>
            </div>

            <div class="appointments-list-view">
                <div class="section-header">
                    <h2>Upcoming Appointments</h2>
                    <div class="view-options">
                        <button class="view-btn active" data-view="list">List View</button>
                        <button class="view-btn" data-view="calendar">Calendar View</button>
                    </div>
                </div>
                
                <div class="appointments-list">
                    <div class="appointment-item confirmed">
                        <div class="appointment-date">
                            <div class="date-day">14</div>
                            <div class="date-month">Jun</div>
                        </div>
                        <div class="appointment-info">
                            <h3>Showing: Modern Luxury Villa</h3>
                            <div class="appointment-meta">
                                <span><i class="far fa-clock"></i> 11:00 AM - 12:00 PM</span>
                                <span><i class="fas fa-user"></i> Robert Chen</span>
                                <span><i class="fas fa-phone"></i> (555) 123-4567</span>
                            </div>
                            <div class="appointment-notes">
                                Client is very interested, pre-approved for $2.5M. Focus on outdoor space.
                            </div>
                        </div>
                        <div class="appointment-actions">
                            <button class="btn btn-outline">Reschedule</button>
                            <button class="btn">Directions</button>
                            <button class="btn">Client Details</button>
                        </div>
                    </div>
                    
                    <div class="appointment-item">
                        <div class="appointment-date">
                            <div class="date-day">14</div>
                            <div class="date-month">Jun</div>
                        </div>
                        <div class="appointment-info">
                            <h3>Consultation Meeting</h3>
                            <div class="appointment-meta">
                                <span><i class="far fa-clock"></i> 2:00 PM - 3:30 PM</span>
                                <span><i class="fas fa-user"></i> Emily Wilson</span>
                                <span><i class="fas fa-map-marker-alt"></i> Horizon Realty Office</span>
                            </div>
                            <div class="appointment-notes">
                                Relocating from New York, looking for family home in Beverly Hills area.
                            </div>
                        </div>
                        <div class="appointment-actions">
                            <button class="btn btn-outline">Reschedule</button>
                            <button class="btn">Confirm</button>
                            <button class="btn">Prepare Materials</button>
                        </div>
                    </div>
                    
                    <div class="appointment-item">
                        <div class="appointment-date">
                            <div class="date-day">16</div>
                            <div class="date-month">Jun</div>
                        </div>
                        <div class="appointment-info">
                            <h3>Showing: Contemporary Family Home</h3>
                            <div class="appointment-meta">
                                <span><i class="far fa-clock"></i> 10:00 AM - 11:00 AM</span>
                                <span><i class="fas fa-user"></i> Michael S.</span>
                                <span><i class="fas fa-phone"></i> (555) 987-6543</span>
                            </div>
                            <div class="appointment-notes">
                                First-time homebuyers, interested in move-in ready properties.
                            </div>
                        </div>
                        <div class="appointment-actions">
                            <button class="btn btn-outline">Reschedule</button>
                            <button class="btn">Confirm</button>
                            <button class="btn">Client Details</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- New Appointment Modal -->
    <div class="modal" id="newAppointmentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Schedule New Appointment</h2>
                <button class="close-btn">&times;</button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label>Appointment Type</label>
                        <select>
                            <option value="">Select type</option>
                            <option value="showing">Property Showing</option>
                            <option value="consultation">Consultation</option>
                            <option value="signing">Document Signing</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date</label>
                            <input type="date">
                        </div>
                        <div class="form-group">
                            <label>Time</label>
                            <input type="time">
                        </div>
                        <div class="form-group">
                            <label>Duration</label>
                            <select>
                                <option value="30">30 minutes</option>
                                <option value="60" selected>1 hour</option>
                                <option value="90">1.5 hours</option>
                                <option value="120">2 hours</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Property (if applicable)</label>
                        <select>
                            <option value="">Select property</option>
                            <option value="1">Modern Luxury Villa</option>
                            <option value="2">Contemporary Family Home</option>
                            <option value="3">Downtown Luxury Apartment</option>
                            <option value="4">Countryside Estate</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Client</label>
                        <select>
                            <option value="">Select client</option>
                            <option value="1">Robert Chen (Existing Client)</option>
                            <option value="2">Emily Wilson (Existing Client)</option>
                            <option value="new">+ Add New Client</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Location</label>
                        <input type="text" placeholder="Enter address or 'Office'">
                    </div>
                    
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea placeholder="Any special instructions or notes"></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline" id="cancelAppointmentBtn">Cancel</button>
                        <button type="submit" class="btn">Schedule Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Toggle between list and calendar view
        document.querySelectorAll('.view-options .view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.view-options .view-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                if (this.dataset.view === 'calendar') {
                    document.querySelector('.calendar-view').style.display = 'block';
                    document.querySelector('.appointments-list-view').style.display = 'none';
                } else {
                    document.querySelector('.calendar-view').style.display = 'none';
                    document.querySelector('.appointments-list-view').style.display = 'block';
                }
            });
        });

        // New appointment modal
        const modal = document.getElementById('newAppointmentModal');
        const newAppointmentBtn = document.getElementById('newAppointmentBtn');
        const closeBtn = document.querySelector('.close-btn');
        const cancelBtn = document.getElementById('cancelAppointmentBtn');

        newAppointmentBtn.addEventListener('click', function() {
            modal.style.display = 'block';
        });

        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        cancelBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Week navigation
        document.getElementById('prevWeekBtn').addEventListener('click', function() {
            // In a real implementation, this would load the previous week's appointments
            console.log('Loading previous week');
        });

        document.getElementById('nextWeekBtn').addEventListener('click', function() {
            // In a real implementation, this would load the next week's appointments
            console.log('Loading next week');
        });
    </script>
</body>
</html>