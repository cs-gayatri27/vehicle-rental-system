<?php
session_start();
require_once('connection.php'); // your PDO connection in $conn

// Prepare and execute the query
$query = "
    SELECT booking.*, 
           v.CAR_NAME, 
           CONCAT(users.FNAME, ' ', users.LNAME) AS USERNAME 
    FROM booking 
    LEFT JOIN cars v ON booking.CAR_ID = v.CAR_ID 
    LEFT JOIN users ON booking.EMAIL = users.EMAIL
    ORDER BY BOOK_ID DESC
";

$stmt = $conn->prepare($query);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Bookings</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Google Fonts -->
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap"
    rel="stylesheet"
  />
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
      position: fixed;      /* Make sidebar sticky */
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
    .sidebar a.active {
      background-color: #334155;
      color: #38bdf8;
    }

    .sidebar a:hover i,
    .sidebar a.active i {
      color: #38bdf8;
    }

    .sidebar .footer {
      text-align: center;
      font-size: 14px;
      color: #94a3b8;
      user-select: none;
    }

    .main-content {
      flex: 1;
      padding: 40px;
      overflow-x: auto;
      margin-left: 250px;  /* Space for sticky sidebar */
    }

    h1.header {
      font-size: 28px;
      margin-bottom: 30px;
      color: #38bdf8;
      user-select: none;
    }

    .add-booking-btn {
      display: inline-block;
      padding: 10px 20px;
      margin-bottom: 20px;
      background-color: #38bdf8;
      color: #0f172a;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .add-booking-btn:hover {
      background-color: #0ea5e9;
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 8px;
      background-color: transparent;
      color: #e0e7ff;
      table-layout: auto;
    }

    thead {
      background-color: #334155;
    }

    th, td {
      padding: 14px 12px;
      text-align: left;
      white-space: nowrap;
      font-size: 14px;
      font-weight: 600;
      vertical-align: middle;
      color: #e0e7ff;
    }

    th:nth-child(1), td:nth-child(1) { min-width: 80px; }    /* VEHICLE ID */
    th:nth-child(2), td:nth-child(2) { min-width: 160px; }   /* VEHICLE NAME */
    th:nth-child(3), td:nth-child(3) { min-width: 160px; }   /* USER NAME */
    th:nth-child(4), td:nth-child(4) { min-width: 80px; }    /* EMAIL */
    th:nth-child(5), td:nth-child(5) { min-width: 130px; }   /* BOOK PLACE */
    th:nth-child(6), td:nth-child(6) { min-width: 110px; }   /* BOOK DATE */
    th:nth-child(7), td:nth-child(7) { min-width: 100px; }   /* DURATION */
    th:nth-child(8), td:nth-child(8) { min-width: 160px; }   /* PHONE NUMBER */
    th:nth-child(9), td:nth-child(9) { min-width: 140px; }   /* DESTINATION */
    th:nth-child(10), td:nth-child(10) { min-width: 120px; } /* RETURN DATE */
    th:nth-child(11), td:nth-child(11) { min-width: 160px; } /* BOOKING STATUS */
    th:nth-child(12), td:nth-child(12) { min-width: 110px; } /* APPROVE */
    th:nth-child(13), td:nth-child(13) { min-width: 130px; } /* VEHICLE RETURNED */

    tbody tr {
      background-color: #1e293b;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.15);
      transition: background-color 0.3s ease;
      display: table-row;
    }

    tbody tr:hover {
      background-color: #334155;
    }

    .but {
      padding: 7px 12px;
      font-size: 13px;
      font-weight: 700;
      background-color: #38bdf8;
      color: #0f172a;
      border-radius: 6px;
      transition: background-color 0.3s ease;
      border: none;
      cursor: pointer;
    }

    .but:hover {
      background-color: #0ea5e9;
    }

    .but a {
      color: #0f172a;
      text-decoration: none;
      display: inline-block;
      width: 100%;
      height: 100%;
    }

    @media(max-width: 768px){
      body {
        flex-direction: column;
      }

      .sidebar {
        position: static;   /* Remove fixed on small screens */
        width: 100%;
        height: auto;
        flex-direction: row;
        overflow-x: auto;
      }

      .main-content {
        margin-left: 0;     /* Remove margin on small screens */
        padding: 20px;
      }

      table th, table td {
        font-size: 12px;
        padding: 8px 6px;
      }
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <div>
      <h2><i class="fas fa-car-side"></i> DriveAway Rentals</h2>
      <a href="admindash.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="adminbook.php" class="active"><i class="fas fa-book"></i> Bookings</a>
      <a href="adminvehicle.php"><i class="fas fa-car"></i> Vehicles</a>
      <a href="adminusers.php"><i class="fas fa-users"></i> Users</a>
      <a href="adminfeedback.php"><i class="fas fa-comment-dots"></i> Feedback</a>
      <a href="index.php"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </div>
    <div class="footer" style="text-align: center; font-size: 14px; color: #94a3b8;">
      Admin Panel
    </div>
  </div>

  <div class="main-content">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
      <h1 class="header">Bookings</h1>
      <!-- <a href="addbooking.php" class="add-booking-btn">+ Add Booking</a> -->
    </div>

    <div style="overflow-x: auto; margin-top: 20px;">
      <table>
        <thead>
          <tr>
            <th>VEHICLE ID</th>
            <th>VEHICLE NAME</th>
            <th>USER NAME</th>
            <th>EMAIL</th>
            <th>BOOK PLACE</th>
            <th>BOOK DATE</th>
            <th>DURATION</th>
            <th>PHONE NUMBER</th>
            <th>DESTINATION</th>
            <th>RETURN DATE</th>
            <th>BOOKING STATUS</th>
            <th>APPROVE</th>
            <th>VEHICLE RETURNED</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bookings as $res): ?>
          <tr>
            <td><?= htmlspecialchars($res['CAR_ID']) ?></td>
            <td><?= htmlspecialchars($res['CAR_NAME']) ?></td>
            <td><?= htmlspecialchars($res['USERNAME']) ?></td>
            <td><?= htmlspecialchars($res['EMAIL']) ?></td>
            <td><?= htmlspecialchars($res['BOOK_PLACE']) ?></td>
            <td><?= htmlspecialchars($res['BOOK_DATE']) ?></td>
            <td><?= htmlspecialchars($res['DURATION']) ?></td>
            <td><?= htmlspecialchars($res['PHONE_NUMBER']) ?></td>
            <td><?= htmlspecialchars($res['DESTINATION']) ?></td>
            <td><?= htmlspecialchars($res['RETURN_DATE']) ?></td>
            <td><?= htmlspecialchars($res['BOOK_STATUS']) ?></td>
            <td>
              <button class="but">
                <a href="approve.php?id=<?= urlencode($res['BOOK_ID']) ?>">APPROVE</a>
              </button>
            </td>
            <td>
              <button class="but">
                <a href="adminreturn.php?id=<?= urlencode($res['CAR_ID']) ?>&bookid=<?= urlencode($res['BOOK_ID']) ?>">RETURNED</a>
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
