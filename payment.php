<?php
require_once('connection.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];

try {
    // Fetch the latest booking for the logged-in email
    $sql = "SELECT * FROM booking WHERE EMAIL = :email ORDER BY BOOK_ID DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['email' => $email]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if booking exists
    if (!$booking) {
        header("Location: vehiclesdetails.php");
        exit();
    }

    $bid = $booking['BOOK_ID'];
    $_SESSION['bid'] = $bid;
} catch (PDOException $e) {
    // You can log error or handle it here
    die("Database error: " . $e->getMessage());
}

$error_message = '';
$success_message = '';

if (isset($_POST['pay'])) {
    // Clean and validate inputs
    $cardno = trim($_POST['cardno']);
    $exp = trim($_POST['exp']);
    $cvv = trim($_POST['cvv']);
    $price = $booking['PRICE'];

    if (empty($cardno) || empty($exp) || empty($cvv)) {
        $error_message = 'Please fill in all payment details';
    } else {
        try {
            $sql2 = "INSERT INTO payment (BOOK_ID, CARD_NO, EXP_DATE, CVV, PRICE) VALUES (:bid, :cardno, :exp, :cvv, :price)";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->execute([
                'bid' => $bid,
                'cardno' => $cardno,
                'exp' => $exp,
                'cvv' => $cvv,
                'price' => $price
            ]);

            header("Location: psucess.php");
            exit();
        } catch (PDOException $e) {
            $error_message = 'Payment processing failed. Please try again.';
            // Optionally log $e->getMessage()
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.1/css/all.min.css" />
    <title>Payment | DriveAway Rentals</title>
    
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

        .back-btn {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .back-btn:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-1px);
        }

        /* Main Content */
        .main-content {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 3rem;
            align-items: start;
        }

        /* Payment Summary */
        .payment-summary {
            background: white;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            padding: 2rem;
            border: 1px solid var(--border-color);
            height: fit-content;
        }

        .summary-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .summary-item:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary-color);
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px solid var(--border-color);
        }

        .summary-label {
            color: var(--text-light);
        }

        .summary-value {
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Payment Form */
        .payment-container {
            background: white;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .payment-header {
            background: var(--gradient);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .payment-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .payment-subtitle {
            opacity: 0.9;
        }

        .payment-form {
            padding: 2rem;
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

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .card-icons {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .card-icon {
            width: 2rem;
            height: 1.5rem;
            background: var(--secondary-color);
            border-radius: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            color: var(--text-light);
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .pay-btn {
            flex: 1;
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

        .pay-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        .cancel-btn {
            flex: 1;
            background: transparent;
            color: var(--error-color);
            border: 2px solid var(--error-color);
            padding: 1rem;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            text-align: center;
        }

        .cancel-btn:hover {
            background: var(--error-color);
            color: white;
            transform: translateY(-1px);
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

            .main-content {
                grid-template-columns: 1fr;
                gap: 2rem;
                padding: 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
            }

            .payment-header {
                padding: 1.5rem;
            }

            .payment-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
<header>
    <div class="header-container">
        <div class="nav-left">
            <a href="vehiclesdetails.php" class="logo">DriveAway</a>
            <nav>
                <ul>
                    <li><a href="vehiclesdetails.php">Vehicles</a></li>
                    <li><a href="bookinstatus.php">Booking Status</a></li>
                </ul>
            </nav>
        </div>
        
        <a href="booking.php" class="back-btn">← Back to Booking</a>
    </div>
</header>

<main class="main-content">
    <div class="payment-container">
        <div class="payment-header">
            <h1 class="payment-title">Secure Payment</h1>
            <p class="payment-subtitle">Complete your booking with secure payment</p>
        </div>
        
        <div class="payment-form">
            <?php if ($error_message): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label class="form-label" for="cardno">Card Number</label>
                    <input 
                        type="text" 
                        id="cardno" 
                        name="cardno" 
                        class="form-input" 
                        placeholder="1234 5678 9012 3456" 
                        maxlength="19"
                        required 
                    />
                    <div class="card-icons">
                        <div class="card-icon">💳</div>
                        <div class="card-icon">VISA</div>
                        <div class="card-icon">MC</div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="exp">Expiry Date</label>
                        <input 
                            type="text" 
                            id="exp" 
                            name="exp" 
                            class="form-input" 
                            placeholder="MM/YY" 
                            maxlength="5"
                            required 
                        />
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="cvv">CVV</label>
                        <input 
                            type="password" 
                            id="cvv" 
                            name="cvv" 
                            class="form-input" 
                            placeholder="123" 
                            maxlength="3"
                            required 
                        />
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" class="pay-btn" name="pay">
                        <i class="fas fa-lock"></i> Pay NPR <?php echo $booking['PRICE']?>
                    </button>
                    <a href="cancelbooking.php" class="cancel-btn">Cancel Booking</a>
                </div>
            </form>
        </div>
    </div>

    <div class="payment-summary">
        <h2 class="summary-title">Booking Summary</h2>
        
        <div class="summary-item">
            <span class="summary-label">Booking ID:</span>
            <span class="summary-value">#<?php echo $booking['BOOK_ID']?></span>
        </div>
        
        <div class="summary-item">
            <span class="summary-label">Pickup Location:</span>
            <span class="summary-value"><?php echo $booking['BOOK_PLACE']?></span>
        </div>
        
        <div class="summary-item">
            <span class="summary-label">Destination:</span>
            <span class="summary-value"><?php echo $booking['DESTINATION']?></span>
        </div>
        
        <div class="summary-item">
            <span class="summary-label">Booking Date:</span>
            <span class="summary-value"><?php echo date('M d, Y', strtotime($booking['BOOK_DATE']))?></span>
        </div>
        
        <div class="summary-item">
            <span class="summary-label">Return Date:</span>
            <span class="summary-value"><?php echo date('M d, Y', strtotime($booking['RETURN_DATE']))?></span>
        </div>
        
        <div class="summary-item">
            <span class="summary-label">Duration:</span>
            <span class="summary-value"><?php echo $booking['DURATION']?> days</span>
        </div>
        
        <div class="summary-item">
            <span class="summary-label">Total Amount:</span>
            <span class="summary-value">NPR <?php echo $booking['PRICE']?></span>
        </div>
    </div>
</main>

<script>
    // Format card number input
    document.getElementById('cardno').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        if (formattedValue !== e.target.value) {
            e.target.value = formattedValue;
        }
    });

    // Format expiry date input
    document.getElementById('exp').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });

    // Only allow numbers for CVV
    document.getElementById('cvv').addEventListener('input', function (e) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    });
</script>

</body>
</html>