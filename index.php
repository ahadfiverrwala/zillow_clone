<?php
require 'db.php';
session_start();

// Create fake properties array for demo
$properties = [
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zillow Clone - Home</title>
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
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1973&q=80') center/cover;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
        }
        
        .hero-content {
            max-width: 800px;
            padding: 0 2rem;
        }
        
        .hero h2 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            font-weight: 300;
        }
        
        .hero-cta {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 1rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn-primary {
            background: var(--primary-gold);
            color: var(--primary-dark);
        }
        
        .btn-primary:hover {
            background: #f4d03f;
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }
        
        .btn-secondary {
            background: rgba(255,255,255,0.1);
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(10px);
        }
        
        .btn-secondary:hover {
            background: rgba(255,255,255,0.2);
            border-color: rgba(255,255,255,0.5);
        }
        
        /* Main Content */
        .main-content {
            background: var(--primary-light);
            margin-top: -50px;
            border-radius: 50px 50px 0 0;
            position: relative;
            z-index: 10;
            padding: 4rem 0 2rem;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Properties Grid */
        .properties {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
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
            height: 260px;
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
        
        /* Footer */
        footer {
            background: var(--primary-dark);
            color: white;
            padding: 3rem 0 2rem;
            margin-top: 4rem;
        }
        
        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
        }
        
        .footer-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }
        
        .footer-text {
            color: #9ca3af;
            margin-bottom: 2rem;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .footer-links a {
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--primary-gold);
        }
        
        .footer-bottom {
            border-top: 1px solid #374151;
            padding-top: 2rem;
            color: #6b7280;
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .properties {
                grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                gap: 1.5rem;
            }
            
            .hero h2 {
                font-size: 2.5rem;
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
            
            .hero {
                height: 60vh;
            }
            
            .hero h2 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .hero-cta {
                flex-direction: column;
                align-items: center;
            }
            
            .container {
                padding: 0 1rem;
            }
            
            .properties {
                grid-template-columns: 1fr;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .property-specs {
                gap: 0.5rem;
            }
            
            .spec-value {
                font-size: 1rem;
            }
            
            .spec-label {
                font-size: 0.75rem;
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
    
    <div class="hero">
        <div class="hero-content">
            <h2>Find Your Dream Home Today</h2>
            <p>Discover premium properties with our expert real estate platform. Your perfect home is just a click away.</p>
            <div class="hero-cta">
                <a href="search.php" class="btn btn-primary">Browse Properties</a>
                <a href="#featured" class="btn btn-secondary">View Featured</a>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="container">
            <div class="section-header" id="featured">
                <h2 class="section-title">Featured Properties</h2>
                <p class="section-subtitle">Handpicked premium properties that offer exceptional value and lifestyle</p>
            </div>
            
            <div class="properties">
                <?php if (empty($properties)): ?>
                    <p>No properties available.</p>
                <?php else: ?>
                    <?php foreach ($properties as $property): ?>
                        <div class="property-card">
                            <div class="property-image">
                                <img src="<?php 
                                    $images = explode(',', $property['images']);
                                    echo !empty($images[0]) ? htmlspecialchars($images[0]) : 'https://via.placeholder.com/400x260'; 
                                ?>" alt="<?php echo htmlspecialchars($property['title']); ?>">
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
                                        <div class="spec-value">📏</div>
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
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="footer-content">
            <div class="footer-logo">Zillow Premium</div>
            <p class="footer-text">Your trusted partner in finding the perfect home</p>
            <div class="footer-links">
                <a href="#about">About Us</a>
                <a href="#contact">Contact</a>
                <a href="#privacy">Privacy Policy</a>
                <a href="#terms">Terms of Service</a>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Zillow Premium. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>