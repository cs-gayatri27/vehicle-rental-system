<?php
require_once('connection.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$value = $_SESSION['email'];

// Prepare and execute query to get user details
$stmt = $conn->prepare("SELECT * FROM users WHERE EMAIL = :email");
$stmt->bindParam(':email', $value);
$stmt->execute();
$rows = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if user data was found
if (!$rows) {
    header("Location: index.php");
    exit();
}

// Get available vehicles
$stmt2 = $conn->query("SELECT * FROM cars WHERE AVAILABLE='Y'");
$cars = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Vehicle Details | DriveAway Rentals</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    
    <style>
        /* Modern CSS Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #6366f1;
            --primary-dark: #4f46e5;
            --secondary-color: #f8fafc;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --border-color: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background: var(--secondary-color);
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Header Styles */
        header {
            background: white;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            max-width: 1200px;
            width: calc(100% - 2rem);
            margin: 0 auto;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary-color);
            text-decoration: none;
            user-select: none;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-shrink: 0;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: var(--text-light);
            font-weight: 500;
            font-size: 1rem;
            transition: color 0.2s ease;
            position: relative;
        }

        nav a:hover,
        nav a:focus {
            color: var(--primary-color);
            outline: none;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: width 0.2s ease;
        }

        nav a:hover::after,
        nav a:focus::after {
            width: 100%;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .profile-link {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            transition: text-decoration 0.2s ease;
            user-select: none;
        }

        .profile-link:hover,
        .profile-link:focus {
            text-decoration: underline;
            outline: none;
        }

        .logout-btn {
            background: var(--primary-color);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            border: none;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
            user-select: none;
        }

        .logout-btn:hover,
        .logout-btn:focus {
            background: var(--primary-dark);
            transform: translateY(-1px);
            outline: none;
        }

        /* Main Content */
        .main-content {
            max-width: 1200px;
            width: calc(100% - 2rem);
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .page-title {
            text-align: center;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 900;
            margin-bottom: 3rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            user-select: none;
        }

        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.5rem;
            list-style: none;
        }

        .vehicle-card {
            background: white;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
        }

        .vehicle-card:hover {
            transform: translateY(-0.5rem);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .vehicle-image {
            position: relative;
            overflow: hidden;
            height: 200px;
            background: var(--secondary-color);
        }

        .vehicle-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .vehicle-card:hover .vehicle-image img {
            transform: scale(1.05);
        }

        .vehicle-info {
            padding: 1.5rem;
        }

        .vehicle-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .vehicle-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }

        .detail-value {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .price {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .book-btn {
            width: 100%;
            background: var(--primary-color);
            color: white;
            padding: 0.875rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .book-btn:hover,
        .book-btn:focus {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
            outline: none;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .vehicles-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .header-container {
                justify-content: space-between;
                gap: 0.5rem;
                padding: 1rem;
            }

            .nav-left {
                flex-direction: row;
                gap: 1rem;
            }

            nav ul {
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .user-section {
                justify-content: flex-end;
            }

            .vehicles-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .header-container {
                flex-direction: column;
                align-items: center;
                gap: 0.75rem;
            }

            .nav-left {
                justify-content: center;
            }

            nav ul {
                justify-content: center;
            }

            .user-section {
                justify-content: center;
            }

            .vehicle-details {
                grid-template-columns: 1fr;
            }

            .main-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="nav-left">
                <a href="#" class="logo">DriveAway</a>
                <nav>
                    <ul>
                        <li><a href="vehiclesdetails.php">Vehicle</a></li>
                        <li><a href="bookinstatus.php">Booking Status</a></li>
                        <li><a href="notification.php">Booking Alerts</a></li>
                        <li><a href="userfeedback.php">FeedBack</a></li>
                    </ul>
                </nav>
            </div>
            <div class="user-section" role="region" aria-label="User Profile Section">
                <a href="profile.php" class="profile-link" title="View Profile" aria-label="View Profile">
                    Hello, <?php echo htmlspecialchars($rows['FNAME'] . " " . $rows['LNAME']); ?>
                </a>
                <a href="index.php" class="logout-btn" role="button" aria-label="Logout">Logout</a>
            </div>
        </div>
    </header>

    <main class="main-content">
        <h1 class="page-title">Available Vehicles</h1>
        <ul class="vehicles-grid">
            <?php foreach ($cars as $result): ?>
                <?php $res = $result['VEHICLE_ID']; ?>
                <li>
                    <div class="vehicle-card">
                        <div class="vehicle-image">
                            <img src="images/<?php echo htmlspecialchars($result['VEHICLE_IMG']); ?>" alt="<?php echo htmlspecialchars($result['VEHICLE_NAME']); ?>" />
                        </div>
                        <div class="vehicle-info">
                            <h2 class="vehicle-name"><?php echo htmlspecialchars($result['VEHICLE_NAME']); ?></h2>
                            <div class="vehicle-details">
                                <div class="detail-item">
                                    <span class="detail-label">Fuel Type</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($result['FUEL_TYPE']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Capacity</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($result['CAPACITY']); ?> People</span>
                                </div>
                            </div>
                            <div class="price">₹<?php echo htmlspecialchars($result['PRICE']); ?>/day</div>
                            <a href="booking.php?id=<?php echo $res; ?>" class="book-btn">Book Now</a>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>
</html>