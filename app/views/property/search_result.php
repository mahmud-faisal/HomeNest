<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results | Horizon Realty</title>
    <link rel="stylesheet" href="/public/assets/css/properties.css">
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
                </ul>
            </nav>
        </div>
    </header>

    <div class="breadcrumb">
        <a href="/">Home</a> &gt; <a href="/properties">Properties</a> &gt; <span>Search Results</span>
    </div>

    <div class="page-header">
        <h1>Search Results</h1>
        <p>Properties matching your search criteria</p>
    </div>

    <div class="search-results-container">
        <div class="search-summary">
            <h2>Your Search: <span id="searchCriteria">Beverly Hills, 4+ bedrooms, $2M-$3M</span></h2>
            <button class="btn btn-outline" id="modifySearchBtn">Modify Search</button>
        </div>

        <div class="search-results-content">
            <div class="search-filters">
                <h3>Refine Your Search</h3>
                <form class="refine-form">
                    <div class="filter-group">
                        <label>Price Range</label>
                        <div class="range-slider">
                            <input type="range" min="0" max="5000000" step="50000" value="2000000" class="slider" id="refinePriceMin">
                            <input type="range" min="0" max="5000000" step="50000" value="3000000" class="slider" id="refinePriceMax">
                            <div class="range-values">
                                <span id="refineMinValue">$2,000,000</span> - <span id="refineMaxValue">$3,000,000</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label>Bedrooms</label>
                        <div class="bed-bath-options">
                            <button type="button" class="option-btn">Any</button>
                            <button type="button" class="option-btn active">4+</button>
                            <button type="button" class="option-btn">5+</button>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label>Bathrooms</label>
                        <div class="bed-bath-options">
                            <button type="button" class="option-btn">Any</button>
                            <button type="button" class="option-btn active">3+</button>
                            <button type="button" class="option-btn">4+</button>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label>Property Type</label>
                        <select>
                            <option value="">Any Type</option>
                            <option value="house" selected>House</option>
                            <option value="apartment">Apartment</option>
                            <option value="condo">Condo</option>
                            <option value="villa">Villa</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label>Keywords</label>
                        <input type="text" placeholder="e.g. pool, garage, view">
                    </div>
                    
                    <button type="submit" class="btn">Update Results</button>
                </form>
                
                <div class="saved-searches">
                    <h3>Saved Searches</h3>
                    <ul>
                        <li><a href="#">Beverly Hills Homes</a> <button class="remove-btn">✕</button></li>
                        <li><a href="#">Modern Style</a> <button class="remove-btn">✕</button></li>
                        <li><a href="#">Investment Properties</a> <button class="remove-btn">✕</button></li>
                    </ul>
                    <button class="btn btn-outline">Save This Search</button>
                </div>
            </div>
            
            <div class="search-results-list">
                <div class="results-toolbar">
                    <div class="results-count">12 properties found</div>
                    <div class="sort-options">
                        <label>Sort by:</label>
                        <select>
                            <option value="relevance">Relevance</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                            <option value="newest">Newest Listings</option>
                        </select>
                    </div>
                </div>
                
                <div class="results-list">
                    <!-- Result 1 -->
                    <div class="result-item">
                        <div class="result-image">
                            <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" alt="Modern Luxury Villa">
                            <button class="favorite-btn active">❤️</button>
                        </div>
                        <div class="result-info">
                            <h3>Modern Luxury Villa</h3>
                            <p class="location">Beverly Hills, CA 90210</p>
                            <div class="price">$2,450,000</div>
                            <div class="details">
                                <span>5 Beds</span>
                                <span>4.5 Baths</span>
                                <span>4,200 sqft</span>
                            </div>
                            <p class="description">Stunning modern villa with panoramic city views, smart home features, and resort-style pool in prime Beverly Hills location.</p>
                            <div class="result-meta">
                                <span>Listed 3 days ago</span>
                                <span>🔍 85 views this week</span>
                            </div>
                        </div>
                        <div class="result-actions">
                            <a href="/properties/detail/1" class="btn">View Details</a>
                            <button class="btn btn-outline">Schedule Tour</button>
                        </div>
                    </div>
                    
                    <!-- Result 2 -->
                    <div class="result-item">
                        <div class="result-image">
                            <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" alt="Contemporary Estate">
                            <button class="favorite-btn">❤️</button>
                        </div>
                        <div class="result-info">
                            <h3>Contemporary Beverly Hills Estate</h3>
                            <p class="location">Beverly Hills, CA 90210</p>
                            <div class="price">$2,850,000</div>
                            <div class="details">
                                <span>6 Beds</span>
                                <span>5 Baths</span>
                                <span>4,800 sqft</span>
                            </div>
                            <p class="description">Recently renovated estate with open floor plan, chef's kitchen, and lush landscaping on a quiet cul-de-sac.</p>
                            <div class="result-meta">
                                <span>Listed 1 week ago</span>
                                <span>🔍 120 views this week</span>
                            </div>
                        </div>
                        <div class="result-actions">
                            <a href="/properties/detail/4" class="btn">View Details</a>
                            <button class="btn btn-outline">Schedule Tour</button>
                        </div>
                    </div>
                    
                    <!-- Result 3 -->
                    <div class="result-item">
                        <div class="result-image">
                            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" alt="Traditional Home">
                            <button class="favorite-btn">❤️</button>
                        </div>
                        <div class="result-info">
                            <h3>Traditional Beverly Hills Home</h3>
                            <p class="location">Beverly Hills, CA 90210</p>
                            <div class="price">$2,150,000</div>
                            <div class="details">
                                <span>4 Beds</span>
                                <span>3.5 Baths</span>
                                <span>3,600 sqft</span>
                            </div>
                            <p class="description">Charming traditional home with original architectural details, updated systems, and beautiful backyard oasis.</p>
                            <div class="result-meta">
                                <span>Listed 2 weeks ago</span>
                                <span>🔍 95 views this week</span>
                            </div>
                        </div>
                        <div class="result-actions">
                            <a href="/properties/detail/7" class="btn">View Details</a>
                            <button class="btn btn-outline">Schedule Tour</button>
                        </div>
                    </div>
                    
                    <!-- Result 4 -->
                    <div class="result-item">
                        <div class="result-image">
                            <img src="https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" alt="Modern Home">
                            <button class="favorite-btn">❤️</button>
                        </div>
                        <div class="result-info">
                            <h3>Modern Architectural Gem</h3>
                            <p class="location">Beverly Hills, CA 90210</p>
                            <div class="price">$2,950,000</div>
                            <div class="details">
                                <span>5 Beds</span>
                                <span>4.5 Baths</span>
                                <span>4,500 sqft</span>
                            </div>
                            <p class="description">Architectural masterpiece with clean lines, walls of glass, and seamless indoor-outdoor living spaces.</p>
                            <div class="result-meta">
                                <span>Listed 5 days ago</span>
                                <span>🔍 150 views this week</span>
                            </div>
                        </div>
                        <div class="result-actions">
                            <a href="/properties/detail/8" class="btn">View Details</a>
                            <button class="btn btn-outline">Schedule Tour</button>
                        </div>
                    </div>
                </div>
                
                <div class="pagination">
                    <a href="#" class="page-nav">Previous</a>
                    <a href="#" class="page-number active">1</a>
                    <a href="#" class="page-number">2</a>
                    <a href="#" class="page-number">3</a>
                    <a href="#" class="page-nav">Next</a>
                </div>
                
                <div class="search-alert">
                    <h3>Create a Property Alert</h3>
                    <p>Get notified when new properties matching your search criteria become available.</p>
                    <form>
                        <input type="email" placeholder="Your Email Address">
                        <button type="submit" class="btn">Create Alert</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <!-- Same footer as other pages -->
    </footer>

    <script>
        // Price range slider functionality
        const refinePriceMin = document.getElementById('refinePriceMin');
        const refinePriceMax = document.getElementById('refinePriceMax');
        const refineMinValue = document.getElementById('refineMinValue');
        const refineMaxValue = document.getElementById('refineMaxValue');

        function formatCurrency(value) {
            return '$' + value.toLocaleString();
        }

        refinePriceMin.addEventListener('input', function() {
            refineMinValue.textContent = formatCurrency(parseInt(this.value));
            if (parseInt(refinePriceMax.value) < parseInt(this.value)) {
                refinePriceMax.value = this.value;
                refineMaxValue.textContent = formatCurrency(parseInt(this.value));
            }
        });

        refinePriceMax.addEventListener('input', function() {
            refineMaxValue.textContent = formatCurrency(parseInt(this.value));
            if (parseInt(refinePriceMin.value) > parseInt(this.value)) {
                refinePriceMin.value = this.value;
                refineMinValue.textContent = formatCurrency(parseInt(this.value));
            }
        });

        // Bed/bath options toggle
        document.querySelectorAll('.bed-bath-options .option-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const parent = this.parentElement;
                parent.querySelectorAll('.option-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Favorite button toggle
        document.querySelectorAll('.favorite-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                this.classList.toggle('active');
            });
        });

        // Modify search button
        document.getElementById('modifySearchBtn').addEventListener('click', function() {
            document.querySelector('.search-filters').scrollIntoView({ behavior: 'smooth' });
        });
    </script>
</body>
</html>