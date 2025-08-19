<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horizon Realty | Luxury Homes & Properties</title>
    <!-- Use this EXACT link tag -->
<link rel="stylesheet" href="/assets/css/home/home.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <!-- <header>
        <div class="navbar">
            <div class="logo">Horizon<span>Realty</span></div>
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="/properties">Properties</a></li>
                    <li><a href="/services">Services</a></li>
                    <li><a href="/about">About</a></li>
                    <li><a href="/contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header> -->

    <section class="hero">
        <div class="hero-content">
            <h1>Find Your Dream Home Today</h1>
            <p>Discover exclusive properties in the most desirable locations</p>
            
            <div class="search-box">
                <h2>Search Properties</h2>
                <form class="search-form">
                    <input type="text" placeholder="Location">
                    <select>
                        <option value="">Property Type</option>
                        <option value="house">House</option>
                        <option value="apartment">Apartment</option>
                        <option value="villa">Villa</option>
                        <option value="commercial">Commercial</option>
                    </select>
                    <select>
                        <option value="">Price Range</option>
                        <option value="100k">$100,000 - $300,000</option>
                        <option value="300k">$300,000 - $500,000</option>
                        <option value="500k">$500,000 - $1,000,000</option>
                        <option value="1m">$1,000,000+</option>
                    </select>
                    <button type="submit" class="btn">Search</button>
                </form>
            </div>
        </div>
    </section>

    <section class="featured">
        <div class="section-title">
            <h2>Featured Properties</h2>
            <p>Explore our curated selection of premium properties</p>
        </div>
        
        <div class="properties">
            <div class="property-card">
                <div class="property-img">
                    <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Modern House">
                </div>
                <div class="property-info">
                    <h3>Modern Luxury Villa</h3>
                    <p>Beverly Hills, California</p>
                    <div class="price">$1,250,000</div>
                    <div class="details">
                        <span>4 Beds</span>
                        <span>3 Baths</span>
                        <span>3200 sqft</span>
                    </div>
                </div>
            </div>
            
            <div class="property-card">
                <div class="property-img">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Contemporary Home">
                </div>
                <div class="property-info">
                    <h3>Contemporary Family Home</h3>
                    <p>Austin, Texas</p>
                    <div class="price">$850,000</div>
                    <div class="details">
                        <span>3 Beds</span>
                        <span>2.5 Baths</span>
                        <span>2400 sqft</span>
                    </div>
                </div>
            </div>
            
            <div class="property-card">
                <div class="property-img">
                    <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Downtown Apartment">
                </div>
                <div class="property-info">
                    <h3>Downtown Luxury Apartment</h3>
                    <p>New York, NY</p>
                    <div class="price">$1,950,000</div>
                    <div class="details">
                        <span>2 Beds</span>
                        <span>2 Baths</span>
                        <span>1800 sqft</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services">
        <div class="services-container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Comprehensive real estate solutions tailored to your needs</p>
            </div>
            
            <div class="service-cards">
                <div class="service-card">
                    <div class="service-icon">🏠</div>
                    <h3>Property Sales</h3>
                    <p>Expert guidance through every step of buying or selling your property.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">💰</div>
                    <h3>Property Valuation</h3>
                    <p>Accurate market assessments to help you make informed decisions.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">🏢</div>
                    <h3>Property Management</h3>
                    <p>Comprehensive management services for rental properties.</p>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">📝</div>
                    <h3>Consultation</h3>
                    <p>Personalized advice from our experienced real estate professionals.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>Horizon Realty</h3>
                <p>Providing exceptional real estate services since 1995. We're committed to helping you find your perfect property.</p>
                <div class="social-links">
                    <a href="#">📱</a>
                    <a href="#">📘</a>
                    <a href="#">📸</a>
                    <a href="#">🔗</a>
                </div>
            </div>
            
            <div class="footer-col">
                <h3>Quick Links</h3>
                <a href="#">Home</a>
                <a href="#">About Us</a>
                <a href="#">Properties</a>
                <a href="#">Services</a>
                <a href="#">Contact</a>
            </div>
            
            <div class="footer-col">
                <h3>Contact Us</h3>
                <p>1234 Real Estate Ave</p>
                <p>Beverly Hills, CA 90210</p>
                <p>Phone: (555) 123-4567</p>
                <p>Email: info@horizonrealty.com</p>
            </div>
            
            <div class="footer-col">
                <h3>Newsletter</h3>
                <p>Subscribe to our newsletter for the latest property listings and market updates.</p>
                <form>
                    <input type="email" placeholder="Your Email" style="width: 100%; padding: 0.8rem; margin-bottom: 1rem; border-radius: 4px; border: none;">
                    <button type="submit" class="btn">Subscribe</button>
                </form>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2023 Horizon Realty. All rights reserved.</p>
        </div>
    </footer> -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>