<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>
<style>
/* Reset & base */
body {
    font-family: 'Arial', sans-serif;
    background: #f4f6f8;
    margin: 0;
    color: #333;
}
a { text-decoration: none; color: inherit; }

/* Container */
.user-container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #1e1e2f;
    color: #fff;
    display: flex;
    flex-direction: column;
    padding: 20px;
}
.sidebar h2 { margin: 0 0 30px; font-size: 20px; }
.sidebar a {
    padding: 10px 15px;
    margin-bottom: 10px;
    border-radius: 6px;
    display: block;
    color: #fff;
    transition: background 0.3s;
}
.sidebar a:hover { background: #3a3a5a; }

/* Main content */
.user-content {
    flex: 1;
    padding: 30px;
}

/* Header */
.page-header h1 { margin: 0; font-size: 28px; }
.page-header p { margin: 5px 0 30px; color: #666; }

/* Stats cards */
.dashboard-stats {
    display: flex;
    gap: 20px;
    margin-bottom: 40px;
}
.stat-card {
    flex: 1;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    display: flex;
    align-items: center;
    transition: transform 0.2s;
}
.stat-card:hover { transform: translateY(-5px); }
.stat-icon {
    font-size: 30px;
    margin-right: 15px;
    color: #007bff;
}
.stat-info h3 { margin: 0 0 5px; font-size: 16px; color: #555; }
.stat-value { font-size: 22px; font-weight: bold; margin-bottom: 5px; }
.stat-link { font-size: 14px; color: #007bff; }

/* Sections */
.dashboard-section { margin-bottom: 40px; }
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.section-header h2 { margin: 0; font-size: 22px; }
.section-header .btn {
    background: #007bff;
    color: #fff;
    padding: 8px 14px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

/* Property cards */
.properties-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}
.property-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: transform 0.2s;
}
.property-card:hover { transform: translateY(-5px); }
.property-image {
    position: relative;
}
.property-image img {
    width: 100%;
    display: block;
    height: 150px;
    object-fit: cover;
}
.favorite-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(255,255,255,0.8);
    border: none;
    padding: 5px;
    border-radius: 50%;
    cursor: pointer;
}
.property-info { padding: 15px; }
.property-info h3 { margin: 0 0 10px; font-size: 16px; }
.property-info .property-location { font-size: 13px; color: #777; margin-bottom: 10px; }
.property-meta { display: flex; gap: 10px; font-size: 13px; margin-bottom: 10px; color: #555; }
.property-price { font-size: 18px; font-weight: bold; color: #007bff; }

/* Saved searches */
.saved-searches { display: flex; flex-direction: column; gap: 15px; }
.search-item { background: #fff; padding: 15px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
.search-actions button, .search-actions a { margin-left: 10px; }

.btn-outline {
    background: none;
    color: #007bff;
    border: 1px solid #007bff;
}

</style>
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>
<div class="user-container">
    
    <!-- <aside class="sidebar">
        <h2>Dashboard</h2>
        <a href="#">My Profile</a>
        <a href="#">Saved Properties</a>
        <a href="#">Recent Searches</a>
        <a href="#">Messages</a>
        <a href="#">Settings</a>
        <a href="#">Logout</a>
    </aside> -->
    
    <main class="user-content">
        <div class="page-header">
            <h1>Welcome Back, Faisal!</h1>
            <p>Here's a quick overview of your activity.</p>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon">❤️</div>
                <div class="stat-info">
                    <h3>Saved Properties</h3>
                    <div class="stat-value">12</div>
                    <a href="#" class="stat-link">View favorites</a>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🔍</div>
                <div class="stat-info">
                    <h3>Recent Searches</h3>
                    <div class="stat-value">8</div>
                    <a href="#" class="stat-link">Search again</a>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✉️</div>
                <div class="stat-info">
                    <h3>Messages</h3>
                    <div class="stat-value">3</div>
                    <a href="#" class="stat-link">View messages</a>
                </div>
            </div>
        </div>

        <div class="dashboard-section">
            <div class="section-header">
                <h2>Recently Viewed Properties</h2>
                <button class="btn btn-outline">Browse More</button>
            </div>
            <div class="properties-grid">
                <div class="property-card">
                    <div class="property-image">
                        <img src="https://via.placeholder.com/220x150" alt="Property">
                        <button class="favorite-btn">❤️</button>
                    </div>
                    <div class="property-info">
                        <h3>Luxury Villa</h3>
                        <p class="property-location">New York, NY</p>
                        <div class="property-meta">
                            <span>3 Beds</span>
                            <span>2 Baths</span>
                            <span>1800 sqft</span>
                        </div>
                        <div class="property-price">$1,200,000</div>
                    </div>
                </div>
                <div class="property-card">
                    <div class="property-image">
                        <img src="https://via.placeholder.com/220x150" alt="Property">
                        <button class="favorite-btn">❤️</button>
                    </div>
                    <div class="property-info">
                        <h3>Modern Apartment</h3>
                        <p class="property-location">Los Angeles, CA</p>
                        <div class="property-meta">
                            <span>2 Beds</span>
                            <span>2 Baths</span>
                            <span>1200 sqft</span>
                        </div>
                        <div class="property-price">$850,000</div>
                    </div>
                </div>
                <div class="property-card">
                    <div class="property-image">
                        <img src="https://via.placeholder.com/220x150" alt="Property">
                        <button class="favorite-btn">❤️</button>
                    </div>
                    <div class="property-info">
                        <h3>Cozy Condo</h3>
                        <p class="property-location">Miami, FL</p>
                        <div class="property-meta">
                            <span>1 Bed</span>
                            <span>1 Bath</span>
                            <span>800 sqft</span>
                        </div>
                        <div class="property-price">$450,000</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-section">
            <div class="section-header">
                <h2>Your Saved Searches</h2>
                <button class="btn btn-outline">Manage Alerts</button>
            </div>
            <div class="saved-searches">
                <div class="search-item">
                    <div class="search-details">
                        <h3>Luxury Homes in NY</h3>
                        <p>Created: Aug 15, 2025</p>
                        <p>Price: $500k - $2M, 3+ Beds, 2+ Baths</p>
                    </div>
                    <div class="search-actions">
                        <button class="btn btn-outline">Search Again</button>
                        <button class="btn btn-outline">Delete</button>
                    </div>
                </div>
                <div class="search-item">
                    <div class="search-details">
                        <h3>Beachside Apartments</h3>
                        <p>Created: Aug 10, 2025</p>
                        <p>Price: $300k - $1M, 1+ Beds, 1+ Baths</p>
                    </div>
                    <div class="search-actions">
                        <button class="btn btn-outline">Search Again</button>
                        <button class="btn btn-outline">Delete</button>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>
</body>
</html>
