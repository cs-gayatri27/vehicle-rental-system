<?php
session_start();
require_once('connection.php'); // Your PDO connection $conn

// Fetch total users count
$stmt = $conn->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Fetch total vehicles count
$stmt = $conn->query("SELECT COUNT(*) as total FROM cars");
$totalVehicles = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Fetch total bookings count
$stmt = $conn->query("SELECT COUNT(*) as total FROM booking");
$totalBookings = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Fetch total revenue
$stmt = $conn->query("SELECT SUM(PRICE) as total FROM booking");
$totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Fetch recent bookings (latest 5) with user full name and vehicle name
$recentBookings = [];
$query = "
    SELECT CONCAT(u.FNAME, ' ', u.LNAME) AS name, v.CAR_NAME AS vehicle, b.BOOK_DATE AS date
    FROM booking b
    LEFT JOIN users u ON b.EMAIL = u.EMAIL
    LEFT JOIN cars v ON b.CAR_ID = v.CAR_ID
    ORDER BY b.BOOK_DATE DESC
    LIMIT 5
";
$stmt = $conn->query($query);
if ($stmt) {
    $recentBookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch top vehicles by booking count (limit 5)
$topVehicles = [];
$query = "
    SELECT v.CAR_NAME AS vehicle, COUNT(b.BOOK_ID) AS count
    FROM booking b
    LEFT JOIN cars v ON b.CAR_ID = v.CAR_ID
    GROUP BY b.CAR_ID
    ORDER BY count DESC
    LIMIT 5
";
$stmt = $conn->query($query);
if ($stmt) {
    $topVehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    /* Reset & base */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      display: flex;
      background-color: #0f172a;
      color: #f1f5f9;
      min-height: 100vh;
    }

    /* Sidebar - fixed left */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      height: 100vh;
      background-color: #1e293b;
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      z-index: 100;
    }

    .sidebar h2 {
      color: #38bdf8;
      margin-bottom: 40px;
      text-align: center;
      font-weight: 600;
      font-size: 24px;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      user-select: none;
    }

    .sidebar a {
      text-decoration: none;
      color: #cbd5e1;
      padding: 12px;
      margin: 8px 0;
      display: flex;
      align-items: center;
      border-radius: 8px;
      font-weight: 600;
      font-size: 16px;
      transition: background-color 0.3s, color 0.3s;
    }

    .sidebar a i {
      margin-right: 12px;
      width: 18px;
      text-align: center;
      color: #94a3b8;
      transition: color 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #334155;
      color: #38bdf8;
    }

    .sidebar a:hover i,
    .sidebar a.active i {
      color: #38bdf8;
    }

    .footer-text {
      text-align: center;
      font-size: 14px;
      color: #94a3b8;
      user-select: none;
    }

    /* Main content with margin for sidebar */
    .main-content {
      flex: 1;
      margin-left: 250px;
      padding: 40px;
      overflow-y: auto;
    }

    h1 {
      font-size: 28px;
      margin-bottom: 20px;
      color: #38bdf8;
      user-select: none;
    }

    /* Stats grid */
    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .card {
      background-color: #1e293b;
      padding: 20px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }

    .card h3 {
      font-size: 16px;
      color: #94a3b8;
      margin-bottom: 10px;
    }

    .card p {
      font-size: 28px;
      font-weight: bold;
      color: #38bdf8;
    }

    /* Section styling */
    .section {
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #1e293b;
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #334155;
    }

    th {
      background-color: #334155;
      color: #94a3b8;
      font-size: 15px;
    }

    td {
      font-size: 15px;
      color: #f1f5f9;
    }

    /* Quick links */
    .quick-links {
      display: flex;
      gap: 15px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .quick-links a {
      padding: 10px 20px;
      background-color: #38bdf8;
      color: #0f172a;
      text-decoration: none;
      font-weight: bold;
      border-radius: 8px;
      transition: background-color 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .quick-links a:hover {
      background-color: #0ea5e9;
      color: white;
    }

    a.vehicle-link {
      color: #38bdf8;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .main-content {
        padding: 20px;
        margin-left: 0;
      }

      .stats {
        grid-template-columns: 1fr;
      }

      .sidebar {
        position: static;
        width: 100%;
        height: auto;
        flex-direction: row;
        padding: 10px;
        overflow-x: auto;
      }

      .sidebar h2 {
        display: none;
      }

      .sidebar a {
        margin: 0 10px;
        padding: 10px;
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <div>
      <h2><i class="fas fa-car-side"></i> DriveAway Rentals</h2>
      <a href="admindash.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="adminbook.php"><i class="fas fa-book"></i> Bookings</a>
      <a href="adminvehicle.php"><i class="fas fa-car"></i> Vehicles</a>
      <a href="adminusers.php"><i class="fas fa-users"></i> Users</a>
      <a href="adminfeedback.php"><i class="fas fa-comment-dots"></i> Feedback</a>
      <a href="index.php"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </div>
    <div class="footer-text">Admin Panel</div>
  </div>

  <div class="main-content">
    <h1>Admin Dashboard</h1>

    <!-- Stats -->
    <div class="stats">
      <div class="card">
        <h3>Total Users</h3>
        <p><?= htmlspecialchars($totalUsers) ?></p>
      </div>
      <div class="card">
        <h3>Total Vehicles</h3>
        <p><?= htmlspecialchars($totalVehicles) ?></p>
      </div>
      <div class="card">
        <h3>Total Bookings</h3>
        <p><?= htmlspecialchars($totalBookings) ?></p>
      </div>
      <div class="card">
        <h3>Total Revenue (Rs.)</h3>
        <p><?= number_format($totalRevenue) ?></p>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="quick-links">
      <a href="adminvehicle.php"><i class="fas fa-plus-circle"></i> Manage Vehicles</a>
      <a href="adminbook.php"><i class="fas fa-calendar-check"></i> View Bookings</a>
      <a href="adminusers.php"><i class="fas fa-user-cog"></i> Manage Users</a>
    </div>

    <!-- Recent Bookings -->
    <div class="section">
      <h2 style="margin-top: 40px; margin-bottom: 10px; color: #38bdf8;">Recent Bookings</h2>
      <table>
        <thead>
          <tr>
            <th>User Name</th>
            <th>Vehicle Name</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentBookings as $booking): ?>
            <tr>
              <td><?= htmlspecialchars($booking['name']) ?></td>
              <td>
                <a href="adminbook.php?vehicle=<?= urlencode($booking['vehicle']) ?>" class="vehicle-link">
                  <?= htmlspecialchars($booking['vehicle']) ?>
                </a>
              </td>
              <td><?= htmlspecialchars($booking['date']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Top Vehicles -->
    <div class="section">
      <h2 style="margin-top: 40px; margin-bottom: 10px; color: #38bdf8;">Top Vehicles</h2>
      <table>
        <thead>
          <tr>
            <th>Vehicle</th>
            <th>Bookings</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($topVehicles as $vehicle): ?>
            <tr>
              <td><?= htmlspecialchars($vehicle['vehicle']) ?></td>
              <td><?= htmlspecialchars($vehicle['count']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>

</body>
</html>
