<?php
require_once('connection.php'); // your PDO connection in $conn

// Fetch all vehicles from database
$query = "SELECT * FROM cars";
$stmt = $conn->prepare($query);
$stmt->execute();
$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>DriveAway Rentals - Vehicle Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <!-- FontAwesome Icons -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  />
  <style>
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

    .sidebar {
      width: 250px;
      background-color: #1e293b;
      height: 100vh;
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: fixed;
      left: 0;
      top: 0;
    }

    .sidebar h2 {
      color: #38bdf8;
      margin-bottom: 40px;
      text-align: center;
      user-select: none;
      font-weight: 600;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      font-size: 24px;
    }

    .sidebar a {
      text-decoration: none;
      color: #cbd5e1;
      padding: 12px;
      margin: 8px 0;
      display: flex;
      align-items: center;
      border-radius: 8px;
      transition: background-color 0.3s, color 0.3s;
      font-weight: 600;
      font-size: 16px;
    }
    .sidebar a i {
      margin-right: 12px;
      width: 18px;
      text-align: center;
      color: #94a3b8;
      transition: color 0.3s;
    }
    .sidebar a:hover,
    .sidebar a.active,
    .sidebar a.vehicle-link {
      background-color: #334155;
      color: #38bdf8;
    }
    .sidebar a:hover i,
    .sidebar a.active i,
    .sidebar a.vehicle-link i {
      color: #38bdf8;
    }

    .sidebar div.footer-text {
      text-align: center;
      font-size: 14px;
      color: #94a3b8;
      user-select: none;
      margin-top: auto;
    }

    .main-content {
      margin-left: 250px; /* sidebar width */
      flex: 1;
      padding: 40px;
      overflow-x: auto;
    }

    h1 {
      font-size: 28px;
      margin-bottom: 30px;
      color: #38bdf8;
      user-select: none;
    }

    .add-btn {
      background-color: #38bdf8;
      color: #0f172a;
      padding: 12px 25px;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      margin-bottom: 30px;
      transition: background-color 0.3s ease;
    }

    .add-btn:hover {
      background-color: #0ea5e9;
      color: #e0f2fe;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 30px;
    }

    .card {
      background-color: #1e293b;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-radius: 10px 10px 0 0;
      margin-bottom: 15px;
    }

    .card h3 {
      font-size: 20px;
      margin-bottom: 10px;
      color: #94a3b8;
    }

    .card p {
      font-size: 16px;
      margin: 6px 0;
      color: #cbd5e1;
    }

    .status {
      margin-top: 10px;
      font-weight: 600;
      color: #22c55e; /* green for available */
    }

    .status.not-available {
      color: #ef4444; /* red for not available */
    }

    .delete-link {
      display: inline-block;
      margin-top: 10px;
      font-size: 14px;
      color: #f87171;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    .delete-link:hover {
      color: #ef4444;
      text-decoration: underline;
    }

    @media(max-width: 768px){
      body {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
        height: auto;
        flex-direction: row;
        padding: 10px 5px;
        overflow-x: auto;
        position: relative;
      }

      .sidebar h2 {
        flex: 1 0 auto;
        margin-bottom: 0;
        font-size: 20px;
      }

      .sidebar a {
        flex: 1 0 auto;
        margin: 0 8px;
        padding: 10px 12px;
        font-size: 14px;
      }

      .sidebar div.footer-text {
        display: none;
      }

      .main-content {
        margin-left: 0;
        padding: 20px;
      }

      .grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <div>
      <h2><i class="fas fa-car-side"></i> DriveAway Rentals</h2>
      <a href="admindash.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="adminbook.php"><i class="fas fa-book"></i> Bookings</a>
      <a href="adminvehicle.php" class="active vehicle-link"><i class="fas fa-car"></i> Vehicles</a>
      <a href="adminusers.php"><i class="fas fa-users"></i> Users</a>
      <a href="adminfeedback.php"><i class="fas fa-comment-dots"></i> Feedback</a>
      <a href="index.php"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </div>
    <div class="footer-text">Admin Panel</div>
  </div>

  <div class="main-content">
    <h1>Manage Vehicles</h1>
    <a class="add-btn" href="addvehicle.php">+ Add New Vehicle</a>

    <div class="grid">
      <?php foreach ($vehicles as $res) { ?>
        <div class="card">
          <h3><?= htmlspecialchars($res['CAR_NAME']); ?></h3>
          <p><strong>Fuel:</strong> <?= htmlspecialchars($res['FUEL_TYPE']); ?></p>
          <p><strong>Capacity:</strong> <?= htmlspecialchars($res['CAPACITY']); ?> people</p>
          <p><strong>Price:</strong> NPR <?= htmlspecialchars($res['PRICE']); ?></p>
          <p class="status <?= ($res['AVAILABLE'] == 'Y') ? '' : 'not-available'; ?>">
            <?= ($res['AVAILABLE'] == 'Y') ? 'Available' : 'Not Available'; ?>
          </p>
          <a class="delete-link" href="deletevehicle.php?id=<?= urlencode($res['CAR_ID']); ?>">Remove Vehicle</a> |
          <a class="delete-link" href="admineditVehicle.php?id=<?= urlencode($res['CAR_ID']); ?>">Edit Vehicle</a>
        </div>
      <?php } ?>
    </div>
  </div>

</body>
</html>
