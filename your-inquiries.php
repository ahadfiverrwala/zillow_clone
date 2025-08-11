<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Create fake inquiries data for demo
$fake_inquiries = [
    [
        'id' => 1,
        'property_id' => 1,
        'property_title' => 'Luxury Modern Villa with Pool',
        'property_location' => '123 Sunset Boulevard, Los Angeles, CA',
        'property_price' => 850000,
        'property_image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=400',
        'message' => 'I am interested in this luxury villa. Could you please provide more information about the pool area and maintenance costs?',
        'status' => 'pending',
        'created_at' => '2024-01-15 10:30:00',
        'agent_reply' => null
    ],
    [
        'id' => 2,
        'property_id' => 2,
        'property_title' => 'Downtown Luxury Apartment',
        'property_location' => '456 City Center Plaza, New York, NY',
        'property_price' => 450000,
        'property_image' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=400',
        'message' => 'Hi, I love the city view apartment. Is it possible to schedule a viewing this weekend? Also, what are the monthly HOA fees?',
        'status' => 'replied',
        'created_at' => '2024-01-14 15:45:00',
        'agent_reply' => 'Thank you for your interest! I can arrange a viewing this Saturday at 2 PM. HOA fees are $350/month. Please confirm if this time works for you.'
    ],
    [
        'id' => 3,
        'property_id' => 5,
        'property_title' => 'Beachfront Condo with Ocean View',
        'property_location' => '555 Ocean Drive, Miami, FL',
        'property_price' => 650000,
        'property_image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=400',
        'message' => 'This beachfront condo looks amazing! I am relocating to Miami next month. Can you tell me about the building amenities and parking availability?',
        'status' => 'replied',
        'created_at' => '2024-01-13 09:20:00',
        'agent_reply' => 'Welcome to Miami! The building has a gym, spa, valet parking, and 24/7 security. One parking space is included. I would be happy to show you around when you visit!'
    ],
    [
        'id' => 4,
        'property_id' => 3,
        'property_title' => 'Cozy Family House with Garden',
        'property_location' => '789 Maple Street, Austin, TX',
        'property_price' => 325000,
        'property_image' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=400',
        'message' => 'Perfect house for my family! We have two kids. Could you provide information about the nearby schools and the condition of the garden?',
        'status' => 'pending',
        'created_at' => '2024-01-12 14:10:00',
        'agent_reply' => null
    ]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Inquiries - Zillow Clone</title>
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
        
        .page-title {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 165, 0, 0.1) 100%);
            border-radius: 20px;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }
        
        h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }
        
        .page-title p {
            font-size: 1.2rem;
            color: #cccccc;
        }
        
        .inquiries-list {
            display: grid;
            gap: 2rem;
        }
        
        .inquiry-card {
            background: linear-gradient(135deg, #2d2d30 0%, #1a1a1a 100%);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 215, 0, 0.2);
            transition: all 0.4s ease;
            position: relative;
        }
        
        .inquiry-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #FFD700, #FFA500);
        }
        
        .inquiry-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(255, 215, 0, 0.2);
            border: 1px solid rgba(255, 215, 0, 0.5);
        }
        
        .inquiry-header {
            display: grid;
            grid-template-columns: 150px 1fr auto;
            gap: 1.5rem;
            padding: 2rem;
            align-items: center;
        }
        
        .property-image {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }
        
        .property-image:hover {
            transform: scale(1.05);
        }
        
        .property-info h3 {
            margin: 0 0 0.8rem 0;
            color: #FFD700;
            font-size: 1.4rem;
            font-weight: 600;
        }
        
        .property-info p {
            margin: 0;
            color: #cccccc;
            font-size: 1rem;
            line-height: 1.5;
        }
        
        .price {
            font-size: 1.4rem;
            color: #FFD700;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .inquiry-content {
            padding: 0 2rem 2rem;
        }
        
        .inquiry-message {
            background: rgba(255, 215, 0, 0.1);
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #FFD700;
            backdrop-filter: blur(10px);
        }
        
        .inquiry-message h4 {
            margin: 0 0 0.8rem 0;
            color: #FFD700;
            font-size: 1rem;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        .inquiry-message p {
            margin: 0;
            color: #ffffff;
            line-height: 1.7;
            font-size: 1.05rem;
        }
        
        .agent-reply {
            background: rgba(76, 175, 80, 0.1);
            border-left: 4px solid #4CAF50;
        }
        
        .agent-reply h4 {
            color: #4CAF50;
        }
        
        .inquiry-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 215, 0, 0.3);
        }
        
        .inquiry-date {
            color: #cccccc;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .inquiry-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-pending {
            background: linear-gradient(45deg, #ff9800, #f57c00);
            color: #000000;
        }
        
        .status-replied {
            background: linear-gradient(45deg, #4CAF50, #388e3c);
            color: #ffffff;
        }
        
        .view-property-btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000000;
            text-decoration: none;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }
        
        .view-property-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.5);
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
            font-weight: 600;
        }
        
        .empty-state p {
            color: #cccccc;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        
        .empty-state a {
            color: #FFD700;
            text-decoration: none;
            font-weight: 600;
        }
        
        .empty-state a:hover {
            text-decoration: underline;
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
            
            h2 {
                font-size: 2rem;
            }
            
            .inquiry-header {
                grid-template-columns: 100px 1fr;
                grid-template-rows: auto auto;
                gap: 1rem;
            }
            
            .property-image {
                width: 100px;
                height: 70px;
            }
            
            .price {
                grid-column: 1 / -1;
                margin-top: 0.5rem;
                text-align: left;
            }
            
            .inquiry-actions {
                flex-direction: column;
                gap: 0.8rem;
                align-items: stretch;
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
        <div class="page-title">
            <h2>Your Property Inquiries</h2>
            <p>Track all your property inquiries and agent responses</p>
        </div>
        
        <?php if (empty($fake_inquiries)): ?>
            <div class="empty-state">
                <h3>No Inquiries Yet</h3>
                <p>You haven't sent any property inquiries yet.</p>
                <p><a href="search.php">Browse properties</a> to find your dream home!</p>
            </div>
        <?php else: ?>
            <div class="inquiries-list">
                <?php foreach ($fake_inquiries as $inquiry): ?>
                    <div class="inquiry-card">
                        <div class="inquiry-header">
                            <img src="<?php echo htmlspecialchars($inquiry['property_image']); ?>" 
                                 alt="Property" class="property-image">
                            <div class="property-info">
                                <h3><?php echo htmlspecialchars($inquiry['property_title']); ?></h3>
                                <p><?php echo htmlspecialchars($inquiry['property_location']); ?></p>
                            </div>
                            <div class="price">
                                $<?php echo number_format($inquiry['property_price'], 0); ?>
                            </div>
                        </div>
                        
                        <div class="inquiry-content">
                            <div class="inquiry-message">
                                <h4>Your Message</h4>
                                <p><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></p>
                            </div>
                            
                            <?php if ($inquiry['agent_reply']): ?>
                                <div class="inquiry-message agent-reply">
                                    <h4>Agent Reply</h4>
                                    <p><?php echo nl2br(htmlspecialchars($inquiry['agent_reply'])); ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="inquiry-meta">
                                <div class="inquiry-date">
                                    Sent on <?php echo date('M j, Y \a\t g:i A', strtotime($inquiry['created_at'])); ?>
                                </div>
                                <div class="inquiry-actions">
                                    <span class="status-badge status-<?php echo $inquiry['status']; ?>">
                                        <?php echo ucfirst($inquiry['status']); ?>
                                    </span>
                                    <a href="fake_property_details.php?id=<?php echo $inquiry['property_id']; ?>" 
                                       class="view-property-btn">View Property</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>© 2025 Zillow Clone. All rights reserved.</p>
    </footer>
</body>
</html>
