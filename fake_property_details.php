<?php
require 'db.php';
session_start();

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$property_id = $_GET['id'];

// Fake properties data
$fake_properties = [
    1 => [
        'id' => 1,
        'title' => 'Luxury Modern Villa with Pool',
        'description' => 'Stunning 4-bedroom villa featuring a spacious open floor plan, gourmet kitchen with granite countertops, master suite with walk-in closet, and a beautiful backyard with swimming pool. This property offers the perfect blend of luxury and comfort with high-end finishes throughout.',
        'price' => 850000,
        'location' => '123 Sunset Boulevard',
        'city' => 'Los Angeles',
        'state' => 'California',
        'property_type' => 'house',
        'bedrooms' => 4,
        'bathrooms' => 3,
        'amenities' => 'Swimming Pool, Garage, Garden, Modern Kitchen, Air Conditioning, Hardwood Floors',
        'images' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600,https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600,https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=600'
    ],
    2 => [
        'id' => 2,
        'title' => 'Downtown Luxury Apartment',
        'description' => 'Premium 2-bedroom apartment in the heart of downtown with floor-to-ceiling windows, modern appliances, and stunning city views from the 25th floor. Features include a gourmet kitchen, marble bathrooms, and access to building amenities.',
        'price' => 450000,
        'location' => '456 City Center Plaza',
        'city' => 'New York',
        'state' => 'New York',
        'property_type' => 'apartment',
        'bedrooms' => 2,
        'bathrooms' => 2,
        'amenities' => 'City View, Gym, Concierge, Rooftop, Elevator, Security',
        'images' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600,https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600,https://images.unsplash.com/photo-1484154218962-a197022b5858?w=600'
    ],
    3 => [
        'id' => 3,
        'title' => 'Cozy Family House with Garden',
        'description' => 'Perfect family home with 3 bedrooms, large backyard, and updated kitchen. Located in a quiet neighborhood with excellent schools nearby. This charming house features original hardwood floors and modern updates throughout.',
        'price' => 325000,
        'location' => '789 Maple Street',
        'city' => 'Austin',
        'state' => 'Texas',
        'property_type' => 'house',
        'bedrooms' => 3,
        'bathrooms' => 2,
        'amenities' => 'Garden, Garage, Updated Kitchen, Near Schools, Hardwood Floors, Central Air',
        'images' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=600,https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=600,https://images.unsplash.com/photo-1513584684374-8bab748fbf90?w=600'
    ],
    4 => [
        'id' => 4,
        'title' => 'Prime Commercial Office Space',
        'description' => 'Modern commercial space perfect for businesses. Features open floor plan, conference rooms, and premium location in business district. High-speed internet, modern HVAC system, and professional building management.',
        'price' => 750000,
        'location' => '321 Business Avenue',
        'city' => 'Chicago',
        'state' => 'Illinois',
        'property_type' => 'commercial',
        'bedrooms' => 0,
        'bathrooms' => 4,
        'amenities' => 'Conference Rooms, Parking, Security, Prime Location, High-Speed Internet, HVAC',
        'images' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600,https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=600,https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600'
    ],
    5 => [
        'id' => 5,
        'title' => 'Beachfront Condo with Ocean View',
        'description' => 'Spectacular oceanfront condominium with panoramic views, private balcony, and direct beach access. Fully furnished and move-in ready. Wake up to the sound of waves and enjoy breathtaking sunsets from your private terrace.',
        'price' => 650000,
        'location' => '555 Ocean Drive',
        'city' => 'Miami',
        'state' => 'Florida',
        'property_type' => 'apartment',
        'bedrooms' => 3,
        'bathrooms' => 2,
        'amenities' => 'Ocean View, Beach Access, Balcony, Furnished, Pool, Spa, Valet Parking',
        'images' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=600,https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600,https://images.unsplash.com/photo-1520637836862-4d197d17c0a8?w=600'
    ]
];

$property = isset($fake_properties[$property_id]) ? $fake_properties[$property_id] : null;

if (!$property) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $message = trim($_POST['message']);
    $user_id = $_SESSION['user_id'];

    if (!empty($message)) {
        $success = "Inquiry sent successfully! The agent will review your message. You can check all your inquiries in 'Your Inquiries' section.";
    } else {
        $error = "Please enter a message.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($property['title']); ?> - Zillow Clone</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d30 50%, #1a1a1a 100%);
            color: #ffffff;
            min-height: 100vh;
        }
        
        header {
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%);
            border-bottom: 3px solid #FFD700;
            padding: 1.5rem 2rem;
            box-shadow: 0 4px 20px rgba(255, 215, 0, 0.3);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        nav {
            display: flex;
            gap: 2rem;
        }
        
        nav a {
            color: #ffffff;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 500;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        nav a:hover {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000000;
            border: 2px solid #FFD700;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
        }
        
        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 3rem;
        }
        
        .property-details {
            background: linear-gradient(135deg, #2d2d30 0%, #1a1a1a 100%);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 215, 0, 0.2);
            position: relative;
        }
        
        .property-details::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            border-radius: 20px 20px 0 0;
        }
        
        .property-images {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        
        .property-images img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .property-images img:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 35px rgba(255, 215, 0, 0.2);
        }
        
        .property-info h1 {
            color: #FFD700;
            margin-bottom: 1.5rem;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .price {
            font-size: 2.2rem;
            color: #FFD700;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .location {
            color: #cccccc;
            font-size: 1.3rem;
            margin-bottom: 2rem;
            font-weight: 500;
        }
        
        .specs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }
        
        .spec-item {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 165, 0, 0.1) 100%);
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(255, 215, 0, 0.3);
            transition: transform 0.3s ease;
        }
        
        .spec-item:hover {
            transform: translateY(-5px);
            border: 1px solid rgba(255, 215, 0, 0.6);
        }
        
        .spec-item h3 {
            margin: 0 0 0.5rem 0;
            color: #FFD700;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .spec-item p {
            margin: 0;
            color: #cccccc;
            font-weight: 500;
        }
        
        .description {
            margin-bottom: 2.5rem;
        }
        
        .description h3 {
            color: #FFD700;
            margin-bottom: 1rem;
            font-size: 1.6rem;
            font-weight: 600;
        }
        
        .description p {
            color: #cccccc;
            line-height: 1.8;
            font-size: 1.1rem;
        }
        
        .amenities h3 {
            color: #FFD700;
            margin-bottom: 1rem;
            font-size: 1.6rem;
            font-weight: 600;
        }
        
        .amenities-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
        }
        
        .amenity-tag {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000000;
            padding: 0.6rem 1.2rem;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: transform 0.3s ease;
        }
        
        .amenity-tag:hover {
            transform: translateY(-2px);
        }
        
        .sidebar {
            background: linear-gradient(135deg, #2d2d30 0%, #1a1a1a 100%);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 215, 0, 0.2);
            height: fit-content;
            position: relative;
        }
        
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            border-radius: 20px 20px 0 0;
        }
        
        .contact-form h3 {
            color: #FFD700;
            margin-bottom: 1.5rem;
            font-size: 1.6rem;
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.8rem;
            color: #cccccc;
            font-weight: 500;
        }
        
        textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid rgba(255, 215, 0, 0.3);
            border-radius: 12px;
            font-size: 1rem;
            height: 140px;
            resize: vertical;
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transition: border-color 0.3s ease;
        }
        
        textarea:focus {
            outline: none;
            border-color: #FFD700;
        }
        
        textarea::placeholder {
            color: #aaaaaa;
        }
        
        button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000000;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.5);
        }
        
        .success {
            color: #4CAF50;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        
        .error {
            color: #ff6b6b;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        
        .save-btn {
            background: linear-gradient(45deg, #4CAF50, #45a049);
            margin-bottom: 1.5rem;
        }
        
        .save-btn:hover {
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
        }
        
        .sidebar a {
            color: #FFD700;
            text-decoration: none;
        }
        
        .sidebar a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }
            
            nav a {
                font-size: 1rem;
                padding: 0.6rem 1.2rem;
            }
            
            header h1 {
                font-size: 1.8rem;
            }
            
            .container {
                grid-template-columns: 1fr;
                margin: 1rem;
                padding: 0 1rem;
                gap: 2rem;
            }
            
            .property-images {
                grid-template-columns: 1fr;
            }
            
            .specs {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .property-info h1 {
                font-size: 2rem;
            }
            
            .price {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1>Zillow Clone</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="search.php">Search</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="your-inquiries.php">Your Inquiries</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="signup.php">Sign Up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="property-details">
            <div class="property-images">
                <?php 
                $images = explode(',', $property['images']);
                foreach ($images as $image): 
                ?>
                    <img src="<?php echo htmlspecialchars(trim($image)); ?>" alt="Property Image">
                <?php endforeach; ?>
            </div>

            <div class="property-info">
                <h1><?php echo htmlspecialchars($property['title']); ?></h1>
                <div class="price">$<?php echo number_format($property['price'], 2); ?></div>
                <div class="location"><?php echo htmlspecialchars($property['location'] . ', ' . $property['city'] . ', ' . $property['state']); ?></div>

                <div class="specs">
                    <?php if ($property['bedrooms'] > 0): ?>
                    <div class="spec-item">
                        <h3><?php echo $property['bedrooms']; ?></h3>
                        <p>Bedrooms</p>
                    </div>
                    <?php endif; ?>
                    <div class="spec-item">
                        <h3><?php echo $property['bathrooms']; ?></h3>
                        <p>Bathrooms</p>
                    </div>
                    <div class="spec-item">
                        <h3><?php echo ucfirst($property['property_type']); ?></h3>
                        <p>Property Type</p>
                    </div>
                </div>

                <div class="description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
                </div>

                <div class="amenities">
                    <h3>Amenities</h3>
                    <div class="amenities-list">
                        <?php 
                        $amenities = explode(',', $property['amenities']);
                        foreach ($amenities as $amenity): 
                        ?>
                            <span class="amenity-tag"><?php echo htmlspecialchars(trim($amenity)); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="sidebar">
            <?php if (isset($_SESSION['user_id'])): ?>
                <button class="save-btn" onclick="alert('Property saved to your favorites!')">Save Property</button>
            <?php endif; ?>

            <div class="contact-form">
                <h3>Contact Agent</h3>
                <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
                <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST">
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" placeholder="I'm interested in this property. Please contact me with more information." required></textarea>
                        </div>
                        <button type="submit">Send Inquiry</button>
                    </form>
                <?php else: ?>
                    <p>Please <a href="login.php">login</a> to contact the agent.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
