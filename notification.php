<?php
// Start session and check authentication
require_once("connection.php");
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch user details
$userQuery = "SELECT * FROM users WHERE EMAIL = :email";
$stmt = $conn->prepare($userQuery);
$stmt->bindParam(':email', $email);
$stmt->execute();
$rows = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch unread notification count
$countQuery = "SELECT COUNT(*) AS unread_count FROM notifications WHERE user_email = :email AND status = 'unread'";
$stmtCount = $conn->prepare($countQuery);
$stmtCount->bindParam(':email', $email);
$stmtCount->execute();
$countRow = $stmtCount->fetch(PDO::FETCH_ASSOC);
$unreadCount = $countRow['unread_count'];

// Fetch latest 5 notifications
$fetchQuery = "SELECT * FROM notifications WHERE user_email = :email ORDER BY created_at DESC LIMIT 5";
$stmtNotif = $conn->prepare($fetchQuery);
$stmtNotif->bindParam(':email', $email);
$stmtNotif->execute();
$notifResults = $stmtNotif->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Booking Alerts | DriveAway Rentals</title>

    <!-- Google Fonts -->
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
            overflow-x: hidden; /* Prevent horizontal scroll */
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
            width: calc(100% - 2rem); /* Adjusted to prevent overflow */
            margin: 0 auto;
            padding: 1rem 1rem;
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
            flex-shrink: 0; /* Prevent nav-left from shrinking */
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
            transition: color 0.2s ease;
            position: relative;
            font-size: 1rem;
            padding-bottom: 2px;
        }

        nav a:hover,
        nav a:focus {
            color: var(--primary-color);
            outline: none;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: width 0.2s ease;
            border-radius: 1px;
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
            display: flex;
            align-items: center;
            text-decoration: none;
            color: var(--text-dark);
            cursor: pointer;
            padding: 0.15rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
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
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            user-select: none;
        }

        .logout-btn:hover,
        .logout-btn:focus {
            background: var(--primary-dark);
            transform: translateY(-1px);
            outline: none;
        }

        /* Main Content */
        h1 {
            text-align: center;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 900;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 2rem 0;
            user-select: none;
        }

        .notif-wrapper {
            max-width: 600px;
            width: calc(100% - 2rem); /* Adjusted to prevent overflow */
            margin: 0 auto 3rem;
            background: white;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .notif-header {
            background: var(--primary-color);
            color: white;
            padding: 1rem 1.5rem;
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
            user-select: none;
        }

        .notif-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .notif-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.15s ease;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-item:hover {
            background-color: #f0f4ff;
        }

        .notif-message {
            font-size: 1rem;
            margin-bottom: 0.25rem;
            color: var(--text-dark);
            word-wrap: break-word;
        }

        .notif-time {
            font-size: 0.75rem;
            color: var(--text-light);
            user-select: none;
        }

        .mark-read {
            display: block;
            text-align: center;
            padding: 1rem;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            font-weight: 600;
            border-radius: 0 0 1rem 1rem;
            transition: background 0.2s ease;
            user-select: none;
        }

        .mark-read:hover,
        .mark-read:focus {
            background: var(--primary-dark);
            outline: none;
        }

        .mark-read.clear-all {
            background: #ef4444;
        }

        .mark-read.clear-all:hover,
        .mark-read.clear-all:focus {
            background: #dc2626;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-container {
                justify-content: space-between; /* Keep nav-left and user-section on same line */
                gap: 0.5rem;
                padding: 1rem;
            }

            .nav-left {
                flex-direction: row; /* Keep nav-left horizontal */
                gap: 1rem;
            }

            nav ul {
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .user-section {
                justify-content: flex-end;
            }

            .notif-wrapper {
                padding: 1rem;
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

            .notif-wrapper {
                padding: 0.5rem;
            }

            .notif-header {
                padding: 0.75rem 1rem;
            }

            .notif-item {
                padding: 0.75rem 1rem;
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

<main>
    <h1>Booking Alerts</h1>

    <section class="notif-wrapper" aria-live="polite" aria-relevant="additions removals">
        <div class="notif-header">
            <span>Booking Alerts</span>
            <span><?php echo $unreadCount > 0 ? "$unreadCount Unread" : "No New"; ?></span>
        </div>

        <div class="notif-list" tabindex="0" aria-label="List of booking alerts">
            <?php if (!empty($notifResults)): ?>
                <?php foreach ($notifResults as $row): ?>
                    <article class="notif-item" role="article" aria-label="Booking alert">
                        <p class="notif-message"><?php echo htmlspecialchars($row['message']); ?></p>
                        <time class="notif-time" datetime="<?php echo date('c', strtotime($row['created_at'])); ?>">
                            <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
                        </time>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="notif-item" role="alert">No booking alerts found.</div>
            <?php endif; ?>
        </div>

        <a href="mark_read.php" class="mark-read" role="button" aria-label="Mark all booking alerts as read">Mark All as Read</a>
        <a href="clear_all.php" class="mark-read clear-all" role="button" aria-label="Clear all booking alerts">Clear All</a>
    </section>
</main>

</body>
</html>