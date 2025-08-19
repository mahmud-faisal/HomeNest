<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Properties | Horizon Realty</title>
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
        <a href="/">Home</a> &gt; <a href="/properties">Properties</a> &gt; <span>Saved Properties</span>
    </div>

    <div class="page-header">
        <h1>Your Saved Properties</h1>
        <p>Properties you've saved for later</p>
    </div>

    <div class="favorites-container">
        <div class="favorites-actions">
            <button class="btn" id="compareSelectedBtn">Compare Selected</button>
            <button class="btn btn-outline" id="clearFavoritesBtn">Clear All</button>
            <div class="favorites-count">You have <span id="favoritesCount">3</span> saved properties</div>
        </div>

        <div class="favorites-list">
            <!-- Favorite Property 1 -->
            <div class="favorite-item">
                <div class="favorite-checkbox">
                    <input type="checkbox" id="fav1" checked>
                </div>
                <div class="favorite-image">
                    <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" alt="Modern Luxury Villa">
                </div>
                <div class="favorite-info">
                    <h3>Modern Luxury Villa</h3>
                    <p class="location">Beverly Hills, CA</p>
                    <div class="price">$2,450,000</div>
                    <div class="details">5 Beds | 4.5 Baths | 4,200 sqft</div>
                    <div class="favorite-meta">
                        <span>Saved 5 days ago</span>
                        <span>Last price change: -$50,000 (2 days ago)</span>
                    </div>
                </div>
                <div class="favorite-actions">
                    <a href="/properties/detail/1" class="btn">View Details</a>
                    <button class="btn btn-outline remove-favorite">Remove</button>
                </div>
            </div>
            
            <!-- Favorite Property 2 -->
            <div class="favorite-item">
                <div class="favorite-checkbox">
                    <input type="checkbox" id="fav2" checked>
                </div>
                <div class="favorite-image">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" alt="Contemporary Family Home">
                </div>
                <div class="favorite-info">
                    <h3>Contemporary Family Home</h3>
                    <p class="location">Santa Monica, CA</p>
                    <div class="price">$1,850,000</div>
                    <div class="details">4 Beds | 3 Baths | 3,100 sqft</div>
                    <div class="favorite-meta">
                        <span>Saved 2 weeks ago</span>
                        <span>Last price change: None</span>
                    </div>
                </div>
                <div class="favorite-actions">
                    <a href="/properties/detail/2" class="btn">View Details</a>
                    <button class="btn btn-outline remove-favorite">Remove</button>
                </div>
            </div>
            
            <!-- Favorite Property 3 -->
            <div class="favorite-item">
                <div class="favorite-checkbox">
                    <input type="checkbox" id="fav3">
                </div>
                <div class="favorite-image">
                    <img src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=80" alt="Countryside Estate">
                </div>
                <div class="favorite-info">
                    <h3>Countryside Estate</h3>
                    <p class="location">Malibu, CA</p>
                    <div class="price">$3,750,000</div>
                    <div class="details">6 Beds | 5.5 Baths | 5,300 sqft</div>
                    <div class="favorite-meta">
                        <span>Saved 1 month ago</span>
                        <span>Last price change: +$100,000 (1 week ago)</span>
                    </div>
                </div>
                <div class="favorite-actions">
                    <a href="/properties/detail/4" class="btn">View Details</a>
                    <button class="btn btn-outline remove-favorite">Remove</button>
                </div>
            </div>
        </div>

        <div class="favorites-empty" style="display: none;">
            <div class="empty-state">
                <div class="empty-icon">❤️</div>
                <h3>No Saved Properties</h3>
                <p>You haven't saved any properties yet. When you find properties you like, click the heart icon to save them here.</p>
                <a href="/properties" class="btn">Browse Properties</a>
            </div>
        </div>
    </div>

    <footer>
        <!-- Same footer as other pages -->
    </footer>

    <script>
        // Remove favorite functionality
        document.querySelectorAll('.remove-favorite').forEach(btn => {
            btn.addEventListener('click', function() {
                const favoriteItem = this.closest('.favorite-item');
                favoriteItem.remove();
                updateFavoritesCount();
                checkEmptyState();
            });
        });

        // Clear all favorites
        document.getElementById('clearFavoritesBtn').addEventListener('click', function() {
            if (confirm('Are you sure you want to remove all saved properties?')) {
                document.querySelectorAll('.favorite-item').forEach(item => item.remove());
                updateFavoritesCount();
                checkEmptyState();
            }
        });

        // Compare selected
        document.getElementById('compareSelectedBtn').addEventListener('click', function() {
            const selected = Array.from(document.querySelectorAll('.favorite-checkbox input:checked')).map(cb => cb.id);
            if (selected.length < 2) {
                alert('Please select at least 2 properties to compare');
            } else if (selected.length > 4) {
                alert('You can compare a maximum of 4 properties at once');
            } else {
                // In a real implementation, this would redirect to compare page with selected properties
                alert('Redirecting to compare page with selected properties');
                window.location.href = '/properties/compare?properties=' + selected.join(',');
            }
        });

        // Update favorites count
        function updateFavoritesCount() {
            const count = document.querySelectorAll('.favorite-item').length;
            document.getElementById('favoritesCount').textContent = count;
        }

        // Check empty state
        function checkEmptyState() {
            const isEmpty = document.querySelectorAll('.favorite-item').length === 0;
            document.querySelector('.favorites-list').style.display = isEmpty ? 'none' : 'block';
            document.querySelector('.favorites-empty').style.display = isEmpty ? 'block' : 'none';
            document.querySelector('.favorites-actions').style.display = isEmpty ? 'none' : 'flex';
        }
    </script>
</body>
</html>