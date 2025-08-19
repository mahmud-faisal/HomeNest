<?php
require_once APP_ROOT . '/core/Database.php';

$db = new Database();

// Fetch recent users
$db->query("SELECT * FROM properties ORDER BY pts_id DESC LIMIT 6");
$properties = $db->resultSet();


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Listings </title>
    <link rel="stylesheet" href="/assets/css/properties.css">
</head>
<body>
   
  <?php include __DIR__ . '/../includes/header.php'; ?>
    <div class="page-header">
        <h1>Property Listings</h1>
        <p>Browse our selection of premium properties</p>
    </div>

    <div class="container">
        <div class="property-toolbar">
            <div class="results-count">Showing 24 of 156 properties</div>
            <div class="sort-options">
                <label>Sort by:</label>
                <select>
                    <option value="newest">Newest Listings</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                    <option value="relevance">Relevance</option>
                </select>
            </div>
            <div class="view-options">
                <button class="view-btn active" data-view="grid">Grid</button>
                <button class="view-btn" data-view="list">List</button>
                <button class="view-btn" data-view="map">Map</button>
            </div>
        </div>

        <div class="property-filters">
            <div class="filter-section">
                <h3>Filters</h3>
                <form class="filter-form">
                    <div class="filter-group">
                        <label>Location</label>
                        <input type="text" placeholder="City, Neighborhood or ZIP">
                    </div>
                    
                    <div class="filter-group">
                        <label>Property Type</label>
                        <select>
                            <option value="">All Types</option>
                            <option value="house">House</option>
                            <option value="apartment">Apartment</option>
                            <option value="condo">Condo</option>
                            <option value="villa">Villa</option>
                            <option value="commercial">Commercial</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label>Price Range</label>
                        <div class="range-slider">
                            <input type="range" min="0" max="5000000" step="50000" value="0" class="slider" id="priceMin">
                            <input type="range" min="0" max="5000000" step="50000" value="5000000" class="slider" id="priceMax">
                            <div class="range-values">
                                <span id="minValue">$0</span> - <span id="maxValue">$5,000,000+</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label>Bedrooms</label>
                        <div class="bed-bath-options">
                            <button type="button" class="option-btn">Any</button>
                            <button type="button" class="option-btn">1+</button>
                            <button type="button" class="option-btn">2+</button>
                            <button type="button" class="option-btn">3+</button>
                            <button type="button" class="option-btn">4+</button>
                            <button type="button" class="option-btn">5+</button>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label>Bathrooms</label>
                        <div class="bed-bath-options">
                            <button type="button" class="option-btn">Any</button>
                            <button type="button" class="option-btn">1+</button>
                            <button type="button" class="option-btn">2+</button>
                            <button type="button" class="option-btn">3+</button>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label>Amenities</label>
                        <div class="amenities-grid">
                            <label><input type="checkbox"> Pool</label>
                            <label><input type="checkbox"> Garage</label>
                            <label><input type="checkbox"> Garden</label>
                            <label><input type="checkbox"> Gym</label>
                            <label><input type="checkbox"> Security</label>
                            <label><input type="checkbox"> Furnished</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn">Apply Filters</button>
                    <button type="reset" class="btn btn-outline">Reset</button>
                </form>
            </div>
            
            <div class="property-listings">
                <div class="property-grid">
                    <!-- Property Card 1 -->
                         <?php foreach($properties as $property): ?>
                    <div class="property-card">
                        <div class="property-img">
                           <img src="<?= !empty($property->pts_image) ?$property->pts_image : 'https://via.placeholder.com/40' ?>" alt="Property">
                            <button class="favorite-btn">❤️</button>
                        </div>
                        <div class="property-info">
                            <h3><?= htmlspecialchars($property->pts_name) ?></h3>
                            <p class="location"><?= htmlspecialchars($property->pts_address) ?></p>
                            <div class="price">$<?= htmlspecialchars($property->pts_price) ?></div>
                            <div class="details">
                                <span><?= htmlspecialchars($property->pts_bed) ?> Beds</span>
                                <span><?= htmlspecialchars($property->pts_bath) ?></span>
                                <span><?= htmlspecialchars($property->pts_size) ?> sqft</span>
                            </div>
                            <div class="property-meta">
                                <span>For <?= htmlspecialchars($property->pts_type) ?></span>
                                <span>Listed 3 days ago</span>
                            </div>
         <a href="/property/appoint?pts_id=<?= $property->pts_id ?>" class="btn">Appointment</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="pagination">
                    <a href="#" class="page-nav disabled">Previous</a>
                    <a href="#" class="page-number active">1</a>
                    <a href="#" class="page-number">2</a>
                    <a href="#" class="page-number">3</a>
                    <span class="page-ellipsis">...</span>
                    <a href="#" class="page-number">8</a>
                    <a href="#" class="page-nav">Next</a>
                </div>
            </div>
        </div>
    </div>

  <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Price range slider functionality
        const priceMin = document.getElementById('priceMin');
        const priceMax = document.getElementById('priceMax');
        const minValue = document.getElementById('minValue');
        const maxValue = document.getElementById('maxValue');

        function formatCurrency(value) {
            if (value >= 1000000) {
                return '$' + (value / 1000000).toFixed(1) + 'M';
            } else if (value >= 1000) {
                return '$' + (value / 1000).toFixed(0) + 'K';
            }
            return '$' + value;
        }

        priceMin.addEventListener('input', function() {
            minValue.textContent = formatCurrency(this.value);
            if (parseInt(priceMax.value) < parseInt(this.value)) {
                priceMax.value = this.value;
                maxValue.textContent = formatCurrency(this.value);
            }
        });

        priceMax.addEventListener('input', function() {
            maxValue.textContent = formatCurrency(this.value);
            if (parseInt(priceMin.value) > parseInt(this.value)) {
                priceMin.value = this.value;
                minValue.textContent = formatCurrency(this.value);
            }
        });

        // View options toggle
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                // Here you would implement the actual view change logic
            });
        });

        // Bed/bath options toggle
        document.querySelectorAll('.bed-bath-options .option-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const parent = this.parentElement;
                parent.querySelectorAll('.option-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>