<?php
require_once('connection.php');
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];

// Prepare and execute query to get user details
$stmtUser = $conn->prepare("SELECT * FROM users WHERE EMAIL = :email");
$stmtUser->bindParam(':email', $email, PDO::PARAM_STR);
$stmtUser->execute();
$user = $stmtUser->fetch(PDO::FETCH_ASSOC);

// Prepare and execute query to get bookings with vehicle info
$sqlBookings = "
    SELECT b.*, v.VEHICLE_NAME, v.VEHICLE_IMG 
    FROM booking b
    JOIN vehicle v ON b.VEHICLE_ID = v.VEHICLE_ID
    WHERE b.EMAIL = :email
    ORDER BY b.BOOK_ID DESC
";
$stmtBookings = $conn->prepare($sqlBookings);
$stmtBookings->bindParam(':email', $email, PDO::PARAM_STR);
$stmtBookings->execute();
$bookingsResult = $stmtBookings->fetchAll(PDO::FETCH_ASSOC);

// Function to map booking status text to CSS class names
function getStatusClass($status) {
    $s = strtolower(trim((string)$status));
    switch ($s) {
        case 'pending':
            return 'Pending';
        case 'approved':
            return 'Approved';
        case 'rejected':
            return 'Rejected';
        case 'under processing':
        case 'underprocessing':
            return 'UnderProcessing';
        default:
            return 'Pending';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Booking Status | DriveAway Rentals</title>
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
            max-width: 900px;
            width: calc(100% - 2rem);
            margin: 3rem auto;
            padding: 2rem;
            background: white;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            flex-grow: 1;
        }

        .page-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 900;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
            text-align: center;
            user-select: none;
        }

        .booking-list {
            display: grid;
            gap: 1.5rem;
        }

        .booking-card {
            display: flex;
            gap: 1.5rem;
            border: 1px solid var(--border-color);
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: var(--shadow);
            align-items: center;
            background: white;
            transition: all 0.3s ease;
        }

        .booking-card:hover {
            transform: translateY(-0.5rem);
            box-shadow: var(--shadow-lg);
        }

        .vehicle-image {
            width: 200px;
            height: 130px;
            border-radius: 0.75rem;
            overflow: hidden;
            flex-shrink: 0;
            border: 1px solid var(--border-color);
        }

        .vehicle-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .booking-card:hover .vehicle-image img {
            transform: scale(1.05);
        }

        .booking-details {
            flex-grow: 1;
        }

        .booking-details > div {
            margin-bottom: 0.75rem;
        }

        .label {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
            display: block;
        }

        .value {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .status {
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            border-radius: 0.5rem;
            display: inline-block;
            font-size: 0.875rem;
        }

        .status.Pending {
            background-color: #f59e0b;
            color: white;
        }

        .status.Approved {
            background-color: #22c55e;
            color: white;
        }

        .status.Rejected {
            background-color: #ef4444;
            color: white;
        }

        .status.UnderProcessing {
            background-color: #3b82f6;
            color: white;
        }

        .booking-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        /* Responsive Design */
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

            .booking-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .vehicle-image {
                width: 100%;
                height: 180px;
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

            .main-content {
                padding: 1rem;
            }

            .booking-card {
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
                    Hello, <?php echo htmlspecialchars($user['FNAME'] . " " . $user['LNAME']); ?>
                </a>
                <a href="index.php" class="logout-btn" role="button" aria-label="Logout">Logout</a>
            </div>
        </div>
    </header>

    <main class="main-content">
        <h1 class="page-title">Your Bookings</h1>
        <?php if (!empty($bookingsResult)): ?>
            <div class="booking-list">
                <?php foreach ($bookingsResult as $booking):
                    $statusClass = getStatusClass($booking['BOOK_STATUS']);
                    $vehicleImg = 'images/default_vehicle.jpg';
                    if (!empty($booking['VEHICLE_IMG']) && file_exists(__DIR__ . '/images/' . $booking['VEHICLE_IMG'])) {
                        $vehicleImg = 'images/' . htmlspecialchars($booking['VEHICLE_IMG']);
                    }
                ?>
                    <a href="bookingdetail.php?id=<?php echo urlencode($booking['BOOK_ID']); ?>" class="booking-link" aria-label="View booking <?php echo htmlspecialchars($booking['BOOK_ID']); ?>">
                        <div class="booking-card">
                            <div class="vehicle-image">
                                <img src="<?php echo $vehicleImg; ?>" alt="<?php echo htmlspecialchars($booking['VEHICLE_NAME']); ?>">
                            </div>
                            <div class="booking-details">
                                <div>
                                    <span class="label">Vehicle Name</span>
                                    <span class="value"><?php echo htmlspecialchars($booking['VEHICLE_NAME']); ?></span>
                                </div>
                                <div>
                                    <span class="label">No. of Days</span>
                                    <span class="value"><?php echo htmlspecialchars($booking['DURATION']); ?></span>
                                </div>
                                <div>
                                    <span class="label">Booking Status</span>
                                    <span class="status <?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($booking['BOOK_STATUS']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center; font-size: 1.25rem; margin-top: 2rem; color: var(--text-light);">
                You have no bookings yet.
            </p>
        <?php endif; ?>
    </main>
</body>
</html>