<?php
require 'db.php';
session_start();

// Create fake properties array for demo
$all_properties = [
    [
        'id' => 1,
        'title' => 'Luxury Modern Villa with Pool',
        'description' => 'Stunning 4-bedroom villa featuring a spacious open floor plan, gourmet kitchen with granite countertops, master suite with walk-in closet, and a beautiful backyard with swimming pool.',
        'price' => 850000,
        'location' => '123 Sunset Boulevard',
        'city' => 'Los Angeles',
        'state' => 'California',
        'property_type' => 'house',
        'bedrooms' => 4,
        'bathrooms' => 3,
        'amenities' => 'Swimming Pool, Garage, Garden, Modern Kitchen',
        'images' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=400'
    ],
    [
        'id' => 2,
        'title' => 'Downtown Luxury Apartment',
        'description' => 'Premium 2-bedroom apartment in the heart of downtown with floor-to-ceiling windows, modern appliances, and stunning city views from the 25th floor.',
        'price' => 450000,
        'location' => '456 City Center Plaza',
        'city' => 'New York',
        'state' => 'New York',
        'property_type' => 'apartment',
        'bedrooms' => 2,
        'bathrooms' => 2,
        'amenities' => 'City View, Gym, Concierge, Rooftop',
        'images' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=400'
    ],
    [
        'id' => 3,
        'title' => 'Cozy Family House with Garden',
        'description' => 'Perfect family home with 3 bedrooms, large backyard, and updated kitchen. Located in a quiet neighborhood with excellent schools nearby.',
        'price' => 325000,
        'location' => '789 Maple Street',
        'city' => 'Austin',
        'state' => 'Texas',
        'property_type' => 'house',
        'bedrooms' => 3,
        'bathrooms' => 2,
        'amenities' => 'Garden, Garage, Updated Kitchen, Near Schools',
        'images' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=400'
    ],
    [
        'id' => 4,
        'title' => 'Prime Commercial Office Space',
        'description' => 'Modern commercial space perfect for businesses. Features open floor plan, conference rooms, and premium location in business district.',
        'price' => 750000,
        'location' => '321 Business Avenue',
        'city' => 'Chicago',
        'state' => 'Illinois',
        'property_type' => 'commercial',
        'bedrooms' => 0,
        'bathrooms' => 4,
        'amenities' => 'Conference Rooms, Parking, Security, Prime Location',
        'images' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=400'
    ],
    [
        'id' => 5,
        'title' => 'Beachfront Condo with Ocean View',
        'description' => 'Spectacular oceanfront condominium with panoramic views, private balcony, and direct beach access. Fully furnished and move-in ready.',
        'price' => 650000,
        'location' => '555 Ocean Drive',
        'city' => 'Miami',
        'state' => 'Florida',
        'property_type' => 'apartment',
        'bedrooms' => 3,
        'bathrooms' => 2,
        'amenities' => 'Ocean View, Beach Access, Balcony, Furnished',
        'images' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=400'
    ]
];

// Filter properties based on search criteria
$properties = $all_properties;

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $filtered_properties = [];
    
    foreach ($all_properties as $property) {
        $include = true;
        
        // Filter by city
        if (!empty($_GET['city'])) {
            if (stripos($property['city'], $_GET['city']) === false) {
                $include = false;
            }
        }
        
        // Filter by min price
        if (!empty($_GET['min_price'])) {
            if ($property['price'] < $_GET['min_price']) {
                $include = false;
            }
        }
        
        // Filter by max price
        if (!empty($_GET['max_price'])) {
            if ($property['price'] > $_GET['max_price']) {
                $include = false;
            }
        }
        
        // Filter by property type
        if (!empty($_GET['property_type']) && $_GET['property_type'] != 'any') {
            if ($property['property_type'] != $_GET['property_type']) {
                $include = false;
            }
        }
        
        // Filter by bedrooms
        if (!empty($_GET['bedrooms'])) {
            if ($property['bedrooms'] < $_GET['bedrooms']) {
                $include = false;
            }
        }
        
        // Filter by amenities
        if (!empty($_GET['amenities'])) {
            if (stripos($property['amenities'], $_GET['amenities']) === false) {
                $include = false;
            }
        }
        
        if ($include) {
            $filtered_properties[] = $property;
        }
    }
    
    $properties = $filtered_properties;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Properties - Zillow Premium</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary-gold: #D4AF37;
            --primary-dark: #1a1a1a;
            --primary-light: #f8f9fa;
            --accent-blue: #2563eb;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --border-light: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        /* Header Styles */
        header {
            background: rgba(26, 26, 26, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-lg);
        }
        
        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .logo h1 {
            font-size: 1.75rem;
            font-weight: 700;
            background: linear-gradient(45deg, var(--primary-gold), #f4d03f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .logo-icon {
            width: 32px;
            height: 32px;
            background: var(--primary-gold);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-dark);
            font-weight: bold;
        }
        
        nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        nav a:hover {
            background: rgba(212, 175, 55, 0.1);
            color: var(--primary-gold);
            transform: translateY(-1px);
        }
        
        nav a.btn-primary {
            background: var(--primary-gold);
            color: var(--primary-dark);
            font-weight: 600;
        }
        
        nav a.btn-primary:hover {
            background: #f4d03f;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        /* Main Content */
        .main-content {
            background: var(--primary-light);
            min-height: calc(100vh - 80px);
            padding: 2rem 0;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 2rem;
        }
        
        /* Search Sidebar */
        .search-sidebar {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .search-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-input, .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--border-light);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        
        .btn-search {
            width: 100%;
            background: var(--primary-gold);
            color: var(--primary-dark);
            border: none;
            padding: 1rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }
        
        .btn-search:hover {
            background: #f4d03f;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-reset {
            width: 100%;
            background: transparent;
            color: var(--text-light);
            border: 2px solid var(--border-light);
            padding: 0.75rem;
            border-radius: 10px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }
        
        .btn-reset:hover {
            border-color: var(--text-light);
            color: var(--text-dark);
        }
        
        /* Results Section */
        .results-section {
            min-height: 400px;
        }
        
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
        }
        
        .results-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .results-count {
            color: var(--text-light);
            font-size: 1rem;
        }
        
        /* Properties Grid */
        .properties {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }
        
        .property-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            border: 1px solid var(--border-light);
            position: relative;
        }
        
        .property-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }
        
        .property-image {
            position: relative;
            overflow: hidden;
        }
        
        .property-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .property-card:hover img {
            transform: scale(1.05);
        }
        
        .property-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--primary-gold);
            color: var(--primary-dark);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .property-content {
            padding: 1.5rem;
        }
        
        .property-price {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
        }
        
        .property-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }
        
        .property-location {
            color: var(--text-light);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .property-specs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 12px;
        }
        
        .spec-item {
            text-align: center;
            flex: 1;
        }
        
        .spec-value {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1.1rem;
        }
        
        .spec-label {
            font-size: 0.875rem;
            color: var(--text-light);
            margin-top: 0.25rem;
        }
        
        .property-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .btn-view {
            flex: 1;
            background: var(--accent-blue);
            color: white;
            text-align: center;
            padding: 0.75rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-view:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }
        
        .btn-save {
            width: 48px;
            height: 48px;
            background: white;
            border: 2px solid var(--border-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-save:hover {
            border-color: var(--primary-gold);
            background: var(--primary-gold);
            color: white;
        }
        
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-md);
        }
        
        .no-results h3 {
            font-size: 1.5rem;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }
        
        .no-results p {
            color: var(--text-light);
            margin-bottom: 2rem;
        }
        
        .no-results a {
            background: var(--primary-gold);
            color: var(--primary-dark);
            padding: 1rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .no-results a:hover {
            background: #f4d03f;
            transform: translateY(-1px);
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .container {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .search-sidebar {
                position: static;
                order: -1;
            }
            
            .properties {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                padding: 0 1rem;
                flex-direction: column;
                gap: 1rem;
            }
            
            nav {
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .container {
                padding: 0 1rem;
            }
            
            .properties {
                grid-template-columns: 1fr;
            }
            
            .results-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">
                <div class="logo-icon">Z</div>
                <h1>Zillow Premium</h1>
            </div>
            <nav>
                <a href="index.php">Home</a>
                <a href="search.php">Search</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="your-inquiries.php">Your Inquiries</a>
                    <a href="logout.php" class="btn-primary">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="signup.php" class="btn-primary">Sign Up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="main-content">
        <div class="container">
            <div class="search-sidebar">
                <h2 class="search-title">🔍 Search Filters</h2>
                <form method="GET">
                    <div class="form-group">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-input" placeholder="Enter city name" value="<?php echo htmlspecialchars($_GET['city'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Property Type</label>
                        <select name="property_type" class="form-select">
                            <option value="any" <?php echo ($_GET['property_type'] ?? '') == 'any' ? 'selected' : ''; ?>>Any Type</option>
                            <option value="house" <?php echo ($_GET['property_type'] ?? '') == 'house' ? 'selected' : ''; ?>>House</option>
                            <option value="apartment" <?php echo ($_GET['property_type'] ?? '') == 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                            <option value="commercial" <?php echo ($_GET['property_type'] ?? '') == 'commercial' ? 'selected' : ''; ?>>Commercial</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Min Price ($)</label>
                        <input type="number" name="min_price" class="form-input" placeholder="100,000" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Max Price ($)</label>
                        <input type="number" name="max_price" class="form-input" placeholder="1,000,000" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Min Bedrooms</label>
                        <select name="bedrooms" class="form-select">
                            <option value="" <?php echo ($_GET['bedrooms'] ?? '') == '' ? 'selected' : ''; ?>>Any</option>
                            <option value="1" <?php echo ($_GET['bedrooms'] ?? '') == '1' ? 'selected' : ''; ?>>1+</option>
                            <option value="2" <?php echo ($_GET['bedrooms'] ?? '') == '2' ? 'selected' : ''; ?>>2+</option>
                            <option value="3" <?php echo ($_GET['bedrooms'] ?? '') == '3' ? 'selected' : ''; ?>>3+</option>
                            <option value="4" <?php echo ($_GET['bedrooms'] ?? '') == '4' ? 'selected' : ''; ?>>4+</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Amenities</label>
                        <input type="text" name="amenities" class="form-input" placeholder="Pool, Garage, Garden..." value="<?php echo htmlspecialchars($_GET['amenities'] ?? ''); ?>">
                    </div>
                    
                    <button type="submit" class="btn-search">🔍 Search Properties</button>
                    <a href="search.php" class="btn btn-reset">Clear Filters</a>
                </form>
            </div>

            <div class="results-section">
                <div class="results-header">
                    <h1 class="results-title">Search Results</h1>
                    <div class="results-count"><?php echo count($properties); ?> properties found</div>
                </div>

                <?php if (empty($properties)): ?>
                    <div class="no-results">
                        <h3>No Properties Found</h3>
                        <p>Try adjusting your search filters or browse all available properties.</p>
                        <a href="search.php">View All Properties</a>
                    </div>
                <?php else: ?>
                    <div class="properties">
                        <?php foreach ($properties as $property): ?>
                            <div class="property-card">
                                <div class="property-image">
                                    <img src="<?php echo htmlspecialchars($property['images']); ?>" alt="<?php echo htmlspecialchars($property['title']); ?>">
                                    <div class="property-badge"><?php echo ucfirst($property['property_type']); ?></div>
                                </div>
                                <div class="property-content">
                                    <div class="property-price">$<?php echo number_format($property['price'], 0); ?></div>
                                    <h3 class="property-title"><?php echo htmlspecialchars($property['title']); ?></h3>
                                    <div class="property-location">
                                        📍 <?php echo htmlspecialchars($property['location'] . ', ' . $property['city']); ?>
                                    </div>
                                    <div class="property-specs">
                                        <?php if ($property['bedrooms'] > 0): ?>
                                        <div class="spec-item">
                                            <div class="spec-value"><?php echo $property['bedrooms']; ?></div>
                                            <div class="spec-label">Bedrooms</div>
                                        </div>
                                        <?php endif; ?>
                                        <div class="spec-item">
                                            <div class="spec-value"><?php echo $property['bathrooms']; ?></div>
                                            <div class="spec-label">Bathrooms</div>
                                        </div>
                                        <div class="spec-item">
                                            <div class="spec-value">⭐</div>
                                            <div class="spec-label">Premium</div>
                                        </div>
                                    </div>
                                    <div class="property-actions">
                                        <a href="property-details.php?id=<?php echo $property['id']; ?>" class="btn-view">View Details</a>
                                        <button class="btn-save" onclick="alert('Property saved!')">💖</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>