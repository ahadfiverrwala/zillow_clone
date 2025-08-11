<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch agent's properties
$stmt = $pdo->prepare("SELECT * FROM properties WHERE user_id = ?");
$stmt->execute([$user_id]);
$my_properties = $stmt->fetchAll();

// Fetch saved properties
$stmt = $pdo->prepare("SELECT p.* FROM properties p JOIN saved_properties sp ON p.id = sp.property_id WHERE sp.user_id = ?");
$stmt->execute([$user_id]);
$saved_properties = $stmt->fetchAll();

// Fetch inquiries for agent's properties
$stmt = $pdo->prepare("SELECT i.*, p.title AS property_title, u.username AS sender FROM inquiries i 
                       JOIN properties p ON i.property_id = p.id 
                       JOIN users u ON i.user_id = u.id 
                       WHERE p.user_id = ? ORDER BY i.created_at DESC");
$stmt->execute([$user_id]);
$inquiries = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Zillow Clone</title>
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
            margin: 0 auto;
            padding: 2rem;
        }
        
        .welcome-section {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 165, 0, 0.1) 100%);
            border-radius: 20px;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }
        
        .welcome-section h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .welcome-section p {
            font-size: 1.2rem;
            color: #cccccc;
        }
        
        .section-title {
            font-size: 2rem;
            margin: 3rem 0 2rem 0;
            text-align: center;
            color: #FFD700;
            font-weight: 600;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            border-radius: 2px;
        }
        
        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000000;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.5);
            border: 2px solid #FFD700;
        }
        
        .properties, .inquiries {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .property-card, .inquiry-card {
            background: linear-gradient(135deg, #2d2d30 0%, #1a1a1a 100%);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 215, 0, 0.2);
            transition: all 0.4s ease;
            position: relative;
        }
        
        .property-card::before, .inquiry-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(45deg, #FFD700, #FFA500);
        }
        
        .property-card:hover, .inquiry-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.2);
            border: 1px solid rgba(255, 215, 0, 0.5);
        }
        
        .property-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            filter: brightness(0.9);
            transition: filter 0.3s ease;
        }
        
        .property-card:hover img {
            filter: brightness(1.1);
        }
        
        .card-content {
            padding: 1.5rem;
        }
        
        .property-card h3, .inquiry-card h3 {
            font-size: 1.5rem;
            color: #FFD700;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .property-card p, .inquiry-card p {
            color: #cccccc;
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .price-tag {
            color: #FFD700;
            font-size: 1.3rem;
            font-weight: 700;
            margin: 1rem 0;
        }
        
        .property-card a {
            display: block;
            margin-top: 1.5rem;
            padding: 0.8rem 1.5rem;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000000;
            text-align: center;
            text-decoration: none;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .property-card a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
        }
        
        .inquiry-card {
            padding: 1.5rem;
        }
        
        .inquiry-card .message {
            background: rgba(255, 215, 0, 0.1);
            padding: 1.5rem;
            border-radius: 15px;
            margin: 1rem 0;
            border-left: 4px solid #FFD700;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 165, 0, 0.1) 100%);
            border-radius: 20px;
            border: 1px solid rgba(255, 215, 0, 0.3);
            margin: 2rem 0;
        }
        
        .empty-state h3 {
            color: #FFD700;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }
        
        .empty-state p {
            color: #cccccc;
            font-size: 1.1rem;
        }
        
        footer {
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
            border-top: 3px solid #FFD700;
            color: #ffffff;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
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
            
            .welcome-section h2 {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 1.6rem;
            }
            
            .properties, .inquiries {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .property-card img {
                height: 200px;
            }
            
            .container {
                padding: 1rem;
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
                <a href="dashboard.php">Dashboard</a>
                <a href="your-inquiries.php">Your Inquiries</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>
    <div class="container">
        <div class="welcome-section">
            <h2>Welcome, <?php echo htmlspecialchars($role); ?>!</h2>
            <p>Manage your properties and track your real estate journey</p>
        </div>
        <?php if ($role == 'agent'): ?>
            <a href="add-property.php" class="btn">Add New Property</a>
            <h2 class="section-title">My Properties</h2>
            <div class="properties">
                <?php if (empty($my_properties)): ?>
                    <div class="empty-state">
                        <h3>No Properties Listed</h3>
                        <p>Start building your portfolio by adding your first property.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($my_properties as $property): ?>
                        <div class="property-card">
                            <img src="<?php 
                                $images = explode(',', $property['images']);
                                echo !empty($images[0]) ? htmlspecialchars($images[0]) : 'https://via.placeholder.com/300x220'; 
                            ?>" alt="Property">
                            <div class="card-content">
                                <h3><?php echo htmlspecialchars($property['title']); ?></h3>
                                <p><?php echo htmlspecialchars($property['location']); ?></p>
                                <div class="price-tag">$<?php echo number_format($property['price'], 2); ?></div>
                                <a href="property-details.php?id=<?php echo $property['id']; ?>">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <h2 class="section-title">Inbox (Inquiries)</h2>
            <div class="inquiries">
                <?php if (empty($inquiries)): ?>
                    <div class="empty-state">
                        <h3>No Inquiries</h3>
                        <p>You haven't received any inquiries for your properties yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($inquiries as $inquiry): ?>
                        <div class="inquiry-card">
                            <h3>From: <?php echo htmlspecialchars($inquiry['sender']); ?></h3>
                            <p><strong>Property:</strong> <?php echo htmlspecialchars($inquiry['property_title']); ?></p>
                            <p><strong>Sent:</strong> <?php echo $inquiry['created_at']; ?></p>
                            <div class="message">
                                <p><strong>Message:</strong> <?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <h2 class="section-title">Saved Properties</h2>
        <div class="properties">
            <?php if (empty($saved_properties)): ?>
                <div class="empty-state">
                    <h3>No Saved Properties</h3>
                    <p>Browse properties and save your favorites to view them here.</p>
                </div>
            <?php else: ?>
                <?php foreach ($saved_properties as $property): ?>
                    <div class="property-card">
                        <img src="<?php 
                            $images = explode(',', $property['images']);
                            echo !empty($images[0]) ? htmlspecialchars($images[0]) : 'https://via.placeholder.com/300x220'; 
                        ?>" alt="Property">
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($property['title']); ?></h3>
                            <p><?php echo htmlspecialchars($property['location']); ?></p>
                            <div class="price-tag">$<?php echo number_format($property['price'], 2); ?></div>
                            <a href="property-details.php?id=<?php echo $property['id']; ?>">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <footer>
        <p>© 2025 Zillow Clone. All rights reserved.</p>
    </footer>
</body>
</html>