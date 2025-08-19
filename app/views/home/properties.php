<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properties | Horizon Realty</title>
   <link rel="stylesheet" href="/css/properties.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="breadcrumb">
        <a href="index.html">Home</a> &gt; <span>Properties</span>
    </div>

    <div class="page-header">
        <h1>Our Properties</h1>
    </div>

    <div class="container">
        <div class="filter-bar">
            <div class="filter-group">
                <select>
                    <option value="">All Locations</option>
                    <option value="ny">New York</option>
                    <option value="la">Los Angeles</option>
                    <option value="sf">San Francisco</option>
                    <option value="chi">Chicago</option>
                    <option value="mia">Miami</option>
                </select>
                <select>
                    <option value="">All Types</option>
                    <option value="house">House</option>
                    <option value="apartment">Apartment</option>
                    <option value="villa">Villa</option>
                    <option value="commercial">Commercial</option>
                </select>
                <select>
                    <option value="">All Prices</option>
                    <option value="100k">Under $300,000</option>
                    <option value="300k">$300,000 - $500,000</option>
                    <option value="500k">$500,000 - $1,000,000</option>
                    <option value="1m">$1,000,000+</option>
                </select>
                <select>
                    <option value="">All Beds</option>
                    <option value="1">1+ Bedrooms</option>
                    <option value="2">2+ Bedrooms</option>
                    <option value="3">3+ Bedrooms</option>
                    <option value="4">4+ Bedrooms</option>
                </select>
            </div>
            <div class="view-options">
                <button class="active">Grid</button>
                <button>List</button>
                <button>Map</button>
            </div>
        </div>

        <div class="featured-property">
            <div class="property-img">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Featured Property">
                <div class="property-badge">Featured</div>
            </div>
            <div class="featured-content">
                <span class="featured-tag">Premium Listing</span>
                <h3>Luxury Waterfront Villa</h3>
                <div class="address">📍 Miami Beach, Florida</div>
                <div class="price">$2,450,000</div>
                <p class="description">Stunning contemporary villa with panoramic ocean views, private beach access, and resort-style amenities. This exquisite property features 5 bedrooms, 6.5 bathrooms, and over 6,500 sqft of living space.</p>
                <div class="details">
                    <div class="detail-item">
                        <strong>5</strong>
                        <span>Beds</span>
                    </div>
                    <div class="detail-item">
                        <strong>6.5</strong>
                        <span>Baths</span>
                    </div>
                    <div class="detail-item">
                        <strong>6,500</strong>
                        <span>sqft</span>
                    </div>
                    <div class="detail-item">
                        <strong>2</strong>
                        <span>Garage</span>
                    </div>
                </div>
                <a href="#" class="btn" style="margin-top: 1.5rem;">View Details</a>
            </div>
        </div>

        <div class="properties-grid">
            <div class="property-card">
                <div class="property-img">
                    <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Modern House">
                    <div class="property-badge">For Sale</div>
                </div>
                <div class="property-info">
                    <h3>Modern Luxury Villa</h3>
                    <div class="address">📍 Beverly Hills, California</div>
                    <div class="price">$1,250,000</div>
                    <div class="details">
                        <div class="detail-item">
                            <strong>4</strong>
                            <span>Beds</span>
                        </div>
                        <div class="detail-item">
                            <strong>3</strong>
                            <span>Baths</span>
                        </div>
                        <div class="detail-item">
                            <strong>3,200</strong>
                            <span>sqft</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="property-card">
                <div class="property-img">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Contemporary Home">
                    <div class="property-badge">For Sale</div>
                </div>
                <div class="property-info">
                    <h3>Contemporary Family Home</h3>
                    <div class="address">📍 Austin, Texas</div>
                    <div class="price">$850,000</div>
                    <div class="details">
                        <div class="detail-item">
                            <strong>3</strong>
                            <span>Beds</span>
                        </div>
                        <div class="detail-item">
                            <strong>2.5</strong>
                            <span>Baths</span>
                        </div>
                        <div class="detail-item">
                            <strong>2,400</strong>
                            <span>sqft</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="property-card">
                <div class="property-img">
                    <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Downtown Apartment">
                    <div class="property-badge">For Rent</div>
                </div>
                <div class="property-info">
                    <h3>Downtown Luxury Apartment</h3>
                    <div class="address">📍 New York, NY</div>
                    <div class="price">$5,500/month</div>
                    <div class="details">
                        <div class="detail-item">
                            <strong>2</strong>
                            <span>Beds</span>
                        </div>
                        <div class="detail-item">
                            <strong>2</strong>
                            <span>Baths</span>
                        </div>
                        <div class="detail-item">
                            <strong>1,800</strong>
                            <span>sqft</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="property-card">
                <div class="property-img">
                    <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Mountain Retreat">
                    <div class="property-badge">For Sale</div>
                </div>
                <div class="property-info">
                    <h3>Mountain View Retreat</h3>
                    <div class="address">📍 Aspen, Colorado</div>
                    <div class="price">$1,750,000</div>
                    <div class="details">
                        <div class="detail-item">
                            <strong>4</strong>
                            <span>Beds</span>
                        </div>
                        <div class="detail-item">
                            <strong>3.5</strong>
                            <span>Baths</span>
                        </div>
                        <div class="detail-item">
                            <strong>3,500</strong>
                            <span>sqft</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="property-card">
                <div class="property-img">
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Modern Apartment">
                    <div class="property-badge">For Rent</div>
                </div>
                <div class="property-info">
                    <h3>Modern City Apartment</h3>
                    <div class="address">📍 Chicago, Illinois</div>
                    <div class="price">$3,200/month</div>
                    <div class="details">
                        <div class="detail-item">
                            <strong>1</strong>
                            <span>Beds</span>
                        </div>
                        <div class="detail-item">
                            <strong>1</strong>
                            <span>Baths</span>
                        </div>
                        <div class="detail-item">
                            <strong>950</strong>
                            <span>sqft</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="property-card">
                <div class="property-img">
                    <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Suburban Home">
                    <div class="property-badge">For Sale</div>
                </div>
                <div class="property-info">
                    <h3>Suburban Family Home</h3>
                    <div class="address">📍 Seattle, Washington</div>
                    <div class="price">$675,000</div>
                    <div class="details">
                        <div class="detail-item">
                            <strong>3</strong>
                            <span>Beds</span>
                        </div>
                        <div class="detail-item">
                            <strong>2</strong>
                            <span>Baths</span>
                        </div>
                        <div class="detail-item">
                            <strong>2,100</strong>
                            <span>sqft</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pagination">
            <a href="#">&laquo;</a>
            <a href="#" class="current">1</a>
            <a href="#">2</a>
            <a href="#">3</a>
            <a href="#">4</a>
            <a href="#">5</a>
            <a href="#">&raquo;</a>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>