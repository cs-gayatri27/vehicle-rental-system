<?php
require_once('connection.php'); // Uses PDO $conn inside
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "<p style='text-align:center; margin-top:3rem; font-size:1.2rem; color:#ef4444;'>Booking ID not specified.</p>";
    exit();
}

$booking_id = intval($_GET['id']);
$email = $_SESSION['email'];

try {
    $sql = "
        SELECT b.*, v.VEHICLE_NAME, v.VEHICLE_IMG, v.FUEL_TYPE, v.CAPACITY, v.PRICE, u.FNAME, u.LNAME
        FROM booking b
        JOIN vehicle v ON b.VEHICLE_ID = v.VEHICLE_ID
        JOIN users u ON b.EMAIL = u.EMAIL
        WHERE b.BOOK_ID = :booking_id AND b.EMAIL = :email
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() === 0) {
        echo "<p style='text-align:center; margin-top:3rem; font-size:1.2rem; color:#ef4444;'>Booking not found or access denied.</p>";
        exit();
    }

    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p style='text-align:center; margin-top:3rem; font-size:1.2rem; color:#ef4444;'>Error: " . $e->getMessage() . "</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Booking Details | DriveAway Rentals</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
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
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--secondary-color);
            color: var(--text-dark);
            min-height: 100vh;
            padding: 2rem;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        .container {
            background: white;
            max-width: 700px;
            width: 100%;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }
        .header {
            padding: 1.5rem 2rem;
            background: var(--gradient);
            color: white;
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 900;
            text-align: center;
        }
        .image-wrapper {
            width: 100%;
            height: 300px;
            overflow: hidden;
            border-bottom: 1px solid var(--border-color);
        }
        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .image-wrapper:hover img {
            transform: scale(1.05);
        }
        .details {
            padding: 2rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1.2rem;
        }
        th, td {
            padding: 0.5rem 1rem;
            border-bottom: 1px solid var(--border-color);
            text-align: left;
        }
        th {
            color: var(--text-light);
            text-transform: uppercase;
            font-weight: 600;
            width: 40%;
        }
        td {
            font-weight: 600;
        }
        .status {
            font-weight: 700;
            padding: 0.3rem 0.8rem;
            border-radius: 0.5rem;
            color: white;
            display: inline-block;
            font-size: 1rem;
        }
        .status.pending,
        .status.underprocessing {
            background-color: #000000;
            color: white;
        }
        .status.approved {
            background-color: #22c55e;
        }
        .status.rejected {
            background-color: #ef4444;
        }
        .back-btn {
            display: block;
            margin: 1.5rem auto 2rem auto;
            background: var(--primary-color);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            text-align: center;
            width: fit-content;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .back-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        @media (max-width: 480px) {
            table, th, td {
                display: block;
                width: 100%;
            }
            th {
                background: transparent;
                border-bottom: none;
                padding-top: 1rem;
            }
            td {
                padding-bottom: 1rem;
                border-bottom: 1px solid var(--border-color);
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">Booking Details</div>
    <div class="image-wrapper">
        <img src="images/<?php echo htmlspecialchars($booking['VEHICLE_IMG']); ?>" alt="<?php echo htmlspecialchars($booking['VEHICLE_NAME']); ?>" />
    </div>

    <div class="details">
        <table>
            <tr>
                <th>Car Name</th>
                <td><?php echo htmlspecialchars($booking['VEHICLE_NAME']); ?></td>
            </tr>
            <tr>
                <th>Fuel Type</th>
                <td><?php echo htmlspecialchars($booking['FUEL_TYPE']); ?></td>
            </tr>
            <tr>
                <th>Capacity</th>
                <td><?php echo htmlspecialchars($booking['CAPACITY']); ?> People</td>
            </tr>
            <tr>
                <th>Price per Day</th>
                <td>₹<?php echo htmlspecialchars($booking['PRICE']); ?></td>
            </tr>
            <tr>
                <th>No. of Days Booked</th>
                <td><?php echo htmlspecialchars($booking['DURATION']); ?></td>
            </tr>
            <tr>
                <th>Booking Status</th>
                <td>
                    <?php 
                        $statusClass = strtolower(str_replace(' ', '', $booking['BOOK_STATUS']));
                    ?>
                    <span class="status <?php echo $statusClass; ?>">
                        <?php echo htmlspecialchars($booking['BOOK_STATUS']); ?>
                    </span>
                </td>
            </tr>
            <tr>
                <th>Booked By</th>
                <td><?php echo htmlspecialchars($booking['FNAME'] . ' ' . $booking['LNAME']); ?></td>
            </tr>
        </table>
    </div>

    <a href="bookinstatus.php" class="back-btn">← Back to Bookings</a>
</div>

</body>
</html>
