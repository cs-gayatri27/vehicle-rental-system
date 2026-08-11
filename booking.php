<?php 
    require_once('connection.php');
    session_start();

    // Check if user is logged in
    if (!isset($_SESSION['email'])) {
        header("Location: index.php");
        exit();
    }

    $carid = $_GET['id'];

    // Fetch vehicle details
    $stmt = $conn->prepare("SELECT * FROM vehicle WHERE VEHICLE_ID = ?");
    $stmt->execute([$carid]);
    $email = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$email) {
        header("Location: vehiclesdetails.php");
        exit();
    }

    $value = $_SESSION['email'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE EMAIL = ?");
    $stmt->execute([$value]);
    $rows = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$rows) {
        header("Location: index.php");
        exit();
    }

    $uemail = $rows['EMAIL'];
    $carprice = $email['PRICE'];
    $error_message = '';
    $success_message = '';

    if (isset($_POST['book'])) {
        $bplace = $_POST['place'];
        $bdate = date('Y-m-d', strtotime($_POST['date']));
        $dur = $_POST['dur'];
        $phno = $_POST['ph'];
        $des = $_POST['des'];
        $rdate = date('Y-m-d', strtotime($_POST['rdate']));

        if (empty($bplace) || empty($bdate) || empty($dur) || empty($phno) || empty($des) || empty($rdate)) {
            $error_message = 'Please fill in all fields';
        } else {
            if ($bdate < $rdate) {
                $price = ($dur * $carprice);

                $stmt = $conn->prepare("INSERT INTO booking (VEHICLE_ID, EMAIL, BOOK_PLACE, BOOK_DATE, DURATION, PHONE_NUMBER, DESTINATION, PRICE, RETURN_DATE)
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $success = $stmt->execute([$carid, $uemail, $bplace, $bdate, $dur, $phno, $des, $price, $rdate]);

                if ($success) {
                    // Insert booking notification
                    $notif_message = "Your booking for " . $email['VEHICLE_NAME'] . " has been confirmed.";
                    $notif_stmt = $conn->prepare("INSERT INTO notifications (user_email, message) VALUES (?, ?)");
                    $notif_stmt->execute([$uemail, $notif_message]);

                    $_SESSION['email'] = $uemail;
                    header("Location: payment.php");
                    exit();
                } else {
                    $error_message = 'Please check the connection';
                }
            } else {
                $error_message = 'Please enter a correct return date';
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Booking | DriveAway Rentals</title>
    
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
            --error-color: #ef4444;
            --success-color: #10b981;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background: var(--secondary-color);
            min-height: 100vh;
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
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary-color);
            text-decoration: none;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: var(--text-light);
            font-weight: 500;
            transition: color 0.2s ease;
            position: relative;
        }

        nav a:hover {
            color: var(--primary-color);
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

        nav a:hover::after {
            width: 100%;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .profile-img {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            border: 2px solid var(--border-color);
        }

        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .user-name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.875rem;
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
        }

        .logout-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        /* Main Content */
        .main-content {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
        }

        .booking-container {
            background: white;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .booking-header {
            background: var(--gradient);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .booking-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .vehicle-name {
            font-size: 1.25rem;
            opacity: 0.9;
        }

        .booking-form {
            padding: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: border-color 0.2s ease;
            background: white;
            font-family: inherit;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .form-input::placeholder {
            color: var(--text-light);
        }

        .price-info {
            background: var(--secondary-color);
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .price-label {
            font-size: 0.875rem;
            color: var(--text-light);
            margin-bottom: 0.25rem;
        }

        .price-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .book-btn {
            width: 100%;
            background: var(--primary-color);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .book-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: var(--error-color);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .nav-left {
                flex-direction: column;
                gap: 1rem;
            }

            nav ul {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }

            .user-section {
                justify-content: center;
            }

            .main-content {
                padding: 1rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .booking-header {
                padding: 1.5rem;
            }

            .booking-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="header-container">
        <div class="nav-left">
            <a href="booking.php" class="logo">DriveAway</a>
            <nav>
                <ul>
                    <li><a href="vehiclesdetails.php">Vehicle</a></li>
                    <li><a href="bookinstatus.php">Booking Status</a></li>
                    <li><a href="notification.php">Booking Alerts</a></li>
                    <li><a href="userfeedback.php">FeedBack</a></li>
                </ul>
            </nav>
        </div>
        
        <div class="user-section">
            <div class="user-info">
                <span class="user-name">Hello, <?php echo htmlspecialchars($rows['FNAME']." ".$rows['LNAME']); ?></span>
            </div>
            <a href="index.php" class="logout-btn">Logout</a>
        </div>
    </div>
</header>

<main class="main-content">
    <div class="booking-container">
        <div class="booking-header">
            <h1 class="booking-title">Book Your Vehicle</h1>
            <p class="vehicle-name"><?php echo htmlspecialchars($email['VEHICLE_NAME']); ?></p>
        </div>
        
        <div class="booking-form">
            <?php if ($error_message): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            
            <div class="price-info">
                <div class="price-label">Price per day</div>
                <div class="price-value">₹<?php echo htmlspecialchars($carprice); ?></div>
            </div>
            
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="place">Pickup Location</label>
                        <input type="text" name="place" id="place" class="form-input" placeholder="Enter pickup location" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="date">Booking Date</label>
                        <input type="date" name="date" id="datefield" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="dur">Duration (Days)</label>
                        <input type="number" name="dur" id="dur" min="1" max="30" class="form-input" placeholder="Enter rental period" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="ph">Phone Number</label>
                        <input type="tel" name="ph" id="ph" maxlength="10" class="form-input" placeholder="Enter your phone number" required>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="des">Destination</label>
                        <input type="text" name="des" id="des" class="form-input" placeholder="Enter your destination" required>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="rdate">Return Date</label>
                        <input type="date" name="rdate" id="dfield" class="form-input" required>
                    </div>
                </div>

                <button type="submit" class="book-btn" name="book">Confirm Booking</button>
            </form>
        </div>
    </div>
</main>
    
<script>
    // Set minimum date to today for booking date
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0');
    var yyyy = today.getFullYear();
    
    var todayString = yyyy + '-' + mm + '-' + dd;
    document.getElementById("datefield").setAttribute("min", todayString);
    document.getElementById("dfield").setAttribute("min", todayString);
    
    // Update return date minimum when booking date changes
    document.getElementById("datefield").addEventListener("change", function() {
        var bookingDate = this.value;
        document.getElementById("dfield").setAttribute("min", bookingDate);
    });
    
    // Calculate total price when duration changes
    document.getElementById("dur").addEventListener("input", function() {
        var duration = parseInt(this.value) || 0;
        var pricePerDay = <?php echo (int)$carprice; ?>;
        var totalPrice = duration * price
