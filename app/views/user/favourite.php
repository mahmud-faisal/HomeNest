<?php include_once APP_ROOT . '/views/includes/header.php'; ?>
<?php include_once APP_ROOT . '/views/includes/navigation.php'; ?>

<div class="user-container">
    <?php include_once APP_ROOT . '/views/includes/sidebar.php'; ?>
    
    <main class="user-content">
        <div class="page-header">
            <h1>Saved Properties</h1>
            <p>Your favorite properties and saved searches</p>
        </div>

        <div class="favorites-toolbar">
            <div class="view-options">
                <button class="view-btn active" data-view="properties">Properties</button>
                <button class="view-btn" data-view="searches">Saved Searches</button>
            </div>
            <div class="sort-options">
                <label>Sort by:</label>
                <select id="sortFavorites">
                    <option value="date_added">Date Added</option>
                    <option value="price_low">Price: Low to High</option>
                    <option value="price_high">Price: High to Low</option>
                    <option value="recently_viewed">Recently Viewed</option>
                </select>
            </div>
        </div>

        <div class="favorites-content">
            <!-- Properties View -->
            <div class="favorites-view active" id="propertiesView">
                <?php if (!empty($data['favorites'])): ?>
                    <div class="properties-grid">
                        <?php foreach ($data['favorites'] as $property): ?>
                            <div class="property-card" data-property-id="<?php echo $property->id; ?>">
                                <div class="property-image">
                                    <img src="<?php echo URL_ROOT . '/assets/images/properties/' . $property->main_image; ?>" alt="<?php echo htmlspecialchars($property->title); ?>">
                                    <button class="favorite-btn active" data-property-id="<?php echo $property->id; ?>">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </div>
                                <div class="property-info">
                                    <h3><a href="<?php echo URL_ROOT; ?>/property/detail/<?php echo $property->id; ?>"><?php echo htmlspecialchars($property->title); ?></a></h3>
                                    <p class="property-location">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property->city . ', ' . $property->state); ?>
                                    </p>
                                    <div class="property-meta">
                                        <span><?php echo $property->bedrooms; ?> <i class="fas fa-bed"></i></span>
                                        <span><?php echo $property->bathrooms; ?> <i class="fas fa-bath"></i></span>
                                        <span><?php echo $property->sqft; ?> sqft</span>
                                    </div>
                                    <div class="property-price">$<?php echo number_format($property->price); ?></div>
                                    <div class="property-actions">
                                        <a href="<?php echo URL_ROOT; ?>/property/detail/<?php echo $property->id; ?>" class="btn btn-outline">View Details</a>
                                        <button class="btn btn-outline contact-agent" data-agent-id="<?php echo $property->agent_id; ?>">Contact Agent</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="far fa-heart"></i>
                        <h3>No saved properties yet</h3>
                        <p>Browse properties and click the heart icon to save your favorites.</p>
                        <a href="<?php echo URL_ROOT; ?>/property/search" class="btn">Browse Properties</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Saved Searches View -->
            <div class="favorites-view" id="searchesView">
                <?php if (!empty($data['saved_searches'])): ?>
                    <div class="saved-searches-list">
                        <?php foreach ($data['saved_searches'] as $search): ?>
                            <div class="search-item" data-search-id="<?php echo $search->id; ?>">
                                <div class="search-details">
                                    <h3><?php echo htmlspecialchars($search->name); ?></h3>
                                    <p>Saved: <?php echo date('M j, Y', strtotime($search->created_at)); ?></p>
                                    <div class="search-criteria">
                                        <?php foreach ($search->criteria as $key => $value): ?>
                                            <?php if (!empty($value)): ?>
                                                <div class="criterion">
                                                    <strong><?php echo ucfirst(str_replace('_', ' ', $key)); ?>:</strong>
                                                    <span><?php echo is_array($value) ? implode(', ', $value) : $value; ?></span>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="search-actions">
                                    <a href="<?php echo URL_ROOT; ?>/property/search?<?php echo $search->query_string; ?>" class="btn">Search Again</a>
                                    <button class="btn btn-outline delete-search" data-search-id="<?php echo $search->id; ?>">Delete</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="far fa-search"></i>
                        <h3>No saved searches yet</h3>
                        <p>When you save a search, it will appear here for quick access.</p>
                        <a href="<?php echo URL_ROOT; ?>/property/search" class="btn">Start a New Search</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include_once APP_ROOT . '/views/includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Toggle between properties and searches views
    $('.view-btn').click(function() {
        $('.view-btn').removeClass('active');
        $(this).addClass('active');
        
        const view = $(this).data('view');
        $('.favorites-view').removeClass('active');
        $('#' + view + 'View').addClass('active');
    });

    // Remove property from favorites
    $('.favorite-btn').click(function() {
        const btn = $(this);
        const propertyId = btn.data('property-id');
        
        $.ajax({
            url: '<?php echo URL_ROOT; ?>/property/toggleFavorite',
            method: 'POST',
            data: { property_id: propertyId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    btn.closest('.property-card').fadeOut(300, function() {
                        $(this).remove();
                        
                        // If no properties left, show empty state
                        if ($('#propertiesView .property-card').length === 0) {
                            $('#propertiesView').html(`
                                <div class="empty-state">
                                    <i class="far fa-heart"></i>
                                    <h3>No saved properties yet</h3>
                                    <p>Browse properties and click the heart icon to save your favorites.</p>
                                    <a href="<?php echo URL_ROOT; ?>/property/search" class="btn">Browse Properties</a>
                                </div>
                            `);
                        }
                    });
                }
            }
        });
    });

    // Delete saved search
    $('.delete-search').click(function() {
        const searchId = $(this).data('search-id');
        const searchItem = $(this).closest('.search-item');
        
        if (confirm('Are you sure you want to delete this saved search?')) {
            $.ajax({
                url: '<?php echo URL_ROOT; ?>/user/deleteSearch/' + searchId,
                method: 'POST',
                success: function(response) {
                    searchItem.fadeOut(300, function() {
                        $(this).remove();
                        
                        // If no searches left, show empty state
                        if ($('#searchesView .search-item').length === 0) {
                            $('#searchesView').html(`
                                <div class="empty-state">
                                    <i class="far fa-search"></i>
                                    <h3>No saved searches yet</h3>
                                    <p>When you save a search, it will appear here for quick access.</p>
                                    <a href="<?php echo URL_ROOT; ?>/property/search" class="btn">Start a New Search</a>
                                </div>
                            `);
                        }
                    });
                }
            });
        }
    });

    // Sort favorites
    $('#sortFavorites').change(function() {
        const sortBy = $(this).val();
        // In a real implementation, this would reload the favorites with the new sorting
        console.log('Sorting by:', sortBy);
    });
});
</script>