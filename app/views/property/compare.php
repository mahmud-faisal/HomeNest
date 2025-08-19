<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compare Properties | Horizon Realty</title>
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
        <a href="/">Home</a> &gt; <a href="/properties">Properties</a> &gt; <span>Compare</span>
    </div>

    <div class="page-header">
        <h1>Compare Properties</h1>
        <p>Side-by-side comparison of selected properties</p>
    </div>

    <div class="compare-container">
        <div class="compare-actions">
            <button class="btn" id="addPropertyBtn">➕ Add Property</button>
            <button class="btn btn-outline" id="clearAllBtn">Clear All</button>
            <div class="compare-count">Comparing <span id="compareCount">2</span> properties</div>
        </div>

        <div class="compare-grid">
            <div class="compare-column">
                <div class="compare-header">
                    <select class="property-select">
                        <option value="">Select a property...</option>
                        <option value="1" selected>Modern Luxury Villa</option>
                        <option value="2">Contemporary Family Home</option>
                        <option value="3">Downtown Luxury Apartment</option>
                        <option value="4">Countryside Estate</option>
                        <option value="5">Urban Chic Loft</option>
                    </select>
                    <button class="remove-btn">✕</button>
                </div>
                <div class="compare-property">
                    <div class="compare-image">
                        <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" alt="Modern Luxury Villa">
                    </div>
                    <div class="compare-info">
                        <h3>Modern Luxury Villa</h3>
                        <p class="location">Beverly Hills, CA</p>
                        <div class="price">$2,450,000</div>
                        <a href="/properties/detail/1" class="btn">View Details</a>
                    </div>
                </div>
                <div class="compare-details">
                    <table>
                        <tr>
                            <th>Bedrooms</th>
                            <td>5</td>
                        </tr>
                        <tr>
                            <th>Bathrooms</th>
                            <td>4.5</td>
                        </tr>
                        <tr>
                            <th>Square Feet</th>
                            <td>4,200</td>
                        </tr>
                        <tr>
                            <th>Year Built</th>
                            <td>2018</td>
                        </tr>
                        <tr>
                            <th>Property Type</th>
                            <td>Single Family</td>
                        </tr>
                        <tr>
                            <th>Garage</th>
                            <td>3 cars</td>
                        </tr>
                        <tr>
                            <th>Lot Size</th>
                            <td>0.75 acres</td>
                        </tr>
                        <tr>
                            <th>Price/sqft</th>
                            <td>$583</td>
                        </tr>
                    </table>
                </div>
                <div class="compare-features">
                    <h4>Features</h4>
                    <ul>
                        <li>✔️ Smart Home System</li>
                        <li>✔️ Heated Floors</li>
                        <li>✔️ Home Theater</li>
                        <li>✔️ Wine Cellar</li>
                        <li>✔️ Solar Panels</li>
                        <li>✔️ Pool with Spa</li>
                    </ul>
                </div>
            </div>

            <div class="compare-column">
                <div class="compare-header">
                    <select class="property-select">
                        <option value="">Select a property...</option>
                        <option value="1">Modern Luxury Villa</option>
                        <option value="2" selected>Contemporary Family Home</option>
                        <option value="3">Downtown Luxury Apartment</option>
                        <option value="4">Countryside Estate</option>
                        <option value="5">Urban Chic Loft</option>
                    </select>
                    <button class="remove-btn">✕</button>
                </div>
                <div class="compare-property">
                    <div class="compare-image">
                        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" alt="Contemporary Family Home">
                    </div>
                    <div class="compare-info">
                        <h3>Contemporary Family Home</h3>
                        <p class="location">Santa Monica, CA</p>
                        <div class="price">$1,850,000</div>
                        <a href="/properties/detail/2" class="btn">View Details</a>
                    </div>
                </div>
                <div class="compare-details">
                    <table>
                        <tr>
                            <th>Bedrooms</th>
                            <td>4</td>
                        </tr>
                        <tr>
                            <th>Bathrooms</th>
                            <td>3</td>
                        </tr>
                        <tr>
                            <th>Square Feet</th>
                            <td>3,100</td>
                        </tr>
                        <tr>
                            <th>Year Built</th>
                            <td>2015</td>
                        </tr>
                        <tr>
                            <th>Property Type</th>
                            <td>Single Family</td>
                        </tr>
                        <tr>
                            <th>Garage</th>
                            <td>2 cars</td>
                        </tr>
                        <tr>
                            <th>Lot Size</th>
                            <td>0.5 acres</td>
                        </tr>
                        <tr>
                            <th>Price/sqft</th>
                            <td>$597</td>
                        </tr>
                    </table>
                </div>
                <div class="compare-features">
                    <h4>Features</h4>
                    <ul>
                        <li>✔️ Open Floor Plan</li>
                        <li>✔️ Chef's Kitchen</li>
                        <li>✔️ Solar Panels</li>
                        <li>✔️ Smart Home</li>
                        <li>✔️ Outdoor Kitchen</li>
                        <li>✔️ Rooftop Deck</li>
                    </ul>
                </div>
            </div>

            <div class="compare-column empty">
                <div class="compare-header">
                    <select class="property-select">
                        <option value="" selected>Select a property...</option>
                        <option value="1">Modern Luxury Villa</option>
                        <option value="2">Contemporary Family Home</option>
                        <option value="3">Downtown Luxury Apartment</option>
                        <option value="4">Countryside Estate</option>
                        <option value="5">Urban Chic Loft</option>
                    </select>
                    <button class="remove-btn">✕</button>
                </div>
                <div class="compare-empty">
                    <p>Add a property to compare</p>
                    <button class="btn">Browse Properties</button>
                </div>
            </div>

            <div class="compare-column empty">
                <div class="compare-header">
                    <select class="property-select">
                        <option value="" selected>Select a property...</option>
                        <option value="1">Modern Luxury Villa</option>
                        <option value="2">Contemporary Family Home</option>
                        <option value="3">Downtown Luxury Apartment</option>
                        <option value="4">Countryside Estate</option>
                        <option value="5">Urban Chic Loft</option>
                    </select>
                    <button class="remove-btn">✕</button>
                </div>
                <div class="compare-empty">
                    <p>Add a property to compare</p>
                    <button class="btn">Browse Properties</button>
                </div>
            </div>
        </div>

        <div class="compare-summary">
            <h2>Summary Comparison</h2>
            <table class="summary-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th>Modern Luxury Villa</th>
                        <th>Contemporary Family Home</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Price</td>
                        <td>$2,450,000</td>
                        <td>$1,850,000</td>
                    </tr>
                    <tr>
                        <td>Price/sqft</td>
                        <td>$583</td>
                        <td>$597</td>
                    </tr>
                    <tr>
                        <td>Bedrooms</td>
                        <td>5</td>
                        <td>4</td>
                    </tr>
                    <tr>
                        <td>Bathrooms</td>
                        <td>4.5</td>
                        <td>3</td>
                    </tr>
                    <tr>
                        <td>Square Feet</td>
                        <td>4,200</td>
                        <td>3,100</td>
                    </tr>
                    <tr>
                        <td>Lot Size</td>
                        <td>0.75 acres</td>
                        <td>0.5 acres</td>
                    </tr>
                    <tr>
                        <td>Year Built</td>
                        <td>2018</td>
                        <td>2015</td>
                    </tr>
                    <tr>
                        <td>Garage</td>
                        <td>3 cars</td>
                        <td>2 cars</td>
                    </tr>
                    <tr>
                        <td>Pool</td>
                        <td>✔️</td>
                        <td>❌</td>
                    </tr>
                    <tr>
                        <td>Smart Home</td>
                        <td>✔️</td>
                        <td>✔️</td>
                    </tr>
                    <tr>
                        <td>Solar Panels</td>
                        <td>✔️</td>
                        <td>✔️</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <!-- Same footer as other pages -->
    </footer>

    <script>
        // Property selection functionality
        document.querySelectorAll('.property-select').forEach(select => {
            select.addEventListener('change', function() {
                const column = this.closest('.compare-column');
                if (this.value) {
                    column.classList.remove('empty');
                    // In a real implementation, this would fetch property data and populate the column
                } else {
                    column.classList.add('empty');
                }
                updateCompareCount();
            });
        });

        // Remove property functionality
        document.querySelectorAll('.remove-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const column = this.closest('.compare-column');
                const select = column.querySelector('.property-select');
                select.value = '';
                column.classList.add('empty');
                updateCompareCount();
            });
        });

        // Add property functionality
        document.getElementById('addPropertyBtn').addEventListener('click', function() {
            const emptyColumns = document.querySelectorAll('.compare-column.empty');
            if (emptyColumns.length > 0) {
                emptyColumns[0].querySelector('.property-select').focus();
            } else {
                alert('Maximum of 4 properties can be compared at once');
            }
        });

        // Clear all functionality
        document.getElementById('clearAllBtn').addEventListener('click', function() {
            document.querySelectorAll('.property-select').forEach(select => {
                select.value = '';
                select.dispatchEvent(new Event('change'));
            });
        });

        // Update compare count
        function updateCompareCount() {
            const count = document.querySelectorAll('.compare-column:not(.empty)').length;
            document.getElementById('compareCount').textContent = count;
        }
    </script>
</body>
</html>